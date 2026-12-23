# ZFlow Solutions

> Technology built around your business.

A modern, bilingual (English/Arabic) B2B technology services website for ZFlow Solutions — offering Zoho & ERP consulting, custom software engineering, and IT services.

## Overview

ZFlow Solutions is a business technology company serving Egypt, Saudi Arabia, and UAE markets. We help organizations simplify operations, connect systems, and build scalable digital solutions through three core pillars:

1. **Zoho & ERP Services** — Consulting, implementation, customization, integration, automation, migration, support, and training across the Zoho ecosystem
2. **Software Engineering** — Websites, e-commerce, custom web applications, business portals, and internal management systems
3. **IT Services** — Custom business applications, system integration, automation engineering, infrastructure & support

## Tech Stack

- **Backend:** Laravel 13 (PHP 8.4.1+)
- **Frontend:** Vue 3 + Inertia.js
- **Styling:** Tailwind CSS
- **Build:** Vite
- **Database:** SQLite (dev) / PostgreSQL/MySQL (production)
- **Queue:** Database (configurable)
- **Testing:** PHPUnit (PHP), Node.js built-in test runner (`node --test`, JS)
- **Internationalization:** English & Arabic (RTL support)

## Features

- **Bilingual Support** — Full English/Arabic with RTL support
- **Multi-theme** — Light/Dark mode with system preference detection
- **Booking System** — Multi-step consultation booking with WhatsApp redirect
- **Contact** — General inquiry form plus a consultation booking modal, both validated server-side
- **Video Resources** — YouTube integration with modal playback
- **Interest list** — Footer signup stores the email address only; no newsletter delivery or unsubscribe workflow exists yet
- **SEO** — Meta tags, canonical URL, sitemap, hreflang, basic Open Graph
- **Accessibility** — Semantic markup, keyboard navigation and RTL support; not yet audited against a WCAG conformance level
- **Responsive** — Mobile-first layout using Tailwind breakpoints (640 / 768 / 1024 / 1280px)

## Getting Started

### Prerequisites

- PHP 8.4.1+
- Composer
- Node.js 20+ & npm
- SQLite (development) or PostgreSQL/MySQL (production)

### Installation

```bash
# Clone repository
git clone https://github.com/zflow-solutions/zflow.git
cd zflow

# Install PHP dependencies
composer install

# Install JS dependencies
npm install

# Environment setup
cp .env.example .env
php artisan key:generate

# Configure environment (see .env.example)
# - APP_URL, APP_TIMEZONE, APP_LOCALE
# - DB_CONNECTION, DB_DATABASE
# - MAIL_* (for notifications)
# - WHATSAPP_NUMBER (for booking redirects)
# - YOUTUBE_API_KEY / YOUTUBE_CHANNEL_ID (for video sync)

# Database
php artisan migrate

# Build assets
npm run build

# Start development server
php artisan serve
```

### Development

```bash
# Start Vite dev server (separate terminal)
npm run dev

# Run tests
php artisan test
npm test

# Lint
./vendor/bin/pint
./vendor/bin/pint --test
```

### Production Build

```bash
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## Configuration

### Environment Variables

| Variable | Description | Required |
|----------|-------------|----------|
| `APP_URL` | Production URL | Yes |
| `APP_TIMEZONE` | Scheduling timezone | Yes |
| `APP_LOCALE` | Default locale (en/ar) | Yes |
| `DB_CONNECTION` | Database driver | Yes |
| `DB_DATABASE` | Database name | Yes |
| `MAIL_MAILER` | Mail driver | For notifications |
| `MAIL_FROM_ADDRESS` | Sender email | Yes |
| `MAIL_FROM_NAME` | Sender name | Yes |
| `ZFLOW_LEADS_EMAIL` | Lead notifications | Recommended |
| `WHATSAPP_NUMBER` | WhatsApp Business (E.164) | For booking redirects |
| `YOUTUBE_API_KEY` | YouTube Data API v3 | For video sync |
| `YOUTUBE_CHANNEL_ID` | Channel ID | For RSS fallback |

The YouTube channel handle is fixed in `config/services.php` (`services.youtube.handle`).

### Booking Configuration

Edit `config/booking.php`:

```php
'services' => [
    ['key' => 'general', 'duration' => 30],
    ['key' => 'zoho_erp', 'duration' => 60],
    ['key' => 'web', 'duration' => 60],
    ['key' => 'software', 'duration' => 60],
    ['key' => 'it', 'duration' => 60],
],
'hours' => [
    'monday' => ['09:00', '17:00'],
    // ...
    'friday' => null,  // closed
    'saturday' => null,
],
'slot_minutes' => 60,
'lead_hours' => 2,
'max_days' => 14,
```

## Project Structure

```
app/
├── Http/Controllers/          # Controllers (PageController, BookingController, etc.)
├── Http/Middleware/           # Inertia sharing, locale, timezone
├── Mail/                      # Mailable classes
├── Models/                    # Eloquent models
├── Services/                  # Business logic (YoutubeService)
├── Console/Commands/          # Scheduled commands (youtube:sync)
└── Http/Requests/             # Form requests

