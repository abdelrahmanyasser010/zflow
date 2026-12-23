import assert from 'node:assert/strict';
import { readFile } from 'node:fs/promises';
import test from 'node:test';

const component = name => readFile(new URL('./Components/' + name + '.vue', import.meta.url), 'utf8');

test('each collection point shows its own notice before submission', async () => {
    const notice = await component('CollectionNotice');
    assert.ok(notice.includes("url('/privacy')"));
    for (const [name, purpose] of [['ContactForm', 'contact'], ['booking/StepDetails', 'booking'], ['Footer', 'interest']]) {
        const source = await component(name);
        const position = source.indexOf('<CollectionNotice purpose="' + purpose + '"');
        assert.ok(position > source.indexOf('<template>'), name);
        if (purpose !== 'booking') {
            assert.ok(position < source.indexOf('<button', position), name);
        }
    }
    const modal = await component('booking/BookingModal');
    assert.ok(modal.indexOf('<StepDetails') < modal.indexOf('@click="submit"'));
    assert.ok((await component('Footer')).includes("url('/privacy')"));
});
