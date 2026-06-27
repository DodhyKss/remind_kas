<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePemasukanKasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pemasukan_kas', function (Blueprint $table) {
            $table->id('pemasukan_kas_id');
            $table->integer('bayar_kas_id')->nullable();
            $table->string('jenis_pemasukan');
            $table->string('jumlah_pemasukan');
            $table->date('tanggal_pemasukan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pemasukan_kas');
    }
}
