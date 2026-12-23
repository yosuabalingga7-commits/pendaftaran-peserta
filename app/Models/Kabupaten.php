<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kabupaten extends Model
{
    use HasFactory;

    protected $fillable = ['kode', 'nama', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function programs(): HasMany
    {
        return $this->hasMany(Program::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * EVENT LISTENER: Sinkronisasi Otomatis ke Peta
     */
    protected static function booted()
    {
        // 1. Saat Kabupaten Baru Ditambahkan
        static::created(function ($kabupaten) {
            // Otomatis masukkan ke tabel peta dengan status 'proses' (Kuning)
            \App\Models\WilayahKerjasama::updateOrCreate(
                ['nama_kabupaten' => $kabupaten->nama],
                ['status' => 'proses']
            );
        });

        // 2. Saat Nama Kabupaten Diedit (Misal ada salah ketik)
        static::updated(function ($kabupaten) {
            if ($kabupaten->isDirty('nama')) {
                // Ikut ubah nama di tabel peta agar warnanya tidak hilang
                \App\Models\WilayahKerjasama::where('nama_kabupaten', $kabupaten->getOriginal('nama'))
                    ->update(['nama_kabupaten' => $kabupaten->nama]);
            }
        });

        // 3. Saat Kabupaten Dihapus
        static::deleted(function ($kabupaten) {
            // Hapus juga data di tabel peta agar tidak ada data hantu
            \App\Models\WilayahKerjasama::where('nama_kabupaten', $kabupaten->nama)->delete();
        });
    }
}