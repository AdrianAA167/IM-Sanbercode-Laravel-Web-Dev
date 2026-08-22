<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register - Investory App</title>
  <link rel="shortcut icon" type="image/png" href="{{ asset('assets/images/logos/seodashlogo.png') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/styles.min.css') }}" />
</head>

<body>
  <div class="row authentication authentication-basic h-100">
    <div class="col-xxl-4 col-xl-5 col-lg-6 col-sm-8 col-12 justify-content-center d-flex flex-column align-items-center min-vh-100 mx-auto">
      <div class="card mb-0 w-100">
        <div class="card-body">
          <a href="{{ route('home') }}" class="text-nowrap d-flex align-items-center justify-content-center mb-4">
            <h3 class="fw-bold mb-0">Investory App</h3>
          </a>
          <p class="text-center mb-4">Buat akun baru (role default: staff)</p>

          @if ($errors->any())
            <div class="alert alert-danger">
              <ul class="mb-0">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <form action="{{ route('register.submit') }}" method="POST">
            @csrf

            <div class="mb-3">
              <label for="name" class="form-label">Nama</label>
              <input type="text" class="form-control" name="name" id="name" value="{{ old('name') }}">
            </div>

            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input type="email" class="form-control" name="email" id="email" value="{{ old('email') }}">
            </div>

            <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <input type="password" class="form-control" name="password" id="password">
            </div>

            <div class="mb-3">
              <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
              <input type="password" class="form-control" name="password_confirmation" id="password_confirmation">
            </div>

            <button type="submit" class="btn btn-primary w-100">Daftar</button>
          </form>

          <div class="d-flex align-items-center justify-content-center mt-4">
            <p class="fs-4 mb-0">Sudah punya akun?</p>
            <a class="text-primary fw-bold ms-2" href="{{ route('login') }}">Login</a>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="{{ asset('assets/libs/jquery/dist/jquery.min.js') }}"></script>
  <script src="{{ asset('assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>
