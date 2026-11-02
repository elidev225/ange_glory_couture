<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Services\LoginCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('account.login');
    }

    public function sendCode(Request $request, LoginCodeService $codes): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email:rfc', 'max:190'],
        ]);

        $codes->send($validated['email']);

        $request->session()->put('login_email', strtolower(trim($validated['email'])));

        return redirect()->route('account.verify');
    }

    public function verifyForm(Request $request): View|RedirectResponse
    {
        if (! $request->session()->has('login_email')) {
            return redirect()->route('account.login');
        }

        return view('account.verify', ['email' => $request->session()->get('login_email')]);
    }

    public function verify(Request $request, LoginCodeService $codes): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:12'],
        ]);

        $email = $request->session()->get('login_email');

        if (! $email) {
            return redirect()->route('account.login');
        }

        $customer = $codes->verify($email, $validated['code']);

        if (! $customer) {
            throw ValidationException::withMessages([
                'code' => __('Ce code est incorrect ou a expiré. Vérifiez votre e-mail ou demandez un nouveau code.'),
            ]);
        }

        Auth::guard('customer')->login($customer, remember: true);
        $request->session()->forget('login_email');
        $request->session()->regenerate();

        return redirect()->intended(route('account.index'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('customer')->logout();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
