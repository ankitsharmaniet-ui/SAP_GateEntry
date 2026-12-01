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
       Schema::create('gate_entry_grpos', function (Blueprint $table) {
    $table->id();

    $table->foreignId('gate_entry_id')
        ->constrained('gate_entries')
        ->cascadeOnDelete();

    // SAP GRPO document details
    $table->integer('sap_doc_entry')->nullable();
    $table->integer('sap_doc_num')->nullable();

    // Original Purchase Order
    $table->integer('po_doc_entry')->nullable();
    $table->integer('po_doc_num')->nullable();

    $table->string('status')->default('Pending');

    // Full SAP request and response
    $table->longText('request_payload')->nullable();
    $table->longText('response_payload')->nullable();
    $table->longText('error_message')->nullable();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gate_entry_grpos');
    }
};
