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
        Schema::table('user_sessions', function (Blueprint $table) {
            $table->foreignId('student_id')->nullable()->after('user_id')->constrained()->cascadeOnDelete();
            $table->string('session_token')->nullable()->after('student_id');
            $table->text('device_info')->nullable()->after('session_token');
            $table->string('ip_address')->nullable()->after('device_info');
            $table->timestamp('last_activity')->nullable()->after('ip_address');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_sessions', function (Blueprint $table) {
            $table->dropColumn(['student_id', 'session_token', 'device_info', 'ip_address', 'last_activity']);
        });
    }
};
