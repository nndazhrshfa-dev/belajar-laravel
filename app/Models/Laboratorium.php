<?php

namespace App\Models;

class Laboratorium
{
    // Data sumber lab disimpan di dalam Model
    private static $daftar_lab = [
        [
            'kode' => 'LAB001',
            'nama_lab' => 'Lab Pemrograman Dasar',
            'penanggung_jawab' => 'Septa, S.Kom., M.Kom.',
            'kapasitas_pc' => 30,
            'status' => 'Tersedia',
            'fasilitas' => '30 Unit PC Core i5, Proyektor, AC, Wi-Fi, Whiteboard',
        ],
        [
            'kode' => 'LAB002',
            'nama_lab' => 'Lab Jaringan Komputer',
            'penanggung_jawab' => 'Rina Wijaya, S.Kom., M.T.',
            'kapasitas_pc' => 25,
            'status' => 'Tersedia',
            'fasilitas' => '25 Unit PC, Router Cisco, Switch, Kabel LAN, Server Rack',
        ],
        [
            'kode' => 'LAB003',
            'nama_lab' => 'Lab Multimedia & Game',
            'penanggung_jawab' => 'Septa, S.Kom., M.Kom.',
            'kapasitas_pc' => 20,
            'status' => 'Sedang Maintenance',
            'fasilitas' => '20 Unit PC VGA RTX, VR Headset, Drawing Tablet, Green Screen',
        ],
        [
            'kode' => 'LAB004',
            'nama_lab' => 'Lab Kecerdasan Buatan',
            'penanggung_jawab' => 'Dr. Budi Santoso, M.Kom.',
            'kapasitas_pc' => 20,
            'status' => 'Tersedia',
            'fasilitas' => '20 Unit PC GPU NVIDIA, Server AI, Proyektor 4K',
        ],
    ];

    // Method 1: Mengambil seluruh data lab
    public static function ambilSemuaLab()
    {
        return self::$daftar_lab;
    }

    // Method 2: Mencari satu lab berdasarkan Kode (misal: LAB001)
    public static function cariKode($kode)
    {
        foreach (self::$daftar_lab as $lab) {
            if (strtoupper($lab['kode']) === strtoupper($kode)) {
                return $lab;
            }
        }
        return null;
    }

    // Method 3: Filter lab berdasarkan status
    public static function filterBerdasarkanStatus($status)
    {
        $hasil = [];
        foreach (self::$daftar_lab as $lab) {
            // strtolower biar "tersedia" dan "Tersedia" dianggap sama
            if (strtolower($lab['status']) === strtolower($status)) {
                $hasil[] = $lab;
            }
        }
        return $hasil;
    }
}