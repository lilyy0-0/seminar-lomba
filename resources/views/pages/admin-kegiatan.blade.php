<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin - Kelola Kegiatan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f3ea;
            color: #493729;
            padding: 30px;
        }

        h1 {
            margin-bottom: 8px;
        }

        .container {
            background: #fffcf7;
            padding: 20px;
            border-radius: 10px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #e9dcc9;
            text-align: left;
        }

        th {
            background: #e9dcc9;
        }

        .header-admin {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .header-admin button {
            background: #987354;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            cursor: pointer
        }
    </style>
</head>

<body>

    <h1>Kelola Kegiatan</h1>
    <p>Daftar seluruh kegiatan seminar dan lomba.</p>

    <div class="container">
        <h3>Data Kegiatan</h3>

<button type="button" onclick="bukaForm()">
    + Tambah Kegiatan
</button>

<div id="form-kegiatan" style="display:none; margin-top:20px;">

    <h3 id="judul-form">Tambah Kegiatan Baru</h3>

    <form id="formTambah">

        <label>Kategori</label><br>
        <select name="id_kategori" id="id_kategori" required>
            <option value="">Pilih Kategori</option>
            <option value="1">Seminar</option>
            <option value="2">Lomba</option>
        </select>

        <br><br>

        <label>Judul Kegiatan</label><br>
        <input type="text" name="judul" id="judul" required>

        <br><br>

        <label>Deskripsi</label><br>
        <textarea name="deskripsi" id="deskripsi"></textarea>

        <br><br>

        <label>Penyelenggara</label><br>
        <input type="text" name="penyelenggara" id="penyelenggara" required>

        <br><br>

        <label>Tanggal Kegiatan</label><br>
        <input type="date" name="tanggal" id="tanggal" required>

        <br><br>

        <label>Batas Pendaftaran</label><br>
        <input type="date" name="batas_pendaftaran" id="batas_pendaftaran">

        <br><br>

        <label>Lokasi</label><br>
        <input type="text" name="lokasi" id="lokasi" required>

        <br><br>

        <label>Biaya</label><br>
        <input type="number" name="biaya" id="biaya" min="0" required>

        <br><br>

        <label>Link Pendaftaran</label><br>
        <input type="url" name="link_pendaftaran" id="link_pendaftaran">

        <br><br>

        <button type="submit" id="tombol-simpan">
    Simpan Kegiatan
</button>
        <button type="button" onclick="tutupForm()">Batal</button>

    </form>
</div>

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Penyelenggara</th>
                    <th>Tanggal</th>
                    <th>Biaya</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody id="daftar-kegiatan">
                <tr>
                    <td colspan="7">Memuat data...</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="header-admin">

    <form action="/admin/logout" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>
    </div>
    <script>
        const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
        ).getAttribute('content');

        async function tampilkanKegiatan() {
            const tabel = document.getElementById('daftar-kegiatan');

            try {
                const response = await fetch('/api/kegiatan');

                if (!response.ok) {
                    throw new Error('Gagal mengambil data kegiatan.');
                }

                const data = await response.json();

                tabel.innerHTML = '';

                if (data.length === 0) {
                    tabel.innerHTML = `
                        <tr>
                            <td colspan="6">Belum ada data kegiatan.</td>
                        </tr>
                    `;
                    return;
                }

                data.forEach((kegiatan, index) => {
                    const baris = document.createElement('tr');

                    const kolom = [
                        index + 1,
                        kegiatan.judul,
                        kegiatan.kategori.nama_kategori,
                        kegiatan.penyelenggara,
                        kegiatan.tanggal,
                        'Rp ' + Number(kegiatan.biaya).toLocaleString('id-ID')
                    ];

                    kolom.forEach(nilai => {
                        const td = document.createElement('td');
                        td.textContent = nilai ?? '-';
                        baris.appendChild(td);
                    });

                    const aksi = document.createElement('td');

const tombolEdit = document.createElement('button');
tombolEdit.textContent = 'Edit';

tombolEdit.addEventListener('click', () => {
    editKegiatan(kegiatan);
});

const tombolHapus = document.createElement('button');
tombolHapus.textContent = 'Hapus';

tombolHapus.addEventListener('click', () => {
    hapusKegiatan(kegiatan.id_kegiatan);
});

aksi.appendChild(tombolEdit);
aksi.appendChild(document.createTextNode(' '));
aksi.appendChild(tombolHapus);

baris.appendChild(aksi);

                    tabel.appendChild(baris);
                });

            } catch (error) {
                tabel.innerHTML = `
                    <tr>
                        <td colspan="6">Gagal memuat data kegiatan.</td>
                    </tr>
                `;
                console.error(error);
            }
        }

        tampilkanKegiatan();

        function bukaForm() {
    document.getElementById('form-kegiatan').style.display = 'block';
}

