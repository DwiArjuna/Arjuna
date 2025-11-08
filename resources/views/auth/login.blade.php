@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div style="max-width: 500px; margin: 40px auto;">
    <div class="card">
        <div class="card-header">Login ke Akun Anda</div>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>
            <div style="text-align: center; margin-top: 20px;">
                <button type="submit" class="btn">Login</button>
                <p style="margin-top: 15px;">
                    Belum punya akun? <a href="{{ route('register') }}" style="color:#3498db;">Daftar di sini</a>
                </p>
            </div>
        </form>
    </div>
</div>
@endsection