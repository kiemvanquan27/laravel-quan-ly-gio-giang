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
        Schema::create('tieu_chi_giam_tru', function (Blueprint $table) {
            $table->id();
            $table->string('ten_tieu_chi');
            $table->string('loai_ap_dung')->nullable();
            $table->enum('kieu_giam', ['phan_tram', 'so_gio']);
            $table->decimal('gia_tri', 5, 2);
            $table->text('mo_ta')->nullable();
            $table->boolean('trang_thai')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tieu_chi_giam_trus');
    }
};
