<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('participants', 'gender')) {
            Schema::table('participants', function (Blueprint $table) {
                $table->string('gender')->nullable()->after('name');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('participants', 'gender')) {
            Schema::table('participants', function (Blueprint $table) {
                $table->dropColumn('gender');
            });
        }
    }
};
