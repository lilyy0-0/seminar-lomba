
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Lomba</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #F8F3EA;
            margin: 0;
            padding: 30px;
            color: #493729;
        }

        h1 {
            text-align: center;
            color: #654832;
        }

        #daftar-lomba {
            max-width: 800px;
            margin: 25px auto;
        }

        .card {
            background-color: white;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #E9DCC9;
        }

        .card h3 {
            color: #654832;
            margin-top: 0;
        }

        .card p {
            margin: 8px 0;
        }

        .card a {
            display: inline-block;
            margin-top: 10px;
            background-color: #987354;
            color: white;
            padding: 9px 15px;
            text-decoration: none;
            border-radius: 5px;
        }

        .card a:hover {
            background-color: #654832;
        }
    </style>
</head>
<body>

    <h1>Daftar Lomba Mahasiswa</h1>

    <div id="daftar-lomba">Memuat data lomba...</div>

    <script>
        fetch('/api/kegiatan/kategori/2')
            .then(response => response.json())
            .then(data => {
                const daftar = document.getElementById('daftar-lomba');

                daftar.innerHTML = '';

                if (data.length === 0) {
                    daftar.innerHTML = 'Belum ada data lomba.';
                    return;
                }

                data.forEach(item => {
                    daftar.innerHTML += `
                        <div class="card">
                            <h3>${item.judul}</h3>
                            <p><strong>Penyelenggara:</strong> ${item.penyelenggara}</p>
                            <p><strong>Tanggal:</strong> ${item.tanggal}</p>
                            <p><strong>Batas Pendaftaran:</strong> ${item.batas_pendaftaran}</p>
                            <p><strong>Lokasi:</strong> ${item.lokasi}</p>
                            <p><strong>Biaya:</strong> ${Number(item.biaya) === 0 ? 'Gratis' : 'Rp' + Number(item.biaya).toLocaleString('id-ID')}</p>

                            <a href="${item.link_pendaftaran}" target="_blank">
                                Link Pendaftaran
                            </a>
                        </div>
                    `;
                });
            })
            .catch(error => {
                document.getElementById('daftar-lomba').innerHTML =
                    'Gagal mengambil data lomba.';
                console.error(error);
            });
    </script>

</body>
</html>
