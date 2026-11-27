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
        Schema::create('gate_entry_items', function (Blueprint $table) {
        $table->id();

        $table->foreignId('gate_entry_id')
            ->constrained('gate_entries')
            ->cascadeOnDelete();

        $table->unsignedInteger('doc_entry');
        $table->unsignedInteger('line_num')->default(0);

        $table->string('item_code', 100);
        $table->string('item_name', 255);

        $table->decimal('quantity', 18, 4);
        $table->decimal('update_quantity', 18, 4)->default(0);

        $table->string('status', 30)->default('Pending');

        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gate_entry_items');
    }
};
