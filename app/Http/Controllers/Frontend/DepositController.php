namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DepositController extends Controller
{

    public function paymentForm()
    {
    dd(1);
        return view('frontEnd.layouts.customer.payment');
    }
    
    public function createPayment(Request $request)
    {
        $amount = $request->amount;
        $user = auth()->user();

        $response = Http::withHeaders([
            'X-API-KEY' => env('RUPANTOR_API_KEY'),
            'X-CLIENT' => request()->getHost(),
            'Content-Type' => 'application/json',
        ])->post('https://payment.rupantorpay.com/api/payment/checkout', [
            "fullname" => $user->name,
            "email" => $user->email,
            "amount" => $amount,
            "success_url" => route('rupantor.success'),
            "cancel_url" => route('rupantor.cancel'),
            "metadata" => [
                "user_id" => $user->id,
                "deposit_amount" => $amount,
            ]
        ]);

        $data = $response->json();

        if(isset($data['payment_url'])) {
            return redirect($data['payment_url']);
        }

        return back()->with('error', 'Payment initialization failed!');
    }
    
    public function success(Request $request)
    {
        $transactionId = $request->transactionId;
    
        // Verify with API
        $verify = Http::withHeaders([
            'X-API-KEY' => env('RUPANTOR_API_KEY'),
            'Content-Type' => 'application/json'
        ])->post('https://payment.rupantorpay.com/api/payment/verify-payment', [
            "transaction_id" => $transactionId
        ]);
    
        $result = $verify->json();
    
        if (!isset($result['status']) || $result['status'] !== 'COMPLETED') {
            return redirect()->route('wallet')->with('error', 'Payment not completed.');
        }
    
        // Get user_id from metadata
        $userId = $result['metadata']['user_id'];
        $amount = $result['amount'];
    
        $user = \App\Models\User::find($userId);
    
        // Add balance
        $user->balance += $amount;
        $user->save();
    
        // Log transaction (optional)
        \App\Models\Transaction::create([
            'user_id' => $userId,
            'trx_id' => $transactionId,
            'amount' => $amount,
            'method' => $result['payment_method'],
            'status' => 'COMPLETED'
        ]);
    
        return redirect()->route('wallet')->with('success', 'Balance added successfully!');
    }


    public function cancel()
    {
        return redirect()->route('wallet')->with('error', 'Payment cancelled.');
    }

}
