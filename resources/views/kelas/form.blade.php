@extends('layouts.app')
@php($ubah = $kelas->exists)
@section('title', $ubah ? 'Ubah kelas' : 'Tambah kelas')

@section('content')
<div class="page-head"><div><h1>{{ $ubah ? 'Ubah kelas' : 'Tambah kelas' }}</h1></div></div>

<form method="POST" class="panel panel-isi" action="{{ $ubah ? route('kelas.update', $kelas) : route('kelas.store') }}">
    @csrf
    @if ($ubah) @method('PUT') @endif

    <div class="form-grid">
        <div class="field {{ $errors->has('nama') ? 'salah' : '' }}">
            <label for="nama">Nama kelas</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama', $kelas->nama) }}" placeholder="X IPA 1" required>
            @error('nama') <p class="galat">{{ $message }}</p> @enderror
        </div>
        <div class="field {{ $errors->has('tingkat') ? 'salah' : '' }}">
            <label for="tingkat">Tingkat</label>
            <input type="text" id="tingkat" name="tingkat" value="{{ old('tingkat', $kelas->tingkat) }}" placeholder="X" required>
            @error('tingkat') <p class="galat">{{ $message }}</p> @enderror
        </div>
        <div class="field penuh {{ $errors->has('wali_kelas') ? 'salah' : '' }}">
            <label for="wali_kelas">Wali kelas</label>
            <input type="text" id="wali_kelas" name="wali_kelas" value="{{ old('wali_kelas', $kelas->wali_kelas) }}">
            @error('wali_kelas') <p class="galat">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="form-aksi">
        <button type="submit" class="btn btn-utama">{{ $ubah ? 'Simpan perubahan' : 'Simpan kelas' }}</button>
        <a href="{{ route('kelas.index') }}" class="btn">Batal</a>
    </div>
</form>
@endsection
