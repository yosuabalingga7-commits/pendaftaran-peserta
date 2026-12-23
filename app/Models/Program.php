<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Program extends Model
{
    use HasFactory;

    protected $fillable = [
        'kabupaten_id', 'kode', 'nama', 'deskripsi', 'kuota',
        'tanggal_mulai', 'tanggal_selesai', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    // TAMBAHAN BARU: Memastikan sisa_kuota dan is_open ikut terkirim ke Javascript/View
    protected $appends = ['sisa_kuota', 'is_open'];

    public function kabupaten(): BelongsTo
    {
        return $this->belongsTo(Kabupaten::class);
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function scopeOpen($query)
    {
        $today = now()->toDateString();
        return $query->where('is_active', true)
                     ->where('tanggal_selesai', '>=', $today);
    }

    public function getIsOpenAttribute(): bool
    {
        $today = now()->toDateString();
        return $this->is_active 
            && $this->tanggal_mulai <= $today 
            && $this->tanggal_selesai >= $today;
    }

    public function getSisaKuotaAttribute(): int
    {
        return max(0, $this->kuota - $this->registrations()->where('status', 'diterima')->count());
    }

    /**
     * EVENT LISTENER: Sinkronisasi Otomatis ke Peta
     */
    protected static function booted()
    {
        // 1. Saat Program Baru Dibuat
        static::created(function ($program) {
            if ($program->kabupaten) {
                // Otomatis ubah status peta jadi 'sudah' (Hijau)
                \App\Models\WilayahKerjasama::updateOrCreate(
                    ['nama_kabupaten' => $program->kabupaten->nama],
                    ['status' => 'sudah']
                );
            }
        });

        // 2. Saat Program Dihapus
        static::deleted(function ($program) {
            $kabupatenId = $program->kabupaten_id;
            if ($kabupatenId) {
                // Cek apakah masih ada program lain di kabupaten ini?
                $sisaProgram = \App\Models\Program::where('kabupaten_id', $kabupatenId)->count();
                
                // Jika sudah tidak ada program sama sekali, kembalikan status ke 'proses' (Kuning)
                if ($sisaProgram == 0) {
                    $kabupaten = \App\Models\Kabupaten::find($kabupatenId);
                    if ($kabupaten) {
                        \App\Models\WilayahKerjasama::where('nama_kabupaten', $kabupaten->nama)
                            ->update(['status' => 'proses']);
                    }
                }
            }
        });
    }
}