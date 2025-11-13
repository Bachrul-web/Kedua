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
        Schema::create('kaling_data', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('periode', 7);
            $table->unsignedInteger('jumlah_penduduk');
            $table->unsignedInteger('jumlah_kk');
            $table->unsignedInteger('laki_laki');
            $table->unsignedInteger('perempuan');
            $table->unsignedInteger('meninggal');
            $table->unsignedInteger('disabilitas');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kaling_data');
    }
};
