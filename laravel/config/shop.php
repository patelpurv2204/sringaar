<?php

/*
|--------------------------------------------------------------------------
| Shop, billing and notification settings
|--------------------------------------------------------------------------
|
| Defaults for the order-notification recipient and the details printed on
| every customer bill. Both are editable from the dashboard
| (Admin → Notifications) which stores values in the `settings` table, so
| these config values are only the fallback.
|
*/

return [

    // Where "new order" alerts are emailed. ADMIN_EMAIL in .env is the
    // fallback used until the owner sets an address in the dashboard.
    'notify_email' => env('ADMIN_EMAIL', ''),
    'notify_name'  => env('ADMIN_NAME', 'Sringaar Admin'),

    // Header/footer details on the printable customer bill.
    'invoice' => [
        'legal_name' => env('SHOP_LEGAL_NAME', 'Sringaar Saree Atelier'),
        'gstin'      => env('SHOP_GSTIN', ''),
        'note'       => env('SHOP_INVOICE_NOTE', 'Thank you for shopping with Sringaar.'),
    ],

];
