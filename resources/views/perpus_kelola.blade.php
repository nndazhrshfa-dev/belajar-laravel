<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><title>Kelola Buku</title>
<style>body{font-family:Arial;background:linear-gradient(135deg,#0a2540,#123a6d);padding:20px;min-height:100vh;margin:0}.box{max-width:800px;margin:auto;background:white;padding:25px;border-radius:20px}.box h2{color:#0a2540}input{padding:10px;margin:5px 0;border:2px solid #cbd5e1;border-radius:10px}button{padding:10px 18px;background:linear-gradient(90deg,#0a2540,#1e9e62);color:white;border:none;border-radius:10px;font-weight:bold;cursor:pointer}.btn-hapus{background:#dc2626 !important}table{width:100%;border-collapse:collapse;margin-top:15px}td,th{border:1px solid #ddd;padding:8px}th{background:#0a2540;color:white}a{color:#1e9e62;font-weight:bold;text-decoration:none}.sukses{background:#d1f2df;padding:10px;border-radius:10px}</style>
</head><body><div class="box">
<h2>💙 Kelola Buku - Pustakawan</h2>
<p>Halo <b>{{ Auth::user()->name }}</b></p>
@if(session('success'))<div class="sukses">{{ session('success') }}</div>@endif
<form method="POST" action="/perpus/tambah-buku">@csrf
<input name="judul" placeholder="Judul Buku" required>
<input name="penulis" placeholder="Penulis" required>
<input name="kategori" placeholder="Kategori">
<input type="number" name="stok" placeholder="Stok" required>
<button type="submit">Tambah Buku</button></form>
<table><tr><th>Judul</th><th>Penulis</th><th>Kategori</th><th>Stok</th><th>Aksi</th></tr>
@foreach($bukus as $b)<tr><td>{{ $b->judul }}</td><td>{{ $b->penulis }}</td><td>{{ $b->kategori }}</td><td>{{ $b->stok }}</td><td><form method="POST" action="/perpus/hapus-buku/{{ $b->id }}">@csrf @method('DELETE')<button class="btn-hapus" type="submit">Hapus</button></form></td></tr>@endforeach
</table><br><a href="/perpus/dashboard">← Kembali ke Dashboard</a>
</div></body></html>