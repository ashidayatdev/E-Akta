<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('birth_certificates', function (Blueprint $table) {
            $table->id();
            $table->string('certificate_number')->unique()->nullable();
            $table->string('registration_number')->unique()->nullable();
            $table->string('phone_parent')->nullable();
            $table->string('email_parent')->nullable();
            
            // Relationships dengan persons
            $table->foreignId('baby_id')->constrained('persons');
            $table->foreignId('father_id')->constrained('persons');
            $table->foreignId('mother_id')->constrained('persons');
            $table->foreignId('reporter_id')->constrained('persons');
            $table->foreignId('witness1_id')->constrained('persons');
            $table->foreignId('witness2_id')->constrained('persons');
            
            // Birth details - data spesifik event kelahiran
            $table->enum('birth_location_type', ['RS', 'PUSKESMAS', 'KLINIK', 'RUMAH', 'LAINNYA']);
            $table->string('birth_location_name');
            $table->string('birth_address')->nullable();
            $table->date('birth_date');
            $table->time('birth_time');
            $table->enum('birth_type', ['TUNGGAL', 'KEMBAR_2', 'KEMBAR_3', 'LAINNYA']);
            $table->integer('birth_order');
            $table->enum('birth_assistant', ['DOKTER', 'BIDAN', 'PERAWAT', 'DUKUN', 'LAINNYA']);
            $table->string('birth_assistant_name')->nullable();
            $table->decimal('baby_weight', 5, 2);
            $table->decimal('baby_length', 5, 2);
            $table->text('additional_notes')->nullable();
            
            // Status workflow
            $table->enum('status', [
                'PERMOHONAN', 'REVISI', 'DISETUJUI', 'DITOLAK', 'SELESAI'
            ])->default('PERMOHONAN');
            
            $table->text('rejection_reason')->nullable();
            $table->text('revision_notes')->nullable();
            
            // Metadata
            $table->foreignId('submitted_by')->constrained('users');
            $table->foreignId('processed_by')->nullable()->constrained('users');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexing untuk performa
            $table->index('certificate_number', 'bc_cert_no_idx');
            $table->index('registration_number', 'bc_reg_no_idx');
            $table->index('status', 'bc_status_idx');
            $table->index('birth_date', 'bc_birth_date_idx');
            $table->index(['father_id', 'mother_id'], 'bc_parents_idx');
            $table->index('submitted_by', 'bc_submitted_idx');
            $table->index(['status', 'created_at'], 'bc_status_created_idx');
        });
    }

    public function down()
    {
        Schema::dropIfExists('birth_certificates');
    }
};