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
        Schema::create('gv_giam_tru', function (Blueprint $table) {
        $table->id();
        $table->foreignId('giang_vien_id')->constrained('giang_vien');
        $table->foreignId('tieu_chi_id')->constrained('tieu_chi_giam_tru');
        $table->foreignId('nam_hoc_id')->constrained('nam_hoc');
        $table->text('ghi_chu')->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gv_giam_trus');
    }
};
