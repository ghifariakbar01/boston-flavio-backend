<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Produk::all();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    //         $table->string('product_title');
    //         $table->string('product_description');
    //         $table->float('review_avg');
    //         $table->integer('review_count');
    //         $table->float('product_price');
    //         $table->string('product_varian');
    //         $table->integer('product_sizes');
    public function store(Request $request)
    {
        $validated = $request->validate(rules: [
            'product_title' => 'required|string|max:150',
            'product_description' => 'required|string|max:255',
            'product_price' => 'required|float',
            'product_sizes' => 'required|integer',
            'product_varian' => 'required|array',
            'product_varian.*' => 'required|string',
            'product_picts' => 'required|array',
            'product_picts.*' => 'required|string',
        ]);

        $property = $request->user()->properties()->create($validated);

        return response()->json([
            "message" => "Sukses",
            "data" => $property,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Produk $produk)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Produk $produk)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Produk $produk)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produk $produk)
    {
        //
    }
}
