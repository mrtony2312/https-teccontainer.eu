<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\StorePaymentReceiptRequest;
use App\Mail\OrderAdminNotificationMail;
use App\Mail\OrderConfirmationMail;
use App\Mail\PaymentReceiptUploadedMail;
use App\Models\Order;
use App\Models\Product;
use App\Support\GoogleShoppingFeed;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function store(string $locale, string $checkoutSegment, StoreOrderRequest $request): JsonResponse
    {
        $data = $request->validated();

        $products = Product::query()
            ->with('category')
            ->listedInLocale($locale)
            ->whereHas('category', fn ($query) => $query->where('is_visible', true))
            ->whereIn('id', collect($data['items'])->pluck('id'))
            ->get()
            ->keyBy('id');

        $lines = collect($data['items'])->map(function (array $item) use ($products) {
            $product = $products->get($item['id']);

            abort_if(! $product || $product->price <= 0, 422, "Producto #{$item['id']} ya no está disponible.");

            $quantity = (int) $item['quantity'];

            return [
                'product_id' => $product->id,
                'product_name' => $product->translatedValue('name'),
                'product_sku' => $product->sku,
                'quantity' => $quantity,
                'unit_price' => $product->price,
                'line_total' => round($product->price * $quantity, 2),
            ];
        });

        $subtotal = round((float) $lines->sum('line_total'), 2);
        // Italy is free under 1,500 EUR of merchandise. From that amount, and
        // for Germany and Spain, the flat rate applies. Crane delivery is extra.
        // Homes are quoted by email before payment, so no rate is charged here.
        $destination = strtoupper((string) ($data['destination_country'] ?? $data['billing_country']));
        $requiresShippingQuote = $products->contains(fn (Product $product): bool => GoogleShoppingFeed::requiresShippingQuote($product));
        $shipping = $requiresShippingQuote ? 0.0 : GoogleShoppingFeed::amountForCountry($destination, $subtotal);
        $total = round($subtotal + $shipping, 2);

        $order = DB::transaction(function () use ($data, $lines, $subtotal, $shipping, $total) {
            $order = Order::create([
                'user_id' => Auth::id(),
                'status' => 'pending',
                'payment_method' => $data['payment_method'] ?? 'bacs',
                'billing_first_name' => $data['billing_first_name'],
                'billing_last_name' => $data['billing_last_name'],
                'billing_email' => $data['billing_email'],
                'billing_phone' => $data['billing_phone'] ?? null,
                'billing_company' => $data['billing_company'] ?? null,
                'billing_country' => $data['billing_country'],
                'billing_address_1' => $data['billing_address_1'],
                'billing_address_2' => $data['billing_address_2'] ?? null,
                'billing_postcode' => $data['billing_postcode'],
                'billing_city' => $data['billing_city'],
                'billing_state' => $data['billing_state'] ?? null,
                'customer_note' => $data['customer_note'] ?? null,
                'subtotal' => $subtotal,
                'shipping_total' => $shipping,
                'total' => $total,
                'currency' => 'EUR',
            ]);

            $order->items()->createMany($lines->all());

            return $order;
        });

        $order->load('items');

        $emails = [
            'admin' => fn () => Mail::to(config('mail.admin_address'))->send(new OrderAdminNotificationMail($order)),
            'cliente' => fn () => Mail::to($order->billing_email)->send(new OrderConfirmationMail($order)),
        ];

        foreach ($emails as $recipient => $send) {
            try {
                $send();
            } catch (\Throwable $e) {
                Log::error("No se pudo enviar el correo ({$recipient}) del pedido {$order->order_number}: {$e->getMessage()}");
            }
        }

        return response()->json([
            'success' => true,
            'order_number' => $order->order_number,
            'redirect' => route('shop.order-confirmation', ['orderNumber' => $order->order_number]),
        ]);
    }

    public function uploadReceipt(string $locale, string $checkoutSegment, string $orderConfirmationSegment, string $orderNumber, StorePaymentReceiptRequest $request): RedirectResponse
    {
        $order = Order::query()->where('order_number', $orderNumber)->with('items')->firstOrFail();
        $file = $request->file('receipt');
        $extension = strtolower($file->extension() ?: $file->getClientOriginalExtension());

        $path = $file->storeAs(
            $order->paymentReceiptDirectory(),
            now()->format('Ymd-His').'-'.Str::random(6).'.'.$extension,
            'local'
        );

        try {
            Mail::to(config('mail.admin_address'))->send(new PaymentReceiptUploadedMail($order, $path));
        } catch (\Throwable $e) {
            Log::error("No se pudo enviar el justificante del pedido {$order->order_number}: {$e->getMessage()}");
        }

        return redirect()
            ->route('shop.order-confirmation', ['orderNumber' => $order->order_number])
            ->with('receipt_uploaded', true);
    }
}
