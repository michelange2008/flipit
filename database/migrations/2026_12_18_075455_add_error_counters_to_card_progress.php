<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('card_progress', function (Blueprint $table): void {
            $table->unsignedInteger('answer_count')->default(0);
            $table->unsignedInteger('error_count')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('card_progress', function (Blueprint $table): void {
            $table->dropColumn(['answer_count', 'error_count']);
        });
    }
};
