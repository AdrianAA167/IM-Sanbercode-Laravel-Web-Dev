<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - Tugas 12</title>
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
        }
        label {
            display: block;
            margin-top: 14px;
            margin-bottom: 4px;
            font-weight: bold;
        }
        input[type=text], select, textarea {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .radio-group label, .checkbox-group label {
            font-weight: normal;
            display: inline-block;
            margin-right: 12px;
        }
        button {
            margin-top: 20px;
            width: 100%;
            padding: 10px;
            background: #2d7dfe;
            border: none;
            color: #fff;
            border-radius: 6px;
            font-size: 15px;
            cursor: pointer;
        }
        button:hover {
            background: #1a63d6;
        }
        .error {
            color: red;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Form Registrasi</h1>

        @if ($errors->any())
            <div class="error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('welcome') }}" method="POST">
            @csrf

            <label for="first_name">Nama Depan</label>
            <input type="text" name="first_name" id="first_name" value="{{ old('first_name') }}">

            <label for="last_name">Nama Belakang</label>
            <input type="text" name="last_name" id="last_name" value="{{ old('last_name') }}">

            <label>Jenis Kelamin</label>
            <div class="radio-group">
                <label><input type="radio" name="gender" value="Laki-laki" checked> Laki-laki</label>
                <label><input type="radio" name="gender" value="Perempuan"> Perempuan</label>
            </div>

            <label for="nationality">Kewarganegaraan</label>
            <select name="nationality" id="nationality">
                <option value="Indonesia">Indonesia</option>
                <option value="Malaysia">Malaysia</option>
                <option value="Singapura">Singapura</option>
                <option value="Lainnya">Lainnya</option>
            </select>

            <label>Bahasa yang Dikuasai</label>
            <div class="checkbox-group">
                <label><input type="checkbox" name="languages[]" value="Bahasa Indonesia"> Bahasa Indonesia</label>
                <label><input type="checkbox" name="languages[]" value="Bahasa Inggris"> Bahasa Inggris</label>
                <label><input type="checkbox" name="languages[]" value="Bahasa Lainnya"> Lainnya</label>
            </div>

            <label for="bio">Bio</label>
            <textarea name="bio" id="bio" rows="4">{{ old('bio') }}</textarea>

            <button type="submit">Kirim</button>
        </form>
    </div>
</body>
</html>
