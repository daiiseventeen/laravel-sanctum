<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::latest()->get();
        return response()->json([
            'data' => $events,
            'message' => 'List events',
            'success' => true
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_event' => 'required|string|max:255',
            'lokasi' => 'required|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date',
            'harga_mulai' => 'required|numeric',
            'kategori' => 'nullable|string|max:100',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $event = new Event();
        $event->nama_event = $request->nama_event;
        $event->lokasi = $request->lokasi;
        $event->tanggal_mulai = $request->tanggal_mulai;
        $event->tanggal_selesai = $request->tanggal_selesai;
        $event->harga_mulai = $request->harga_mulai;
        $event->kategori = $request->kategori;

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('events', 'public');
            $event->gambar = $path;
        }

        $event->save();

        return response()->json([
            'data' => $event,
            'message' => 'Event created successfully',
            'success' => true
        ], 201);
    }

    public function show($id)
    {
        $event = Event::find($id);
        if (!$event) {
            return response()->json([
                'message' => 'Event not found',
                'success' => false
            ], 404);
        }

        return response()->json([
            'data' => $event,
            'message' => 'Event retrieved successfully',
            'success' => true
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nama_event' => 'required|string|max:255',
            'lokasi' => 'required|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date',
            'harga_mulai' => 'required|numeric',
            'kategori' => 'nullable|string|max:100',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $event = Event::find($id);
        if (!$event) {
            return response()->json([
                'message' => 'Event not found',
                'success' => false
            ], 404);
        }

        $event->nama_event = $request->nama_event;
        $event->lokasi = $request->lokasi;
        $event->tanggal_mulai = $request->tanggal_mulai;
        $event->tanggal_selesai = $request->tanggal_selesai;
        $event->harga_mulai = $request->harga_mulai;
        $event->kategori = $request->kategori;

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama kalau ada
            if ($event->gambar && Storage::disk('public')->exists($event->gambar)) {
                Storage::disk('public')->delete($event->gambar);
            }
            $path = $request->file('gambar')->store('events', 'public');
            $event->gambar = $path;
        }

        $event->save();

        return response()->json([
            'data' => $event,
            'message' => 'Event updated successfully',
            'success' => true
        ], 200);
    }

    public function destroy($id)
    {
        $event = Event::find($id);
        if (!$event) {
            return response()->json([
                'message' => 'Event not found',
                'success' => false
            ], 404);
        }

        if ($event->gambar && Storage::disk('public')->exists($event->gambar)) {
            Storage::disk('public')->delete($event->gambar);
        }

        $event->delete();

        return response()->json([
            'message' => 'Event deleted successfully',
            'success' => true
        ], 200);
    }
}
