<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('quote_requests', function (Blueprint $table): void {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->unsignedInteger('customer_id');
            $table->unsignedInteger('category_id')->nullable();
            $table->string('title', 255);
            $table->text('description')->nullable();
            $table->string('locality', 120);
            $table->string('quantity', 120)->nullable();
            $table->date('needed_by')->nullable();
            $table->string('status', 30)->default('submitted');
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();

            $table->index('customer_id');
            $table->index('status');
            $table->index('category_id');

            $table->foreign('customer_id')->references('id')->on('customers')->cascadeOnDelete();
            $table->foreign('category_id')->references('id')->on('categories')->nullOnDelete();
        });

        Schema::create('quote_attachments', function (Blueprint $table): void {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('request_id');
            $table->string('path', 500);
            $table->string('original_name', 255);
            $table->string('mime_type', 100);
            $table->unsignedInteger('size');
            $table->timestamps();

            $table->index('request_id');

            $table->foreign('request_id')->references('id')->on('quote_requests')->cascadeOnDelete();
        });

        Schema::create('quote_providers', function (Blueprint $table): void {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('request_id');
            $table->unsignedInteger('provider_id');
            $table->string('status', 30)->default('sent');
            $table->timestamps();

            $table->unique(['request_id', 'provider_id']);
            $table->index('provider_id');

            $table->foreign('request_id')->references('id')->on('quote_requests')->cascadeOnDelete();
            $table->foreign('provider_id')->references('id')->on('customers')->cascadeOnDelete();
        });

        Schema::create('quote_offers', function (Blueprint $table): void {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('request_id');
            $table->unsignedInteger('provider_id');
            $table->date('valid_until')->nullable();
            $table->decimal('total', 12, 2)->default(0);
            $table->text('notes')->nullable();
            $table->text('exclusions')->nullable();
            $table->string('status', 30)->default('submitted');
            $table->timestamp('decided_at')->nullable();
            $table->timestamps();

            $table->index(['request_id', 'status']);
            $table->index('provider_id');

            $table->foreign('request_id')->references('id')->on('quote_requests')->cascadeOnDelete();
            $table->foreign('provider_id')->references('id')->on('customers')->cascadeOnDelete();
        });

        Schema::create('quote_offer_items', function (Blueprint $table): void {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('offer_id');
            $table->string('description', 255);
            $table->decimal('quantity', 12, 3)->default(1);
            $table->string('unit', 30)->nullable();
            $table->decimal('unit_price', 12, 2)->default(0);
            $table->decimal('amount', 12, 2)->default(0);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index('offer_id');

            $table->foreign('offer_id')->references('id')->on('quote_offers')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quote_offer_items');
        Schema::dropIfExists('quote_offers');
        Schema::dropIfExists('quote_providers');
        Schema::dropIfExists('quote_attachments');
        Schema::dropIfExists('quote_requests');
    }
};
