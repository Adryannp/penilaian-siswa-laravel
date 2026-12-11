@extends('layouts.polos')
@section('title', 'Masuk')

@section('content')
<div class="masuk">
    @include('auth.partials.panel-kiri')

    <section class="masuk-kanan">
        <div class="auth-theme-pos">
            @include('partials.theme-toggle', ['compact' => true])
        </div>
        <div class="auth-card">
            @if (session('success'))
                <div class="alert alert-sukses" role="status">{{ session('success') }}</div>
            @endif

            <form class="masuk-form" method="POST" action="{{ route('login.attempt') }}">
                @csrf
                <h2>Masuk ke Akun Anda</h2>
                <p class="muted">Gunakan email dan kata sandi yang terdaftar.</p>

                <div class="field {{ $errors->has('email') ? 'salah' : '' }}">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@sekolah.sch.id" required autofocus autocomplete="username">
                    @error('email') <p class="galat">{{ $message }}</p> @enderror
                </div>

                <div class="field {{ $errors->has('password') ? 'salah' : '' }}">
                    <label for="password">Kata sandi</label>
                    <div class="password-wrap">
                        <input type="password" id="password" name="password" placeholder="Masukkan kata sandi" required autocomplete="current-password">
                        @include('auth.partials.password-toggle', ['target' => 'password'])
                    </div>
                    @error('password') <p class="galat">{{ $message }}</p> @enderror
                </div>

                <label class="cek" style="margin-top: 1rem;">
                    <input type="checkbox" name="remember" value="1" @checked(old('remember'))> Ingat saya di perangkat ini
                </label>

                <button type="submit" class="btn btn-utama btn-blok" style="margin-top: 1.25rem;">Masuk</button>

                <p class="auth-switch">
                    Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
                </p>
            </form>
        </div>
    </section>
</div>
@endsection
