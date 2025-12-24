<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $umkm = auth()->user()->umkm;
        if (!$umkm) {
            return redirect()->route('umkm.profile.edit')->with('error', 'Please complete your UMKM profile first.');
        }
        $products = $umkm->products()->with('category')->paginate(10);
        return view('umkm.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('umkm.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $umkm = auth()->user()->umkm;
        if (!$umkm) {
             return redirect()->route('umkm.profile.edit')->with('error', 'Please complete your UMKM profile first.');
        }

        $data = $request->all();
        $data['umkm_id'] = $umkm->id;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('product-images', 'public');
        }

        Product::create($data);

        return redirect()->route('umkm.products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        if ($product->umkm_id !== auth()->user()->umkm->id) {
            abort(403);
        }
        $categories = Category::all();
        return view('umkm.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        if ($product->umkm_id !== auth()->user()->umkm->id) {
            abort(403);
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('product-images', 'public');
        }

        $product->update($data);

        return redirect()->route('umkm.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        if ($product->umkm_id !== auth()->user()->umkm->id) {
            abort(403);
        }

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('umkm.products.index')->with('success', 'Product deleted successfully.');
    }
}
