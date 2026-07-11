<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Customer profile domain: saved delivery addresses and linked social
 * (OAuth2) login accounts.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_Addresses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('nUserID');
            $table->string('sLabel')->default('home');       // home/work/other
            $table->string('sRecipientName');
            $table->string('sPhone', 20);
            $table->string('sLine1');
            $table->string('sLine2')->nullable();
            $table->string('sLandmark')->nullable();
            $table->string('sCity');
            $table->string('sState');
            $table->string('sPincode', 10);
            $table->boolean('bIsDefault')->default(false);
            $table->timestamps();

            $table->foreign('nUserID')->references('id')->on('users')->cascadeOnDelete();
            $table->index('nUserID');
        });

        Schema::create('tbl_SocialAccounts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('nUserID');
            $table->string('sProvider');                      // google/facebook
            $table->string('sProviderUserID');
            $table->string('sProviderEmail')->nullable();
            $table->timestamps();

            $table->foreign('nUserID')->references('id')->on('users')->cascadeOnDelete();
            $table->unique(['sProvider', 'sProviderUserID']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_SocialAccounts');
        Schema::dropIfExists('tbl_Addresses');
    }
};
