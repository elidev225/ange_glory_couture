<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('q'));

        return view('admin.customers.index', [
            'customers' => Customer::query()
                ->withCount('orders')
                ->when($search !== '', fn ($query) => $query->where(fn ($inner) => $inner->where('email', 'like', "%{$search}%")->orWhere('name', 'like', "%{$search}%")->orWhere('phone', 'like', "%{$search}%")))
                ->latest()
                ->paginate(20)
                ->withQueryString(),
        ]);
    }

    public function show(Customer $customer): View
    {
        return view('admin.customers.show', [
            'customer' => $customer->load(['orders' => fn ($query) => $query->with('product')->latest(), 'customRequests' => fn ($query) => $query->latest()]),
        ]);
    }
}
