@extends('layouts.app')
@php($ubah = $siswa->exists)
@section('title', $ubah ? 'Ubah siswa' : 'Tambah siswa')

@section('content')
<div class="page-head">
    <div>
        <h1>{{ $ubah ? 'Ubah data siswa' : 'Tambah siswa' }}</h1>
        <p>{{ $ubah ? $siswa->nama : 'Isi identitas siswa dan pilih kelasnya.' }}</p>
    </div>
</div>

<form method="POST" enctype="multipart/form-data" class="panel panel-isi"
      action="{{ $ubah ? route('siswa.update', $siswa) : route('siswa.store') }}">
    @csrf
    @if ($ubah) @method('PUT') @endif

    <div class="form-grid">
        <div class="field {{ $errors->has('nis') ? 'salah' : '' }}">
            <label for="nis">NIS</label>
            <input type="text" id="nis" name="nis" value="{{ old('nis', $siswa->nis) }}" required>
            @error('nis') <p class="galat">{{ $message }}</p> @enderror
        </div>

        <div class="field {{ $errors->has('nama') ? 'salah' : '' }}">
            <label for="nama">Nama lengkap</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama', $siswa->nama) }}" required>
            @error('nama') <p class="galat">{{ $message }}</p> @enderror
        </div>

        <div class="field {{ $errors->has('kelas_id') ? 'salah' : '' }}">
            <label for="kelas_id">Kelas</label>
            <select id="kelas_id" name="kelas_id" required>
                <option value="">Pilih kelas</option>
                @foreach ($daftarKelas as $k)
                    <option value="{{ $k->id }}" @selected(old('kelas_id', $siswa->kelas_id) == $k->id)>{{ $k->nama }}</option>
                @endforeach
            </select>
            @error('kelas_id') <p class="galat">{{ $message }}</p> @enderror
        </div>

        <div class="field {{ $errors->has('jenis_kelamin') ? 'salah' : '' }}">
            <label for="jenis_kelamin">Jenis kelamin</label>
            <select id="jenis_kelamin" name="jenis_kelamin" required>
                <option value="">Pilih</option>
                <option value="L" @selected(old('jenis_kelamin', $siswa->jenis_kelamin) === 'L')>Laki-laki</option>
                <option value="P" @selected(old('jenis_kelamin', $siswa->jenis_kelamin) === 'P')>Perempuan</option>
            </select>
            @error('jenis_kelamin') <p class="galat">{{ $message }}</p> @enderror
        </div>

        <div class="field {{ $errors->has('tanggal_lahir') ? 'salah' : '' }}">
            <label for="tanggal_lahir">Tanggal lahir</label>
            <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', $siswa->tanggal_lahir?->format('Y-m-d')) }}">
            @error('tanggal_lahir') <p class="galat">{{ $message }}</p> @enderror
        </div>

        <div class="field {{ $errors->has('foto') ? 'salah' : '' }}">
            <label for="foto">Foto siswa</label>
            @if ($siswa->foto_url)
                <div class="foto-sekarang">
                    <img class="avatar" src="{{ $siswa->foto_url }}" alt="Foto {{ $siswa->nama }}">
                    <label class="cek"><input type="checkbox" name="hapus_foto" value="1"> Hapus foto ini</label>
                </div>
            @endif
            <input type="file" id="foto" name="foto" accept="image/png,image/jpeg,image/webp">
            <p class="bantu">JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
            @error('foto') <p class="galat">{{ $message }}</p> @enderror
        </div>

        <div class="field penuh {{ $errors->has('alamat') ? 'salah' : '' }}">
            <label for="alamat">Alamat</label>
            <input type="text" id="alamat" name="alamat" value="{{ old('alamat', $siswa->alamat) }}">
            @error('alamat') <p class="galat">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="form-aksi">
        <button type="submit" class="btn btn-utama">{{ $ubah ? 'Simpan perubahan' : 'Simpan siswa' }}</button>
        <a href="{{ $ubah ? route('siswa.show', $siswa) : route('siswa.index') }}" class="btn">Batal</a>
    </div>
</form>
@endsection
