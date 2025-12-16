<?php

namespace Modules\Auth\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // Roles
        \Modules\Auth\Models\Role::insert([
            [
                'name' => 'super-admin',
                'display_name' => 'Super Admin',
                'description' => 'Developer',
            ],
            [
                'name' => 'admin',
                'display_name' => 'Admin',
                'description' => 'school-admin, principal, vice-principal, receptionist, hostel-warden',
            ],
            [
                'name' => 'accountant',
                'display_name' => 'Accountant',
                'description' => 'Accountant',
            ],
            [
                'name' => 'teacher',
                'display_name' => 'Teacher',
                'description' => 'hod, class-teacher',   // Yethulaam imortant aa common aa irukkumo atha role_permission la set panni vachidalam. Hod or Class Teacher kku mattum user base panni extra permission add pannikkalam.
            ],
            [
                'name' => 'librarian',
                'display_name' => 'Librarian',
                'description' => 'Librarian',
            ],
            [
                'name' => 'transport-manager',
                'display_name' => 'Transport Manager',
                'description' => 'Transport Manager',
            ],
            [
                'name' => 'student',
                'display_name' => 'Student',
                'description' => 'Student',
            ],
            [
                'name' => 'parent',
                'display_name' => 'Parent',
                'description' => 'Parent',
            ],
        ]);

        // Permissions
        $permissions = [

            // ── School management Only for admin ──
            ['school', ['all']],

            // ── APPLICATION ──
            ['chat', ['all', 'view', 'edit', 'delete']],
            ['calendar', ['all', 'view', 'add', 'edit', 'delete', 'drag_drop']],
            ['email', ['all', 'view', 'compose', 'delete', 'edit']],
            ['todo', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['notes', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['file_manager', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],

            // ── PEOPLES ──
            // Students
            ['students_grid', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['students_list', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['student_details', ['all', 'view', 'add', 'edit', 'delete']],
            ['student_promotion', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],

            // Parents
            ['parents_grid', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['parents_list', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],

            // Guardians
            ['guardians_grid', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['guardians_list', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],

            // Teachers
            ['teachers_grid', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['teachers_list', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['teacher_details', ['all', 'view', 'add', 'edit', 'delete']],

            // ── ACADEMIC ──
            ['all_classes', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['schedule', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['class_room', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['class_routine', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['class_section', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['class_subject', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['class_syllabus', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['time_table', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['class_homework', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['exam_list', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],

            // Examinations
            ['exam_schedule', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['grade_list', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['exam_attendance', ['all', 'view', 'export', 'print']],
            ['exam_results', ['all', 'view', 'export', 'print']],

            ['academic_reasons', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],

            // ── MANAGEMENT ──
            // Fees
            ['fees_group', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['fees_type', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['fees_master', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['assign_fees', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['fees_list', ['all', 'view', 'export', 'print']],

            // Library
            ['library_members_list', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['books', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['issue_book', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['return_book', ['all', 'view', 'export', 'print']],

            ['sports', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['players_list', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],

            // Hostel
            ['hostel', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['hostel_rooms', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['room_type', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],

            // Transport
            ['routes_list', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['pickup_points_list', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['drivers_list', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['vehicle', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['assign_vehicle_list', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],

            // ── HRM ──
            ['staffs', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['department', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['designation', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],

            // Attendance
            ['student_attendance', ['all', 'view', 'add', 'export', 'print']],
            ['teacher_attendance', ['all', 'view', 'add', 'export', 'print']],
            ['staff_attendance', ['all', 'view', 'add', 'export', 'print']],

            // Leaves
            ['leave_type', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['approved_leave_request', ['all', 'view', 'edit', 'delete', 'export', 'print']],

            ['holidays', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['payroll', ['all', 'view', 'export', 'print']],

            // ── FINANCE & ACCOUNTS ──
            ['expense', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['expense_category', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['income', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['invoices', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['accounts_transactions', ['all', 'view', 'export', 'print']],

            // ── ANNOUNCEMENTS ──
            ['notice_board', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['events', ['all', 'view', 'print']],

            // ── REPORTS ──
            ['attendance_report', ['all', 'view', 'export', 'print']],
            ['class_report', ['all', 'view', 'export', 'print']],
            ['student_report', ['all', 'view', 'export', 'print']],
            ['grade_report', ['all', 'view', 'export', 'print']],
            ['leave_report', ['all', 'view', 'export', 'print']],
            ['fees_report', ['all', 'view', 'export', 'print']],

            // ── USER MANAGEMENT ──
            ['users', ['all', 'view', 'delete', 'export', 'print']],
            ['roles_permissions', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['delete_account_request', ['all', 'view', 'edit', 'delete', 'export', 'print']],

            // ── MEMBERSHIP (Super Admin Only) ──
            ['membership_plans', ['all']],
            ['membership_addons', ['all']],
            ['membership_transactions', ['all']],

            // ── CONTENT ──
            ['pages', ['all']],  // (Super Admin Only)
            ['blogs', ['view', 'add', 'edit', 'delete', 'export', 'print']],
            ['categories', ['all']],
            ['comments', ['view', 'add', 'edit', 'delete', 'export', 'print']],
            ['tags', ['view', 'add', 'edit', 'delete', 'export', 'print']],
            ['countries', ['all']],  // (Super Admin Only)
            ['states', ['all']],  // (Super Admin Only)
            ['cities', ['all']],  // (Super Admin Only)
            ['testimonials', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['faq', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],

            // ── SUPPORT ──
            ['contact_messages', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['tickets', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],

            // ── PAGES ──
            ['profile', ['all', 'view', 'edit']],

            // ── SETTINGS ──
            ['profile_settings', ['all', 'view', 'edit']],
            ['security_settings', ['all', 'view', 'edit']],
            ['notifications', ['all', 'view', 'edit']],
            ['company_settings', ['all', 'view', 'edit']],
            ['localization', ['all', 'view', 'edit']],
            ['prefixes', ['all', 'view', 'edit']],
            ['preferences', ['all', 'view', 'edit']],
            ['social_authentication', ['all', 'view', 'edit']],
            ['language', ['all', 'view', 'edit']],
            ['invoice_settings', ['all', 'view', 'edit']],
            ['custom_fields', ['all', 'view', 'add']],
            ['email_settings', ['all', 'view', 'edit']],
            ['email_templates', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['sms_settings', ['all', 'view', 'edit']],
            ['otp_settings', ['all', 'view', 'edit']],
            ['payment_gateways', ['all', 'view', 'edit']],
            ['tax_rates', ['all', 'view', 'add', 'edit', 'delete', 'export', 'print']],
            ['school_settings', ['all', 'view', 'edit']],
            ['religion_settings', ['all', 'view', 'add', 'edit', 'delete']],
            ['storage', ['all', 'view', 'edit']],
            ['ban_ip_address', ['all', 'view', 'add', 'edit', 'delete']],
        ];

        $insertData = [];

        foreach ($permissions as $item) {
            [$module, $actions] = $item;

            foreach ($actions as $action) {
                $name = $module . '_' . $action;
                $display = ucwords(str_replace('_', ' ', $name));

                $insertData[] = [
                    'name' => $name,
                    'display_name' => $display,
                    'description' => "Access to {$display} in {$module} module",
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        \Modules\Auth\Models\Permission::insert($insertData);

        // Role Has Permissions Code
        $roles = \Modules\Auth\Models\Role::all();
        $superAdmin = $roles->where('name', 'super-admin')->first();
        // $admin      = $roles->where('name', 'admin')->first();
        // $accountant = $roles->where('name', 'accountant')->first();
        // $teacher    = $roles->where('name', 'teacher')->first();
        // $librarian  = $roles->where('name', 'librarian')->first();
        // $transport  = $roles->where('name', 'transport-manager')->first();
        // $student    = $roles->where('name', 'student')->first();
        // $parent     = $roles->where('name', 'parent')->first();

        $superAdmin->syncPermissions(\Modules\Auth\Models\Permission::where('name', 'like', '%_all')->pluck('name')->toArray());

        // $admin->syncPermissions(\Modules\Auth\Models\Permission::where('name', 'like', '%_all')->whereNotIn('name', ['school_all', 'membership_plans_all', 'membership_addons_all', 'membership_transactions_all', 'pages_all', 'countries_all', 'states_all', 'cities_all'])->pluck('name')->toArray());

        // // Accountant
        // $accountant->syncPermissions([
        //     'fees_group_all', 'fees_type_all', 'fees_master_all', 'assign_fees_all', 'fees_list_all',
        //     'expense_all', 'expense_category_all', 'income_all', 'invoices_all', 'accounts_transactions_all',
        //     'fees_report_all', 'payroll_all',
        // ]);

        // // Teacher
        // $teacher->syncPermissions([
        //     'students_grid_all', 'student_details_all', 'class_routine_all', 'time_table_all',
        //     'class_homework_all', 'exam_list_all', 'exam_schedule_all', 'exam_attendance_all',
        //     'student_attendance_all', 'notice_board_all', 'events_all',
        // ]);

        // // Librarian
        // $librarian->syncPermissions([
        //     'library_members_list_all', 'books_all', 'issue_book_all', 'return_book_all',
        // ]);

        // // Transport Manager
        // $transport->syncPermissions([
        //     'routes_list_all', 'pickup_points_list_all', 'drivers_list_all',
        //     'vehicle_all', 'assign_vehicle_list_all',
        // ]);

        // // Student & Parent (View only)
        // $student->syncPermissions([
        //     'profile_all', 'student_details_all', 'class_routine_all', 'exam_results_all',
        //     'fees_list_all', 'notice_board_all', 'events_all',
        // ]);
        // $parent->syncPermissions($student->permissions->pluck('name')->toArray()); // Same as student

    }
}
