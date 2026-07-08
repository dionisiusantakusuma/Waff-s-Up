<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['user_id','kode_order','total_item','total_harga','status','payment'];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
