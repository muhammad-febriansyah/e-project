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
        Schema::table('expenses', function (Blueprint $table) {
            $table->string('item_name')->nullable()->after('expense_name');
            $table->decimal('quantity', 10, 2)->nullable()->after('description');
            $table->string('unit', 50)->nullable()->after('quantity');
            $table->decimal('unit_price', 15, 2)->nullable()->after('unit');
            $table->text('notes')->nullable()->after('file_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->dropColumn(['item_name', 'quantity', 'unit', 'unit_price', 'notes']);
        });
    }
};
