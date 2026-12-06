<!DOCTYPE html>
<html><head><title>Register</title></head><body>
<h1>Register E-Perpustakaan</h1>
<form action="/perpus/register" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Nama" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" required><br><br>
    <select name="role" required>
        <option value="siswa">Siswa</option>
        <option value="pustakawan">Pustakawan</option>
    </select><br><br>
    <button type="submit">Register</button>
</form>
<br><a href="/perpus/login">Sudah punya akun? Login</a>
</body></html>