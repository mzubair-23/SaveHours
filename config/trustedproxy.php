<?php

return [

    // Set TRUSTED_PROXIES=* only when the site sits behind Cloudflare or a load balancer, so
    // rate limits see the visitor's address. Leave empty otherwise: visitors could fake it.
    'proxies' => env('TRUSTED_PROXIES'),

];
