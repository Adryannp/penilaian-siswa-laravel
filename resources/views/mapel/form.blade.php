@extends('layouts.app')
@php($ubah = $mapel->exists)
@section('title', $ubah ? 'Ubah mata pelajaran' : 'Tambah mata pelajaran')

@section('content')
<div class="page-head"><div><h1>{{ $ubah ? 'Ubah mata pelajaran' : 'Tambah mata pelajaran' }}</h1></div></div>

<form method="POST" class="panel panel-isi" action="{{ $ubah ? route('mapel.update', $mapel) : route('mapel.store') }}">
    @csrf
    @if ($ubah) @method('PUT') @endif

    <div class="form-grid">
        <div class="field {{ $errors->has('kode') ? 'salah' : '' }}">
            <label for="kode">Kode</label>
            <input type="text" id="kode" name="kode" value="{{ old('kode', $mapel->kode) }}" placeholder="MTK" required>
            @error('kode') <p class="galat">{{ $message }}</p> @enderror
        </div>
        <div class="field {{ $errors->has('kkm') ? 'salah' : '' }}">
            <label for="kkm">KKM</label>
            <input type="number" id="kkm" name="kkm" value="{{ old('kkm', $mapel->kkm) }}" min="0" max="100" required>
            <p class="bantu">Nilai akhir di bawah KKM ditandai perlu remedial.</p>
            @error('kkm') <p class="galat">{{ $message }}</p> @enderror
        </div>
        <div class="field penuh {{ $errors->has('nama') ? 'salah' : '' }}">
            <label for="nama">Nama mata pelajaran</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama', $mapel->nama) }}" required>
            @error('nama') <p class="galat">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="form-aksi">
        <button type="submit" class="btn btn-utama">{{ $ubah ? 'Simpan perubahan' : 'Simpan mata pelajaran' }}</button>
        <a href="{{ route('mapel.index') }}" class="btn">Batal</a>
    </div>
</form>
@endsection
