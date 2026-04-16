@extends('layouts.authlayout')
@section('content')
<style>
  @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap');
  body {
    background: linear-gradient(135deg, #1a3a5c 0%, #2d6a9f 50%, #1a3a5c 100%);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Nunito', 'Segoe UI', arial;
  }
  .login-wrapper {
    display: flex;
    width: 900px;
    min-height: 520px;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0,0,0,0.4);
  }
  .login-left {
    flex: 1;
    background: linear-gradient(160deg, #1565c0 0%, #0d47a1 60%, #0a2e6e 100%);
    padding: 50px 40px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    position: relative;
    overflow: hidden;
  }
  .login-left::before {
    content: '';
    position: absolute;
    width: 300px;
    height: 300px;
    border-radius: 50%;
    background: rgba(255,255,255,0.05);
    top: -80px;
    left: -80px;
  }
  .login-left::after {
    content: '';
    position: absolute;
    width: 200px;
    height: 200px;
    border-radius: 50%;
    background: rgba(255,255,255,0.05);
    bottom: -50px;
    right: -50px;
  }
  .login-left h2 {
    color: #fff;
    font-size: 22px;
    font-weight: 700;
    margin-bottom: 12px;
    line-height: 1.4;
  }
  .login-left p {
    color: rgba(255,255,255,0.75);
    font-size: 14px;
    line-height: 1.7;
    margin: 0;
  }
  .badge-info-custom {
    display: inline-block;
    background: rgba(255,255,255,0.2);
    color: #fff;
    font-size: 11px;
    padding: 4px 14px;
    border-radius: 20px;
    margin-bottom: 20px;
    letter-spacing: 1px;
    text-transform: uppercase;
  }
  .login-right {
    flex: 1;
    background: #fff;
    padding: 50px 45px;
    display: flex;
    flex-direction: column;
    justify-content: center;
  }
  .login-right h3 {
    font-size: 24px;
    font-weight: 700;
    color: #1a3a5c;
    margin-bottom: 6px;
  }
  .login-right .subtitle {
    color: #888;
    font-size: 14px;
    margin-bottom: 32px;
  }
  .form-label-custom {
    font-size: 13px;
    font-weight: 600;
    color: #444;
    margin-bottom: 6px;
    display: block;
  }
  .input-icon-wrap {
    position: relative;
    margin-bottom: 20px;
  }
  .input-icon-wrap i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #aaa;
    font-size: 14px;
  }
  .input-icon-wrap input {
    width: 100%;
    padding: 11px 14px 11px 38px;
    border: 1.5px solid #e0e0e0;
    border-radius: 10px;
    font-size: 14px;
    color: #333;
    transition: border-color 0.2s;
    outline: none;
  }
  .input-icon-wrap input:focus {
    border-color: #1565c0;
    box-shadow: 0 0 0 3px rgba(21,101,192,0.1);
  }
  .remember-row {
    display: flex;
    align-items: center;
    margin-bottom: 24px;
  }
  .remember-row input {
    margin-right: 8px;
    accent-color: #1565c0;
  }
  .remember-row label {
    font-size: 13px;
    color: #666;
    margin: 0;
  }
  .btn-login {
    width: 100%;
    padding: 12px;
    background: linear-gradient(135deg, #1565c0, #0d47a1);
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: opacity 0.2s;
    letter-spacing: 0.5px;
  }
  .btn-login:hover { opacity: 0.9; }
  .login-links {
    display: flex;
    justify-content: center;
    gap: 16px;
    margin-top: 20px;
  }
  .login-links a {
    font-size: 13px;
    color: #1565c0;
    text-decoration: none;
  }
  .login-links a:hover { text-decoration: underline; }
  .divider {
    color: #ccc;
    font-size: 13px;
  }
  .alert-danger { border-radius: 10px; font-size: 13px; }
</style>

<div style="min-height:100vh; display:flex; align-items:center; justify-content:center; padding: 20px;">
  <div class="login-wrapper">

    <!-- Left Panel -->
    <div class="login-left">
      <span class="badge-info-custom">Kabupaten Bojonegoro</span>
      <img src="{{ asset('assets/img/Logo_Kabupaten_Bojonegoro.png') }}" 
           alt="Logo Bojonegoro" 
           style="width:90px; height:90px; object-fit:contain; margin-bottom:24px;">
      <h2>Sistem Informasi Pemetaan Pneumonia Balita</h2>
      <p>Monitoring dan analisis clustering penyebaran pneumonia pada balita di wilayah Kabupaten Bojonegoro tahun 2016–2019</p>
    </div>

    <!-- Right Panel -->
    <div class="login-right">
      <h3>Selamat Datang</h3>
      <p class="subtitle">Masuk untuk mengakses sistem</p>

      @if ($errors->any())
        <div class="alert alert-danger">
          <strong>Login gagal.</strong> Email atau password salah.
        </div>
      @endif

      <form method="POST" action="{{ route('login') }}">
        @csrf

        <label class="form-label-custom">Email</label>
        <div class="input-icon-wrap">
          <i class="fas fa-envelope"></i>
          <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="Masukkan email">
          @error('email')
            <span style="color:red; font-size:12px;">{{ $message }}</span>
          @enderror
        </div>

        <label class="form-label-custom">Password</label>
        <div class="input-icon-wrap">
          <i class="fas fa-lock"></i>
          <input type="password" name="password" required placeholder="Masukkan password">
          @error('password')
            <span style="color:red; font-size:12px;">{{ $message }}</span>
          @enderror
        </div>

        <div class="remember-row">
          <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
          <label for="remember">Ingat saya</label>
        </div>

        <button type="submit" class="btn-login">
          <i class="fas fa-sign-in-alt mr-2"></i> Masuk
        </button>

        <div class="login-links">
          <a href="{{ route('register') }}">Daftar Akun</a>
          <span class="divider">|</span>
          @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}">Lupa Password?</a>
          @endif
        </div>
      </form>
    </div>

  </div>
</div>
@endsection