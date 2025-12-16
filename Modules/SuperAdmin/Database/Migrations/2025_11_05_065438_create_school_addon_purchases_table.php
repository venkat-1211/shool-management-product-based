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
        Schema::create('school_addon_purchases', function (Blueprint $table) {
            $table->id();
        
            // Relations
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->foreignId('membership_plan_addon_id')
                  ->nullable()
                  ->constrained('membership_plan_addons')
                  ->nullOnDelete();
            $table->foreignId('purchased_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();
        
            // Addon purchase details
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('price_paid', 10, 2);
            $table->date('starts_at');
            $table->date('ends_at')->nullable();
            $table->enum('status', ['active', 'canceled', 'expired'])->default('active');
            $table->boolean('auto_renew')->default(false);
        
            // Payment tracking
            $table->string('payment_reference')->nullable(); // e.g. Stripe/Razorpay transaction ID
            $table->string('stripe_price_id')->nullable();
        
            // Meta
            $table->json('metadata')->nullable();
        
            // Timestamps
            $table->timestamps();
            $table->softDeletes();
        
            // Indexes
            $table->index(['school_id', 'status']);
            $table->index(['membership_plan_addon_id']);
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('school_addon_purchases');
    }
};
