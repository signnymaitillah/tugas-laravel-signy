<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        // ambil keyword search
        $search = $request->search;

        // kondisi search
        if ($search) {
            $products = Product::where('name', 'like', '%' . $search . '%')->get();
        } else {
            $products = Product::all();
        }

        // kirim ke view
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        // validasi
        $request->validate([
            'name' => 'required|unique:products,name|max:25',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            'category_id' => 'required|numeric',
            'description' => 'nullable|string',
        ]);

       $product = new Product;
       $product->name =$request->name;
       $product->price =$request->price;
       $product->stock =$request->stock;
       $product->category_id =$request->category_id;
       $product->description =$request->description;

       $product->save();

        // redirect
        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product created successfully');
    }
}
