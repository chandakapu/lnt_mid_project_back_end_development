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
        Schema::table('employees', function (Blueprint $table) {
            // Add indexes for frequently queried columns
            $table->index('email', 'employees_email_index');
            $table->index('employee_id', 'employees_employee_id_index');
            $table->index('department_id', 'employees_department_id_index');
            $table->index('status', 'employees_status_index');
            $table->index('manager_id', 'employees_manager_id_index');
            $table->index('is_active', 'employees_is_active_index');
            $table->index('created_at', 'employees_created_at_index');

            // Add composite indexes for common query patterns
            $table->index(['status', 'is_active'], 'employees_status_is_active_index');
            $table->index(['department_id', 'status'], 'employees_department_status_index');
        });

        Schema::table('departments', function (Blueprint $table) {
            // Add indexes for frequently queried columns
            $table->index('code', 'departments_code_index');
            $table->index('is_active', 'departments_is_active_index');
            $table->index('created_at', 'departments_created_at_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropIndex('employees_email_index');
            $table->dropIndex('employees_employee_id_index');
            $table->dropIndex('employees_department_id_index');
            $table->dropIndex('employees_status_index');
            $table->dropIndex('employees_manager_id_index');
            $table->dropIndex('employees_is_active_index');
            $table->dropIndex('employees_created_at_index');
            $table->dropIndex('employees_status_is_active_index');
            $table->dropIndex('employees_department_status_index');
        });

        Schema::table('departments', function (Blueprint $table) {
            $table->dropIndex('departments_code_index');
            $table->dropIndex('departments_is_active_index');
            $table->dropIndex('departments_created_at_index');
        });
    }
};
