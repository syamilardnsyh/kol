<!doctype html>
<html lang="en" data-bs-theme="light" data-lte-color-mode="off">
  <head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="color-scheme" content="light"/>
    <title>Cressindo Affiliate Circle Login</title>

    <link rel="stylesheet" href="{{asset('adminLTE/dist/css/adminlte.css')}}"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" crossorigin="anonymous"/>
  </head>

  <body class="login-page bg-body-secondary">
    <div class="login-box">
      @if (session('failed'))
        <div class="alert alert-danger">{{session('failed')}}</div>
      @endif

      <div class="card card-outline card-primary">
        <div class="card-body login-card-body">
          <div class="text-center mb-4">
            <img src="{{ asset('adminLTE/dist/img/LogoCressindo.jpg') }}" alt="CAC Logo" class="img-fluid mb-3" style="max-height: 80px;"/>
            <h3 class="mb-1"><strong>Cressindo Affiliate Circle</strong></h3>
          </div>

          <form action="/login" method="post">
            @csrf

            <div class="mb-3 has-validation">
              <label for="email" class="form-label">Email</label>
              <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="Email" value="{{ old('email') }}" />
              @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-4 has-validation">
              <label for="password" class="form-label">Password</label>
              <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password" />
              @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
              <div class="form-check">
                <input type="checkbox" class="form-check-input" id="remember" name="remember" checked />
                <label class="form-check-label" for="remember">Remember me</label>
              </div>
              <a href="#" class="text-decoration-none">Forgot Password?</a>
            </div>

            <button type="submit" class="btn btn-primary rounded-pill w-100 mb-4">Log In</button>

            <div class="text-center text-muted mb-3">or sign in with</div>

            <div class="d-flex justify-content-center gap-3">
              <a href="#" class="text-danger text-decoration-none">
                <i class="bi bi-google fs-3"></i>
              </a>
            </div>
          </form>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
    <script src="{{ asset('adminLTE/dist/js/adminlte.js') }}"></script>
  </body>
</html>