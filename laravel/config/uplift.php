<?php

/** The out-of-India uplift percentage (configurable via admin dashboard). */
return [
    'uplift_pct'  => env('UPLIFT_PCT', 10),
    'uplift_ship' => env('UPLIFT_SHIP', 200),
];
