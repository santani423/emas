<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('roles', function (Blueprint $table) {
            // Tambah kolom kalau belum ada
            if (!Schema::hasColumn('roles', 'school_id')) {
                $table->unsignedBigInteger('school_id')->nullable()->after('guard_name');
            }

            if (!Schema::hasColumn('roles', 'custom_role')) {
                $table->boolean('custom_role')->default(0)->after('school_id');
            }

            if (!Schema::hasColumn('roles', 'editable')) {
                $table->boolean('editable')->default(0)->after('custom_role');
            }
        });
    }

    public function down(): void
    {
        Schema::table('roles', function (Blueprint $table) {
            if (Schema::hasColumn('roles', 'school_id')) {
                $table->dropColumn('school_id');
            }
            if (Schema::hasColumn('roles', 'custom_role')) {
                $table->dropColumn('custom_role');
            }
            if (Schema::hasColumn('roles', 'editable')) {
                $table->dropColumn('editable');
            }
        });
    }
};
