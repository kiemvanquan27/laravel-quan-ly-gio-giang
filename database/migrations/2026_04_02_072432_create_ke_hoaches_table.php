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
       Schema::create('ke_hoach', function (Blueprint $table) {
        $table->id();
        $table->foreignId('nam_hoc_id')->constrained('nam_hoc');
        $table->foreignId('hoc_ky_id')->constrained('hoc_ky');
        $table->enum('trang_thai', ['draft', 'pending', 'approved'])->default('draft');
        $table->date('ngay_duyet')->nullable();
        $table->foreignId('nguoi_duyet')->nullable()->constrained('users');
        $table->text('ghi_chu')->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ke_hoaches');
    }
};
