<?php

namespace App\Http\Controllers;

use App\Models\PricingPlan;
use App\Models\Subscription;
use App\Services\SenangPayService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PricingController extends Controller
{
    public function index(): RedirectResponse
    {
        return redirect(route('ir-assist.landing').'#pricing');
    }

    public function checkout(PricingPlan $plan, SenangPayService $senangPay): RedirectResponse
    {
        $user = Auth::user();

        if (! $user) {
            return redirect()->route('login')->with('status', 'Please log in to subscribe.');
        }

        $subscription = Subscription::create([
            'user_id' => $user->id,
            'pricing_plan_id' => $plan->id,
            'status' => 'pending',
            'order_id' => 'IRA-'.strtoupper(Str::random(10)),
        ]);

        $subscription->transactions()->create([
            'user_id' => $user->id,
            'order_id' => $subscription->order_id,
            'amount' => $plan->price,
            'status' => 'pending',
        ]);

        return redirect()->away($senangPay->createBillUrl($subscription));
    }

    public function callback(Request $request, SenangPayService $senangPay): string
    {
        if (! $senangPay->verifyCallback($request->all())) {
            return 'INVALID HASH';
        }

        $this->applyPaymentResult($request);

        return 'OK';
    }

    public function return(Request $request): View
    {
        $success = $request->query('status_id') === '1';

        return view('ir-assist.pages.payment-return', [
            'success' => $success,
            'orderId' => $request->query('order_id'),
        ]);
    }

    private function applyPaymentResult(Request $request): void
    {
        $orderId = $request->input('order_id');
        $statusId = $request->input('status_id');
        $transactionId = $request->input('transaction_id');

        $subscription = Subscription::where('order_id', $orderId)->first();

        if (! $subscription) {
            return;
        }

        $status = $statusId === '1' ? 'active' : 'failed';

        $subscription->update([
            'status' => $status,
            'starts_at' => $status === 'active' ? now() : null,
            'ends_at' => $status === 'active' ? now()->addMonth() : null,
        ]);

        $subscription->transactions()->latest()->first()?->update([
            'status' => $status,
            'senangpay_transaction_id' => $transactionId,
            'raw_response' => $request->all(),
        ]);
    }
}
