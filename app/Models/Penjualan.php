<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    //

    protected $table = 'penjualan';
    protected $primaryKey = 'PenjualanID';
    protected $guarded = [];
    public $timestamps = true;

        protected $fillable = ['no_pelanggan', 'tanggal_penjualan'];

    protected $casts = [
        'no_pelanggan' => 'integer',
        'tanggal_penjualan' => 'date:d-m-Y',
    ];

    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class, 'no_penjualan');
    }
}

