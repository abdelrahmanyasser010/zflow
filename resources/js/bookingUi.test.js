import assert from 'node:assert/strict';
import test from 'node:test';
import { readFile } from 'node:fs/promises';

const source = async (path) => readFile(new URL(path, import.meta.url), 'utf8');

test('booking success screen personalizes the confirmation and shows the requested appointment details', async () => {
    const [modal, english, arabic] = await Promise.all([
        source('./Components/booking/BookingModal.vue'),
        source('../../lang/en/site.php'),
        source('../../lang/ar/site.php'),
    ]);

    assert.match(modal, /form\.name\.trim\(\)\.split\(\/\\s\+\/\)\[0\]/);
    assert.match(modal, /successHeading/);
    assert.match(modal, /page\.props\.flash\?\.bookingReference/);
    assert.match(modal, /serviceTitle/);
    assert.match(modal, /dateLabel/);
    assert.match(modal, /config\?\.timezone/);
    assert.match(modal, /t\('booking\.back_to_website'\)/);
    assert.match(english, /'success_title' => 'Congratulations, :name!'/);
    assert.match(english, /'success_msg' => 'Your consultation request has been successfully submitted\.'/);
    assert.match(arabic, /'success_title' => '.*:name!'/);
    assert.match(arabic, /'success_msg' => '.*'/);
    assert.match(arabic, /'back_to_website' => '.*'/);
});

test('booking submission disables during processing, preserves form values, and shows a safe request error', async () => {
    const [modal, details] = await Promise.all([
        source('./Components/booking/BookingModal.vue'),
        source('./Components/booking/StepDetails.vue'),
    ]);

    assert.match(modal, /:disabled="form\.processing"/);
    assert.match(modal, /onHttpException/);
    assert.match(modal, /onNetworkError/);
    assert.match(modal, /requestError\.value = t\('booking\.errors\.generic'\)/);
    assert.match(details, /v-model="form\.name"/);
    assert.match(details, /v-model="form\.email"/);
    assert.match(details, /requestError \|\| form\.errors\.submission/);
    assert.match(modal, /if \(step\.value === 3\) \{[\s\S]*?form\.reset\(\)/);
});
