<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoice_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('gate_entry_id')
                ->constrained('gate_entries')
                ->cascadeOnDelete();

            $table->integer('sap_doc_entry');
            $table->integer('invoice_number')->nullable();

            $table->string('customer_code')->nullable();
            $table->string('customer_name')->nullable();

            $table->date('doc_date')->nullable();

            $table->string('status')->default('SAVED');
            $table->text('error_message')->nullable();

            $table->timestamps();

            $table->unique(
                ['gate_entry_id', 'sap_doc_entry'],
                'invoice_gate_entry_doc_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoice_logs');
    }
};
