
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gate_entries', function (Blueprint $table) {
            $table->id();

            $table->string('gate_entry_no', 40)->unique();

            $table->enum('movement_type', ['IN', 'OUT']);
            $table->string('entry_type', 50);
            $table->dateTime('entry_date');

            $table->string('party_code', 50)->nullable();
            $table->string('party_name');

            $table->string('vehicle_number', 30);
            $table->string('driver_name')->nullable();
            $table->string('driver_mobile', 20)->nullable();

            $table->string('document_type', 100)->nullable();
            $table->string('document_number', 100)->nullable();
            $table->date('document_date')->nullable();

            $table->text('remarks')->nullable();

            $table->enum('status', [
                'Draft',
                'Submitted',
                'Approved',
                'Rejected',
                'Exited',
            ])->default('Submitted');

            $table->dateTime('exit_date')->nullable();

            $table->foreignId('exit_verified_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // SAP Business One integration fields
            $table->string('sap_doc_entry', 50)->nullable();
            $table->string('sap_doc_num', 50)->nullable();
            $table->string('sap_sync_status', 30)
                ->default('Pending');
            $table->text('sap_sync_message')->nullable();

            $table->foreignId('created_by')
                ->constrained('users')
                ->noActionOnDelete();
            $table->timestamps();

            $table->index(['movement_type', 'status']);
            $table->index('entry_date');
            $table->index('vehicle_number');
            $table->index('party_name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gate_entries');
    }
};
