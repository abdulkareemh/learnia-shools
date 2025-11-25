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
        Schema::create('videos', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('file_path')->nullable();
            $table->string('thumbnail_url')->nullable();
            $table->string('path_master')->nullable();
            $table->string('path_hls')->nullable();
            $table->string('hls_path')->nullable();
            $table->unsignedInteger('duration')->nullable();
            $table->boolean('is_processed')->default(false);
            $table->boolean('is_encrypted')->default(true);
            $table->string('drm_level', 50)->nullable();
            $table->json('extra')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('videos');
    }
};
