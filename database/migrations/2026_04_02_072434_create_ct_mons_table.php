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
        Schema::create('ct_mon', function (Blueprint $table) {
        $table->id();
        $table->foreignId('chuong_trinh_id')->constrained('chuong_trinh');
        $table->foreignId('mon_hoc_id')->constrained('mon_hoc');
        $table->integer('hoc_ky');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ct_mons');
    }
};
