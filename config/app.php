<?php
// config/app.php

return [
    'name' => 'Street Coffee POS',
    'tagline' => 'Artisanal Coffee On The Go',
    'version' => '1.0.0',
    'timezone' => 'Asia/Jakarta',
    'currency' => 'IDR',
    'locale' => 'id_ID',
    'base_url' => getenv('APP_URL') ?: '',
    'session_name' => 'street_coffee_sess',
    'session_lifetime' => 86400, // 24 hours
];
