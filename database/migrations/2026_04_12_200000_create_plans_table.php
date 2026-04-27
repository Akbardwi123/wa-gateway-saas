<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');           // Free, Pro, Enterprise
            $table->string('slug')->unique(); // free, pro, enterprise
            $table->unsignedBigInteger('price')->default(0); // Harga per bulan (Rupiah)
            $table->integer('max_devices')->default(1);          // -1 = unlimited
            $table->integer('max_messages_per_month')->default(100); // -1 = unlimited
            $table->integer('max_api_keys')->default(1);         // -1 = unlimited
            $table->json('features')->nullable();  // List fitur untuk ditampilkan di UI
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
