
<?php

return [

    'bookings_verified' => env(
        'BOOKINGS_IDENTITIES_VERIFIED',
        false
    ),

    'links' => [

        'admin' => [

            'bookings' => env(
                'ADMIN_BOOKINGS_URL'
            ),

            'payments' => env(
                'ADMIN_PAYMENTS_URL'
            ),

            'reviews' => env(
                'ADMIN_REVIEWS_URL'
            ),

        ],

        'customer' => [

            'book' => env(
                'CUSTOMER_BOOK_URL'
            ),

            'services' => env(
                'CUSTOMER_SERVICES_URL'
            ),

            'bookings' => env(
                'CUSTOMER_BOOKINGS_URL'
            ),

            'payments' => env(
                'CUSTOMER_PAYMENTS_URL'
            ),

            'reviews' => env(
                'CUSTOMER_REVIEWS_URL'
            ),

        ],

        'beautician' => [

            'appointments' => env(
                'BEAUTICIAN_APPOINTMENTS_URL'
            ),

            'reviews' => env(
                'BEAUTICIAN_REVIEWS_URL'
            ),

        ],

    ],

];
