
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Info Mahasiswa | Seminar dan Lomba</title>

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

        .hero {
            text-align: center;
            padding: 100px 20px 40px;
        }

        .hero h1 {
            font-size: 38px;
            color: #654832;
            margin-bottom: 20px;
        }

        .hero p {
            line-height: 1.8;
            margin-bottom: 25px;
        }

        .tombol {
            display: inline-block;
            background: #987354;
            color: white;
            padding: 13px 22px;
            text-decoration: none;
            border-radius: 6px;
        }

        .pemisah {
            width: 84%;
            height: 1px;
            background: #C5A582;
            margin: 40px auto;
        }

        .kegiatan {
            padding: 30px 8%;
            text-align: center;
        }

        .kartu {
            display: flex;
            justify-content: center;
            gap: 25px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .card {
            background: #FFFCF7;
            padding: 30px;
            width: 280px;
            border-radius: 10px;
            border: 1px solid #E9DCC9;
        }

        .card h3 {
            margin-bottom: 15px;
            color: #654832;
        }

        .card p {
            margin-bottom: 20px;
            line-height: 1.6;
        }

        footer {
            text-align: center;
            padding: 20px;
            background: #654832;
            color: white;
            margin-top: 50px;
        }

        @media (max-width: 600px) {
            nav {
                flex-direction: column;
                gap: 18px;
            }

            nav a {
                margin: 5px;
            }

            .hero h1 {
                font-size: 28px;
            }
        }
    </style>
</head>

<body>

    <nav>
        <h2>Info Mahasiswa</h2>

        <div>
            <a href="/">Beranda</a>
            <a href="/seminar">Seminar</a>
            <a href="/lomba">Lomba</a>
            <a href="/admin/kegiatan" class="admin">Admin</a>
        </div>
    </nav>

    <section class="hero">
        <h1>Informasi Seminar dan Lomba Mahasiswa</h1>

        <p>
            Temukan berbagai informasi seminar dan lomba mahasiswa
            untuk menambah wawasan, pengalaman, dan keterampilan.
        </p>

        <a href="/kegiatan" class="tombol">
            Jelajahi Kegiatan
        </a>
    </section>

    <div class="pemisah"></div>

    <section class="kegiatan">
        <h2>Pilih Kegiatan</h2>

        <div class="kartu">

            <div class="card">
                <h3>Seminar</h3>
                <p>
                    Temukan informasi seminar dan webinar
                    untuk menambah pengetahuan yang lebih dalam.
                </p>
                <a href="/seminar" class="tombol">Lihat Seminar</a>
            </div>

            <div class="card">
                <h3>Lomba</h3>
                <p>
                    Temukan berbagai kompetisi mahasiswa
                    untuk mengembangkan kemampuan.
                </p>
                <a href="/lomba" class="tombol">Lihat Lomba</a>
            </div>

        </div>
    </section>

    <footer>
        © 2026 Sistem Informasi Seminar dan Lomba Mahasiswa
    </footer>

</body>
</html>
