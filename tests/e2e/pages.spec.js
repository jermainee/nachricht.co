const { test, expect } = require('./fixtures');

test('front page is German by default', async ({ page }) => {
    await page.goto('/');
    await expect(page).toHaveTitle('Nachricht.co - Die verschlüsselte Einweg-Nachricht');
    await expect(page.locator('html')).toHaveAttribute('lang', 'de');
    await expect(page.locator('#linkForm')).toBeHidden();
});

test('language can be switched in the navbar', async ({ page }) => {
    await page.goto('/');
    await page.hover('.navbar-item.has-dropdown');
    await page.click('.navbar-dropdown a[hreflang="en"]');

    await expect(page).toHaveURL('/en');
    await expect(page.locator('html')).toHaveAttribute('lang', 'en');
    await expect(page).toHaveTitle('Nachricht.co - The encrypted one-time message');
});

for (const lang of ['en', 'nl', 'ru']) {
    test(`/${lang} renders the front page in ${lang}`, async ({ page }) => {
        await page.goto(`/${lang}`);
        await expect(page.locator('html')).toHaveAttribute('lang', lang);
    });
}

test('/de redirects permanently to the front page', async ({ page }) => {
    const response = await page.goto('/de');
    const redirect = await response.request().redirectedFrom().response();

    expect(redirect.status()).toBe(301);
    await expect(page).toHaveURL('/');
    await expect(page.locator('html')).toHaveAttribute('lang', 'de');
});

for (const [link, path, title] of [
    ['Häufig gestellte Fragen', '/faq', 'Häufig gestellte Fragen'],
    ['Datenschutz', '/datenschutz', 'Datenschutzerklärung'],
    ['Impressum', '/impressum', 'Impressum'],
]) {
    test(`footer links to ${path}`, async ({ page }) => {
        await page.goto('/');
        await page.click(`footer a[href="${path}"][title="${link}"]`);

        await expect(page).toHaveURL(path);
        await expect(page).toHaveTitle(`${title} - Nachricht.co`);
    });
}

for (const [lang, imprint, privacy] of [
    ['en', '/en/imprint', '/en/privacy'],
    ['nl', '/nl/impressum', '/nl/privacy'],
    ['ru', '/ru/imprint', '/ru/privacy'],
]) {
    test(`legal pages are available in ${lang}`, async ({ page }) => {
        await page.goto(`/${lang}`);

        await page.click(`footer a[href="${imprint}"]`);
        await expect(page).toHaveURL(imprint);
        await expect(page.locator('html')).toHaveAttribute('lang', lang);
        await expect(page.locator('.legalPage')).not.toContainText('USt-IdNr');

        await page.click(`footer a[href="${privacy}"]`);
        await expect(page).toHaveURL(privacy);
        await expect(page.locator('html')).toHaveAttribute('lang', lang);
        await expect(page.locator('.legalPage__translationNotice a[href="/datenschutz"]')).toBeVisible();
    });
}

test('language menu leads to the translated legal page', async ({ page }) => {
    await page.goto('/impressum');
    await page.hover('.navbar-item.has-dropdown');
    await page.click('.navbar-dropdown a[hreflang="nl"]');

    await expect(page).toHaveURL('/nl/impressum');
    await expect(page.locator('html')).toHaveAttribute('lang', 'nl');
});

test('English front page can be switched back to German', async ({ page }) => {
    await page.goto('/en');
    await page.hover('.navbar-item.has-dropdown');
    await page.click('.navbar-dropdown a[hreflang="de"]');

    await expect(page).toHaveURL('/');
    await expect(page.locator('html')).toHaveAttribute('lang', 'de');
});

test('front page follows the browser language', async ({ browser, baseURL }) => {
    const context = await browser.newContext({ baseURL, locale: 'nl-NL' });
    await context.route(url => !url.href.startsWith(baseURL), route => route.abort());
    const page = await context.newPage();

    await page.goto('/');
    await expect(page.locator('html')).toHaveAttribute('lang', 'nl');
    await expect(page).toHaveTitle('Nachricht.co - Het gecodeerde eenrichtingsbericht');

    await context.close();
});

test('mobile language menu opens on every page', async ({ page }) => {
    await page.setViewportSize({ width: 375, height: 700 });
    await page.goto('/datenschutz');
    await page.click('#mobileLanguageButton');

    await expect(page.locator('#mobileLanguageButton')).toHaveAttribute('aria-expanded', 'true');
    await expect(page.locator('#mobileLanguageMenu')).toBeVisible();
    await expect(page.locator('.navbar-dropdown a[hreflang="ru"]')).toBeVisible();
});

for (const [path, target] of [['/faq/aes', '/faq/aes'], ['/faq/tls', '/faq/tls'], ['/aes', '/faq/aes'], ['/tls', '/faq/tls']]) {
    test(`${path} shows ${target}`, async ({ page }) => {
        const response = await page.goto(path);

        expect(response.status()).toBe(200);
        await expect(page).toHaveURL(target);
    });
}

test('unknown page returns 404', async ({ page }) => {
    const response = await page.goto('/does-not-exist');

    expect(response.status()).toBe(404);
});
