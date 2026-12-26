<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Admin panel access
    |--------------------------------------------------------------------------
    |
    | Emails that are allowed into the Filament admin panel in production.
    | Provide a comma-separated list via the ADMIN_EMAILS env variable,
    | e.g. ADMIN_EMAILS="you@example.com,ops@example.com".
    |
    */

    'emails' => array_values(array_filter(array_map(
        'trim',
        explode(',', env('ADMIN_EMAILS', 'admin@techieonplatform.com'))
    ))),

];
