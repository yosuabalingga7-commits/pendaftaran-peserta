<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WilayahKerjasama extends Model
{
    use HasFactory;

    protected $table = 'wilayah_kerjasamas';
    
    protected $fillable = [
        'nama_kabupaten',
        'status'
    ];
}