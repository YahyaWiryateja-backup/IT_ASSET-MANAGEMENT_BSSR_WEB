<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableCctvPerformance extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cctv_performance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cctv_id')->constrained('cctv')->onDelete('cascade');
            $table->dateTime('start_date')->nullable();
            $table->string('status');
            $table->string('keterangan')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cctv_performance');
    }
}
