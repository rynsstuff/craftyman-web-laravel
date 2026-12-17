<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('designs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('code', 40)->nullable()->unique();
            $table->string('name', 120);
            $table->foreignId('apparel_style_id')->nullable()->constrained('apparel_styles')->nullOnDelete();
            $table->foreignId('apparel_color_id')->nullable()->constrained('apparel_colors')->nullOnDelete();
            $table->foreignId('print_method_id')->nullable()->constrained('print_methods')->nullOnDelete();
            $table->unsignedInteger('quantity')->default(25);
            $table->string('fabric', 120)->nullable();
            $table->string('text', 255)->nullable();
            $table->string('font', 80)->default('Syne');
            $table->string('fill', 7)->default('#0F1B33');
            $table->unsignedSmallInteger('size')->default(42);
            $table->smallInteger('arch')->default(14);
            $table->integer('art_x')->default(0);
            $table->integer('art_y')->default(0);
            $table->unsignedSmallInteger('art_scale')->default(100);
            $table->string('artwork_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('designs');
    }
};