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
    Schema::table('gate_entries', function (Blueprint $table) {
        $table->string('gate_no', 50)->nullable();
    });
}

public function down(): void
{
    Schema::table('gate_entries', function (Blueprint $table) {
        $table->dropColumn('gate_no');
    });
}
};
