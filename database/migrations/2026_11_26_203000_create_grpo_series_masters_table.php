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
    Schema::create('grpo_series_masters', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('branch_id');
        $table->unsignedBigInteger('series');
        $table->string('status')->default('Active');
        $table->timestamps();

        $table->unique(['branch_id', 'series']);
    });
}

public function down(): void
{
    Schema::dropIfExists('grpo_series_masters');
}
};
