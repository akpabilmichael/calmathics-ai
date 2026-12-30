<?php

namespace App\Http\Controllers;

use App\Mail\OrderReceived;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'customer_email' => ['required', 'email', 'max:255'],
            'country' => ['required', 'in:Ghana,Nigeria,Sierra Leone,The Gambia,Liberia'],
            'delivery_address' => ['required', 'string', 'max:1000'],
            'quantity' => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        $unitPrice = 320.00;
        $quantity = $validated['quantity'];

        // Standard checkout: no discount. Bulk and school pricing is handled separately.
        $total = $unitPrice * $quantity;

        $order = Order::create([
            'order_number' => 'CM-'.now()->format('Ymd').'-'.strtoupper(Str::random(6)),
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'customer_email' => $validated['customer_email'],
            'country' => $validated['country'],
            'delivery_address' => $validated['delivery_address'],
            'product' => 'CalMathics Toolkit',
            'quantity' => $quantity,
            'amount' => $total,
            'payment_status' => 'pending',
            'order_status' => 'pending',
        ]);

        try {
            Mail::to($order->customer_email)->send(new OrderReceived($order));
        } catch (\Throwable $exception) {
            Log::warning('Order confirmation email could not be sent.', [
                'order_number' => $order->order_number,
                'error' => $exception->getMessage(),
            ]);
        }

        return redirect()->to(
            URL::temporarySignedRoute(
                'checkout.success',
                now()->addHours(24),
                ['order' => $order]
            )
        );
    }

    public function success(Order $order)
    {
        $payUrl = URL::temporarySignedRoute(
            'checkout.pay',
            now()->addHours(24),
            ['order' => $order]
        );

        return view('checkout-success', compact('order', 'payUrl'));
    }

    public function pay(Order $order)
    {
        // Prevent payment from being initiated again for an already-paid order
        if ($order->payment_status === 'paid') {
            return redirect()->to(
                URL::temporarySignedRoute(
                    'checkout.paid',
                    now()->addHours(24),
                    ['order' => $order]
                )
            );
        }

        $response = Http::withToken(config('services.paystack.secret_key'))
            ->acceptJson()
            ->connectTimeout(10)
            ->timeout(30)
            ->post(config('services.paystack.payment_url').'/transaction/initialize', [
                'email' => $order->customer_email,
                'amount' => (int) round($order->amount * 100),
                'currency' => config('services.paystack.currency', 'GHS'),
                'reference' => $order->order_number,
                'callback_url' => route('checkout.callback'),
                'metadata' => [
                    'order_number' => $order->order_number,
                    'customer_name' => $order->customer_name,
                    'quantity' => $order->quantity,
                ],
            ]);

        if (! $response->successful() || ! $response->json('status')) {
            return back()->with(
                'payment_error',
                'Unable to start payment. Please try again.'
            );
        }

        return redirect()->away(
            $response->json('data.authorization_url')
        );
    }

    public function callback(Request $request)
    {
        $reference = $request->query('reference');

        if (! $reference) {
            return redirect('/checkout')->with(
                'payment_error',
                'Payment reference was not received.'
            );
        }

        $response = Http::withToken(config('services.paystack.secret_key'))
            ->acceptJson()
            ->connectTimeout(10)
            ->timeout(30)
            ->get(
                config('services.paystack.payment_url')
                .'/transaction/verify/'
                .urlencode($reference)
            );

        if (! $response->successful() || ! $response->json('status')) {
            return redirect('/checkout')->with(
                'payment_error',
                'Unable to verify payment.'
            );
        }

        $paymentData = $response->json('data');

        if (! is_array($paymentData)) {
            return redirect('/checkout')->with(
                'payment_error',
                'The payment response was incomplete. Please contact support.'
            );
        }

        $order = Order::where('order_number', $reference)->first();

        if (! $order) {
            return redirect('/checkout')->with(
                'payment_error',
                'Order could not be found.'
            );
        }

        if (! $this->paymentMatchesOrder($order, $paymentData)) {
            $this->recordPaymentMismatch($order, $paymentData, 'callback');

            $order->update([
                'payment_status' => 'failed',
            ]);

            return redirect('/checkout')->with(
                'payment_error',
                'Payment could not be confirmed because the amount or reference did not match this order. Please contact support before trying again.'
            );
        }

        $this->markOrderPaid($order);

        return redirect()->to(
            URL::temporarySignedRoute(
                'checkout.paid',
                now()->addHours(24),
                ['order' => $order]
            )
        );
    }

    /**
     * Handle Paystack's server-to-server webhook.
     *
     * Paystack signs the raw request body with the secret key. The webhook is
     * a reliability backstop for customers who close the browser before the
     * callback redirect completes.
     */
    public function webhook(Request $request): JsonResponse
    {
        $secret = (string) config('services.paystack.secret_key');
        $signature = (string) $request->header('x-paystack-signature', '');
        $payload = $request->getContent();

        if ($secret === '' || $signature === '' || ! hash_equals(hash_hmac('sha512', $payload, $secret), $signature)) {
            Log::warning('Rejected Paystack webhook with an invalid signature.', [
                'ip' => $request->ip(),
            ]);

            return response()->json(['status' => 'invalid signature'], 401);
        }

        $event = $request->json('event');
        $paymentData = $request->json('data');

        if ($event !== 'charge.success' || ! is_array($paymentData)) {
            return response()->json(['status' => 'ignored']);
        }

        $reference = (string) ($paymentData['reference'] ?? '');
        $order = Order::where('order_number', $reference)->first();

        if (! $order) {
            Log::warning('Paystack webhook referenced an unknown order.', [
                'reference' => $reference,
            ]);

            return response()->json(['status' => 'order not found']);
        }

        if ($order->payment_status === 'paid') {
            return response()->json(['status' => 'already paid']);
        }

        if (! $this->paymentMatchesOrder($order, $paymentData)) {
            $this->recordPaymentMismatch($order, $paymentData, 'webhook');

            $order->update([
                'payment_status' => 'failed',
            ]);

            return response()->json(['status' => 'amount or reference mismatch']);
        }

        $this->markOrderPaid($order);

        return response()->json(['status' => 'success']);
    }

    private function paymentMatchesOrder(Order $order, array $paymentData): bool
    {
        $expectedAmount = (int) round($order->amount * 100);
        $paidAmount = (int) ($paymentData['amount'] ?? 0);
        $paidCurrency = strtoupper((string) ($paymentData['currency'] ?? ''));
        $expectedCurrency = strtoupper((string) config('services.paystack.currency', 'GHS'));

        return ($paymentData['status'] ?? null) === 'success'
            && (string) ($paymentData['reference'] ?? '') === (string) $order->order_number
            && $paidAmount === $expectedAmount
            && $paidCurrency === $expectedCurrency;
    }

    private function markOrderPaid(Order $order): void
    {
        $order->update([
            'payment_status' => 'paid',
            'order_status' => 'processing',
        ]);
    }

    private function recordPaymentMismatch(Order $order, array $paymentData, string $source): void
    {
        Log::warning('Paystack payment verification mismatch.', [
            'source' => $source,
            'order_number' => $order->order_number,
            'expected_amount' => (int) round($order->amount * 100),
            'paid_amount' => (int) ($paymentData['amount'] ?? 0),
            'expected_currency' => strtoupper((string) config('services.paystack.currency', 'GHS')),
            'paid_currency' => strtoupper((string) ($paymentData['currency'] ?? '')),
            'payment_status' => $paymentData['status'] ?? null,
        ]);
    }

    public function paid(Order $order)
    {
        return view('checkout-paid', compact('order'));
    }
}
