<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buat Account Baru!</title>
</head>
<body>
    <h1>Buat Account Baru!</h1>

    <h2>Sign Up Form</h2>

    @if ($errors->any())
        <div style="color:red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('welcome') }}" method="POST">
        @csrf

        <label for="first_name">First name:</label><br>
        <input type="text" name="first_name" id="first_name" value="{{ old('first_name') }}"><br><br>

        <label for="last_name">Last name:</label><br>
        <input type="text" name="last_name" id="last_name" value="{{ old('last_name') }}"><br><br>

        <label>Gender:</label><br>
        <input type="radio" name="gender" value="Male" id="male">
        <label for="male">Male</label><br>
        <input type="radio" name="gender" value="Female" id="female">
        <label for="female">Female</label><br>
        <input type="radio" name="gender" value="Other" id="other_gender">
        <label for="other_gender">Other</label><br><br>

        <label for="nationality">Nationality:</label><br>
        <select name="nationality" id="nationality">
            <option value="Indonesian">Indonesian</option>
            <option value="Malaysian">Malaysian</option>
            <option value="Singaporean">Singaporean</option>
            <option value="Other">Other</option>
        </select><br><br>

        <label>Language Spoken:</label><br>
        <input type="checkbox" name="languages[]" value="Bahasa Indonesia" id="lang_id">
        <label for="lang_id">Bahasa Indonesia</label><br>
        <input type="checkbox" name="languages[]" value="English" id="lang_en">
        <label for="lang_en">English</label><br>
        <input type="checkbox" name="languages[]" value="Other" id="lang_other">
        <label for="lang_other">Other</label><br><br>

        <label for="bio">Bio:</label><br>
        <textarea name="bio" id="bio" cols="30" rows="10">{{ old('bio') }}</textarea><br><br>

        <input type="submit" value="Sign Up">
    </form>
</body>
</html>
