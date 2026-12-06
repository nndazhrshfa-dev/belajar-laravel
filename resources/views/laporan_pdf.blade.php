<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kas Himpunan Mahasiswa</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .kop-surat { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 15px; }
        .kop-surat h2 { margin: 0; }
        .kop-surat h4 { margin: 5px 0; }
        .kop-surat p { margin: 0; font-size: 11px; }
        .meta-info { width: 100%; margin-bottom: 15px; border-collapse: collapse; }
        .meta-info td { padding: 4px; font-size: 12px; }
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table th, .data-table td { border: 1px solid #000; padding: 6px; text-align: left; }
        .data-table th { background: #ddd; }
        .text-right { text-align: right; }
        .total-row { background-color: #f2f2f2; font-weight: bold; }
        .ttd-table { width: 100%; margin-top: 40px; }
        .ttd-table td { border: none; text-align: center; width: 50%; vertical-align: top; }
        .ruang-ttd { height: 65px; }
    </style>
</head>
<body>
    <div class="kop-surat">
        <h2>Himpunan Mahasiswa Teknik Informatika</h2>
        <h4>Laporan Rekapitulasi Keuangan & Transaksi Kas</h4>
        <p>Jl. Pendidikan Raya No. 10, Gedung Fakultas Ilmu Komputer | Email: himatif@kampus.ac.id</p>
    </div>
    <table class="meta-info">
        <tr>
            <td style="width: 20%;"><b>Filter Kategori</b></td>
            <td style="width: 30%;">: {{ $kategori_aktif }}</td>
            <td style="width: 20%;"><b>Tanggal Cetak</b></td>
            <td style="width: 30%;">: {{ $tanggal_cetak }}</td>
        </tr>
        <tr>
            <td><b>Jumlah Data</b></td>
            <td>: {{ count($transaksi) }} Transaksi</td>
            <td><b>Status Dokumen</b></td>
            <td>: Resmi (Otomatis dari Sistem)</td>
        </tr>
    </table>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 6%;">No</th>
                <th style="width: 14%;">Kode</th>
                <th style="width: 14%;">Tanggal</th>
                <th style="width: 34%;">Keterangan</th>
                <th style="width: 14%;">Kategori</th>
                <th style="width: 18%;">Nominal (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transaksi as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item['kode'] }}</td>
                <td>{{ $item['tanggal'] }}</td>
                <td>{{ $item['keterangan'] }}</td>
                <td>{{ $item['kategori'] }}</td>
                <td class="text-right">Rp {{ number_format($item['nominal'], 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="5">TOTAL PEMASUKAN</td>
                <td class="text-right">Rp {{ number_format($rekap['total_masuk'], 0, ',', '.') }}</td>
            </tr>
            <tr class="total-row">
                <td colspan="5">TOTAL PENGELUARAN</td>
                <td class="text-right">Rp {{ number_format($rekap['total_keluar'], 0, ',', '.') }}</td>
            </tr>
            <tr class="total-row">
                <td colspan="5">SALDO AKHIR</td>
                <td class="text-right">Rp {{ number_format($rekap['saldo_akhir'], 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
    <table class="ttd-table">
        <tr>
            <td>
                Mengetahui,<br>
                <b>Ketua Himpunan</b>
                <div class="ruang-ttd"></div>
                <u><b>( ........................................ )</b></u>
            </td>
            <td>
                Tangerang Selatan, {{ $tanggal_cetak }}<br>
                <b>Bendahara Umum</b>
                <div class="ruang-ttd"></div>
                <u><b>( ........................................ )</b></u>
            </td>
        </tr>
    </table>
</body>
</html>