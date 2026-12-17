<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('couponCode', 50)->unique();
            $table->string('discountType', 20);          // Percentage / Fixed
            $table->decimal('discountValue', 10, 2);
            $table->date('validFrom');
            $table->date('validUntil');
            $table->string('status', 10)->default('Active'); // Active / Inactive
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
