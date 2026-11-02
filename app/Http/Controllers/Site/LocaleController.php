<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function __invoke(Request $request, string $locale): RedirectResponse
    {
        $request->session()->put('locale', $locale);

        if ($customer = $request->user('customer')) {
            $customer->update(['locale' => $locale]);
        }

        return redirect()->back(fallback: route('home'));
    }
}
