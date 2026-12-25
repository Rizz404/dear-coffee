<?php

return [

    // Read by Laravel's TrustProxies middleware. "*" trusts the direct caller only.
    'proxies' => env('TRUSTED_PROXIES'),

];
