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
        Schema::create('membership_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 100)->unique(); // for URLs / API
            $table->text('description')->nullable(); // marketing text
            $table->enum('type', ['starter_pack', 'enterprise', 'premium_pack'])->default('starter_pack');
            $table->decimal('price', 10, 2);
            $table->enum('billing_cycle', ['monthly', 'yearly'])->default('monthly');
            $table->unsignedSmallInteger('trial_days')->default(0);
            $table->json('metadata')->nullable(); // Stripe product ID, etc.
            $table->enum('status', ['Active', 'Inactive'])->default('Active');
            $table->softDeletes(); 
            $table->timestamps();

            // Indexes
            $table->index('status');
            $table->index('type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('membership_plans');
    }
};
