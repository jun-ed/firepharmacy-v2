<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Commerce core: orders, order line items, status-change audit trail,
 * coupon redemptions, payments/refunds (Razorpay) and prescriptions.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_Orders', function (Blueprint $table) {
            $table->id();
            $table->string('sOrderNumber')->unique();
            $table->unsignedBigInteger('nUserID');
            $table->unsignedBigInteger('nPharmacyID')->nullable();      // future multi-pharmacy
            $table->unsignedBigInteger('nAddressID')->nullable();
            $table->json('jAddressSnapshot')->nullable();               // frozen copy of the address
            $table->decimal('dSubtotal', 10, 2)->default(0);
            $table->decimal('dDiscountAmount', 10, 2)->default(0);
            $table->decimal('dTaxAmount', 10, 2)->default(0);
            $table->decimal('dShippingFee', 10, 2)->default(0);
            $table->decimal('dTotal', 10, 2)->default(0);
            $table->unsignedBigInteger('nCouponID')->nullable();
            $table->boolean('bRequiresPrescription')->default(false);
            $table->string('sPaymentStatus')->default('pending');       // pending/paid/failed/refunded
            $table->string('sOrderStatus')->default('placed');          // placed/rx_pending/.../delivered/cancelled
            $table->timestamp('dtPlacedAt')->nullable();
            $table->timestamps();

            $table->foreign('nUserID')->references('id')->on('users')->restrictOnDelete();
            $table->foreign('nPharmacyID')->references('id')->on('tbl_Pharmacies')->nullOnDelete();
            $table->foreign('nAddressID')->references('id')->on('tbl_Addresses')->nullOnDelete();
            $table->foreign('nCouponID')->references('id')->on('tbl_Coupons')->nullOnDelete();
            $table->index('sOrderStatus');
            $table->index('sPaymentStatus');
        });

        Schema::create('tbl_OrderItems', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('nOrderID');
            $table->unsignedBigInteger('nProductID')->nullable();       // nullable: product may be removed later
            $table->string('sProductName');                             // snapshot
            $table->string('sSKU')->nullable();                         // snapshot
            $table->decimal('dUnitPrice', 10, 2);                       // snapshot
            $table->decimal('dTaxRate', 5, 2)->default(0);              // snapshot
            $table->integer('nQuantity');
            $table->decimal('dLineTotal', 10, 2);
            $table->boolean('bRequiresPrescription')->default(false);   // snapshot
            $table->timestamps();

            $table->foreign('nOrderID')->references('id')->on('tbl_Orders')->cascadeOnDelete();
            $table->foreign('nProductID')->references('id')->on('tbl_Products')->nullOnDelete();
        });

        // Audit trail of every order status change (who/when/why).
        Schema::create('tbl_OrderStatusHistories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('nOrderID');
            $table->string('sStatus');
            $table->unsignedBigInteger('nChangedBy')->nullable();       // null = system
            $table->string('sNote')->nullable();
            $table->timestamps();

            $table->foreign('nOrderID')->references('id')->on('tbl_Orders')->cascadeOnDelete();
            $table->foreign('nChangedBy')->references('id')->on('users')->nullOnDelete();
        });

        Schema::create('tbl_CouponUsages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('nCouponID');
            $table->unsignedBigInteger('nUserID');
            $table->unsignedBigInteger('nOrderID');
            $table->decimal('dDiscountAmount', 10, 2);
            $table->timestamps();

            $table->foreign('nCouponID')->references('id')->on('tbl_Coupons')->cascadeOnDelete();
            $table->foreign('nUserID')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('nOrderID')->references('id')->on('tbl_Orders')->cascadeOnDelete();
        });

        Schema::create('tbl_Payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('nOrderID');
            $table->string('sGateway')->default('razorpay');
            $table->string('sRazorpayOrderID')->nullable()->index();
            $table->string('sRazorpayPaymentID')->nullable()->index();
            $table->string('sRazorpaySignature')->nullable();
            $table->decimal('dAmount', 10, 2);
            $table->string('sCurrency', 3)->default('INR');
            $table->string('sMethod')->nullable();                      // upi/card/netbanking
            $table->string('sStatus')->default('created');              // created/captured/failed/refunded
            $table->json('jRawResponse')->nullable();
            $table->timestamps();

            $table->foreign('nOrderID')->references('id')->on('tbl_Orders')->cascadeOnDelete();
        });

        Schema::create('tbl_Refunds', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('nPaymentID');
            $table->string('sRazorpayRefundID')->nullable();
            $table->decimal('dAmount', 10, 2);
            $table->string('sReason')->nullable();
            $table->string('sStatus')->default('pending');
            $table->timestamps();

            $table->foreign('nPaymentID')->references('id')->on('tbl_Payments')->cascadeOnDelete();
        });

        // Uploaded prescriptions with the pharmacist-approval gate + audit.
        Schema::create('tbl_Prescriptions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('nUserID');
            $table->unsignedBigInteger('nOrderID')->nullable();         // may be uploaded before ordering
            $table->string('sFilePath');                                // private disk
            $table->string('sDoctorName')->nullable();
            $table->string('sPatientName')->nullable();
            $table->string('sNotes')->nullable();
            $table->string('sStatus')->default('pending');              // pending/approved/rejected
            $table->unsignedBigInteger('nReviewedBy')->nullable();      // pharmacist user id
            $table->string('sReviewNote')->nullable();
            $table->timestamp('dtReviewedAt')->nullable();
            $table->timestamps();

            $table->foreign('nUserID')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('nOrderID')->references('id')->on('tbl_Orders')->nullOnDelete();
            $table->foreign('nReviewedBy')->references('id')->on('users')->nullOnDelete();
            $table->index('sStatus');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_Prescriptions');
        Schema::dropIfExists('tbl_Refunds');
        Schema::dropIfExists('tbl_Payments');
        Schema::dropIfExists('tbl_CouponUsages');
        Schema::dropIfExists('tbl_OrderStatusHistories');
        Schema::dropIfExists('tbl_OrderItems');
        Schema::dropIfExists('tbl_Orders');
    }
};
