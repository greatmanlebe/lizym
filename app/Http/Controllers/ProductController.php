<?php

namespace App\Http\Controllers;
use Inertia\Inertia;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function edit(Product $product)
    {
        // Ensure only the owner can edit
        //if ($product->seller_id !== auth('seller')->id()) {
            //abort(403);
       // }

        return inertia('seller/EditProduct', [
            'product' => $product
        ]);
    }

    public function update(Request $request, Product $product)
    {
        //if ($product->seller_id !== auth('seller')->id()) {
         //   abort(403);
        //}

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'category' => 'required|string',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Remove old image if it exists
            if ($product->image && file_exists(public_path('img/' . $product->image))) {
                unlink(public_path('img/' . $product->image));
            }
            
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('img'), $imageName);
            $validated['image'] = $imageName;
        }

        $product->update($validated);

        return redirect('/seller/dashboard')->with('message', 'Product updated successfully!');
    }

    public function index(Request $request)
        {
            $search = $request->input('search');

            $products = Product::query()
                ->when($search, function ($query, $search) {
                    $query->where(function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                    });
                })
                ->get();

            return Inertia::render('Shop', [
                'products' => $products,
                'search' => $search,
            ]);
        }
}