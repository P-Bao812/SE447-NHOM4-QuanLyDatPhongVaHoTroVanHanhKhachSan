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
        $tableName = Schema::hasTable('phong') ? 'phong' : (Schema::hasTable('Phong') ? 'Phong' : 'phong');

        Schema::table($tableName, function (Blueprint $table) use ($tableName) {
            if (!Schema::hasColumn($tableName, 'hinhAnh')) {
                $table->string('hinhAnh', 500)->nullable()->after('tenPhong');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tableName = Schema::hasTable('phong') ? 'phong' : (Schema::hasTable('Phong') ? 'Phong' : 'phong');

        Schema::table($tableName, function (Blueprint $table) use ($tableName) {
            if (Schema::hasColumn($tableName, 'hinhAnh')) {
                $table->dropColumn('hinhAnh');
            }
        });
    }
};
