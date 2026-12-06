<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>404 - Data Tidak Ditemukan | Sistem Informasi Akademik</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; text-align: center; padding-top: 80px; color: #333; }
        .error-card { max-width: 520px; margin: auto; background: white; padding: 35px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); border-top: 5px solid #e74c3c; }
        h1 { font-size: 64px; margin: 0; color: #e74c3c; }
        h3 { margin-top: 10px; color: #2c3e50; }
        p { color: #666; line-height: 1.6; }
        .pesan-khusus { background: #fdf2e9; color: #d35400; padding: 12px; border-radius: 6px; font-weight: bold; margin: 15px 0; }
        .btn { display: inline-block; margin: 8px 5px 0; padding: 10px 20px; background: #2c3e50; color: white; text-decoration: none; border-radius: 6px; }
        .btn-biru { background: #3498db; }
    </style>
</head>
<body>
    <div class="error-card">
        <h1>404</h1>
        <h3>Oops! Data Tidak Ditemukan</h3>

        @if ($exception->getMessage())
            <div class="pesan-khusus">
                Detail: {{ $exception->getMessage() }}
            </div>
        @else
            <p>Kode / ID yang kamu cari tidak terdaftar di Sistem Informasi Akademik.</p>
        @endif

        <a href="{{ url('/matakuliah') }}" class="btn btn-biru">Ke Katalog Mata Kuliah</a>
        <a href="{{ url('/laboratorium') }}" class="btn">Ke Direktori Lab</a>
    </div>
</body>
</html>