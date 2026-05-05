<?php

$superAdminEmails = array_filter(array_map(
    static fn ($email) => strtolower(trim($email)),
    explode(',', (string) env('SUPER_ADMIN_EMAILS', ''))
));

return [
    'super_admin_emails' => $superAdminEmails,
];
