<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'tikets_id', 'jumlah', 'total_harga', 'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function Tiket()
    {
        return $this->belongsTo(Tiket::class);
    }
}
