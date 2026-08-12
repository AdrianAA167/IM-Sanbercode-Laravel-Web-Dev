<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Welcome - Tugas 12</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
        }
        .card {
            background: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            width: 420px;
        }
        h1 {
            text-align: center;
            color: #2d7dfe;
        }
        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }
        td {
            padding: 8px 4px;
            border-bottom: 1px solid #eee;
            vertical-align: top;
        }
        td.label {
            font-weight: bold;
            width: 40%;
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
    </style>
</head>
<body>
    <div class="card">
        <h1>Selamat Datang, {{ $first_name }} {{ $last_name }}!</h1>

        <table>
            <tr>
                <td class="label">Nama Lengkap</td>
                <td>{{ $first_name }} {{ $last_name }}</td>
            </tr>
            @if($gender)
            <tr>
                <td class="label">Jenis Kelamin</td>
                <td>{{ $gender }}</td>
            </tr>
            @endif
            @if($nationality)
            <tr>
                <td class="label">Kewarganegaraan</td>
                <td>{{ $nationality }}</td>
            </tr>
            @endif
            @if(count($languages) > 0)
            <tr>
                <td class="label">Bahasa</td>
                <td>{{ implode(', ', $languages) }}</td>
            </tr>
            @endif
            @if($bio)
            <tr>
                <td class="label">Bio</td>
                <td>{{ $bio }}</td>
            </tr>
            @endif
        </table>

        <div style="text-align:center;">
            <a class="btn" href="{{ route('home') }}">Kembali ke Home</a>
        </div>
    </div>
</body>
</html>
