import test from 'node:test';
import assert from 'node:assert/strict';
import { vReveal } from './directives/reveal.js';

test('reveals run once, bound stagger and ignore stale callbacks after unmount', () => {
  const events = [];
  const el = { style: { setProperty: (_, v) => events.push(v) }, classList: { add: v => events.push(v) } };
  let callback;
  globalThis.window = {
    matchMedia: () => ({ matches: false }),
    IntersectionObserver: class {
      constructor(fn) { callback = () => fn([{ isIntersecting: true }]); }
      observe() {}
      disconnect() { events.push('stop'); }
    },
  };
  try {
    vReveal.mounted(el, { value: 900 });
    callback();
    callback();
    vReveal.unmounted(el);
    assert.deepEqual(events, ['stop', '210ms', 'entered']);
    vReveal.mounted(el, {});
    vReveal.unmounted(el);
    callback();
    window.matchMedia = () => ({ matches: true });
    vReveal.mounted(el, {});
    vReveal.unmounted(el);
    assert.deepEqual(events.slice(3), ['stop']);
  } finally {
    delete globalThis.window;
  }
});
