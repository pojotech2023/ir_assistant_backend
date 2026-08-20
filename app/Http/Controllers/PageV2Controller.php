<?php

namespace App\Http\Controllers;

use App\Models\PricingPlan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class PageV2Controller extends Controller
{
    public function home(): View
    {
        return view('ir-assist.pages.v2.home');
    }

    public function howWeHelp(): View
    {
        return view('ir-assist.pages.v2.how-we-help');
    }

    public function whoWeServe(): View
    {
        return view('ir-assist.pages.v2.who-we-serve');
    }

    public function about(): View
    {
        return view('ir-assist.pages.v2.about');
    }

    public function irSupport(): View
    {
        return view('ir-assist.pages.v2.ir-support');
    }

    public function pricing(): View
    {
        return view('ir-assist.pages.v2.pricing', [
            'plans' => PricingPlan::where('is_active', true)->orderBy('price')->get(),
        ]);
    }

    public function contact(): View
    {
        return view('ir-assist.pages.v2.contact');
    }

    public function submitContact(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        if (config('mail.from.address')) {
            Mail::raw($data['message'], function ($mail) use ($data) {
                $mail->to(config('mail.from.address'))
                    ->subject('IR Assist contact form: '.$data['name'])
                    ->replyTo($data['email']);
            });
        }

        return redirect()->route('ir-assist.v2.contact')
            ->with('status', 'Thanks for reaching out — our team will get back to you shortly.');
    }
}
