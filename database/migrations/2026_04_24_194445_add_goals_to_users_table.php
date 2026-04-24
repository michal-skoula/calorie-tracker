<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->integer('daily_calorie_goal')->nullable()->after('password');
            $table->integer('daily_protein_goal')->nullable()->after('daily_calorie_goal');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['daily_calorie_goal', 'daily_protein_goal']);
        });
    }
};
