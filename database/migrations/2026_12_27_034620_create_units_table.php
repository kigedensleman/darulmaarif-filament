<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // yayasan, paud, mdtu, mts
            $table->string('domain')->unique(); // darulmaarif.biz.id, paud.darulmaarif.biz.id, dll
            $table->string('name');
            $table->string('short_name')->nullable();
            $table->enum('scope', ['foundation', 'unit'])->default('unit');
            $table->string('theme_color', 20)->default('#0f766e');
            $table->string('logo')->nullable();
            $table->string('hero_image')->nullable();
            $table->string('phone')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->string('smart_unit_code')->nullable(); // mapping ke smart.darulmaarif.biz.id
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};