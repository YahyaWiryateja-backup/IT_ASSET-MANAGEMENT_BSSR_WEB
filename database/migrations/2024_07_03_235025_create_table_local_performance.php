<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableLocalPerformance extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('local_performance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('local_id')->constrained('local')->onDelete('cascade');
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
        Schema::dropIfExists('table_local_performance');
    }
}
