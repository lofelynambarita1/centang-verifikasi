<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prinsips', function (Blueprint $table): void {
            $table->id();
            $table->unsignedTinyInteger('principle_number');
            $table->string('principle_title');
            $table->string('criteria_code');
            $table->string('criteria_title');
            $table->string('indicator_code');
            $table->string('indicator_title');
            $table->text('parameters');
            $table->string('metode_verifikasi')->default('Tinjauan Dokumen, Wawancara, Observasi');
            $table->string('ruang_lingkup')->default('hulu')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prinsips');
    }
};
