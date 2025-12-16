<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    public function jenisProduk() {
    return $this->belongsTo(JenisProduk::class);
}

}