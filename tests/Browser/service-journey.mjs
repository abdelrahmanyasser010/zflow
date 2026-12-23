// Run with Playwright against the isolated local review build.
import assert from 'node:assert/strict';
import { chromium } from 'playwright';

const browser = await chromium.launch();
try {
  for (const locale of ['en', 'ar']) {
    for (const width of [320, 1366]) {
      const page = await browser.newPage({
        viewport: { width, height: 800 },
        hasTouch: width === 320,
        colorScheme: width === 320 ? 'dark' : 'light',
        reducedMotion: width === 320 ? 'reduce' : 'no-preference',
      });
      await page.route('**/*', route => route.request().url().startsWith('http://127.0.0.1:19347/')
        && route.request().method() === 'GET' ? route.continue() : route.abort());
      await page.goto('http://127.0.0.1:19347/' + locale);
      const choices = page.locator('main .service-entry');
      await choices.first().waitFor();
      assert.equal(await choices.count(), 6);
      const diagram = page.locator('main .journey');
      const steps = diagram.locator('.station-button');
      const arrows = diagram.locator('.journey-arrow');
      const descriptions = new Set();
      for (const choice of await choices.all()) {
        await choice.press('Enter');
        assert.equal(await choice.getAttribute('aria-pressed'), 'true');
        assert.equal(await choice.locator('..').locator('a').getAttribute('href'),
          await diagram.locator('..').locator('a').getAttribute('href'));
        assert.equal(await arrows.first().isDisabled(), true);
        assert.equal(await steps.count(), 5);
        for (const step of await steps.all()) {
          await step.click();
          assert.equal(await step.getAttribute('aria-pressed'), 'true');
          const caption = diagram.locator('[aria-live][aria-atomic]');
          assert.equal(await caption.locator('strong').innerText(), await step.locator('.sr-only').innerText());
          descriptions.add(await caption.locator('p').innerText());
          assert.ok(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth));
        }
        assert.ok(await arrows.last().isDisabled());
        await arrows.first().press('Space');
        assert.equal(await steps.nth(3).getAttribute('aria-pressed'), 'true');
        if (width === 320) assert.equal(await diagram.evaluate(el => el.getAnimations({ subtree: true }).length), 0);
      }
      assert.equal(descriptions.size, 30);
      assert.equal(await page.locator('main .work-grid, main a[href*="/portfolio/"]').count(), 0);
      assert.equal(await page.locator('html').evaluate(el => el.classList.contains('dark')), width === 320);
      const selector = page.locator('#business-need');
      const answers = new Set();
      const height = (await page.locator('#needs').boundingBox()).height;
      for (const key of ['zoho', 'software', 'mobile', 'data', 'it', 'ai']) {
        const row = page.locator('#expertise #' + key);
        const button = row.locator('button');
        if (width === 320) await button.tap();
        else await button.hover();
        await row.locator('button[aria-pressed=true]').waitFor({ timeout: 2000 });
        assert.equal(await button.getAttribute('aria-pressed'), 'true');
        await selector.selectOption(key);
        const target = await row.locator('a').getAttribute('href');
        assert.equal(await page.locator('#needs a').getAttribute('href'), target);
        answers.add(await page.locator('#recommendation .answer:visible p').innerText());
        assert.equal((await page.locator('#needs').boundingBox()).height, height);
      }
      assert.equal(answers.size, 6);
      await page.goto('http://127.0.0.1:19347/' + locale + '/portfolio');
      assert.equal(await page.locator('h1').innerText(), locale === 'en' ? 'Projects & Case Studies' : 'المشاريع ودراسات الحالة');
      await page.close();
      console.log(locale, width, 'passed');
    }
  }
} finally {
  await browser.close();
}
