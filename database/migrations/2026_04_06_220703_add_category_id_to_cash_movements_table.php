<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cash_movements', function (Blueprint $table) {
            $table->foreignId('category_id')
                ->nullable()
                ->after('cash_account_id')
                ->constrained()
                ->nullOnDelete();

            $table->index(['user_id', 'category_id']);
        });
    }

    public function down(): void
    {
        Schema::table('cash_movements', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'category_id']);
            $table->dropConstrainedForeignId('category_id');
        });
    }
};
