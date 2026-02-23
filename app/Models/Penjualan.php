<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{

    protected $table = 'penjualan';
    protected $primaryKey = 'PenjualanID';
        protected $fillable = [
            'no_pelanggan', 
            'tanggal_penjualan'
        ];
}

