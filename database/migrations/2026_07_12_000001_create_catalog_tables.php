<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Catalog domain: pharmacies (future-multi-store), categories, manufacturers,
 * products and product images. Hungarian column naming on all tbl_* tables.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Physical stores. One default row today; enables multi-pharmacy later.
        Schema::create('tbl_Pharmacies', function (Blueprint $table) {
            $table->id();
            $table->string('sName');
            $table->string('sLicenseNumber')->nullable();
            $table->string('sGSTIN', 20)->nullable();
            $table->string('sLine1')->nullable();
            $table->string('sCity')->nullable();
            $table->string('sState')->nullable();
            $table->string('sPincode', 10)->nullable();
            $table->string('sPhone', 20)->nullable();
            $table->string('sEmail')->nullable();
            $table->boolean('bIsActive')->default(true);
            $table->timestamps();
        });

        Schema::create('tbl_Categories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('nParentID')->nullable();
            $table->string('sName');
            $table->string('sSlug')->unique();
            $table->text('sDescription')->nullable();
            $table->string('sImage')->nullable();
            $table->boolean('bIsActive')->default(true);
            $table->integer('nSortOrder')->default(0);
            $table->timestamps();

            $table->foreign('nParentID')->references('id')->on('tbl_Categories')->nullOnDelete();
        });

        Schema::create('tbl_Manufacturers', function (Blueprint $table) {
            $table->id();
            $table->string('sName');
            $table->string('sSlug')->unique();
            $table->timestamps();
        });

        Schema::create('tbl_Products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('nPharmacyID')->nullable();       // future multi-pharmacy
            $table->unsignedBigInteger('nCategoryID');
            $table->unsignedBigInteger('nManufacturerID')->nullable();
            $table->string('sName');
            $table->string('sSlug')->unique();
            $table->string('sSKU')->unique();
            $table->string('sShortDescription')->nullable();
            $table->text('sDescription')->nullable();
            $table->string('sComposition')->nullable();                   // salt / active ingredient
            $table->string('sDosageForm')->nullable();                    // tablet/syrup/cream...
            $table->string('sPackSize')->nullable();                      // "10 tablets"
            $table->decimal('dMRP', 10, 2)->default(0);
            $table->decimal('dSellingPrice', 10, 2)->default(0);
            $table->decimal('dTaxRate', 5, 2)->default(12);               // GST %
            $table->string('sHSNCode', 20)->nullable();
            $table->boolean('bRequiresPrescription')->default(false);
            $table->enum('sDrugSchedule', ['none', 'H', 'H1'])->default('none'); // Schedule X excluded by design
            $table->integer('nStockQuantity')->default(0);
            $table->integer('nLowStockThreshold')->default(10);
            $table->string('sMainImage')->nullable();
            $table->boolean('bIsActive')->default(true);
            $table->integer('nSortOrder')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('nPharmacyID')->references('id')->on('tbl_Pharmacies')->nullOnDelete();
            $table->foreign('nCategoryID')->references('id')->on('tbl_Categories')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreign('nManufacturerID')->references('id')->on('tbl_Manufacturers')->nullOnDelete();
            $table->index('bRequiresPrescription');
            $table->index('bIsActive');
        });

        Schema::create('tbl_ProductImages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('nProductID');
            $table->string('sPath');
            $table->integer('nSortOrder')->default(0);
            $table->timestamps();

            $table->foreign('nProductID')->references('id')->on('tbl_Products')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_ProductImages');
        Schema::dropIfExists('tbl_Products');
        Schema::dropIfExists('tbl_Manufacturers');
        Schema::dropIfExists('tbl_Categories');
        Schema::dropIfExists('tbl_Pharmacies');
    }
};
