<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_name')->nullable();
            $table->string('keyword')->nullable();
            $table->string('email')->nullable();
            $table->string('address')->nullable();
            $table->string('phone')->nullable();
            $table->text('description')->nullable();
            $table->string('logo')->nullable();
            $table->timestamps();
        });

        DB::table('settings')->insert([
            'site_name' => 'E-project',
            'keyword' => 'manajemen proyek, e-project',
            'email' => 'admin@e-project.test',
            'address' => 'Jl. Contoh No. 1, Jakarta',
            'phone' => '+62-21-1234567',
            'description' => 'Dashboard internal untuk memantau proyek dan keuangan.',
            'logo' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
