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
        Schema::create('delivery_note_items', function (Blueprint $table) {

            $table->id();

            // Parent Delivery Note Log
            $table->foreignId('delivery_note_log_id')
                ->constrained('delivery_note_logs')
                ->cascadeOnDelete();

            // SAP Item Details
            $table->unsignedInteger('line_num')->nullable();
            $table->string('item_code', 100);
            $table->text('item_name')->nullable();

            $table->decimal('quantity', 18, 4)->default(0);

            $table->string('unit', 50)->nullable();
            $table->string('uom_code', 50)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_note_items');
    }
};
