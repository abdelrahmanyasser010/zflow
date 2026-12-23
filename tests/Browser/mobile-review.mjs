// Run with Playwright against an isolated, seeded local build. No submissions leave the browser.
import assert from 'node:assert/strict';
import { chromium } from 'playwright';

const root = 'http://127.0.0.1:19347';
const browser = await chromium.launch();
const issues = [];
try {
  for (const locale of ['en', 'ar']) {
    const page = await browser.newPage({ hasTouch: true, reducedMotion: 'reduce' });
    page.setDefaultTimeout(8000);
    page.on('pageerror', e => issues.push(e.message));
    page.on('console', m => { if (m.text().includes('Vue warn')) issues.push(m.text()); });
    await page.route('**/*', r => r.request().method() === 'GET' && r.request().url().startsWith(root + '/') ? r.continue() : r.abort());
    const go = path => page.goto(root + '/' + locale + path);
    const dialog = page.locator('[role=dialog]');
    for (const width of [320, 390, 844, 1366]) {
      await page.setViewportSize({ width, height: width === 844 ? 390 : 768 });
      await go('');
      const actions = page.locator('main section').first().locator('.btn');
      const [a, b] = await Promise.all([actions.nth(0).boundingBox(), actions.nth(1).boundingBox()]);
      assert.ok(Math.abs(a.y + a.height / 2 - b.y - b.height / 2) < 1);
      assert.ok(Math.min(a.height, b.height) >= 44);
      assert.equal(await actions.nth(1).getAttribute('href'), '/' + locale + '/portfolio');
      assert.ok(await page.locator('header img[alt="ZFlow Solutions"]').evaluate(e => e.complete && e.width >= 130));
      if (width < 640) {
        const group = page.locator('footer nav button').first();
        await group.tap();
        assert.equal(await group.getAttribute('aria-expanded'), 'true');
        await page.locator('footer nav a[href$="/privacy"]').waitFor();
        await group.press('Enter');
        assert.equal(await group.getAttribute('aria-expanded'), 'false');
      }
      if (width < 1280) {
        const toggle = page.locator('[aria-controls=mobile-menu]');
        await toggle.tap();
        await page.locator('#mobile-menu button.btn').tap();
        await dialog.waitFor();
        await page.keyboard.press('Escape');
        await dialog.waitFor({ state: 'hidden' });
        assert.ok(await toggle.evaluate(e => e === document.activeElement));
      } else {
        for (const trigger of await page.locator('.nav-trigger').all()) {
          await trigger.focus();
          assert.equal(await trigger.getAttribute('aria-expanded'), 'true');
          await trigger.press('Escape');
          assert.equal(await trigger.getAttribute('aria-expanded'), 'false');
        }
      }
    }
    await page.setViewportSize({ width: 320, height: 568 });
    await go('/contact');
    await page.locator('main button').first().tap();
    await dialog.locator('[aria-pressed]').first().tap();
    const dates = dialog.locator('[role=group] button[aria-pressed]:enabled');
    await dates.first().waitFor();
    const times = dialog.locator('button[dir=ltr]');
    for (const day of await dates.all()) {
      await day.tap();
      if (await times.count()) break;
    }
    await times.first().tap();
    await dialog.locator('button.btn').last().tap();
    const name = dialog.locator('input[autocomplete=name]');
    await name.waitFor();
    await page.setViewportSize({ width: 320, height: 340 });
    await dialog.locator('button.btn').last().tap();
    await page.waitForFunction(() => document.activeElement?.getAttribute('autocomplete') === 'name');
    assert.equal(await name.getAttribute('aria-invalid'), 'true');
    await page.keyboard.press('Escape');
    await dialog.waitFor({ state: 'hidden' });
    await go('/zoho/crm');
    const section = page.locator('main h2 button').first();
    await section.tap();
    assert.equal(await section.getAttribute('aria-expanded'), 'true');
    await page.addStyleTag({ content: 'html { font-size: 125% }' });
    assert.ok(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth));
    await page.close();
    console.log(locale, 'passed');
  }
  assert.deepEqual(issues, []);
} finally {
  await browser.close();
}