function tutupForm() {
    document.getElementById('form-kegiatan').style.display = 'none';
}

document.getElementById('formTambah').addEventListener('submit', async function(e) {
    e.preventDefault();

    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());

    data.id_kategori = Number(data.id_kategori);
    data.biaya = Number(data.biaya);

    try {
       const url = idSedangDiedit
    ? `/api/kegiatan/${idSedangDiedit}`
    : '/api/kegiatan';

const response = await fetch(url, {
    method: idSedangDiedit ? 'PUT' : 'POST',
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
         'X-CSRF-TOKEN': csrfToken
    },
    body: JSON.stringify(data)
});

        const hasil = await response.json();

        if (!response.ok) {
            throw new Error(
                hasil.message || hasil.pesan || 'Gagal menyimpan kegiatan.'
            );
        }

       alert(
    idSedangDiedit
        ? 'Kegiatan berhasil diperbarui!'
        : 'Kegiatan berhasil ditambahkan!'
);

idSedangDiedit = null;

this.reset();

document.getElementById('judul-form').textContent =
    'Tambah Kegiatan Baru';

document.getElementById('tombol-simpan').textContent =
    'Simpan Kegiatan';

tutupForm();
tampilkanKegiatan();

    } catch (error) {
        alert(error.message);
    }
});

let idSedangDiedit = null;
function editKegiatan(kegiatan) {
    idSedangDiedit = kegiatan.id_kegiatan;

    document.getElementById('id_kategori').value = kegiatan.id_kategori;
    document.getElementById('judul').value = kegiatan.judul;
    document.getElementById('deskripsi').value = kegiatan.deskripsi ?? '';
    document.getElementById('penyelenggara').value = kegiatan.penyelenggara;
    document.getElementById('tanggal').value = kegiatan.tanggal;
    document.getElementById('batas_pendaftaran').value = kegiatan.batas_pendaftaran ?? '';
    document.getElementById('lokasi').value = kegiatan.lokasi;
    document.getElementById('biaya').value = kegiatan.biaya;
    document.getElementById('link_pendaftaran').value = kegiatan.link_pendaftaran ?? '';

    document.getElementById('judul-form').textContent = 'Edit Kegiatan';
    document.getElementById('tombol-simpan').textContent = 'Simpan Perubahan';

    bukaForm();
}

async function hapusKegiatan(id) {
    const konfirmasi = confirm(
        'Apakah kamu yakin ingin menghapus kegiatan ini?'
    );

    if (!konfirmasi) {
        return;
    }

    try {
        const response = await fetch(`/api/kegiatan/${id}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        });

        const hasil = await response.json();

        if (!response.ok) {
            throw new Error(
                hasil.message || hasil.pesan || 'Gagal menghapus kegiatan.'
            );
        }

        alert('Kegiatan berhasil dihapus.');

        tampilkanKegiatan();

    } catch (error) {
        alert(error.message);
    }
}
    </script>

</body>
</html>
