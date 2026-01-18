<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    // Display all products (public)
    public function index()
    {
        $products = Product::where('status', true)
            ->orderBy('created_at', 'ASC')
            ->paginate(12);

        return view('products.index', compact('products'));
    }

    // Show product details (public)
    public function show(Product $product)
    {
        // Check if product is active or user is admin
        if (! $product->status && ! auth()->user()?->isAdmin()) {
            abort(404);
        }

        return view('products.show', compact('product'));
    }

    // Show create form (admin only)
    public function create()
    {
        // Admin check manually
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }

        return view('products.create');
    }

    // Store new product (admin only)
    public function store(Request $request)
    {
        // Admin check manually
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }

        $validator = Validator::make($request->all(), [
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            $imagePath     = $request->file('image')->store('products', 'public');
            $data['image'] = $imagePath;
        }

        Product::create($data);

        return redirect()->route('products.index')
            ->with('success', 'Product created successfully!');
    }

    // Show edit form (admin only)
    public function edit(Product $product)
    {
        // Admin check manually
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }

        return view('products.edit', compact('product'));
    }

    // Update product (admin only)
    public function update(Request $request, Product $product)
    {
        // Admin check manually
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }

        $validator = Validator::make($request->all(), [
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status'      => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            // Delete old image
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            $imagePath     = $request->file('image')->store('products', 'public');
            $data['image'] = $imagePath;
        }

        $product->update($data);

        return redirect()->route('products.index')
            ->with('success', 'Product updated successfully!');
    }

    // Delete product (admin only)
    public function destroy(Product $product)
    {
        // Admin check manually
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }

        // Delete image if exists
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Product deleted successfully!');
    }
}