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
        Schema::create('ke_hoach_khoa_hoc', function (Blueprint $table) {
        $table->id();
        $table->foreignId('ke_hoach_id')->constrained('ke_hoach')->cascadeOnDelete();
        $table->foreignId('khoa_hoc_id')->constrained('khoa_hoc');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ke_hoach_khoa_hocs');
    }
};
