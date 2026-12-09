<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json([
            "message" => "Sukses",
            "data" => Cart::all(),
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
            'product_id' => 'required|integer|exists:produks,id',
            'product_qty' => 'required|integer',
        ]);

        return response()->json([
            "message" => "Sukses",
            "data" => Cart::create(['products' => [$validated]]),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Cart $cart)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cart $cart)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cart $cart)
    {
        $validated = $request->validate(rules: [
            'product_id' => 'required|integer|exists:produks,id',
            'product_qty' => 'required|integer|min:1',
        ]);

        $items = collect($cart->products);
        $items_exists = $items->contains('product_id', $validated['product_id']);

        $cart->products = (
        $items_exists ?
            $items->map(fn($i) => $i['product_id'] == $validated['product_id'] ? $validated : $i)
        : $items->push($validated)
        )->values()->all();

        $cart->save();


        return response()->json([
            "message" => "Sukses",
            "data" => $cart,
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cart $cart)
    {
        //
    }
}
