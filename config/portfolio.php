<?php

return [
    'search_aliases' => [
        'edubridge' => 'إدارة المدارس مع إديو بريدج',
        'a2-store' => 'متجر إيه تو للأزياء',
        'gear' => 'جير للراكب',
        'gear-captain' => 'جير للسائق',
        'tog-pos' => 'طوق السحابي (نسخة الأونلاين)',
        'tog-local' => 'طوق المحلي (نسخة الأوفلاين)',
        'tog-windows' => 'طوق لسطح المكتب (نسخة الويندوز)',
        'fix365-kuwait' => 'فيكس 365 الكويت',
        'hogga' => 'حُجّة',
        'muthamin' => 'مُثمّن',
        'my-fanni' => 'ماي فني',
        'innobridge' => 'إينوبريدج',
    ],
    'featured' => ['edubridge', 'parcel-operations', 'a2-store'],
    // Only the isolated review renderer merges pending entries into projects.
    'pending' => [
        'roadik' => [
            'category' => 'automotive',
            'technologies' => [],
            'related' => ['gear', 'gear-captain', 'my-fanni'],
        ],
    ],
    'projects' => [
        'edubridge' => [
            'category' => 'education',
            'technologies' => ['Laravel 13', 'PHP', 'Sanctum', 'Next.js 16', 'React 19'],
        ],
        'parcel-operations' => [
            'category' => 'transport',
            'technologies' => ['TypeScript', 'React 19', 'React Router 7', 'Vite'],
        ],
        'a2-store' => [
            'category' => 'commerce',
            'technologies' => ['Next.js 16', 'React 19', 'Prisma 6', 'PostgreSQL', 'Framer Motion'],
        ],
        'gear' => [
            'category' => 'transport',
            'technologies' => [],
            'group' => 'gear',
        ],
        'tog-pos' => [
            'category' => 'business',
            'technologies' => [],
            'group' => 'tog',
        ],
        'medskai' => [
            'category' => 'education',
            'technologies' => [],
        ],
        'fix365-kuwait' => [
            'category' => 'services',
            'technologies' => ['HTML', 'Bootstrap', 'JavaScript'],
        ],
        'zdraft' => [
            'category' => 'business',
            'technologies' => [],
        ],
        'bub-book-your-beauty' => [
            'category' => 'services',
            'technologies' => [],
        ],
        'gear-captain' => [
            'category' => 'transport',
            'technologies' => [],
            'group' => 'gear',
        ],
        'tog-local' => [
            'category' => 'business',
            'technologies' => [],
            'group' => 'tog',
        ],
        'hogga' => [
            'category' => 'services',
            'technologies' => [],
        ],
        'zone-services' => [
            'category' => 'services',
            'technologies' => [],
        ],
        'tog-windows' => [
            'category' => 'business',
            'technologies' => [],
            'group' => 'tog',
        ],
        'muthamin' => [
            'category' => 'services',
            'technologies' => [],
        ],
        'my-fanni' => [
            'category' => 'services',
            'technologies' => [],
        ],
        'innobridge' => [
            'category' => 'web',
            'technologies' => [],
        ],
        'drralbayan' => [
            'category' => 'web',
            'technologies' => [],
        ],
    ],
    'galleries' => require __DIR__.'/../resources/portfolio-images.php',
];
