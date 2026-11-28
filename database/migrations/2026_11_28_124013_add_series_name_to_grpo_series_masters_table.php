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
    Schema::table('grpo_series_masters', function (Blueprint $table) {
        $table->string('SeriesName')->nullable()->after('series');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('grpo_series_masters', function (Blueprint $table) {
        $table->dropColumn('SeriesName');
    });
    }
};
