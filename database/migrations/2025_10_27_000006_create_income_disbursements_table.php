<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('income_disbursements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->onDelete('cascade');

            // Detail Pemasukan (same as progress)
            $table->string('item_name');
            $table->text('description')->nullable();
            $table->decimal('quantity', 10, 2);
            $table->string('unit', 50);
            $table->decimal('unit_price', 15, 2);
            $table->decimal('amount', 15, 2);

            // Sumber & Pembayaran
            $table->date('income_date');
            $table->string('payment_method', 50)->nullable();
            $table->string('income_source')->nullable();
            $table->enum('status', ['pending', 'received'])->default('received');

            // Dokumen & Catatan
            $table->string('file_path')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();

            // Indexes
            $table->index('project_id');
            $table->index('income_date');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('income_disbursements');
    }
};

