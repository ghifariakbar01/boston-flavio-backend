<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\UploadImage;
use Illuminate\Http\Request;
use Str;

class UploadImageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json([
            "status" => 'success',
            'data' => UploadImage::all()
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
            'file_image.*' => 'required|image|max:2048',
        ]);

        $validated['file_image'] =
            collect($request->file('file_image'))
                ->map(fn($file) => $file->store('image', 'public'))
                ->all();

        return response()->json([
            "message" => "Sukses",
            "data" => UploadImage::create($validated),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        //
    }
}
