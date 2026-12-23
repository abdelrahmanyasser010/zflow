import assert from 'node:assert/strict';
import test from 'node:test';
import { readFile } from 'node:fs/promises';

const source = async (path) => readFile(new URL(path, import.meta.url), 'utf8');

test('global WhatsApp button uses the configured number and localized accessible label', async () => {
    const [component, layout, services, inertia] = await Promise.all([
        source('./Components/WhatsAppButton.vue'),
        source('./Layouts/AppLayout.vue'),
        source('../../config/services.php'),
        source('../../app/Http/Middleware/HandleInertiaRequests.php'),
    ]);

    assert.match(component, /:href="whatsappUrl"/);
    assert.match(component, /:aria-label="t\('whatsapp\.label'\)"/);
    assert.match(component, /viewBox="0 0 448 512"/); // WhatsApp brand mark
    assert.match(layout, /<WhatsAppButton\s*\/>/);
    assert.match(services, /env\('WHATSAPP_NUMBER', '201035743383'\)/);
    assert.match(inertia, /'number' => config\('services\.whatsapp\.number'\)/);
});

test('button placement follows reading direction and fits mobile safe areas below overlays', async () => {
    const [component, modal, css] = await Promise.all([
        source('./Components/WhatsAppButton.vue'),
        source('./Components/booking/BookingModal.vue'),
        source('../css/app.css'),
    ]);

    assert.match(component, /end-4/);
    assert.match(component, /safe-area-inset-bottom/);
    assert.match(component, /sm:bottom-5/);
    assert.match(component, /z-40/);
    assert.match(modal, /z-\[60\]/);
    assert.match(css, /prefers-reduced-motion:\s*reduce/);
    assert.match(component, /dark:bg|dark:text|bg-\[#25D366\]/);
});
