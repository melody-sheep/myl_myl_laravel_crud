<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    // Show all customers
    public function index()
    {
        $customers = Customer::all();
        return view('customers.index', compact('customers'));
    }

    // Show add form
    public function create()
    {
        return view('customers.create');
    }

    // Save new customer
    public function store(Request $request)
    {
        $customer = new Customer();
        $customer->name = $request->name;
        $customer->address = $request->address;
        $customer->gender = $request->gender;
        $customer->dob = $request->dob;
        $customer->save();

        return redirect('/customers');
    }

    // Show edit form
    public function edit($id)
    {
        $customer = Customer::find($id);
        return view('customers.edit', compact('customer'));
    }

    // Update customer
    public function update(Request $request, $id)
    {
        $customer = Customer::find($id);
        $customer->name = $request->name;
        $customer->address = $request->address;
        $customer->gender = $request->gender;
        $customer->dob = $request->dob;
        $customer->save();

        return redirect('/customers');
    }

    // Delete customer
    public function destroy($id)
    {
        $customer = Customer::find($id);
        $customer->delete();

        return redirect('/customers');
    }
}