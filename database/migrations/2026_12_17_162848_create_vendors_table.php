<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendors', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('slug', 140)->unique();
            $table->string('badge', 60)->nullable();
            $table->string('city', 100);
            $table->decimal('rating', 3, 2)->default(0.00);
            $table->unsignedInteger('reviews_count')->default(0);
            $table->string('core_tech', 150)->nullable();
            $table->string('stocks', 150)->nullable();
            $table->string('min_order', 80)->nullable();
            $table->unsignedInteger('min_order_qty')->default(1);
            $table->string('turnaround', 60)->nullable();
            $table->unsignedSmallInteger('turnaround_days')->default(7);
            $table->text('reason')->nullable();
            $table->unsignedInteger('unit_price');
            $table->string('setup', 60)->default('Included');
            $table->string('shipping', 100)->nullable();

            // Detail profil (/vendors/{id})
            $table->string('tagline', 200)->nullable();
            $table->string('on_time', 80)->nullable();
            $table->longText('description')->nullable();
            $table->json('methods')->nullable();
            $table->json('fabrics')->nullable();
            $table->text('fabric_note')->nullable();
            $table->string('throughput', 80)->nullable();
            $table->string('lead_time', 80)->nullable();
            $table->string('rush_note', 150)->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 40)->nullable();
            $table->text('address')->nullable();
            $table->string('website')->nullable();

            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendors');
    }
};