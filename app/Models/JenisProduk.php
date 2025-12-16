<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisProduk extends Model
{
    public function produk() {
    return $this->hasMany(Produk::class);
}

}