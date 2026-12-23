import assert from 'node:assert/strict';
import test from 'node:test';
import { readFile } from 'node:fs/promises';
import { serviceFamilies, solutionAnchors } from './data/navigation.js';

const component = name => readFile(new URL('./Components/' + name + '.vue', import.meta.url), 'utf8');

test('desktop, mobile and footer share all six family destinations', async () => {
    assert.deepEqual(serviceFamilies.map(f => f.path), [
        '/services#zoho-erp', '/services#sw-dev', '/services/ai-automation',
        '/services/mobile-development', '/services#analytics', '/services#itservices',
    ]);
    assert.equal(new Set(solutionAnchors).size, 11);
    for (const menu of ['layout/MobileMenu', 'layout/SolutionsMenu']) {
        const template = await component(menu);
        assert.match(template, /<FamilyLinks /);
        assert.match(template, /role="tablist"/);
    }
    for (const file of ['Footer', 'services/FamilyGrid', 'services/FamilyLinks']) {
        const template = await component(file);
        assert.match(template, /in serviceFamilies/);
        assert.match(template, /url\(item.path\)/);
    }
});

test('new inquiry options preserve the service field and the privacy notice', async () => {
    const form = await component('ContactForm');
    assert.match(form, /v-model="form.service"/);
    for (const value of ['ai-automation', 'mobile-development', 'analytics-bi', 'it-cloud']) {
        assert.ok(form.includes('value="' + value + '"'));
    }
    assert.match(form, /CollectionNotice purpose="contact"/);
});
