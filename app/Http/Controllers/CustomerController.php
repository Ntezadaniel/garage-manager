<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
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

    public function create(Request $request): View
    {
        return view('customers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
        ]);

        $customer = Customer::create([
            'team_id' => auth()->user()->currentTeam->id,
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'] ?? null,
            'address' => $data['address'] ?? null,
        ]);

        return redirect()->route('customers.show', ['customer_id' => $customer, 'current_team' => auth()->user()->currentTeam->slug])
            ->with('status', 'Customer created successfully.');
    }

    public function show(Request $request): View
    {
        $user = $request->user();
        $team = $user->currentTeam;
        $customer_id = $request->route('customer_id');

        $customer = Customer::where('team_id', $team->id)
            ->with('vehicles')
            ->findOrFail($customer_id);

        return view('customers.show', compact('customer'));
    }
}
