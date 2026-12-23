<?php

return [
    'pages' => [
        // Match the case-sensitive Vue page glob in resources/js/app.js.
        'paths' => [resource_path('js/Pages')],
        'extensions' => ['js', 'jsx', 'svelte', 'ts', 'tsx', 'vue'],
        'ensure_pages_exist' => false,
    ],
    'testing' => [
        'ensure_pages_exist' => true,
    ],
];
