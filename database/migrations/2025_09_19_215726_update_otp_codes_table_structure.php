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
        Schema::table('otp_codes', function (Blueprint $table) {
            // Drop columns that don't match our needs
            if (Schema::hasColumn('otp_codes', 'attempts')) {
                $table->dropColumn('attempts');
            }
            if (Schema::hasColumn('otp_codes', 'consumed')) {
                $table->dropColumn('consumed');
            }

            // Add missing columns
            if (!Schema::hasColumn('otp_codes', 'is_used')) {
                $table->boolean('is_used')->default(false);
            }
            if (!Schema::hasColumn('otp_codes', 'phone')) {
                $table->string('phone')->after('id');
            }
            if (!Schema::hasColumn('otp_codes', 'code')) {
                $table->string('code', 6)->after('phone');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('otp_codes', function (Blueprint $table) {
            $table->dropColumn(['is_used']);
            $table->integer('attempts')->nullable();
            $table->boolean('consumed')->default(false);
        });
    }
};
