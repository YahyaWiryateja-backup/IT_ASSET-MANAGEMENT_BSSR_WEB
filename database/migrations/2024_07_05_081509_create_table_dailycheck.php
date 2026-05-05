<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableDailycheck extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dailycheck', function (Blueprint $table) {
            $table->id();
            $table->string('server');
            $table->string('kebersihan');
            $table->string('update_network_layout');
            $table->string('update_wiring_diagram');
            $table->string('update_rack_server_layout');
            $table->string('update_peripheral_layout');
            $table->string('keterangan');
            $table->date('tanggal');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('dailycheck');
    }
}
