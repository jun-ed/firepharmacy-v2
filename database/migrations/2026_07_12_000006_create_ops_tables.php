<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Operational tables: delivery serviceability by pincode, contact-form
 * messages, and runtime-editable site settings.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_ServiceablePincodes', function (Blueprint $table) {
            $table->id();
            $table->string('sPincode', 10)->index();
            $table->string('sCity')->nullable();
            $table->string('sState')->nullable();
            $table->unsignedBigInteger('nPharmacyID')->nullable();     // future multi-pharmacy
            $table->boolean('bIsServiceable')->default(true);
            $table->boolean('bCODAvailable')->default(true);
            $table->decimal('dDeliveryFee', 10, 2)->default(0);
            $table->integer('nETADays')->default(3);
            $table->timestamps();

            $table->foreign('nPharmacyID')->references('id')->on('tbl_Pharmacies')->nullOnDelete();
            $table->unique(['sPincode', 'nPharmacyID']);
        });

        Schema::create('tbl_ContactMessages', function (Blueprint $table) {
            $table->id();
            $table->string('sName');
            $table->string('sEmail');
            $table->string('sPhone', 20)->nullable();
            $table->string('sSubject')->nullable();
            $table->text('sMessage');
            $table->boolean('bIsRead')->default(false);
            $table->timestamps();
        });

        Schema::create('tbl_Settings', function (Blueprint $table) {
            $table->id();
            $table->string('sKey')->unique();
            $table->json('jValue')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_Settings');
        Schema::dropIfExists('tbl_ContactMessages');
        Schema::dropIfExists('tbl_ServiceablePincodes');
    }
};
