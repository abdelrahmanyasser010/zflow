import assert from 'node:assert/strict';
import test from 'node:test';
import { buildWhatsAppLink } from './useI18n.js';

test('builds a valid WhatsApp URL with an encoded message', () => {
    assert.equal(
        buildWhatsAppLink('201000000000', 'Hello & welcome'),
        'https://wa.me/201000000000?text=Hello%20%26%20welcome'
    );
});

test('returns null when the number is missing', () => {
    assert.equal(buildWhatsAppLink(undefined, 'Hello'), null);
    assert.equal(buildWhatsAppLink(null, 'Hello'), null);
    assert.equal(buildWhatsAppLink('', 'Hello'), null);
});

test('returns null when the number is invalid', () => {
    assert.equal(buildWhatsAppLink('not-a-number', 'Hello'), null);
    assert.equal(buildWhatsAppLink('1234567', 'Hello'), null);
    assert.equal(buildWhatsAppLink('1234567890123456', 'Hello'), null);
    assert.equal(buildWhatsAppLink('+201000000000', 'Hello'), null);
    assert.equal(buildWhatsAppLink('201 000 000 000', 'Hello'), null);
});
