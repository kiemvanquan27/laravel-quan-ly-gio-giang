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
       Schema::create('phan_cong', function (Blueprint $table) {
        $table->id();
        $table->foreignId('giang_vien_id')->constrained('giang_vien');
        $table->foreignId('mon_hoc_id')->constrained('mon_hoc');
        $table->foreignId('ke_hoach_id')->constrained('ke_hoach');
        $table->foreignId('khoa_hoc_id')->constrained('khoa_hoc');
        $table->integer('so_gio');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('phan_congs');
    }
};
