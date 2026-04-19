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
       Schema::create('nam_hoc_khoa_hoc', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nam_hoc_id')->constrained('nam_hoc');
            $table->foreignId('khoa_hoc_id')->constrained('khoa_hoc');
            $table->integer('hoc_ky_hien_tai');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nam_hoc_khoa_hocs');
    }
};
