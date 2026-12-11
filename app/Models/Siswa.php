<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Siswa extends Model
{
    protected $table = 'siswa';

    protected $fillable = [
        'kelas_id', 'nis', 'nama', 'jenis_kelamin',
        'tanggal_lahir', 'alamat', 'foto',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function nilai(): HasMany
    {
        return $this->hasMany(Nilai::class, 'siswa_id');
    }

    /** URL foto yang bisa dibuka di browser (butuh `php artisan storage:link`). */
    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? asset('storage/'.$this->foto) : null;
    }

    /** Dua huruf awal nama, dipakai saat siswa belum punya foto. */
    public function getInisialAttribute(): string
    {
        $kata = preg_split('/\s+/', trim($this->nama)) ?: [];
        $huruf = collect($kata)->take(2)->map(fn ($k) => Str::upper(Str::substr($k, 0, 1)));

        return $huruf->implode('');
    }
}
