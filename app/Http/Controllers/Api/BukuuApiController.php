<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bukuu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BukuuApiController extends Controller
{
    // GET /api/bukuu - 200
    public function index()
    {
        $bukuu = Bukuu::all();

        return response()->json([
            'status' => true,
            'pesan'  => 'Data bukuu berhasil diambil',
            'data'   => $bukuu
        ], 200);
    }

    // POST /api/bukuu - 201 / 422
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_buku'  => 'required|string|unique:bukuus,kode_buku',
            'judul_buku' => 'required|string',
            'penulis'    => 'required|string',
            'stok'       => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'pesan'  => 'Validasi gagal',
                'data'   => $validator->errors()
            ], 422);
        }

        $bukuu = Bukuu::create($validator->validated());

        return response()->json([
            'status' => true,
            'pesan'  => 'Bukuu berhasil ditambahkan',
            'data'   => $bukuu
        ], 201);
    }

    // GET /api/bukuu/{id} - 200 / 404
    public function show($id)
    {
        $bukuu = Bukuu::find($id);

        if (!$bukuu) {
            return response()->json([
                'status' => false,
                'pesan'  => 'Bukuu tidak ditemukan',
                'data'   => null
            ], 404);
        }

        return response()->json([
            'status' => true,
            'pesan'  => 'Detail bukuu berhasil diambil',
            'data'   => $bukuu
        ], 200);
    }

    // PUT /api/bukuu/{id} - 200 / 404 / 422
    public function update(Request $request, $id)
    {
        $bukuu = Bukuu::find($id);

        if (!$bukuu) {
            return response()->json([
                'status' => false,
                'pesan'  => 'Bukuu tidak ditemukan',
                'data'   => null
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'kode_buku'  => 'required|string|unique:bukuus,kode_buku,' . $id,
            'judul_buku' => 'required|string',
            'penulis'    => 'required|string',
            'stok'       => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'pesan'  => 'Validasi gagal',
                'data'   => $validator->errors()
            ], 422);
        }

        $bukuu->update($validator->validated());

        return response()->json([
            'status' => true,
            'pesan'  => 'Bukuu berhasil diperbarui',
            'data'   => $bukuu
        ], 200);
    }

    // DELETE /api/bukuu/{id} - 200 / 404
    public function destroy($id)
    {
        $bukuu = Bukuu::find($id);

        if (!$bukuu) {
            return response()->json([
                'status' => false,
                'pesan'  => 'Bukuu tidak ditemukan',
                'data'   => null
            ], 404);
        }

        $bukuu->delete();

        return response()->json([
            'status' => true,
            'pesan'  => 'Bukuu berhasil dihapus',
            'data'   => null
        ], 200);
    }
}