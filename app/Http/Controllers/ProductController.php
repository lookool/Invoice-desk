<?php
namespace App\Http\Controllers;
use App\Models\Product;
use App\Services\InvoiceCalculator;
use Illuminate\Http\Request;

class ProductController
{
    public function index() { return view('products.index', ['products' => Product::orderBy('name')->get()]); }
    public function store(Request $request) { Product::create($this->validated($request)); return back()->with('success', 'Item added.'); }
    public function update(Request $request, Product $product) { $product->update($this->validated($request)); return back()->with('success', 'Item updated.'); }
    public function destroy(Product $product) { $product->delete(); return back()->with('success', 'Item removed.'); }
    private function validated(Request $request): array {
        $data = $request->validate(['name' => 'required|string|max:150', 'price' => ['required', 'regex:/^\d{1,7}(\.\d{1,2})?$/D']]);
        return ['name' => $data['name'], 'price_cents' => InvoiceCalculator::cents($data['price'])];
    }
}
