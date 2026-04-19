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
        Schema::create('mon_hoc', function (Blueprint $table) {
        $table->id();
        $table->string('ma_mon');
        $table->string('ten_mon');
        $table->integer('tin_chi');
        $table->integer('tin_chi_lt')->nullable();
        $table->integer('tin_chi_th')->nullable();
        $table->integer('gio_lt')->nullable();
        $table->integer('gio_th')->nullable();
        $table->string('loai_mon');
        $table->foreignId('khoa_id')->constrained('khoa');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mon_hocs');
    }
};
