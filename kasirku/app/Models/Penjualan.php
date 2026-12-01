<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $fillable = ['no_nota', 'total', 'bayar', 'kembali'];

    public function items()
    {
        return $this->hasMany(PenjualanItem::class);
    }
}
