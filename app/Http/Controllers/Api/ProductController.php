<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::latest()->paginate(10);
        return response()->json($products);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate=$request->validate([
            'name'=>'required|string|max:255',
            'sku'=>'required|string|max:100|unique:products,sku',
            'price'=>'required|numeric|min:0',
            'quantity'=>'required|integer|min:0',
            'status'=>'required|in:active,inactive',
        ]);
        $product=Product::create($validate);
        return response()->json(['message'=>'Product created successfully','product'=>$product],201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return response()->json($product);

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validate=$request->validate([
            'name'=>'sometimes|required|string|max:255',
            'sku'=>'sometimes|required|string|max:100|unique:products,sku,'.$product->id,
            'price'=>'sometimes|required|numeric|min:0',
            'quantity'=>'sometimes|required|integer|min:0',
            'status'=>'sometimes|required|in:active,inactive',
        ]);
        $product->update($validate);
        return response()->json(['message'=>'Product updated successfully','product'=>$product],200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return response()->json(['message'=>'Product deleted successfully'],200);
    }
}
