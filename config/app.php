<?php
return [
    'name'=>env('APP_NAME','Finance Planner'), 'env'=>env('APP_ENV','production'),
    'debug'=>(bool)env('APP_DEBUG',false), 'url'=>env('APP_URL','http://localhost'),
    'asset_url'=>env('ASSET_URL'),
    'timezone'=>env('APP_TIMEZONE','Asia/Kuala_Lumpur'), 'locale'=>env('APP_LOCALE','en'),
    'fallback_locale'=>'en', 'faker_locale'=>'en_US', 'cipher'=>'AES-256-CBC',
    'key'=>env('APP_KEY'), 'previous_keys'=>array_filter(explode(',',env('APP_PREVIOUS_KEYS',''))),
    'maintenance'=>['driver'=>'file'], 'allow_registration'=>(bool)env('APP_ALLOW_REGISTRATION',true),
];
