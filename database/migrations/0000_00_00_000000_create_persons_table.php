<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('persons', function (Blueprint $table) {
            $table->id();
            $table->string('nik')->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('birth_place')->nullable();
            $table->date('birth_date')->nullable();
            $table->enum('gender', ['L', 'P'])->nullable();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->string('religion')->nullable();
            $table->string('education')->nullable();
            $table->string('profession')->nullable();
            $table->enum('marital_status', ['Belum Menikah', 'Menikah', 'Cerai'])->nullable();
            $table->string('nationality')->default('Indonesia');
            $table->string('provinsi')->nullable();
            $table->string('kabupaten')->nullable();
            $table->string('kecamatan')->nullable();
            $table->string('kelurahan')->nullable();
            $table->string('kode_wilayah')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            // Indexing untuk performa query
            $table->index('nik', 'p_nik_idx');
            $table->index(['first_name', 'last_name'], 'p_first_last_idx');
            $table->index(['gender', 'birth_date'], 'p_gender_birth_idx');

        });
    }

    public function down()
    {
        Schema::dropIfExists('persons');
    }
};