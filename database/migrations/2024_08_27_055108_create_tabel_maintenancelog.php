<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTabelMaintenancelog extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('maintenancelog', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('user');
            $table->string('departemen');
            $table->string('computer_name');
            $table->string('ip_address')->nullable();
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->string('merk')->nullable();
            $table->string('model')->nullable();
            $table->string('sn')->nullable();
            $table->string('sn_status')->nullable();
            $table->string('processor')->nullable();
            $table->string('processor_ghz')->nullable();
            $table->string('processor_status')->nullable();
            $table->string('memory_size')->nullable();
            $table->string('memory_status')->nullable();
            $table->string('harddisk_size')->nullable();
            $table->string('harddisk_status')->nullable();
            $table->string('keyboard_merk')->nullable();
            $table->string('keyboard_sn')->nullable();
            $table->string('keyboard_status')->nullable();
            $table->string('mouse_merk')->nullable();
            $table->string('mouse_sn')->nullable();
            $table->string('mouse_status')->nullable();
            $table->string('monitor_merk')->nullable();
            $table->string('monitor_model')->nullable();
            $table->string('monitor_sn')->nullable();
            $table->string('monitor_status')->nullable();
            $table->string('monitor_size_custom')->nullable();
            $table->string('product_key')->nullable();
            $table->string('coa_label')->nullable();
            $table->string('internet_access')->nullable();
            $table->string('boot')->nullable();
            $table->string('bootdisable')->nullable();
            $table->string('diskclean')->nullable();
            $table->string('antivirus')->nullable();
            $table->string('drive')->nullable();
            $table->string('sticker')->nullable();
            $table->text('keterangan')->nullable();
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
        Schema::dropIfExists('tabel_maintenancelog');
    }
}
