<?php
namespace App\Http\Controllers;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController
{
    public function index() { return view('customers.index', ['customers' => Customer::orderBy('name')->get()]); }
    public function store(Request $request) { Customer::create($this->validated($request)); return back()->with('success', 'Customer added.'); }
    public function update(Request $request, Customer $customer) { $customer->update($this->validated($request)); return back()->with('success', 'Customer updated.'); }
    public function destroy(Customer $customer) {
        if ($customer->invoices()->exists()) return back()->withErrors(['customer' => 'This customer has invoices.']);
        $customer->delete(); return back()->with('success', 'Customer removed.');
    }
    private function validated(Request $request): array {
        return $request->validate(['name' => 'required|string|max:150', 'email' => 'nullable|email|max:254', 'address' => 'nullable|string|max:1000']);
    }
}
