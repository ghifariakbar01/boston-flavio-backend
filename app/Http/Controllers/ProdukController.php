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
        return response()->json([
            "message" => "Sukses",
            "data" => Produk::all(),
        ], 200);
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
    public function store(Request $request)
    {
        $validated = $request->validate(rules: [
            'product_title' => 'required|string|max:150',
            'product_description' => 'required|string',
            'product_price' => 'required|numeric',
            'product_sizes' => 'required|array',
            'product_sizes.*' => 'required|integer',
            'product_varian' => 'required|array',
            'product_varian.*' => 'required|string',
            'product_picts' => 'required|array',
            'product_picts.*' => 'required|image|max:2048',
            'review_avg' => 'required|numeric',
            'review_count' => 'required|integer'
        ]);

        $validated['product_picts'] =
            collect($request->file('product_picts'))
                ->map(fn($file) => $file->store('produk', 'public'))
                ->all();

        return response()->json([
            "message" => "Sukses",
            "data" => Produk::create($validated),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $property = Produk::find($id);
        if (!$property) {
            return response()->json(
                ['message' => 'Data tidak ditemukan'],
                404
            );
        }
        return response()->json([
            'message' => 'Sukses',
            'data' => $property,
        ]);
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
