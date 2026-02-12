<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('pelanggan', function (Blueprint $table) {
            $table->id('PelangganID');
            $table->integer('no_pelanggan');
            $table->string('nama_pelanggan');
            $table->text('alamat');
            $table->timestamps();
        });
    }
};
