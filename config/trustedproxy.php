<?php

// Only infrastructure that overwrites forwarded headers may appear here.
$default = env('APP_ENV') === 'local' ? '127.0.0.1,::1' : '';
$proxies = array_filter(array_map('trim', explode(',', (string) env('TRUSTED_PROXIES', $default))));
foreach ($proxies as $proxy) {
    if (! filter_var($proxy, FILTER_VALIDATE_IP)) {
        throw new InvalidArgumentException('TRUSTED_PROXIES must contain individual proxy IP addresses.');
    }
}

return ['proxies' => array_values($proxies)];
