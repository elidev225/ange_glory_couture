<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function index(Request $request): View
    {
        $customer = $request->user('customer');

        return view('account.index', [
            'customer' => $customer,
            'orders' => $customer->orders()->with('product.primaryImage')->latest()->get(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:40'],
        ]);

        $request->user('customer')->update($validated);

        return back()->with('status', __('Vos informations ont été mises à jour.'));
    }
}
