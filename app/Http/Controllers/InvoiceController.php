<?php
namespace App\Http\Controllers;
use App\Models\{Customer, Invoice, Product};
use App\Services\InvoiceCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InvoiceController
{
    public function dashboard() {
        return view('dashboard', [
            'paid' => Invoice::where('status', 'paid')->sum('total_cents'),
            'outstanding' => Invoice::where('status', 'sent')->sum('total_cents'),
            'count' => Invoice::count(),
            'recent' => Invoice::with('customer')->latest()->limit(8)->get(),
        ]);
    }
    public function index(Request $request) {
        $query = Invoice::with('customer')->latest();
        if ($request->filled('status') && in_array($request->status, ['draft', 'sent', 'paid', 'void'], true)) $query->where('status', $request->status);
        if ($request->filled('q')) $query->where(function ($q) use ($request) {
            $term = '%'.substr((string) $request->q, 0, 100).'%';
            $q->where('number', 'like', $term)->orWhereHas('customer', fn ($c) => $c->where('name', 'like', $term));
        });
        return view('invoices.index', ['invoices' => $query->paginate(20)->withQueryString()]);
    }
    public function create() { return $this->form(new Invoice(['status' => 'draft'])); }
    public function edit(Invoice $invoice) { abort_unless($invoice->status === 'draft', 409); return $this->form($invoice); }
    private function form(Invoice $invoice) {
        return view('invoices.form', ['invoice' => $invoice, 'customers' => Customer::orderBy('name')->get(), 'products' => Product::orderBy('name')->get()]);
    }
    public function show(Invoice $invoice) { return view('invoices.show', ['invoice' => $invoice->load('customer', 'items')]); }
    public function store(Request $request, InvoiceCalculator $calculator) { return $this->save($request, new Invoice(), $calculator); }
    public function update(Request $request, Invoice $invoice, InvoiceCalculator $calculator) { return $this->save($request, $invoice, $calculator); }
    private function save(Request $request, Invoice $invoice, InvoiceCalculator $calculator) {
        $decimal = ['required', 'regex:/^\d{1,7}(\.\d{1,2})?$/D'];
        $data = $request->validate([
            'customer_id' => 'required|exists:customers,id', 'issued_on' => 'required|date', 'due_on' => 'required|date|after_or_equal:issued_on',
            'tax' => [...$decimal, 'numeric', 'max:100'], 'discount' => [...$decimal, 'numeric', 'max:100'],
            'items' => 'required|array|min:1|max:50', 'items.*.description' => 'required|string|max:150',
            'items.*.quantity' => 'required|integer|min:1|max:1000', 'items.*.price' => $decimal,
        ]);
        $items = array_map(fn ($item) => ['description' => $item['description'], 'quantity' => (int) $item['quantity'], 'unit_cents' => InvoiceCalculator::cents($item['price'])], $data['items']);
        $tax = InvoiceCalculator::cents($data['tax']);
        $discount = InvoiceCalculator::cents($data['discount']);
        DB::transaction(function () use ($invoice, $data, $items, $tax, $discount, $calculator) {
            if ($invoice->exists) { $invoice->refresh(); abort_unless($invoice->status === 'draft', 409); }
            else { $invoice->number = 'INV-'.strtoupper((string) Str::ulid()); $invoice->status = 'draft'; }
            $invoice->fill(['customer_id' => $data['customer_id'], 'issued_on' => $data['issued_on'], 'due_on' => $data['due_on'], 'tax_bps' => $tax, 'discount_bps' => $discount] + $calculator->totals($items, $discount, $tax))->save();
            $invoice->items()->delete();
            $invoice->items()->createMany($items);
        });
        return redirect()->route('invoices.show', $invoice)->with('success', 'Invoice saved.');
    }
    public function status(Request $request, Invoice $invoice) {
        $data = $request->validate(['status' => 'required|in:sent,paid,void']);
        $allowed = ['draft' => ['sent', 'void'], 'sent' => ['paid', 'void'], 'paid' => [], 'void' => []];
        abort_unless(in_array($data['status'], $allowed[$invoice->status] ?? [], true), 409);
        $updated = Invoice::whereKey($invoice->id)->where('status', $invoice->status)->update(['status' => $data['status']]);
        abort_unless($updated === 1, 409);
        return back()->with('success', 'Status updated.');
    }
}
