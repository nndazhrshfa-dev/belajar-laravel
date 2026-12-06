<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Katalog Bukuu - E-Perpustakaan</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 20px auto; padding: 0 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #2c3e50; color: white; }
        input { padding: 8px; margin: 5px 0; width: 100%; box-sizing: border-box; }
        button { padding: 8px 15px; cursor: pointer; background: #2c3e50; color: white; border: none; border-radius: 4px; }
        .btn-hapus { background: #e74c3c; }
        #pesan { margin: 10px 0; font-weight: bold; }
        .form-box { background: #f8f9fa; padding: 15px; border-radius: 8px; }
    </style>
</head>
<body>

    <h1>Katalog Bukuu E-Perpustakaan</h1>
    <p>Halaman ini mengambil data dari RESTful API via Fetch API.</p>

    <div class="form-box">
        <h3>Tambah Bukuu Baru</h3>
        <form id="formTambah">
            <input type="text" id="kode_buku" placeholder="Kode Buku (mis: BK-001)" required>
            <input type="text" id="judul_buku" placeholder="Judul Buku" required>
            <input type="text" id="penulis" placeholder="Penulis" required>
            <input type="number" id="stok" placeholder="Stok" min="0" required>
            <button type="submit">Tambah Bukuu</button>
        </form>
        <div id="pesan"></div>
    </div>

    <h3>Daftar Bukuu</h3>
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="tbodyBukuu">
            <tr><td colspan="5">Memuat data...</td></tr>
        </tbody>
    </table>

<script>
    const apiUrl = '/api/bukuu';
    const pesanEl = document.getElementById('pesan');

    // GET - Tampil data
    async function loadBukuu() {
        const res = await fetch(apiUrl, { headers: { 'Accept': 'application/json' } });
        const result = await res.json();
        const tbody = document.getElementById('tbodyBukuu');
        tbody.innerHTML = '';

        if (!result.data || result.data.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5">Belum ada data bukuu</td></tr>';
            return;
        }

        result.data.forEach(b => {
            tbody.innerHTML += `
                <tr>
                    <td>${b.kode_buku}</td>
                    <td>${b.judul_buku}</td>
                    <td>${b.penulis}</td>
                    <td>${b.stok}</td>
                    <td><button class="btn-hapus" onclick="hapusBukuu(${b.id})">Hapus</button></td>
                </tr>`;
        });
    }

    // POST - Tambah data
    document.getElementById('formTambah').addEventListener('submit', async (e) => {
        e.preventDefault();
        const data = {
            kode_buku: document.getElementById('kode_buku').value,
            judul_buku: document.getElementById('judul_buku').value,
            penulis: document.getElementById('penulis').value,
            stok: parseInt(document.getElementById('stok').value)
        };

        const res = await fetch(apiUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(data)
        });

        const result = await res.json();

        if (res.status === 201) {
            pesanEl.style.color = 'green';
            pesanEl.textContent = result.pesan;
            e.target.reset();
            loadBukuu();
        } else {
            pesanEl.style.color = 'red';
            // Tampilkan error validasi 422
            pesanEl.textContent = result.pesan + ' - ' + JSON.stringify(result.data);
        }
    });

    // DELETE - Hapus data
    async function hapusBukuu(id) {
        if (!confirm('Yakin hapus bukuu ini?')) return;

        const res = await fetch(`${apiUrl}/${id}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        const result = await res.json();
        alert(result.pesan);
        loadBukuu();
    }

    loadBukuu();
</script>
</body>
</html>