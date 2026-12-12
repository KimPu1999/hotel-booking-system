<?php

return [
    'mfa_required_roles' => ['super_admin', 'platform_admin', 'organization_admin', 'hotel_owner', 'hotel_manager', 'receptionist', 'finance_manager', 'accountant', 'hr_director', 'hr_manager', 'hr_officer', 'payroll_manager', 'payroll_officer'],
    'mfa_challenge_minutes' => 10,
    'mfa_max_attempts' => 5,
    'invitation_hours' => (int) env('ADMIN_INVITATION_HOURS', 48),
    'login_max_attempts' => 5,
    'login_decay_minutes' => 15,
    'session_idle_minutes' => 30,
    'session_absolute_hours' => 12,
];
