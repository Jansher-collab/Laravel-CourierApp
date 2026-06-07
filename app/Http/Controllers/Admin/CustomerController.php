<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::latest()->paginate(10);
        return view('admin.customers.index', compact('customers'));
    }

    public function create()
    {
        return view('admin.customers.create');
    }

  public function store(Request $request)
{
    $request->validate([
        'name'    => 'required|string|max:255',
        'email'   => 'nullable|email|unique:customers,email',
        'phone'   => 'required|string|max:20',
        'city'    => 'required|string|max:100',
        'cnic'    => 'nullable|string|max:15',
        'address' => 'nullable|string',
    ]);

    Customer::create([
        'name'      => $request->name,
        'email'     => $request->email,
        'phone'     => $request->phone,
        'city'      => $request->city,
        'cnic'      => $request->cnic,
        'address'   => $request->address,
        'is_active' => true,
    ]);

    return redirect()->route('admin.customers.index')
        ->with('success', 'Customer created successfully');
}

    public function edit(Customer $customer)
    {
        return view('admin.customers.edit', compact('customer'));
    }

  public function update(Request $request, Customer $customer)
{
    $request->validate([
        'name'    => 'required|string|max:255',
        'email'   => 'nullable|email|unique:customers,email,' . $customer->id,
        'phone'   => 'required|string|max:20',
        'city'    => 'required|string|max:100',
        'cnic'    => 'nullable|string|max:15',
        'address' => 'nullable|string',
    ]);

    $customer->update([
        'name'    => $request->name,
        'email'   => $request->email,
        'phone'   => $request->phone,
        'city'    => $request->city,
        'cnic'    => $request->cnic,
        'address' => $request->address,
    ]);

    return redirect()->route('admin.customers.index')
        ->with('success', 'Customer updated successfully');
}

   public function destroy(Customer $customer)
{
    $activeShipments = $customer->sentShipments()
        ->whereNotIn('status', ['delivered', 'cancelled', 'returned'])
        ->count();

    if ($activeShipments > 0) {
        return back()->with('error', "Cannot delete: customer has {$activeShipments} active shipment(s). Complete or cancel them first.");
    }

    DB::transaction(function () use ($customer) {
        $user = $customer->user;
        $customer->delete();
        $user?->delete();
    });

    return redirect()->route('admin.customers.index')
        ->with('success', 'Customer deleted successfully.');
}
}