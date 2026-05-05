<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableIspPerformance extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('isp_performance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('isp_id')->constrained('isp')->onDelete('cascade');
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
        Schema::dropIfExists('isp_performance');
    }
}
