<?php

return [

    // Addresses that receive every website form submission, separated by commas in .env.
    'to' => array_values(array_filter(array_map('trim', explode(',', env('CONTACT_EMAIL', 'contact@savehours.co.uk'))))),

];
