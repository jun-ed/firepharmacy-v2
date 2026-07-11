<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Shopping cart. A cart belongs either to a logged-in user (nUserID) or an
 * anonymous browser session (sSessionID) which is merged on login.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_Carts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('nUserID')->nullable();
            $table->string('sSessionID')->nullable()->index();
            $table->unsignedBigInteger('nPharmacyID')->nullable();  // future multi-pharmacy
            $table->timestamps();

            $table->foreign('nUserID')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::create('tbl_CartItems', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('nCartID');
            $table->unsignedBigInteger('nProductID');
            $table->integer('nQuantity')->default(1);
            $table->timestamps();

            $table->foreign('nCartID')->references('id')->on('tbl_Carts')->cascadeOnDelete();
            $table->foreign('nProductID')->references('id')->on('tbl_Products')->cascadeOnDelete();
            $table->unique(['nCartID', 'nProductID']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_CartItems');
        Schema::dropIfExists('tbl_Carts');
    }
};
