<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('applicants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lowongan_id')->constrained('job_positions')->onDelete('cascade');
            $table->string('nama');
            $table->string('email');
            $table->string('no_telp');
            $table->string('asal_sekolah');
            $table->text('alamat');
            $table->enum('status', ['P', 'A', 'R'])->default('P');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applicants');
    }
};
