import assert from 'node:assert/strict';
import { readFile } from 'node:fs/promises';
import test from 'node:test';
import { isTabNavigationKey, resolveTabKey } from './navTabs.js';

const mobileMenu = await readFile(new URL('./Components/layout/MobileMenu.vue', import.meta.url), 'utf8');
const desktopMenu = await readFile(new URL('./Components/layout/SolutionsMenu.vue', import.meta.url), 'utf8');

const families = ['services', 'products'];

test('arrow keys move between family tabs and wrap around', () => {
    assert.equal(resolveTabKey(families, 'services', 'ArrowRight'), 'products');
    assert.equal(resolveTabKey(families, 'products', 'ArrowRight'), 'services');
    assert.equal(resolveTabKey(families, 'products', 'ArrowLeft'), 'services');
    assert.equal(resolveTabKey(families, 'services', 'ArrowLeft'), 'products');
});

test('home and end select the first and last tab', () => {
    assert.equal(resolveTabKey(families, 'products', 'Home'), 'services');
    assert.equal(resolveTabKey(families, 'services', 'End'), 'products');
});

test('unrelated keys and empty tab lists are ignored', () => {
    assert.equal(resolveTabKey(families, 'services', 'Enter'), null);
    assert.equal(resolveTabKey(families, 'services', 'ArrowDown'), null);
    assert.equal(resolveTabKey([], 'services', 'ArrowRight'), null);
    assert.equal(isTabNavigationKey('ArrowRight'), true);
    assert.equal(isTabNavigationKey('Enter'), false);
});

test('mobile menu handles arrow keys only inside the solutions tablist', () => {
    assert.match(mobileMenu, /@keydown="onTablistKeydown"/);
    assert.match(mobileMenu, /getAttribute\?\.\('role'\) !== 'tab'/);
    assert.doesNotMatch(mobileMenu, /'keydown', onKeydown/);
});

test('mobile menu document listener only reacts to escape', () => {
    assert.match(mobileMenu, /onDocumentKeydown/);
    assert.doesNotMatch(mobileMenu, /ArrowRight|ArrowLeft/);
});

test('both menus use unique tab and panel ids with roving tabindex', () => {
    for (const source of [mobileMenu, desktopMenu]) {
        assert.match(source, /:tabindex="family === f\.key \? 0 : -1"/);
        assert.match(source, /role="tab"/);
        assert.match(source, /role="tabpanel"/);
        assert.match(source, /:aria-controls="`[^`]*-panel-\$\{f\.key\}`"/);
        const prefix = source === mobileMenu ? 'mobile' : 'desktop';
        for (const key of families) {
            assert.ok(source.includes(' aria-labelledby="' + prefix + '-solutions-tab-' + key + '"'));
        }
    }

    assert.match(mobileMenu, /mobile-solutions-tab-/);
    assert.match(mobileMenu, /mobile-solutions-panel-/);
    assert.match(desktopMenu, /desktop-solutions-tab-/);
    assert.match(desktopMenu, /desktop-solutions-panel-/);
});

test('keyboard navigation moves focus to the newly selected tab', () => {
    assert.match(mobileMenu, /mobile-solutions-tab-\$\{next\}`\)\?\.focus\(\)/);
    assert.match(desktopMenu, /desktop-solutions-tab-\$\{next\}`\)\?\.focus\(\)/);
});
