<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Transaksi;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        Transaksi::create(['tanggal' => '2026-11-01', 'keterangan' => 'Iuran Anggota November', 'kategori' => 'Pemasukan', 'jumlah' => 500000]);
        Transaksi::create(['tanggal' => '2026-11-05', 'keterangan' => 'Beli ATK Sekretariat', 'kategori' => 'Pengeluaran', 'jumlah' => 150000]);
        Transaksi::create(['tanggal' => '2026-11-10', 'keterangan' => 'Sponsorship Acara', 'kategori' => 'Pemasukan', 'jumlah' => 1000000]);
        Transaksi::create(['tanggal' => '2026-11-15', 'keterangan' => 'Konsumsi Rapat', 'kategori' => 'Pengeluaran', 'jumlah' => 200000]);
    }
}