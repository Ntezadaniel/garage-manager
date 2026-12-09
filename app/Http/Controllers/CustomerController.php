<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $customers = Customer::query()
            ->withCount('vehicles')
            ->when($search !== '', fn ($query) => $query->where('name', 'like', "%{$search}%"))
            ->orderBy('name')
            ->limit(50)
            ->get();

        return view('customers.index', compact('customers', 'search'));
    }

    public function show(Customer $customer): View
    {
        $customer->load('vehicles');

        return view('customers.show', compact('customer'));
    }
}
