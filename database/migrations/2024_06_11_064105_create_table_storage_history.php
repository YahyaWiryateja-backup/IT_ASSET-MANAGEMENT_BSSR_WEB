<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableStorageHistory extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('storage_history', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('departemen_id'); // Referensi ke storage
            $table->decimal('kapasitas');       
            $table->decimal('used');              
            $table->decimal('available');         
            $table->date('tanggal');
            $table->timestamps();

            // Tambahkan foreign key
            $table->foreign('departemen_id')->references('id')->on('storage')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('storage_history');
    }
}
