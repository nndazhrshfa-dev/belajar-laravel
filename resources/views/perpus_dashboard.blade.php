<!DOCTYPE html>
<html><head><title>Dashboard</title></head><body>
<h1>Selamat Datang, {{ auth()->user()->name }}!</h1>
<p>Role kamu: <b>{{ auth()->user()->role }}</b></p>
<p>Email: {{ auth()->user()->email }}</p>

@if(session('error'))
    <p style="color:white; background:#dc2626; padding:10px; border-radius:10px;">{{ session('error') }}</p>
@endif

<a href="/perpus/kelola-buku">Ke Kelola Buku</a><br>
<a href="/perpus/pinjam-buku">Ke Pinjam Buku</a><br>

<br>
<form action="/perpus/logout" method="POST">
    @csrf
    <button type="submit">Logout</button>
</form>
</body></html>