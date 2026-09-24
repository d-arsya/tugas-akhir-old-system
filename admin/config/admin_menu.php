<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Sidebar Admin Menu Routing
    |--------------------------------------------------------------------------
    |
    | Each item specifies:
    | - 'condition': 'new' (V2 monorepo app) | 'legacy' (V1 Laravel app)
    | - 'new_path': relative URL path on admin-v2 (NEW_ADMIN_APP_URL)
    | - 'legacy_route': named route name in Laravel
    | - 'legacy_params': optional route parameters for legacy route
    |
    */

    'items' => [
        'dashboard' => [
            'condition'    => 'new',
            'new_path'     => '/dashboard',
            'legacy_route' => 'dashboard.index',
        ],
        'report' => [
            'condition'    => 'new',
            'new_path'     => '/reports',
            'legacy_route' => 'report.index',
        ],

        // E-Wallet (Dompet)
        'ewallet_account' => [
            'condition'    => 'legacy',
            'new_path'     => '/ewallets',
            'legacy_route' => 'ewallet',
        ],
        'ewallet_history' => [
            'condition'    => 'legacy',
            'new_path'     => '/ewallet-transactions',
            'legacy_route' => 'ewallet.transaction.history',
        ],

        // Academic (Santri, Alumni, PSB)
        'academic_student_all' => [
            'condition'    => 'legacy',
            'new_path'     => '/students',
            'legacy_route' => 'student.index',
        ],
        'academic_student_add' => [
            'condition'     => 'legacy',
            'new_path'      => '/students/create',
            'legacy_route'  => 'student.create.data.personal',
            'legacy_params' => ['sidebar' => true],
        ],
        'academic_alumni_all' => [
            'condition'    => 'legacy',
            'new_path'     => '/alumni',
            'legacy_route' => 'alumni.index',
        ],
        'academic_alumni_dashboard' => [
            'condition'    => 'legacy',
            'new_path'     => '/alumni/dashboard',
            'legacy_route' => 'coming.soon',
        ],
        'academic_registrant_all' => [
            'condition'    => 'legacy',
            'new_path'     => '/registrants',
            'legacy_route' => 'registrant.index',
        ],
        'academic_registrant_add' => [
            'condition'    => 'legacy',
            'new_path'     => '/registrants/create',
            'legacy_route' => 'registrant.create.data.personal',
        ],

        // Finance (Pembayaran Santri)
        'finance_bill' => [
            'condition'    => 'new',
            'new_path'     => '/student-invoices',
            'legacy_route' => 'studentInvoice.index',
        ],
        'finance_capability' => [
            'condition'    => 'new',
            'new_path'     => '/student-capabilities',
            'legacy_route' => 'studentCapability.academicYear',
        ],
        'finance_history' => [
            'condition'    => 'new',
            'new_path'     => '/student-transactions',
            'legacy_route' => 'studentTransaction.index',
        ],

        // Master Data
        'master_academic_year_all' => [
            'condition'    => 'new',
            'new_path'     => '/academic-years',
            'legacy_route' => 'academic-year.index',
        ],
        'master_academic_year_add' => [
            'condition'    => 'new',
            'new_path'     => '/academic-years/create',
            'legacy_route' => 'academic-year.create',
        ],
        'master_student_cost' => [
            'condition'    => 'new',
            'new_path'     => '/student-costs',
            'legacy_route' => 'studentCost.index',
        ],
        'master_finance_category' => [
            'condition'    => 'new',
            'new_path'     => '/accountancy',
            'legacy_route' => 'accountancy.index',
        ],
        'master_grade' => [
            'condition'    => 'new',
            'new_path'     => '/grades',
            'legacy_route' => 'grade.index',
        ],
        'master_major' => [
            'condition'    => 'new',
            'new_path'     => '/majors',
            'legacy_route' => 'major.index',
        ],
        'master_level' => [
            'condition'    => 'new',
            'new_path'     => '/levels',
            'legacy_route' => 'level.index',
        ],
        'master_merchant_all' => [
            'condition'    => 'new',
            'new_path'     => '/merchants',
            'legacy_route' => 'merchant.index',
        ],
        'master_merchant_add' => [
            'condition'    => 'new',
            'new_path'     => '/merchants/create',
            'legacy_route' => 'merchant.create',
        ],

        // Other (Lainnya)
        'other_user_all' => [
            'condition'    => 'new',
            'new_path'     => '/users',
            'legacy_route' => 'user.index',
        ],
        'other_user_add' => [
            'condition'    => 'new',
            'new_path'     => '/users/create',
            'legacy_route' => 'user.create',
        ],
        'other_setting_announcement' => [
            'condition'    => 'new',
            'new_path'     => '/settings/announcements',
            'legacy_route' => 'setting.announcement.index',
        ],
        'other_setting_form' => [
            'condition'    => 'new',
            'new_path'     => '/settings/form',
            'legacy_route' => 'setting.form.index',
        ],
        'other_setting_school' => [
            'condition'    => 'new',
            'new_path'     => '/settings/school',
            'legacy_route' => 'setting.school.index',
        ],
        'other_setting_profile' => [
            'condition'    => 'new',
            'new_path'     => '/my-profile',
            'legacy_route' => 'setting.myProfile',
        ],
        'other_setting_system' => [
            'condition'    => 'new',
            'new_path'     => '/settings',
            'legacy_route' => 'setting.setting',
        ],
        'other_auth_log' => [
            'condition'    => 'new',
            'new_path'     => '/auth-logs',
            'legacy_route' => 'auth-log.index',
        ],
    ],
];
