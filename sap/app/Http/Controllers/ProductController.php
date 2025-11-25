<?php

namespace App\Http\Controllers;

use App\Models\Products;
use Illuminate\Http\Request;

class productcontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = new Products();
        $products = $products->orderBy('name', 'ASC')->get();

        return view('index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required'],
            'description' => ['required'],
            'brand' => ['required'],
            'model' => ['required'],
            'material' => ['required'],
            'size' => ['required'],
            'weight' => ['required'],
            'voltage' => ['required'],
            'stock' => ['required'],
            'stock_min_limit' => ['required'],

        ]);

        $product = new Products();
        $product->name = $request->name;
        $product->description = $request->description;
        $product->brand = $request->brand;
        $product->model = $request->model;
        $product->material = $request->material;
        $product->size = $request->size;
        $product->weight = $request->weight;
        $product->voltage = $request->voltage;
        $product->stock = $request->stock;
        $product->stock_min_limit = $request->stock_min_limit;
        $product->save();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
