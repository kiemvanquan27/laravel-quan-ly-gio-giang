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
        Schema::create('dinh_muc_giang_day', function (Blueprint $table) {
        $table->id();
        $table->foreignId('loai_giang_vien_id')->constrained('loai_giang_vien');
        $table->foreignId('nam_hoc_id')->constrained('nam_hoc');
        $table->integer('dinh_muc_chuan');
        $table->integer('gio_toi_da')->nullable();
        $table->text('ghi_chu')->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dinh_muc_giang_days');
    }
};
