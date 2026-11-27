<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoice_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('invoice_log_id')
                ->constrained('invoice_logs')
                ->cascadeOnDelete();

            $table->integer('line_num')->nullable();

            $table->string('item_code')->nullable();
            $table->text('item_description')->nullable();

            $table->decimal('quantity', 18, 4)->default(0);

            $table->string('unit')->nullable();
            $table->string('uom_code')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoice_items');
    }
};
