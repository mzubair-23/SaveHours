<?php

/*
 * The product pages (products/ folder) live on their own subdomains and send
 * their forms here. Only those addresses may do so.
 */
return [

    'paths' => ['product-enquiries', 'form-token'],

    'allowed_methods' => ['GET', 'POST'],

    'allowed_origins' => [],

    'allowed_origins_patterns' => array_values(array_filter([
        '#^https://([a-z0-9-]+\.)?savehours\.co\.uk$#',
        // On your own computer also accept localhost, .test names and double-clicked files ("null").
        env('APP_ENV') === 'local' ? '#^(null|http://(localhost|127\.0\.0\.1|[a-z0-9.-]+\.test)(:\d+)?)$#' : null,
    ])),

    'allowed_headers' => ['Accept', 'Content-Type'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];
