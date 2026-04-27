<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('xendit_invoice_id')->nullable()->after('status');
            $table->text('xendit_invoice_url')->nullable()->after('xendit_invoice_id');
            $table->string('xendit_external_id')->nullable()->after('xendit_invoice_url');
            $table->string('xendit_payment_method')->nullable()->after('xendit_external_id');
            $table->string('xendit_payment_channel')->nullable()->after('xendit_payment_method');
            $table->timestamp('paid_at')->nullable()->after('xendit_payment_channel');

            $table->index('xendit_external_id');
            $table->index('xendit_invoice_id');
        });

        // Change status enum to include 'paid' and 'expired'
        // Using raw SQL since Laravel doesn't support altering enums easily
        DB::statement("ALTER TABLE payments MODIFY COLUMN status ENUM('pending', 'paid', 'confirmed', 'rejected', 'expired') DEFAULT 'pending'");
    }

    public function down(): void
    {
        // Revert status enum
        DB::statement("ALTER TABLE payments MODIFY COLUMN status ENUM('pending', 'confirmed', 'rejected') DEFAULT 'pending'");

        Schema::table('payments', function (Blueprint $table) {
            $table->dropIndex(['xendit_external_id']);
            $table->dropIndex(['xendit_invoice_id']);

            $table->dropColumn([
                'xendit_invoice_id',
                'xendit_invoice_url',
                'xendit_external_id',
                'xendit_payment_method',
                'xendit_payment_channel',
                'paid_at',
            ]);
        });
    }
};
