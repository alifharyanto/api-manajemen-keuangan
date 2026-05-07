<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Saving;

class SavingController extends Controller
{
    // GET semua tabungan user login
    public function index(Request $request)
    {
        $savings = Saving::where('user_id', $request->user()->id)->get();

        return response()->json([
            'status' => 'success',
            'data' => $savings
        ]);
    }

    // TAMBAH tabungan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required',
            'target_amount' => 'required|integer',
            'deadline' => 'nullable|date'
        ]);

        $saving = Saving::create([
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'target_amount' => $validated['target_amount'],
            'current_amount' => 0,
            'deadline' => $validated['deadline'] ?? null
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Tabungan berhasil dibuat',
            'data' => $saving
        ], 201);
    }

    // UPDATE tabungan
    public function update(Request $request, $id)
    {
        $saving = Saving::where('user_id', $request->user()->id)
                        ->findOrFail($id);

        $saving->update($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Tabungan berhasil diupdate',
            'data' => $saving
        ]);
    }

    // HAPUS tabungan
    public function destroy(Request $request, $id)
    {
        $saving = Saving::where('user_id', $request->user()->id)
                        ->findOrFail($id);

        $saving->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Tabungan berhasil dihapus'
        ]);
    }
    
}