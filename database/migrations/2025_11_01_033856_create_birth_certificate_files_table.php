<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('birth_certificate_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('birth_certificate_id')->constrained()->onDelete('cascade');
            $table->string('birth_certificate_path')->nullable();
            $table->string('ktp_parent_path')->nullable();
            $table->string('ktp_witness_path')->nullable();
            $table->string('kartu_keluarga_path')->nullable();
            $table->string('buku_nikah_1_path')->nullable();
            $table->string('buku_nikah_2_path')->nullable();
            $table->string('other_document_path')->nullable();
            
            $table->timestamps();
            $table->index('birth_certificate_id', 'bcf_certificate_idx');
        });
    }

    public function down()
    {
        Schema::dropIfExists('birth_certificate_files');
    }
};