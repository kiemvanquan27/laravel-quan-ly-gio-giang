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
        Schema::create('hoc_ky', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nam_hoc_id')->constrained('nam_hoc');
            $table->string('ten_hoc_ky'); // HK1
            $table->integer('thu_tu');
            $table->integer('tuan_bat_dau');
            $table->integer('tuan_ket_thuc');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hoc_kies');
    }
};
