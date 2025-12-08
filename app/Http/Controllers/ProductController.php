<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    public function index()
    {
        return view('products.index');
    }

    public function getData()
    {
        $products = Product::latest()->get();
        return response()->json(['data' => $products]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'size' => 'required|string|max:50',
            'price' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $input = $request->all();

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $input['image'] = $imageName;
        }

        Product::create($input);

        return response()->json(['success' => 'Product saved successfully.']);
    }

    public function edit($id)
    {
        $product = Product::find($id);
        return response()->json($product);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'size' => 'required|string|max:50',
            'price' => 'required|numeric',
        ]);

        $product = Product::find($id);
        $input = $request->all();

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($product->image && file_exists(public_path('images/' . $product->image))) {
                unlink(public_path('images/' . $product->image));
            }

            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $input['image'] = $imageName;
        }

        $product->update($input);

        return response()->json(['success' => 'Product updated successfully.']);
    }

    public function destroy($id)
    {
        $product = Product::find($id);

        if ($product->image && file_exists(public_path('images/' . $product->image))) {
            unlink(public_path('images/' . $product->image));
        }

        $product->delete();

        return response()->json(['success' => 'Product deleted successfully!']);
    }

    public function updateStatus(Request $request, $id)
    {
        $product = Product::find($id);
        $product->is_active = $request->active;
        $product->save();
        return response()->json(['success' => 'Status updated successfully!']);
    }

    public function setDefault(Request $request, $id)
    {
        // Unset all other defaults
        Product::query()->update(['is_default' => false]);

        // Set new default
        $product = Product::find($id);
        $product->is_default = true;
        // Ensure it's active if it's default
        $product->is_active = true;
        $product->save();

        return response()->json(['success' => 'Default product updated successfully!']);
    }
}
