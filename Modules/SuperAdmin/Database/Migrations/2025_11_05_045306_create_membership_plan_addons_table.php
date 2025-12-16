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
        // 1. Add-ons catalog (reusable across all plans)
        Schema::create('membership_plan_addons', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);                    // e.g. "+50 Students"
            $table->string('slug', 100)->unique();
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2)->default(0);
            $table->enum('billing_cycle', ['monthly', 'yearly', 'one_time'])->default('monthly');

            // Limits (null = not included in this add-on)
            $table->unsignedInteger('students_teachers')->nullable();
            $table->unsignedInteger('classes_sections')->nullable();
            $table->unsignedInteger('subjects_exams')->nullable();
            $table->unsignedInteger('departments')->nullable();
            $table->unsignedInteger('designations')->nullable();
            $table->unsignedInteger('library_transport')->nullable();

            // Unlimited flags
            $table->boolean('unlimited_students_teachers')->default(false);
            $table->boolean('unlimited_classes_sections')->default(false);
            $table->boolean('unlimited_subjects_exams')->default(false);
            $table->boolean('unlimited_departments')->default(false);
            $table->boolean('unlimited_designations')->default(false);
            $table->boolean('unlimited_library_transport')->default(false);

            $table->json('metadata')->nullable(); // Stripe product ID, etc.
            $table->enum('status', ['Active', 'Inactive'])->default('Active');
            $table->softDeletes();    
            $table->timestamps();

            // Indexes
            $table->index('status');
            $table->index('billing_cycle');
        });

        // 2. Pivot: which add-ons belong to which plan
        Schema::create('membership_plan_addon', function (Blueprint $table) {
            $table->id();
            $table->foreignId('membership_plan_id')
                  ->constrained('membership_plans')
                  ->onDelete('cascade');
            $table->foreignId('membership_plan_addon_id')
                  ->constrained('membership_plan_addons')
                  ->onDelete('cascade');

            $table->unsignedSmallInteger('display_order')->default(0); // sort in UI
            $table->boolean('is_default')->default(false); // auto-add when plan is chosen?

            $table->softDeletes();
            $table->timestamps();
            

            // Prevent duplicates
            $table->unique(
                ['membership_plan_id', 'membership_plan_addon_id'],
                'plan_addon_unique'
            );
            $table->index('display_order');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('membership_plan_addon');
        Schema::dropIfExists('membership_plan_addons');
    }
};