resources/
├── js/
│   ├── Pages/                 # Inertia pages (Home, Services, Solutions, About, etc.)
│   ├── Components/            # Vue components
│   │   ├── home/              # Homepage sections
│   │   ├── booking/           # Booking modal
│   │   ├── layout/            # Layout components
│   │   └── ...
│   ├── Components/            # Shared components
│   ├── composables/           # Vue composables (useI18n, booking.js)
│   └── app.js                 # Entry point
├── css/app.css                # Tailwind + custom styles
├── views/                     # Blade templates (app.blade.php, sitemap)
└── lang/
    ├── en/site.php            # English translations
    └── ar/site.php            # Arabic translations

config/
├── booking.php                # Booking configuration
├── products.php               # Zoho product detail pages
├── services.php               # WhatsApp, YouTube, etc.
└── ...

tests/
├── Feature/                   # Feature tests (Booking, Contact, etc.)
└── Unit/                      # Unit tests
```

## Internationalization

All user-facing strings are managed in:
- `lang/en/site.php` — English translations
- `lang/ar/site.php` — Arabic translations

Use `t('key')` in Vue components and `__('key')` in PHP.

### Adding Translations

1. Add key to `lang/en/site.php`
2. Add corresponding key to `lang/ar/site.php`
3. Use `t('key')` in Vue or `__('key')` in PHP

## Testing

```bash
# Run all tests
php artisan test

# Run specific test suite
php artisan test --filter=BookingTest

# Run with coverage
php artisan test --coverage
```

### Frontend Tests

Frontend tests use the Node.js built-in test runner (no extra dependency) and live next to the source they cover:

```bash
# Run all frontend tests
npm test

# Run a single test file
node --test resources/js/bookingAvailability.test.js
```

## Deployment

### Production Checklist

- [ ] `APP_ENV=production`
- [ ] `APP_DEBUG=false`
- [ ] `APP_URL` set to production domain
- [ ] `APP_DEBUG=false`
- [ ] Database migrated: `php artisan migrate --force`
- [ ] Assets built: `npm run build`
- [ ] Caches cleared: `php artisan optimize:clear && php artisan optimize`
- [ ] Queue worker running: `php artisan queue:work --daemon`
- [ ] Scheduler running: `* * * * * php artisan schedule:run`
- [ ] SSL certificate installed
- [ ] WhatsApp number configured
- [ ] Email/SMTP verified
- [ ] YouTube API key configured (optional)

### Queue Worker

```bash
# Production
php artisan queue:work --queue=default,notifications --tries=3 --timeout=60 --daemon

# With supervisor (recommended)
# /etc/supervisor/conf.d/zflow-worker.conf
```

### Scheduler

```bash
# Add to crontab
* * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1
```

## Internationalization

- **English** (default) — `en`
- **Arabic** — `ar` (RTL support)
- Language detection via `Accept-Language` header
- Manual switching via language selector
- RTL layout automatically applied for Arabic
- Font: Plus Jakarta Sans (Latin), IBM Plex Sans Arabic (Arabic)

## Accessibility

Accessibility work in progress — **not** a certified or audited WCAG conformance claim:

- Semantic HTML5
- ARIA labels and roles
- Keyboard navigation (Tab, Enter, Escape, Arrow keys)
- Focus indicators
- Reduced motion support (`prefers-reduced-motion`)
- RTL support for Arabic

A formal WCAG audit (and any contrast certification) has not been performed.

## Performance

- Vite production build with code splitting
- Lazy-loaded images (`loading="lazy"`)
- Font preloading
- CSS/JS minification
- Asset fingerprinting
- Gzip/Brotli compression (server-side)

## Security

- CSRF protection on all forms
- XSS protection (Inertia + Vue)
- SQL injection prevention (Eloquent ORM)
- Rate limiting on forms (`throttle:5,1`)
- Honeypot field on forms
- Secure headers (CSP, HSTS via web server)
- Input validation (server + client)

## License

Proprietary — ZFlow Solutions. All rights reserved.

## Support

For technical questions or business inquiries:
- Email: info@zflow-solutions.com
- WhatsApp: [Configured number]
- Website: https://zflow-solutions.com