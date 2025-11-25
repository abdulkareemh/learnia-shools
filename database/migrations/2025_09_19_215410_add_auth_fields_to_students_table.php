<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->string('name')->nullable()->after('user_id');
            $table->string('phone')->unique()->nullable()->after('name');
            $table->boolean('is_phone_verified')->default(false)->after('phone');
            $table->rememberToken()->after('is_phone_verified');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn(['name', 'phone', 'is_phone_verified', 'remember_token']);
        });
    }
};
