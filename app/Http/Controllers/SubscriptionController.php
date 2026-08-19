<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SubscriptionController extends Controller
{
    public function checkout(Request $request): View|RedirectResponse
    {
        $team = $request->user()->currentTeam;

        if ($team->subscribed('default') || $team->onTrial('default')) {
            return redirect()->route('dashboard');
        }

        return view('subscription.checkout');
    }

    public function store(Request $request): Responsable
    {
        $request->validate([
            'plan' => 'required|in:monthly,yearly',
        ]);

        $team = $request->user()->currentTeam;

        $priceId = $request->plan === 'yearly'
            ? config('services.stripe.price_id_yearly')
            : config('services.stripe.price_id_monthly');

        return $team
            ->newSubscription('default', $priceId)
            ->trialDays(14)
            ->checkout([
                'success_url' => route('dashboard'),
                'cancel_url' => route('subscription.checkout'),
            ]);
    }
}
