@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div style="max-width: 500px; margin: 40px auto;">
    <div class="card">
        <div class="card-header">Buat Akun Baru</div>
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input type="text" name="name" id="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
            </div>
            <div style="text-align: center; margin-top: 20px;">
                <button type="submit" class="btn">Daftar</button>
                <p style="margin-top: 15px;">
                    Sudah punya akun? <a href="{{ route('login') }}" style="color:#3498db;">Login di sini</a>
                </p>
            </div>
        </form>
    </div>
</div>
@endsection