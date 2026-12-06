<?php

namespace Tests\Feature;

use Tests\TestCase;

class ProyekMandiriTest extends TestCase
{
    // 1. Positive Test - Halaman utama proyek
    public function test_halaman_utama_laboratorium_dapat_diakses(): void
    {
        $response = $this->get('/laboratorium');

        $response->assertStatus(200);
        $response->assertSee('Direktori Laboratorium Komputer');
        $response->assertSee('Lab Pemrograman Dasar');
    }

    // 2. Exception Test - Input ekstrem / data tidak wajar tidak crash
    public function test_hitung_rata_rata_sks_tidak_crash_dan_menampilkan_hasil(): void
    {
        $response = $this->get('/matakuliah/hitung-rata-rata');

        $response->assertStatus(200);
        $response->assertSee('Rata-rata SKS');
        $response->assertSee('3.00');
    }

    // 3. Negative Test - Data tidak ditemukan harus 404
    public function test_kode_lab_palsu_menampilkan_404(): void
    {
        $response = $this->get('/laboratorium/detail/LAB999');

        $response->assertStatus(404);
    }

    // Bonus - Negative Test ke-2 untuk matkul
    public function test_kode_matkul_palsu_menampilkan_404(): void
    {
        $response = $this->get('/matakuliah/IF999');

        $response->assertStatus(404);
    }
}