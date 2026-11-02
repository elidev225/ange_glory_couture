<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Mail\OrderStatusUpdatedMail;
use App\Models\Order;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Enum;
use Illuminate\View\View;
use Throwable;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = OrderStatus::tryFrom($request->string('status')->toString());
        $search = trim((string) $request->string('q'));

        return view('admin.orders.index', [
            'orders' => Order::query()
                ->with(['customer', 'product.primaryImage'])
                ->when($status, fn ($query) => $query->where('status', $status))
                ->when($search !== '', fn ($query) => $query->where(fn ($inner) => $inner
                    ->where('reference', 'like', "%{$search}%")
                    ->orWhereHas('customer', fn ($customer) => $customer->where('email', 'like', "%{$search}%")->orWhere('name', 'like', "%{$search}%"))))
                ->latest()
                ->paginate(20)
                ->withQueryString(),
            'status' => $status,
            'counts' => Order::query()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
        ]);
    }

    public function show(Order $order): View
    {
        return view('admin.orders.show', [
            'order' => $order->load(['customer', 'product.primaryImage', 'statusChanges.user']),
        ]);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', new Enum(OrderStatus::class)],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
            'note' => ['nullable', 'string', 'max:1000'],
            'notify' => ['boolean'],
        ]);

        $newStatus = OrderStatus::from($validated['status']);
        $previousStatus = $order->status;

        $order->update(['status' => $newStatus, 'admin_notes' => $validated['admin_notes'] ?? null]);

        if ($newStatus !== $previousStatus) {
            $notify = $request->boolean('notify');

            $order->statusChanges()->create([
                'user_id' => $request->user()->id,
                'from_status' => $previousStatus,
                'to_status' => $newStatus,
                'note' => $validated['note'] ?? null,
                'customer_notified' => $notify,
            ]);

            if ($notify) {
                try {
                    Mail::to($order->customer->email)->locale($order->locale)->send(new OrderStatusUpdatedMail($order, $validated['note'] ?? null));
                } catch (Throwable $exception) {
                    report($exception);
                }
            }

            ActivityLogger::log('updated', "Commande {$order->reference} : {$previousStatus->label()} → {$newStatus->label()}", $order);
        }

        return back()->with('status', 'La commande a été mise à jour.');
    }
}
