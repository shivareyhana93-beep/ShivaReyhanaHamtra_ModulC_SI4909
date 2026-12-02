<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// model Tiket terhubung otomatis ke tabel "tikets"
class Tiket extends Model
{
    // kolom yang boleh diisi dari form
    protected $fillable = ['event', 'nama', 'tipe', 'harga', 'kuota', 'benefit'];
}
