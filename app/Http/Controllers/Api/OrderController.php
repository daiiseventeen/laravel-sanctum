<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Tiket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    // GET semua order dengan relasi user, tiket, event
    public function index()
    {
        $orders = Order::with(['user', 'tiket.event'])->latest()->get();
        return response()->json([
            'data' => $orders,
            'message' => 'List orders',
            'success' => true
        ], 200);
    }

    // POST buat order baru
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'tikets_id' => 'required|exists:tikets,id',
            'jumlah' => 'required|integer|min:1',
            'status' => 'nullable|string|in:pending,success,cancelled'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $tiket = Tiket::find($request->tikets_id);
        if (!$tiket) {
            return response()->json([
                'message' => 'Tiket not found',
                'success' => false
            ], 404);
        }

        if ($tiket->stok < $request->jumlah) {
            return response()->json([
                'message' => 'Stok tiket tidak mencukupi',
                'success' => false
            ], 400);
        }

        $totalHarga = $tiket->harga * $request->jumlah;

        $order = Order::create([
            'user_id' => $request->user_id,
            'tikets_id' => $request->tikets_id,
            'jumlah' => $request->jumlah,
            'total_harga' => $totalHarga,
            'status' => $request->status ?? 'pending'
        ]);

        // Kurangi stok tiket
        $tiket->stok -= $request->jumlah;
        $tiket->save();

        return response()->json([
            'data' => $order->load(['user', 'tiket.event']),
            'message' => 'Order created successfully',
            'success' => true
        ], 201);
    }

    // GET detail order
    public function show($id)
    {
        $order = Order::with(['user', 'tiket.event'])->find($id);
        if (!$order) {
            return response()->json([
                'message' => 'Order not found',
                'success' => false
            ], 404);
        }

        return response()->json([
            'data' => $order,
            'message' => 'Order retrieved successfully',
            'success' => true
        ], 200);
    }

    // PUT/PATCH update order
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'tikets_id' => 'required|exists:tikets,id',
            'jumlah' => 'required|integer|min:1',
            'status' => 'nullable|string|in:pending,success,cancelled'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $order = Order::find($id);
        if (!$order) {
            return response()->json([
                'message' => 'Order not found',
                'success' => false
            ], 404);
        }

        $tiket = Tiket::find($request->tikets_id);
        if (!$tiket) {
            return response()->json([
                'message' => 'Tiket not found',
                'success' => false
            ], 404);
        }

        if ($tiket->stok + $order->jumlah < $request->jumlah) {
            return response()->json([
                'message' => 'Stok tiket tidak mencukupi',
                'success' => false
            ], 400);
        }

        // Kembalikan stok lama
        $tiket->stok += $order->jumlah;

        // Hitung total harga baru
        $totalHarga = $tiket->harga * $request->jumlah;

        $order->update([
            'user_id' => $request->user_id,
            'tikets_id' => $request->tikets_id,
            'jumlah' => $request->jumlah,
            'total_harga' => $totalHarga,
            'status' => $request->status ?? $order->status
        ]);

        // Update stok setelah pesanan baru
        $tiket->stok -= $request->jumlah;
        $tiket->save();

        return response()->json([
            'data' => $order->load(['user', 'tiket.event']),
            'message' => 'Order updated successfully',
            'success' => true
        ], 200);
    }

    // DELETE hapus order
    public function destroy($id)
    {
        $order = Order::find($id);
        if (!$order) {
            return response()->json([
                'message' => 'Order not found',
                'success' => false
            ], 404);
        }

        // Kembalikan stok tiket
        $tiket = $order->tiket;
        if ($tiket) {
            $tiket->stok += $order->jumlah;
            $tiket->save();
        }

        $order->delete();

        return response()->json([
            'message' => 'Order deleted successfully',
            'success' => true
        ], 200);
    }
}
