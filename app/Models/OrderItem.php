<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = ['order_id','stok_id','qty','harga'];

    public function stok()
    {
        return $this->belongsTo(Stok::class);
    }
}

