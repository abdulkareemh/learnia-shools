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
            $table->boolean('is_active')->default(true)->after('is_phone_verified');
            $table->enum('account_status', ['active', 'inactive', 'suspended', 'banned'])->default('active')->after('is_active');
            $table->timestamp('last_login_at')->nullable()->after('account_status');
        });

        Schema::table('teachers', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('user_id');
            $table->boolean('is_approved')->default(false)->after('is_active');
            $table->enum('account_status', ['active', 'inactive', 'suspended', 'pending_approval'])->default('pending_approval')->after('is_approved');
            $table->timestamp('last_login_at')->nullable()->after('account_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn(['is_active', 'account_status', 'last_login_at']);
        });

        Schema::table('teachers', function (Blueprint $table) {
            $table->dropColumn(['is_active', 'is_approved', 'account_status', 'last_login_at']);
        });
    }
};
