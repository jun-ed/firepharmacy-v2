<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Discount coupons. Usage records live in tbl_CouponUsages, created with the
 * orders migration (it references tbl_Orders).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_Coupons', function (Blueprint $table) {
            $table->id();
            $table->string('sCode')->unique();
            $table->enum('sType', ['percent', 'fixed'])->default('percent');
            $table->decimal('dValue', 10, 2);
            $table->decimal('dMinOrderAmount', 10, 2)->default(0);
            $table->decimal('dMaxDiscount', 10, 2)->nullable();
            $table->integer('nUsageLimit')->nullable();       // total redemptions allowed
            $table->integer('nUsedCount')->default(0);
            $table->integer('nPerUserLimit')->nullable();
            $table->timestamp('dtStartsAt')->nullable();
            $table->timestamp('dtExpiresAt')->nullable();
            $table->boolean('bIsActive')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_Coupons');
    }
};
