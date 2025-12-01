<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $title = "Products";
        $products = Product::all();
        return view('products', compact('title', 'products'));
    }

    public function create()
    {
        $title = "Add Product";
        return view('add-product', compact('title'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required|max:200',
            'description' => 'nullable|max:500',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'image' => 'nullable|file|image|mimes:jpg,jpeg,png,gif',
        ]);

        $imageName = null;
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('storage/products'), $imageName);
        }

        Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'quantity' => $request->quantity,
            'image' => $imageName,
        ]);

        return redirect()->route('products')->with([
            'message' => 'Product has been added',
            'alert-type' => 'success',
        ]);
    }

    public function edit($id)
    {
        $title = "Edit Product";
        $product = Product::find($id);
        return view('edit-product', compact('title', 'product'));
    }

    public function update(Request $request, Product $product)
    {
        $this->validate($request, [
            'name' => 'required|max:200',
            'description' => 'nullable|max:500',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'image' => 'nullable|file|image|mimes:jpg,jpeg,png,gif',
        ]);

        $imageName = $product->image; // keep old image
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('storage/products'), $imageName);
        }

        $product->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'quantity' => $request->quantity,
            'image' => $imageName,
        ]);

        return redirect()->route('products')->with([
            'message' => 'Product has been updated',
            'alert-type' => 'success',
        ]);
    }

   public function destroy(Product $product)
{
    $product->delete();

    $notification = [
        'message' => "Product has been deleted",
        'alert-type' => 'success',
    ];

    return redirect()->route('products')->with($notification);
}

public function outstock()
{
    $title = "Out of Stock Products";

    // Get products with quantity = 0
    $products = Product::where('quantity', 0)->get();

    return view('outstock', compact('title', 'products'));
}

}
