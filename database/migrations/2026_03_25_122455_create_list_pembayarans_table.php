<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateListPembayaransTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('list_pembayarans', function (Blueprint $table) {
            $table->id('list_pembayaran_id');
            $table->integer('user_id');
            $table->string('jumlah_bayar');
            $table->string('status');
            $table->date('tanggal_bayar');
            $table->string('minggu');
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
        Schema::dropIfExists('list_pembayarans');
    }
}
