<?php
return [
    // Set only after Google AdSense approval. No fake publisher ID.
    'enabled' => env('ADSENSE_ENABLED', false),
    'publisher_id' => env('ADSENSE_PUBLISHER_ID'), // e.g. ca-pub-0000000000000000
    'slot_in_content' => env('ADSENSE_SLOT_IN_CONTENT'),
    'contact_email' => env('CONTACT_EMAIL'),
];
