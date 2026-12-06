<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><title>Pinjam Buku</title>
<style>body{font-family:Arial;background:linear-gradient(135deg,#0f5132,#1e9e62);padding:20px;min-height:100vh;margin:0}.box{max-width:800px;margin:auto;background:white;padding:25px;border-radius:20px}.box h2{color:#0f5132}table{width:100%;border-collapse:collapse}td,th{border:1px solid #ddd;padding:8px}th{background:#0f5132;color:white}a{color:#0a2540;font-weight:bold;text-decoration:none}</style>
</head><body><div class="box">
<h2>💚 Pinjam Buku - Siswa</h2>
<p>Halo <b>{{ Auth::user()->name }}</b>, silahkan pilih buku yang mau dipinjam:</p>
<table><tr><th>Judul</th><th>Penulis</th><th>Kategori</th><th>Stok</th><th>Status</th></tr>
@foreach($bukus as $b)<tr><td>{{ $b->judul }}</td><td>{{ $b->penulis }}</td><td>{{ $b->kategori }}</td><td>{{ $b->stok }}</td><td>{{ $b->stok > 0 ? 'Tersedia' : 'Habis' }}</td></tr>@endforeach
</table><br><a href="/perpus/dashboard">← Kembali ke Dashboard</a>
</div></body></html>