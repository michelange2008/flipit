<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('cartes')->where('difficulty', 'medium')->update(['difficulty' => 'hard']);
        Schema::table('cartes', function (Blueprint $table): void {
            $table->string('difficulty', 12)->default('hard')->change();
        });
    }

    public function down(): void
    {
        Schema::table('cartes', function (Blueprint $table): void {
            $table->string('difficulty', 12)->default('medium')->change();
        });
    }
};
