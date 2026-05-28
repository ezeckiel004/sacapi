<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('themes', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('identifier')->unique();
            $table->string('bg_page')->default('#FAF8F5');
            $table->string('text_primary')->default('#2C2621');
            $table->string('text_muted')->default('#7D7670');
            $table->string('accent')->default('#BF986B');
            $table->string('accent_hover')->default('#A88056');
            $table->string('card_bg')->default('#FFFFFF');
            $table->string('border')->default('#E5E5E5');
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('themes');
    }
};
