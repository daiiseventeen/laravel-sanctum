<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Tiket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TiketController extends Controller
{
    // GET semua tiket beserta event
    public function index()
    {
        $tikets = Tiket::with('event')->latest()->get();
        return response()->json([
            'data' => $tikets,
            'message' => 'List tikets',
            'success' => true
        ], 200);
    }

    // POST buat tiket baru
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'event_id' => 'required|exists:events,id',
            'nama_tiket' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $tiket = Tiket::create($request->all());

        return response()->json([
            'data' => $tiket,
            'message' => 'Tiket created successfully',
            'success' => true
        ], 201);
    }

    // GET detail tiket
    public function show($id)
    {
        $tiket = Tiket::with('event')->find($id);
        if (!$tiket) {
            return response()->json([
                'message' => 'Tiket not found',
                'success' => false
            ], 404);
        }

        return response()->json([
            'data' => $tiket,
            'message' => 'Tiket retrieved successfully',
            'success' => true
        ], 200);
    }

    // PUT/PATCH update tiket
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'event_id' => 'required|exists:events,id',
            'nama_tiket' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $tiket = Tiket::find($id);
        if (!$tiket) {
            return response()->json([
                'message' => 'Tiket not found',
                'success' => false
            ], 404);
        }

        $tiket->update($request->all());

        return response()->json([
            'data' => $tiket,
            'message' => 'Tiket updated successfully',
            'success' => true
        ], 200);
    }

    // DELETE hapus tiket
    public function destroy($id)
    {
        $tiket = Tiket::find($id);
        if (!$tiket) {
            return response()->json([
                'message' => 'Tiket not found',
                'success' => false
            ], 404);
        }

        $tiket->delete();

        return response()->json([
            'message' => 'Tiket deleted successfully',
            'success' => true
        ], 200);
    }
}
