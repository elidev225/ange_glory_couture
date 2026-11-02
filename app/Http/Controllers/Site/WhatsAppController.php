<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\WhatsappClick;
use App\Support\Settings;
use App\Support\Visitor;
use App\Support\WhatsApp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Records every click on a WhatsApp button, then forwards the visitor to WhatsApp.
 */
class WhatsAppController extends Controller
{
    public function __invoke(Request $request, WhatsApp $whatsapp, Settings $settings): RedirectResponse
    {
        $customer = $request->user('customer');
        $product = $request->filled('product') ? Product::query()->published()->find($request->integer('product')) : null;
        $order = $customer && $request->filled('order')
            ? $customer->orders()->with('product')->where('reference', $request->string('order'))->first()
            : null;

        if ($order) {
            $product ??= $order->product;
            $order->update(['whatsapp_opened_at' => now()]);
        }

        WhatsappClick::query()->create([
            'product_id' => $product?->id,
            'customer_id' => $customer?->id,
            'order_id' => $order?->id,
            'source' => str($request->string('source'))->limit(60)->toString() ?: null,
            'device' => Visitor::device($request),
            'visitor_hash' => Visitor::hash($request),
            'created_at' => now(),
        ]);

        $message = $this->message($settings, $order, $product);

        if (! $whatsapp->isConfigured()) {
            return redirect()->route('contact');
        }

        return redirect()->away($whatsapp->url($message));
    }

    private function message(Settings $settings, ?Order $order, ?Product $product): string
    {
        if ($order) {
            return strtr($settings->text('whatsapp.order_message'), [
                ':reference' => $order->reference,
                ':model' => $order->product?->tr('name') ?? '',
            ]);
        }

        $message = $settings->text('whatsapp.general_message');

        if ($product) {
            $message .= ' '.__('Je suis intéressée par le modèle « :model ».', ['model' => $product->tr('name')])
                .' '.route('products.show', $product);
        }

        return $message;
    }
}
