<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fotografers', function (Blueprint $table) {
            $table->string('foto')->nullable()->after('status_ketersediaan');
        });
    }

    public function down(): void
    {
        Schema::table('fotografers', function (Blueprint $table) {
            $table->dropColumn('foto');
        });
    }
};