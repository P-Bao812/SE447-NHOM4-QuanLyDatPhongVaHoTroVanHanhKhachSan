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
        //
        Schema::create('san_pham_minibar', function (Blueprint $table) {
            $table->id();
            $table->string('tenSanPham');
            $table->bigInteger('donGia');
            $table->string('donViTinh', 20);
            $table->string('trangThai', 20);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
        Schema::dropIfExists('san_pham_minibar');
    }
};
