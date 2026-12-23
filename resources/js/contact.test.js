import assert from 'node:assert/strict';
import { readFile } from 'node:fs/promises';
import test from 'node:test';

const contactPage = await readFile(new URL('./Pages/Contact.vue', import.meta.url), 'utf8');
const contactForm = await readFile(new URL('./Components/ContactForm.vue', import.meta.url), 'utf8');

test('contact page opens the existing consultation modal', () => {
    assert.match(contactPage, /import \{ openBooking \} from '\.\.\/booking'/);
    assert.match(contactPage, /@click="openBooking"/);
    assert.match(contactPage, /t\('nav\.cta'\)/);
});

test('contact form contains only the general inquiry workflow', () => {
    assert.doesNotMatch(contactForm, /discovery_call/);
    assert.doesNotMatch(contactForm, /preferred_time/);
    assert.doesNotMatch(contactForm, /cf-time/);
    assert.match(contactForm, /type: 'inquiry'/);
    assert.match(contactForm, /t\('contact\.type_inquiry'\)/);
    assert.match(contactForm, /t\('contact\.submit_inquiry'\)/);
    assert.match(contactForm, /v-model="form\.service"/);
    assert.match(contactForm, /form\.errors\.name/);
    assert.match(contactForm, /page\.props\.flash\.success/);
    assert.match(contactForm, /v-if="whatsappUrl"/);
});

test('booking bridge dispatches the existing modal event', async () => {
    const events = [];
    globalThis.window = {
        dispatchEvent(event) {
            events.push(event);
            return true;
        },
    };
    globalThis.CustomEvent = class CustomEvent {
        constructor(type) {
            this.type = type;
        }
    };

    const { openBooking } = await import('./booking.js');
    openBooking();

    assert.equal(events.length, 1);
    assert.equal(events[0].type, 'zflow:book');
});

test('contact errors are linked to the controls that receive focus', () => {
    for (const field of ['name', 'email', 'phone', 'company', 'service', 'message']) {
        assert.ok(contactForm.includes('aria-describedby="cf-' + field + '-error"'));
        assert.ok(contactForm.includes('id="cf-' + field + '-error"'));
        assert.ok(contactForm.includes(':aria-invalid="!!form.errors.' + field + '"'));
    }
    assert.ok(contactForm.includes('#book [aria-invalid="true"]'));
});
