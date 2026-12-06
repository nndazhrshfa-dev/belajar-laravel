<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\MataKuliah;

class MataKuliahController extends Controller
{
    public function index()
    {
        $matkul = MataKuliah::semuaData();

        $total_sks = 0;
        foreach ($matkul as $item) {
            $total_sks += $item['sks'];
        }

        return view('matakuliah_index', [
            'judul_halaman' => 'Katalog Mata Kuliah Teknik Informatika',
            'data_matkul' => $matkul,
            'total_sks' => $total_sks
        ]);
    }

    public function detail($kode)
    {
        // Error Handling 404: kalau kode tidak terdaftar
        $matkul_pilihan = MataKuliah::cariKode($kode);

        if (!$matkul_pilihan) {
            Log::warning("Percobaan akses kode matkul tidak terdaftar: " . $kode);
            abort(404, "Mata Kuliah dengan kode {$kode} tidak ditemukan di database akademik.");
        }

        return view('matakuliah_detail', [
            'mk' => $matkul_pilihan
        ]);
    }

    // FITUR UTAMA UNTUK TUGAS: Hitung Rata-rata SKS (ada try-catch + throw Exception)
    public function hitungRataRataSks()
    {
        try {
            $matkul = MataKuliah::semuaData();
            $jumlah_matkul = count($matkul);

            // Validasi pengecualian: kalau data kosong / pembagi nol
            if ($jumlah_matkul <= 0) {
                throw new \Exception("Data mata kuliah kosong. Tidak dapat menghitung rata-rata SKS karena pembagi bernilai nol.");
            }

            $total_sks = 0;
            foreach ($matkul as $item) {
                // Validasi pengecualian: kalau ada SKS negatif (data tidak wajar)
                if ($item['sks'] < 0) {
                    throw new \Exception("Data SKS tidak wajar: Mata kuliah {$item['kode']} memiliki SKS negatif ({$item['sks']}).");
                }
                $total_sks += $item['sks'];
            }

            $rata_rata = $total_sks / $jumlah_matkul;
            Log::info("Berhasil menghitung rata-rata SKS", ['rata_rata' => $rata_rata]);

            return response("Rata-rata SKS per mata kuliah adalah: " . number_format($rata_rata, 2) . " SKS (Total: {$total_sks} SKS dari {$jumlah_matkul} matkul)");

        } catch (\Throwable $e) {
            // Rekam jejak error ke storage/logs/laravel.log
            Log::error("Gagal menghitung rata-rata SKS: " . $e->getMessage(), [
                'file' => $e->getFile(),
                'baris' => $e->getLine()
            ]);

            return response("Maaf, terjadi kesalahan perhitungan: " . $e->getMessage(), 400);
        }
    }
}