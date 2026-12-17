<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendor_pricing_tiers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_id')->constrained('vendors')->cascadeOnDelete();
            $table->foreignId('print_method_id')->nullable()->constrained('print_methods')->nullOnDelete();
            $table->unsignedInteger('min_qty');
            $table->unsignedInteger('max_qty')->nullable();
            $table->unsignedInteger('unit_price');
            $table->unsignedInteger('setup_fee')->default(0);
            $table->string('note', 120)->nullable();
            $table->timestamps();

            $table->index(['vendor_id', 'min_qty']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_pricing_tiers');
    }
};