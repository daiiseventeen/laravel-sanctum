<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'nama_event', 'deskripsi', 'lokasi', 'tanggal_mulai', 'tanggal_selesai',
        'harga_mulai', 'kategori', 'gambar'
    ];

    public function Tiket()
    {
        return $this->hasMany(Tiket::class);
    }
}

