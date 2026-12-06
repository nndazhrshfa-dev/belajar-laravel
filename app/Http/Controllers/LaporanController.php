<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    // Ambil data dari DATABASE (bukan dummy lagi)
    private function ambilDataTransaksi($kategori = 'Semua')
    {
        $query = Transaksi::orderBy('tanggal', 'asc');

        if ($kategori !== 'Semua') {
            $query->where('kategori', $kategori);
        }

        // Ubah format DB (id, jumlah) jadi format View (kode, nominal)
        // biar view laporan_index & laporan_pdf kamu nggak error
        return $query->get()->map(function ($row) {
            return [
                'kode' => 'TRX-' . str_pad($row->id, 3, '0', STR_PAD_LEFT),
                'tanggal' => $row->tanggal,
                'keterangan' => $row->keterangan,
                'kategori' => $row->kategori,
                'nominal' => (float) $row->jumlah,
            ];
        })->toArray();
    }

    private function hitungRekap($transaksi)
    {
        $total_masuk = 0;
        $total_keluar = 0;

        foreach ($transaksi as $item) {
            if ($item['kategori'] === 'Pemasukan') {
                $total_masuk += $item['nominal'];
            } else {
                $total_keluar += $item['nominal'];
            }
        }

        return [
            'total_masuk' => $total_masuk,
            'total_keluar' => $total_keluar,
            'saldo_akhir' => $total_masuk - $total_keluar
        ];
    }

    // 1. Halaman utama laporan
    public function index(Request $request)
    {
        $kategori = $request->query('kategori', 'Semua');
        $transaksi = $this->ambilDataTransaksi($kategori);
        $rekap = $this->hitungRekap($transaksi);

        return view('laporan_index', [
            'transaksi' => $transaksi,
            'kategori_aktif' => $kategori,
            'rekap' => $rekap
        ]);
    }

    // 2. Export PDF
    public function exportPdf(Request $request)
    {
        $kategori = $request->query('kategori', 'Semua');
        $mode = $request->query('mode', 'download');
        $transaksi = $this->ambilDataTransaksi($kategori);
        $rekap = $this->hitungRekap($transaksi);

        $pdf = Pdf::loadView('laporan_pdf', [
            'transaksi' => $transaksi,
            'kategori_aktif' => $kategori,
            'rekap' => $rekap,
            'tanggal_cetak' => date('d F Y')
        ])->setPaper('a4', 'portrait');

        $nama_file = 'Laporan-Kas-' . $kategori . '-' . date('Ymd') . '.pdf';

        if ($mode === 'stream') {
            return $pdf->stream($nama_file);
        }
        return $pdf->download($nama_file);
    }

    // 3. Export Excel / CSV
    public function exportExcel(Request $request)
    {
        $kategori = $request->query('kategori', 'Semua');
        $transaksi = $this->ambilDataTransaksi($kategori);
        $rekap = $this->hitungRekap($transaksi);

        $nama_file = 'Laporan-Kas-' . $kategori . '-' . date('Ymd') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$nama_file\"",
        ];

        return response()->streamDownload(function () use ($transaksi, $rekap) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM biar rapi di Excel
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ['No', 'Kode Transaksi', 'Tanggal', 'Keterangan', 'Kategori', 'Nominal (Rp)'], ';');

            $no = 1;
            foreach ($transaksi as $row) {
                fputcsv($handle, [$no++, $row['kode'], $row['tanggal'], $row['keterangan'], $row['kategori'], $row['nominal']], ';');
            }

            fputcsv($handle, [], ';');
            fputcsv($handle, ['', '', '', 'TOTAL PEMASUKAN', '', $rekap['total_masuk']], ';');
            fputcsv($handle, ['', '', '', 'TOTAL PENGELUARAN', '', $rekap['total_keluar']], ';');
            fputcsv($handle, ['', '', '', 'SALDO AKHIR', '', $rekap['saldo_akhir']], ';');

            fclose($handle);
        }, $nama_file, $headers);
    }
}