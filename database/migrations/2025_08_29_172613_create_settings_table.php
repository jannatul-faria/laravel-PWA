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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('app_name')->default('My Laravel PWA');
            $table->string('short_name')->default('LaravelPWA');
            $table->string('start_url')->default('/');
            $table->string('display')->default('standalone'); 
            $table->string('background_color')->default('#ffffff');
            $table->string('theme_color')->default('#0d6efd');
            $table->string('orientation')->default('portrait');
            $table->string('status_bar')->default('black');
            // Uploaded icon paths (stored in /storage/app/public/icons)
            $table->string('icon_192')->nullable();
            $table->string('icon_512')->nullable();
            // Versioning for cache busting
            $table->string('pwa_version')->default('1');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
