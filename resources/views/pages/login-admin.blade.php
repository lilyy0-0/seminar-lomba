
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>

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
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login {
            background: #FFFCF7;
            width: 350px;
            padding: 35px;
            border-radius: 10px;
            border: 1px solid #E9DCC9;
        }

        h2 {
            color: #654832;
            text-align: center;
            margin-bottom: 10px;
        }

        .deskripsi {
            text-align: center;
            margin-bottom: 25px;
            font-size: 14px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 18px;
            border: 1px solid #C5A582;
            border-radius: 6px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #654832;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #987354;
        }

        .error {
            color: #B42318;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .kembali {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #654832;
            text-decoration: none;
            font-size: 14px;
        }
    </style>
</head>

<body>

    <div class="login">

        <h2>Login Admin</h2>

        <p class="deskripsi">
            Silakan masuk untuk mengelola kegiatan mahasiswa.
        </p>

        @if ($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="/admin/login" method="POST">
            @csrf

            <label>Email</label>
            <input type="email" name="email"
                   placeholder="Masukkan email"
                   value="{{ old('email') }}" required>

            <label>Password</label>
            <input type="password" name="password"
                   placeholder="Masukkan password"
                   required>

            <button type="submit">Masuk</button>
        </form>

        <a href="/" class="kembali">Kembali ke Beranda</a>

    </div>

</body>
</html>
