<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Order;
use App\Models\Payment;

class ZinipayPaymentController extends Controller
{
    /**
     * Create payment & redirect
     */
    public function pay(Order $order)
    {

        $payload = [
            'redirect_url' => 'http://127.0.0.1:8000/zinipay/success',
            'cancel_url' => 'http://127.0.0.1:8000/zinipay/cancel',
            'webhook_url' => 'http://127.0.0.1:8000/zinipay/webhook',
            'amount' => $order->amount,
            'cus_name' => $order->customer->name ,
            'cus_email' => $order->customer->email ,
            'metadata' => [
                'orderId'   => $order->id,
                'invoiceId' => $order->invoice_id,
            ],
        ];

        Log::info('ZiniPay Create Payload', $payload);
        Log::info('ZiniPay URL', [
            'url' => 'https://api.zinipay.com/v1/payment/create'
        ]);

        $response = Http::withHeaders([
            'zini-api-key' => config('zinipay.api_key'),
            'Content-Type' => 'application/json',
        ])->post(
            'https://api.zinipay.com/v1/payment/create',
            $payload
        );

        Log::info('ZiniPay Create Raw Response', [
            'status' => $response->status(),
            'body' => $response->body(),
        ]);

        if (!$response->successful()) {
            abort(500, 'ZiniPay API error');
        }

        $data = $response->json();

        return redirect($data['payment_url']);
    }


    /**
     * Success URL
     */
    public function success(Request $request)
    {
        $invoiceId = $request->get('invoiceId');

        if (!$invoiceId) {
            return redirect()->route('customer.checkout')
                ->with('error', 'Invoice ID missing');
        }

        $verifyPayload = [
            'invoiceId' => $invoiceId,
        ];

        $verify = Http::withHeaders([
            'zini-api-key' => config('zinipay.api_key'),
            'Content-Type' => 'application/json',
        ])
            ->post(config('zinipay.endpoint') . '/payment/verify', $verifyPayload);

        Log::info('ZiniPay Verify Response', [
            'body' => $verify->body(),
        ]);

        if (!$verify->successful()) {
            return redirect()->route('customer.checkout')
                ->with('error', 'Verification failed');
        }

        $data = $verify->json();


        if (($data['status'] ?? null) !== 'COMPLETED') {
            return redirect()->route('customer.checkout')
                ->with('error', 'Payment not completed');
        }

        $orderId = $data['metadata']['orderId'] ?? null;
        $order = Order::find($orderId);

        if (!$order) {
            return redirect()->route('customer.checkout')
                ->with('error', 'Order not found');
        }

        $payment = Payment::firstOrCreate(
            ['order_id' => $order->id],
            ['payment_method' => $data['paymentMethod'] ?? 'zinipay']
        );

        $payment->trx_id = $data['transaction_id'] ?? null;
        $payment->payment_status = 'paid';
        $payment->save();

        $order->order_status = 2;
        $order->save();

        return redirect()->route('customer.order_success', $order->id);
    }

    /**
     * Cancel URL
     */
    public function cancel()
    {
        return redirect()->route('customer.checkout')
            ->with('error', 'Payment cancelled');
    }

    /**
     * Webhook
     */
    public function webhook(Request $request)
    {
        Log::info('ZiniPay Webhook', $request->all());

        $orderId = data_get($request->metadata, 'orderId');
        if (!$orderId) return response()->json(['status' => 'invalid'], 400);

        $order = Order::find($orderId);
        if (!$order) return response()->json(['status' => 'not_found'], 404);

        $payment = Payment::firstOrCreate(
            ['order_id' => $order->id],
            ['payment_method' => $request->paymentMethod ?? 'zinipay']
        );

        if ($request->status === 'COMPLETED') {
            $payment->payment_status = 'paid';
            $order->order_status = 2;
        } else {
            $payment->payment_status = 'failed';
            $order->order_status = 1;
        }

        $payment->trx_id = $request->transaction_id ?? null;
        $payment->save();
        $order->save();

        return response()->json(['status' => 'success']);
    }

}
