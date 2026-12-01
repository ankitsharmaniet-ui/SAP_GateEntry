
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gate_entry_attachments', function (Blueprint $table) {
            $table->id();

          $table->foreignId('gate_entry_id')
    ->constrained('gate_entries')
    ->cascadeOnDelete();

            $table->string('file_path');
            $table->string('file_name')->nullable();
            $table->string('file_type')->nullable();

           $table->foreignId('uploaded_by')
    ->constrained('users')
    ->noActionOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gate_entry_attachments');
    }
};
