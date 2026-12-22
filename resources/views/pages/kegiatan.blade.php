
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semua Kegiatan Mahasiswa</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #F8F3EA;
            color: #493729;
        }

        /* NAVBAR */
        nav {
            background: #FFFCF7;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #E9DCC9;
        }

        nav h2 {
            color: #654832;
        }

        nav a {
            text-decoration: none;
            color: #493729;
            margin-left: 20px;
            font-weight: bold;
        }

        .admin {
            background: #654832;
            color: white;
            padding: 10px 18px;
            border-radius: 6px;
        }

        /* JUDUL */
        .judul {
            text-align: center;
            padding: 65px 20px 40px;
        }

        .judul h1 {
            color: #654832;
            font-size: 35px;
            margin-bottom: 15px;
        }

        .judul p {
            line-height: 1.8;
        }

        .pemisah {
            width: 84%;
            height: 1px;
            background: #C5A582;
            margin: 0 auto;
        }

        /* DAFTAR KEGIATAN */
        .container {
            padding: 40px 8%;
            min-height: 350px;
        }

        .container h2 {
            color: #654832;
            margin-bottom: 25px;
            text-align: center;
        }

        .daftar {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 25px;
        }

        .card {
            background: #FFFCF7;
            border: 1px solid #E9DCC9;
            border-radius: 10px;
            padding: 25px;
            width: 300px;
        }

        .kategori {
            display: inline-block;
            background: #E9DCC9;
            color: #654832;
            padding: 7px 14px;
            border-radius: 20px;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .card h3 {
            color: #654832;
            margin-bottom: 18px;
            line-height: 1.5;
        }

        .card p {
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 10px;
        }

        .card strong {
            color: #654832;
        }

        .tombol {
            display: block;
            text-align: center;
            background: #987354;
            color: white;
            padding: 12px;
            margin-top: 20px;
            text-decoration: none;
            border-radius: 6px;
        }

        .tombol:hover {
            background: #654832;
        }

        .pesan {
            text-align: center;
            background: #FFFCF7;
            padding: 30px;
            border-radius: 10px;
            width: 100%;
        }

        /* FOOTER */
        footer {
            text-align: center;
            padding: 20px;
            background: #654832;
            color: white;
            margin-top: 40px;
        }

        @media (max-width: 600px) {
            nav {
                flex-direction: column;
                gap: 18px;
            }

            nav a {
                margin: 5px;
            }

            .judul h1 {
                font-size: 28px;
            }

            .card {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav>
        <h2>Info Mahasiswa</h2>

        <div>
            <a href="/">Beranda</a>
            <a href="/seminar">Seminar</a>
            <a href="/lomba">Lomba</a>
            <a href="/admin/kegiatan" class="admin">Admin</a>
        </div>
    </nav>

    <!-- JUDUL -->
    <section class="judul">
        <h1>Semua Kegiatan Mahasiswa</h1>

        <p>
            Temukan berbagai informasi seminar dan lomba mahasiswa
            untuk menambah wawasan, pengalaman, dan keterampilan.
        </p>
    </section>

    <div class="pemisah"></div>

    <!-- DAFTAR KEGIATAN -->
    <main class="container">

        <h2>Daftar Kegiatan</h2>

        <div class="daftar">

            @forelse ($kegiatan as $item)

                <div class="card">

                    <span class="kategori">
                        {{ $item->kategori->nama_kategori ?? 'Kegiatan' }}
                    </span>

                    <h3>{{ $item->judul }}</h3>

                    <p>
                        <strong>Penyelenggara:</strong>
                        {{ $item->penyelenggara }}
                    </p>

                    <p>
                        <strong>Tanggal:</strong>
                        {{ $item->tanggal }}
                    </p>

                    <p>
                        <strong>Batas Pendaftaran:</strong>
                        {{ $item->batas_pendaftaran ?? '-' }}
                    </p>

                    <p>
                        <strong>Lokasi:</strong>
                        {{ $item->lokasi }}
                    </p>

                    <p>
                        <strong>Biaya:</strong>

                        @if ($item->biaya == 0)
                            Gratis
                        @else
                            Rp{{ number_format($item->biaya, 0, ',', '.') }}
                        @endif
                    </p>

                    @if ($item->link_pendaftaran)
                        <a class="tombol"
                           href="{{ $item->link_pendaftaran }}"
                           target="_blank"
                           rel="noopener noreferrer">
                            Lihat Pendaftaran
                        </a>
                    @else
                        <span class="tombol">Link belum tersedia</span>
                    @endif

                </div>

            @empty

                <div class="pesan">
                    Belum ada kegiatan yang tersedia.
                </div>

            @endforelse

        </div>

    </main>

    <!-- FOOTER -->
    <footer>
        © 2026 Sistem Informasi Seminar dan Lomba Mahasiswa
    </footer>

</body>
</html>
