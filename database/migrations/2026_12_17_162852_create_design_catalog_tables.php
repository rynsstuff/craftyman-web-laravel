<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('apparel_styles', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('name', 100);
            $table->unsignedInteger('price');
            $table->string('model', 100);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('apparel_colors', function (Blueprint $table) {
            $table->id();
            $table->string('name', 60)->unique();
            $table->string('hex', 7);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('design_fonts', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80)->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('design_fills', function (Blueprint $table) {
            $table->id();
            $table->string('hex', 7)->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('design_fills');
        Schema::dropIfExists('design_fonts');
        Schema::dropIfExists('apparel_colors');
        Schema::dropIfExists('apparel_styles');
    }
};