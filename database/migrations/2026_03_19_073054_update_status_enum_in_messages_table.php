<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Add 'read' and 'played' to the status enum in messages table.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE messages MODIFY COLUMN status ENUM('pending', 'sending', 'sent', 'delivered', 'read', 'played', 'failed') DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE messages MODIFY COLUMN status ENUM('pending', 'sending', 'sent', 'delivered', 'failed') DEFAULT 'pending'");
    }
};
