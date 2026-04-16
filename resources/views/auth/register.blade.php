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
    color: #fff;
  }

  .login-left h2 {
    font-size: 22px;
    font-weight: 700;
    margin-bottom: 10px;
  }

  .login-left p {
    font-size: 14px;
    color: rgba(255,255,255,0.75);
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
  }

  .subtitle {
    color: #888;
    font-size: 14px;
    margin-bottom: 25px;
  }

  .input-wrap {
    margin-bottom: 18px;
  }

  .input-wrap input {
    width: 100%;
    padding: 11px;
    border-radius: 10px;
    border: 1.5px solid #e0e0e0;
    outline: none;
  }

  .input-wrap input:focus {
    border-color: #1565c0;
  }

  .btn-submit {
    width: 100%;
    padding: 12px;
    background: linear-gradient(135deg, #1565c0, #0d47a1);
    color: #fff;
    border: none;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
  }

  .login-links {
    margin-top: 20px;
    text-align: center;
  }

  .login-links a {
    color: #1565c0;
    font-size: 13px;
    text-decoration: none;
  }
</style>

<div class="login-wrapper">

  <!-- LEFT -->
  <div class="login-left">
    <img src="{{ asset('assets/img/Logo_Kabupaten_Bojonegoro.png') }}" 
         style="width:90px; margin-bottom:20px;">
    <h2>Sistem Informasi Pemetaan Pneumonia Balita</h2>
    <p>Monitoring dan analisis clustering penyebaran pneumonia</p>
  </div>

  <!-- RIGHT -->
  <div class="login-right">
    <h3>Daftar Akun</h3>
    <p class="subtitle">Buat akun baru untuk melanjutkan</p>

    <form method="POST" action="{{ route('register') }}">
      @csrf

      <div class="input-wrap">
        <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama" required>
        @error('name')
          <small style="color:red;">{{ $message }}</small>
        @enderror
      </div>

      <div class="input-wrap">
        <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required>
        @error('email')
          <small style="color:red;">{{ $message }}</small>
        @enderror
      </div>

      <div class="input-wrap">
        <input type="password" name="password" placeholder="Password" required>
        @error('password')
          <small style="color:red;">{{ $message }}</small>
        @enderror
      </div>

      <div class="input-wrap">
        <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" required>
      </div>

      <button type="submit" class="btn-submit">
        Daftar
      </button>

      <div class="login-links">
        <a href="{{ route('login') }}">Sudah punya akun?</a>
      </div>

    </form>
  </div>

</div>

@endsection