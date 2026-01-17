<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentGateway;
use Codeboxr\Nagad\Facade\NagadPayment;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Toastr;

class NagadController extends Controller
{
    protected $gateway;

    public function __construct()
    {
        $this->gateway = PaymentGateway::where([
            'type' => 'nagad',
            'status' => 1
        ])->first();

        if (!$this->gateway) {
            abort(404, 'Nagad payment gateway not configured');
        }

        // Dynamically override config (IMPORTANT)
        config([
            'nagad.sandbox'         => true,
            'nagad.merchant_id'     => $this->gateway->app_key,
            'nagad.merchant_number' => $this->gateway->username,
            'nagad.public_key'      => $this->gateway->app_secret,
            'nagad.private_key'     => $this->gateway->password,
            'nagad.callback_url'    => route('nagad.callback'),
        ]);
    }

    /**
     * Create Nagad payment and redirect
     */
    public function checkout(Request $request)
    {
        $order = Order::findOrFail($request->order_id);

        try {
            $invoice = 'INV-' . Str::upper(Str::random(10));

            $response = NagadPayment::create(
                $order->amount,
                $invoice
            );

            // Save pending payment
            Payment::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'payment_method' => 'nagad',
                    'payment_status' => 'pending',
                    'amount' => $order->amount,
                    'trx_id' => $invoice,
                ]
            );

            if (isset($response['redirectUrl'])) {
                return redirect()->away($response['redirectUrl']);
            }

            Toastr::error('Failed to redirect to Nagad');
            return back();

        } catch (\Exception $e) {
            Log::error('Nagad Checkout Error: ' . $e->getMessage());
            Toastr::error('Nagad payment failed');
            return back();
        }
    }

    /**
     * Nagad Callback (server to server)
     */
    public function callback(Request $request)
    {
        Log::info('Nagad Callback', $request->all());

        if (!$request->payment_ref_id) {
            return response()->json(['error' => 'Invalid callback'], 400);
        }

        try {
            $verify = NagadPayment::verify($request->payment_ref_id);

            if (
                isset($verify['status']) &&
                $verify['status'] === 'Success'
            ) {
                $payment = Payment::where('trx_id', $verify['invoiceNo'])->first();

                if ($payment) {
                    $payment->payment_status = 'paid';
                    $payment->save();

                    $order = Order::find($payment->order_id);
                    if ($order) {
                        $order->status = 'accepted';
                        $order->save();
                    }
                }
            }

            return response()->json(['status' => 'ok']);

        } catch (\Exception $e) {
            Log::error('Nagad Verify Error: ' . $e->getMessage());
            return response()->json(['error' => 'Verification failed'], 500);
        }
    }

    /**
     * Customer return URL
     */
    public function return(Request $request)
    {
        Toastr::success('Payment completed successfully');
        return redirect('customer/order-success/' . $request->order_id);
    }
}
