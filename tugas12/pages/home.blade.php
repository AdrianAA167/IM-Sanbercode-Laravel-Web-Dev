<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Home - Tugas 12</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }
        .card {
            background: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        a.btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 24px;
            background: #2d7dfe;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
        }
        a.btn:hover {
            background: #1a63d6;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Selamat Datang di Halaman Home</h1>
        <p>Silakan lakukan pendaftaran terlebih dahulu.</p>
        <a class="btn" href="{{ route('register') }}">Daftar Sekarang</a>
    </div>
</body>
</html>
