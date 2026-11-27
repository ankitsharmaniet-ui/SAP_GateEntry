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
        Schema::create('delivery_note_logs', function (Blueprint $table) {

            $table->id();

            // Local Gate Entry ID
            $table->foreignId('gate_entry_id')->constrained('gate_entries')->cascadeOnDelete();

            // SAP Delivery Note Details
            $table->unsignedInteger('sap_doc_entry');
            $table->unsignedInteger('delivery_note_number')->nullable();

            // Customer Details
            $table->string('customer_code', 50)->nullable();
            $table->string('customer_name')->nullable();

            // API Status
            $table->string('status', 20)->default('Pending');

            // Error Message
            $table->text('error_message')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_note_logs');
    }
};
