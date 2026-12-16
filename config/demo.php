<?php

/*
|--------------------------------------------------------------------------
| Demo mode
|--------------------------------------------------------------------------
|
| Visitors can try the employer dashboard without signing up: "Try the demo"
| creates a throwaway account with a sample company and jobs and signs them
| in. What a demo account posts is visible only to that account, never on the
| public board, and the account is deleted when it expires or logs out.
| See docs/demo-mode.md.
|
*/

return [

    // Show "Try the demo" and allow demo accounts to be created.
    'enabled' => (bool) env('DEMO_ENABLED', true),

    // Hours before a demo account and everything in it is deleted.
    'lifetime_hours' => (int) env('DEMO_LIFETIME_HOURS', 24),

    // Demo accounts one IP address can start per hour.
    'per_ip_per_hour' => (int) env('DEMO_PER_IP_PER_HOUR', 5),

    // Demo accounts that can exist at once, so scripts can't fill the database
    // by switching IP addresses.
    'max_accounts' => (int) env('DEMO_MAX_ACCOUNTS', 500),

    // Jobs one demo account can have.
    'max_jobs' => (int) env('DEMO_MAX_JOBS', 10),

];
