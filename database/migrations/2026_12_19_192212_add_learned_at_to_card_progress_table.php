<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('card_progress', function (Blueprint $table): void {
            $table->timestamp('learned_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('card_progress', function (Blueprint $table): void {
            $table->dropColumn('learned_at');
        });
    }
};
