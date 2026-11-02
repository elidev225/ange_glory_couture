<?php

namespace App\Http\Controllers\Account;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Mail\NewOrderMail;
use App\Mail\OrderPlacedMail;
use App\Models\Order;
use App\Models\Product;
use App\Support\AdminMailer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class OrderController extends Controller
{
    public function create(Request $request, Product $product): View
    {
        abort_unless($product->is_published, 404);

        return view('account.orders.create', [
            'product' => $product->load('primaryImage'),
            'customer' => $request->user('customer'),
        ]);
    }

    public function store(StoreOrderRequest $request, Product $product): RedirectResponse
    {
        abort_unless($product->is_published, 404);

        $customer = $request->user('customer');

        $order = DB::transaction(function () use ($request, $customer, $product): Order {
            $customer->update($request->safe()->only(['name', 'phone']));

            $order = $customer->orders()->create([
                'product_id' => $product->id,
                'status' => OrderStatus::New,
                'event_date' => $request->validated('event_date'),
                'phone' => $request->validated('phone'),
                'message' => $request->validated('message'),
                'locale' => app()->getLocale(),
            ]);

            $order->statusChanges()->create(['to_status' => OrderStatus::New]);

            return $order;
        });

        try {
            Mail::to($customer->email)->locale($order->locale)->send(new OrderPlacedMail($order));
        } catch (Throwable $exception) {
            report($exception);
        }

        AdminMailer::send(new NewOrderMail($order));

        return redirect()->route('account.orders.show', $order)->with('order_placed', true);
    }

    public function show(Request $request, Order $order): View
    {
        abort_unless($order->customer_id === $request->user('customer')->id, 404);

        return view('account.orders.show', [
            'order' => $order->load(['product.primaryImage', 'statusChanges']),
        ]);
    }
}
