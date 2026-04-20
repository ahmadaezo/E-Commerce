<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {

        return response()->json(Product::with(['category', 'brand'])->get(), 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id'  => 'required|exists:categories,id',
            'brand_id'     => 'required|exists:brands,id',
            'name'         => 'required|string',
            'price'        => 'required|numeric',
            'amount'       => 'required|integer',
            'image'        => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imagePath = $request->file('image')->store('products', 'public');

        $product = Product::create([
            'category_id'  => $request->category_id,
            'brand_id'     => $request->brand_id,
            'name'         => $request->name,
            'is_trendy'    => $request->is_trendy ?? false,
            'is_available' => $request->is_available ?? true,
            'price'        => $request->price,
            'amount'       => $request->amount,
            'discount'     => $request->discount,
            'image'        => $imagePath,
        ]);

        return response()->json($product, 201);
    }

    public function show($id)
    {
        $product = Product::with(['category', 'brand'])->find($id);
        return $product ? response()->json($product, 200) : response()->json(['message' => 'Not Found'], 404);
    }

    public function update(Request $request, $id)
    {
        $product = Product::find($id);
        if (!$product) return response()->json(['message' => 'Not Found'], 404);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($product->image);
            $product->image = $request->file('image')->store('products', 'public');
        }

        $product->update($request->except('image'));

        return response()->json($product, 200);
    }

    public function destroy($id)
    {
        $product = Product::find($id);
        if ($product) {
            Storage::disk('public')->delete($product->image);
            $product->delete();
            return response()->json(['message' => 'Deleted'], 200);
        }
        return response()->json(['message' => 'Not Found'], 404);
    }
}
