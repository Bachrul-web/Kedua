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
        Schema::create('pkk_data', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('periode', 7);
            $table->unsignedInteger('ibu_hamil');
            $table->unsignedInteger('lansia');
            $table->unsignedInteger('balita');
            $table->unsignedInteger('remaja');
            $table->unsignedInteger('pengelolaan_sampah');
            $table->unsignedInteger('umkm');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pkk_data');
    }
};
