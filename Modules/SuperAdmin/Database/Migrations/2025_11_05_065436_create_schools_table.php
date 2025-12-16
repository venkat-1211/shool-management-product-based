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
        Schema::create('schools', function (Blueprint $table) {
            // -------------------------------------------------
            // 1. CORE IDENTITY
            // -------------------------------------------------
            $table->id();
            $table->string('name', 150);
            $table->string('school_code', 20)->unique(); // e.g., SCH-0001
            $table->string('slug', 150)->unique(); // URL: yourapp.com/school/demo-high
            $table->string('email', 100)->unique();
            $table->string('phone', 20)->nullable();
            $table->string('domain')->nullable()->unique(); // demo.schoolapp.com
            $table->text('address')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('state', 100)->nullable();
            $table->string('country', 100)->default('India');
            $table->string('postal_code', 20)->nullable();

            // -------------------------------------------------
            // 2. BRANDING
            // -------------------------------------------------
            $table->string('logo')->nullable(); // path: storage/schools/logos/1.png
            $table->string('favicon')->nullable();
            $table->string('primary_color', 7)->default('#1a56db'); // #1a56db = blue
            $table->string('secondary_color', 7)->default('#6b7280');

            // -------------------------------------------------
            // 4. MEMBERSHIP & BILLING
            // -------------------------------------------------
            $table->foreignId('membership_plan_id')
                  ->nullable()
                  ->constrained('membership_plans')
                  ->onDelete('set null');

            $table->date('subscription_starts_at')->nullable();
            $table->date('subscription_ends_at')->nullable();
            $table->enum('billing_cycle', ['monthly', 'yearly'])->default('monthly');
            $table->decimal('monthly_fee', 10, 2)->default(0); // cached total
            $table->string('stripe_customer_id')->nullable();
            $table->string('stripe_subscription_id')->nullable();

            // -------------------------------------------------
            // 5. LIMITS (cached from plan + add-ons)
            // -------------------------------------------------
            $table->unsignedInteger('limit_students_teachers')->default(0);
            $table->unsignedInteger('limit_classes_sections')->default(0);
            $table->unsignedInteger('limit_subjects_exams')->default(0);
            $table->unsignedInteger('limit_departments')->default(0);
            $table->unsignedInteger('limit_designations')->default(0);
            $table->unsignedInteger('limit_library_transport')->default(0);

            $table->boolean('unlimited_students_teachers')->default(false);
            $table->boolean('unlimited_classes_sections')->default(false);
            $table->boolean('unlimited_subjects_exams')->default(false);
            $table->boolean('unlimited_departments')->default(false);
            $table->boolean('unlimited_designations')->default(false);
            $table->boolean('unlimited_library_transport')->default(false);

            // -------------------------------------------------
            // 6. STATUS & SETTINGS
            // -------------------------------------------------
            $table->enum('status', ['active', 'suspended', 'trial', 'canceled'])->default('trial');
            $table->date('trial_ends_at')->nullable();
            $table->string('timezone', 50)->default('Asia/Kolkata');
            $table->boolean('is_demo')->default(false); // for demo accounts
            $table->boolean('maintenance_mode')->default(false);

            // -------------------------------------------------
            // 7. USAGE TRACKING (optional, for analytics)
            // -------------------------------------------------
            $table->unsignedInteger('current_students_count')->default(0);
            $table->unsignedInteger('current_teachers_count')->default(0);
            $table->unsignedInteger('current_classes_count')->default(0);

            // -------------------------------------------------
            // 8. AUDIT & METADATA
            // -------------------------------------------------
            $table->json('settings')->nullable(); // e.g. {"academic_year": "2025-26"}
            $table->json('metadata')->nullable(); // future use

            // -------------------------------------------------
            // 9. TIMESTAMPS & SOFT DELETE
            // -------------------------------------------------
            $table->timestamps();
            $table->softDeletes();

            // -------------------------------------------------
            // 10. INDEXES (Performance)
            // -------------------------------------------------
            $table->index('slug');
            $table->index('email');
            $table->index('status');
            $table->index('membership_plan_id');
            $table->index('trial_ends_at');
            $table->index('subscription_ends_at');
            $table->index('is_demo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schools');
    }
};
