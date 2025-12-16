<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class LaratrustSetupTeams extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        Schema::table('permission_role', function (Blueprint $table) {
            // Drop existing constraints
            $table->dropForeign(['permission_id']);
            $table->dropForeign(['role_id']);
            $table->dropPrimary(['permission_id', 'role_id']);

            // Re-add foreign keys
            $table->foreign('permission_id')
                  ->references('id')->on('permissions')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');

            $table->foreign('role_id')
                  ->references('id')->on('roles')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');

            // Add school_id
            $table->foreignId('school_id')
                  ->nullable()
                  ->constrained('schools')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');

            // Unique per school
            $table->unique(['permission_id', 'role_id', 'school_id']);
        });

        Schema::table('role_user', function (Blueprint $table) {
            // Drop role foreign key and primary key
            $table->dropForeign(['role_id']);
            $table->dropPrimary(['user_id', 'role_id', 'user_type']);

            // Add school_id column
            $table->foreignId('school_id')
            ->nullable()
            ->constrained('schools')
            ->onUpdate('cascade')
            ->onDelete('cascade');

            // Create foreign keys
            $table->foreign('role_id')->references('id')->on('roles')
                ->onUpdate('cascade')->onDelete('cascade');

            // Create a unique key
            $table->unique(['user_id', 'role_id', 'user_type', 'school_id']);
        });

        Schema::table('permission_user', function (Blueprint $table) {
           // Drop permission foreign key and primary key
            $table->dropForeign(['permission_id']);
            $table->dropPrimary(['permission_id', 'user_id', 'user_type']);

            $table->foreign('permission_id')->references('id')->on('permissions')
                ->onUpdate('cascade')->onDelete('cascade');

            // Add school_id column
            $table->foreignId('school_id')
            ->nullable()
            ->constrained('schools')
            ->onUpdate('cascade')
            ->onDelete('cascade');

            $table->unique(['user_id', 'permission_id', 'user_type', 'school_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('permission_role', function (Blueprint $table) {
            $table->dropForeign(['school_id']);
        });

        Schema::table('role_user', function (Blueprint $table) {
            $table->dropForeign(['school_id']);
        });

        Schema::table('permission_user', function (Blueprint $table) {
            $table->dropForeign(['school_id']);
        });
    }
}
