<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Step 1: Add new columns
        Schema::table('api_keys', function (Blueprint $table) {
            $table->string('key_hash', 64)->nullable()->after('key');
            $table->string('key_prefix', 12)->nullable()->after('key_hash');
        });

        // Step 2: Migrate existing plain keys to hashed values
        $apiKeys = DB::table('api_keys')->whereNotNull('key')->get();
        foreach ($apiKeys as $apiKey) {
            DB::table('api_keys')->where('id', $apiKey->id)->update([
                'key_hash' => hash('sha256', $apiKey->key),
                'key_prefix' => substr($apiKey->key, 0, 8),
            ]);
        }

        // Step 3: Make key_hash not nullable and add index, drop old key column
        Schema::table('api_keys', function (Blueprint $table) {
            $table->string('key_hash', 64)->nullable(false)->change();
            $table->string('key_prefix', 12)->nullable(false)->change();
            $table->index('key_hash');
        });

        // Step 4: Drop the plain text key column
        Schema::table('api_keys', function (Blueprint $table) {
            $table->dropColumn('key');
        });
    }

    public function down(): void
    {
        Schema::table('api_keys', function (Blueprint $table) {
            $table->string('key', 64)->nullable()->after('name');
        });

        Schema::table('api_keys', function (Blueprint $table) {
            $table->dropIndex(['key_hash']);
            $table->dropColumn(['key_hash', 'key_prefix']);
        });
    }
};
