<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableAsset extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('asset', function (Blueprint $table) {
            $table->id();
            $table->string('no_asset');
            $table->string('kode_sn');
            $table->string('nama_barang');
            $table->string('jenis');
            $table->string('status');
            $table->string('user');
            $table->string('opu');
            $table->string('lokasi');
            $table->string('departemen');
            $table->date('tanggal');
            $table->string('created_by_user_id');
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
        Schema::dropIfExists('asset');
    }
}
