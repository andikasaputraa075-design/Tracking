<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login | Zenthercraft</title>

  <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/favicon/favicon.ico') }}" />
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap"
    rel="stylesheet" />

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background: linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Public Sans', sans-serif;
    }

    .login-wrapper {
      width: 100%;
      max-width: 420px;
      padding: 20px;
    }

    .login-card {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
      padding: 50px 40px;
      backdrop-filter: blur(10px);
    }

    .login-header {
      text-align: center;
      margin-bottom: 40px;
    }

    .logo {
      font-size: 48px;
      margin-bottom: 16px;
      display: block;
    }

    .login-header h1 {
      font-size: 28px;
      font-weight: 700;
      color: #1a1a1a;
      margin: 0 0 8px 0;
    }

    .login-header p {
      color: #666;
      font-size: 14px;
      margin: 0;
    }

    .form-group {
      margin-bottom: 24px;
    }

    .form-label {
      display: block;
      font-weight: 500;
      color: #333;
      margin-bottom: 8px;
      font-size: 14px;
    }

    .form-control {
      width: 100%;
      padding: 12px 14px;
      border: 1px solid #ddd;
      border-radius: 8px;
      font-size: 14px;
      font-family: inherit;
      transition: all 0.3s ease;
    }

    .form-control:focus {
      outline: none;
      border-color: #ff7e5f;
      box-shadow: 0 0 0 3px rgba(255, 126, 95, 0.1);
    }

    .form-control.is-invalid {
      border-color: #dc3545;
    }

    .form-control.is-invalid:focus {
      box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.1);
    }

    .remember-forgot {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 13px;
      margin-bottom: 28px;
      flex-wrap: wrap;
      gap: 10px;
    }

    .remember-forgot label {
      display: flex;
      align-items: center;
      cursor: pointer;
      color: #555;
      font-weight: 500;
    }

    .remember-forgot input[type="checkbox"] {
      margin-right: 6px;
      cursor: pointer;
    }

    .remember-forgot a {
      color: #ff7e5f;
      text-decoration: none;
      font-weight: 500;
      transition: color 0.2s;
    }

    .remember-forgot a:hover {
      color: #feb47b;
    }

    .btn-login {
      width: 100%;
      padding: 12px 20px;
      background: linear-gradient(135deg, #ff7e5f 0%, #feb47b 100%);
      border: none;
      color: #fff;
      font-weight: 600;
      font-size: 16px;
      border-radius: 8px;
      cursor: pointer;
      transition: all 0.3s ease;
      margin-bottom: 16px;
    }

    .btn-login:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 25px rgba(255, 126, 95, 0.3);
    }

    .btn-login:active {
      transform: translateY(0);
    }

    .register-link {
      text-align: center;
      font-size: 14px;
      color: #666;
      margin-top: 24px;
      padding-top: 24px;
      border-top: 1px solid #eee;
    }

    .register-link a {
      color: #ff7e5f;
      font-weight: 600;
      text-decoration: none;
      transition: color 0.2s;
    }

    .register-link a:hover {
      color: #feb47b;
    }

    .invalid-feedback {
      color: #dc3545;
      font-size: 12px;
      margin-top: 6px;
      display: block;
    }

    .form-control:-webkit-autofill,
    .form-control:-webkit-autofill:hover,
    .form-control:-webkit-autofill:focus {
      -webkit-box-shadow: 0 0 0 30px white inset !important;
      -webkit-text-fill-color: #333 !important;
    }
  </style>
</head>

<body>
  <div class="login-wrapper">
    <div class="login-card">
      <div class="login-header">
        <span class="logo">⚡</span>
        <h1>Zenthercraft</h1>
        <p>Manajemen Keuangan Cerdas</p>
      </div>

      <form action="{{ route('login') }}" method="POST">
        @csrf

        <div class="form-group">
          <label for="email" class="form-label">Email atau Username</label>
          <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
            placeholder="nama@example.com" value="{{ old('email') }}" required autofocus />
          @error('email')
            <span class="invalid-feedback">{{ $message }}</span>
          @enderror
        </div>

        <div class="form-group">
          <label for="password" class="form-label">Kata Sandi</label>
          <input type="password" id="password" class="form-control @error('password') is-invalid @enderror"
            name="password" placeholder="••••••••" required />
          @error('password')
            <span class="invalid-feedback">{{ $message }}</span>
          @enderror
        </div>

        <div class="remember-forgot">
          <label>
            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }} />
            Ingat Saya
          </label>
          @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}">Lupa Kata Sandi?</a>
          @endif
        </div>

        <button type="submit" class="btn-login">Masuk</button>
      </form>

      <div class="register-link">
        Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
      </div>
    </div>
  </div>
</body>

</html>