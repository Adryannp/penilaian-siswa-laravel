@if (session('success'))
    <div class="alert alert-sukses" role="status">{{ session('success') }}</div>
@endif
@if (session('warning'))
    <div class="alert alert-peringatan" role="alert">{{ session('warning') }}</div>
@endif
@if (session('error'))
    <div class="alert alert-galat" role="alert">{{ session('error') }}</div>
@endif
@if ($errors->any())
    <div class="alert alert-galat" role="alert">Ada isian yang perlu diperbaiki. Lihat pesan di bawah kolom yang bertanda merah.</div>
@endif
