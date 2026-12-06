<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Laboratorium;

class LaboratoriumController extends Controller
{
    public function index()
    {
        $lab = Laboratorium::ambilSemuaLab();

        $total_pc = 0;
        foreach ($lab as $item) {
            $total_pc += $item['kapasitas_pc'];
        }

        return view('lab_index', [
            'judul_halaman' => 'Direktori Laboratorium Komputer',
            'data_lab' => $lab,
            'total_pc' => $total_pc,
            'filter_aktif' => 'Semua',
        ]);
    }

    public function detail($kode)
    {
        $lab_pilihan = Laboratorium::cariKode($kode);

        if (!$lab_pilihan) {
            Log::warning("Percobaan akses kode lab tidak terdaftar: " . $kode);
            abort(404, "Laboratorium dengan kode {$kode} tidak ditemukan.");
        }

        return view('lab_detail', [
            'lab' => $lab_pilihan
        ]);
    }

    public function statusLab($status)
    {
        $status_bersih = str_replace('-', ' ', $status);
        $status_bersih = ucwords(strtolower($status_bersih));

        $lab = Laboratorium::filterBerdasarkanStatus($status_bersih);

        $total_pc = 0;
        foreach ($lab as $item) {
            $total_pc += $item['kapasitas_pc'];
        }

        return view('lab_index', [
            'judul_halaman' => 'Lab Status: ' . $status_bersih,
            'data_lab' => $lab,
            'total_pc' => $total_pc,
            'filter_aktif' => $status_bersih,
        ]);
    }

    // FITUR UTAMA UNTUK TUGAS: Cek Stok PC (ada try-catch + throw Exception)
    public function cekStokPc($kode)
    {
        try {
            $lab = Laboratorium::cariKode($kode);

            if (!$lab) {
                throw new \Exception("Laboratorium dengan kode {$kode} tidak ditemukan.");
            }

            // Validasi: stok habis / data tidak wajar
            if ($lab['kapasitas_pc'] <= 0) {
                throw new \Exception("Stok PC di {$lab['nama_lab']} habis (0 unit). Lab tidak dapat digunakan.");
            }

            if ($lab['kapasitas_pc'] < 0) {
                throw new \Exception("Data kapasitas PC tidak wajar (nilai negatif).");
            }

            return response("Lab {$lab['nama_lab']} tersedia dengan {$lab['kapasitas_pc']} unit PC. Status: {$lab['status']}");

        } catch (\Throwable $e) {
            Log::error("Gagal cek stok PC lab {$kode}: " . $e->getMessage());
            return response("Maaf, terjadi kesalahan: " . $e->getMessage(), 400);
        }
    }
}