<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Str;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json([
            "status" => 'success',
            'data' => Order::first()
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
        $request->validate([
            'transaction_id' => 'required|string',
            'order_id' => 'required|string',
            'amount' => 'required|numeric',
            'payment_status' => 'required|in:success,failed,pending',
            'payment_method' => 'required|string',
            'va_number' => 'required|numeric',
            'expired_at' => 'required|date',
        ]);

        $orderId = $request->order_id;
        $amount = $request->amount;

        if ($request->input('payment_status') === 'pending') {
            $transactionId = 'TRX-' . date('Ymd') . '-' . Str::random(5);

            return response()->json([
                'status' => 'success',
                'message' => 'Transaksi berhasil dibuat. Silakan selesaikan pembayaran.',
                'data' => Order::create([
                    'transaction_id' => $transactionId,
                    'order_id' => $orderId,
                    'payment_status' => 'pending',
                    'payment_method' => 'simulation_va',
                    'amount' => $amount,
                    'va_number' => '8808' . rand(1000, 9999),
                    "payment_instructions" => [
                        [
                            "title" => "ATM BCA",
                            "steps" => [
                                "Masukkan kartu ATM dan PIN Anda",
                                "Pilih menu Transaksi Lainnya > Transfer > ke Rekening BCA",
                                "Masukkan nomor Virtual Account: 88081234567890",
                                "Masukkan nominal transfer: Rp 1.500.000",
                                "Ikuti instruksi untuk menyelesaikan transaksi"
                            ]
                        ],
                        [
                            "title" => "Mobile Banking BCA",
                            "steps" => [
                                "Buka aplikasi BCA Mobile",
                                "Pilih m-BCA, lalu masukkan kode akses",
                                "Pilih m-Transfer > BCA Virtual Account",
                                "Masukkan nomor Virtual Account: 88081234567890",
                                "Konfirmasi detail transaksi dan masukkan PIN m-BCA"
                            ]
                        ]
                    ],
                    'expired_at' => now()->addHours(24)->format('Y-m-d H:i:s'),
                ])
            ], 200);
        }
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
