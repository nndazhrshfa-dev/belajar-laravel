<!DOCTYPE html>
<html><head><title>Login</title></head><body>
<h1>Login E-Perpustakaan</h1>
@if(session('success'))<p style="color:green">{{ session('success') }}</p>@endif
@if($errors->any())<p style="color:red">{{ $errors->first() }}</p>@endif
<form method="POST" action="/perpus/login">
  @csrf
  <input type="email" name="email" placeholder="Email" required><br><br>
  <input type="password" name="password" placeholder="Password" required><br><br>
  <label>Masuk Sebagai:</label><br>
  <select name="role" required>
    <option value="">-- Pilih Role --</option>
    <option value="pustakawan">Pustakawan</option>
    <option value="siswa">Siswa</option>
  </select><br><br>
  <button type="submit">Login</button>
</form>
<br><a href="/perpus/register">Belum punya akun? Register</a>
</body></html>