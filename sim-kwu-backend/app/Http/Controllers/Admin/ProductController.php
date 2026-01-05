<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // READ: list produk
    public function index()
    {
        $products = Product::latest()->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    // CREATE: form tambah produk
    public function create()
    {
        return view('admin.products.create');
    }

    // CREATE: simpan produk
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => ['required','string','max:150'],
            'sku'         => ['nullable','string','max:100','unique:products,sku'],
            'description' => ['nullable','string'],
            'price'       => ['required','numeric','min:0'],
            'stock'       => ['required','integer','min:0'],
            'is_active'   => ['nullable','boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active', true);

        Product::create($data);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    // UPDATE: form edit produk
    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    // UPDATE: update data produk (termasuk stok kalau mau)
    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name'        => ['required','string','max:150'],
            'sku'         => ['nullable','string','max:100','unique:products,sku,' . $product->id],
            'description' => ['nullable','string'],
            'price'       => ['required','numeric','min:0'],
            'stock'       => ['required','integer','min:0'],
            'is_active'   => ['nullable','boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active', true);

        $product->update($data);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil diupdate.');
    }

    // UPDATE khusus stok (AC: update stok)
    public function updateStock(Request $request, Product $product)
    {
        $data = $request->validate([
            'stock' => ['required','integer','min:0'],
        ]);

        $product->update(['stock' => $data['stock']]);

        return back()->with('success', 'Stok berhasil diupdate.');
    }

    // DELETE: hapus produk (AC: hapus produk)
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}   
