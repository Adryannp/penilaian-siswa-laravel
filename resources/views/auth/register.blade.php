@extends('layouts.polos')
@section('title', 'Daftar Akun')

@section('content')
<div class="masuk">
    @include('auth.partials.panel-kiri')

    <section class="masuk-kanan">
        <div class="auth-theme-pos">
            @include('partials.theme-toggle', ['compact' => true])
        </div>
        <div class="auth-card">
            <form class="masuk-form" method="POST" action="{{ route('register.attempt') }}">
                @csrf
                <h2>Daftar Akun Baru</h2>
                <p class="muted">Lengkapi data di bawah untuk membuat akun guru.</p>

                <div class="field {{ $errors->has('name') ? 'salah' : '' }}">
                    <label for="name">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required autofocus autocomplete="name">
                    @error('name') <p class="galat">{{ $message }}</p> @enderror
                </div>

                <div class="field {{ $errors->has('email') ? 'salah' : '' }}">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@sekolah.sch.id" required autocomplete="email">
                    @error('email') <p class="galat">{{ $message }}</p> @enderror
                </div>

                <div class="field {{ $errors->has('password') ? 'salah' : '' }}">
                    <label for="password">Kata Sandi</label>
                    <div class="password-wrap">
                        <input type="password" id="password" name="password" placeholder="Minimal 6 karakter" required autocomplete="new-password">
                        @include('auth.partials.password-toggle', ['target' => 'password'])
                    </div>
                    @error('password') <p class="galat">{{ $message }}</p> @enderror
                </div>

                <div class="field {{ $errors->has('password_confirmation') ? 'salah' : '' }}">
                    <label for="password_confirmation">Konfirmasi Kata Sandi</label>
                    <div class="password-wrap">
                        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi kata sandi" required autocomplete="new-password">
                        @include('auth.partials.password-toggle', ['target' => 'password_confirmation'])
                    </div>
                    @error('password_confirmation') <p class="galat">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="btn btn-utama btn-blok" style="margin-top: 1.35rem;">Daftar Akun</button>

                <p class="auth-switch">
                    Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
                </p>
            </form>
        </div>
    </section>
</div>
@endsection
