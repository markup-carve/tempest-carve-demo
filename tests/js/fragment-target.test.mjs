import assert from 'node:assert/strict';
import { test } from 'node:test';
import { fragmentTarget } from '../../app/fragment-target.js';

const ids = ['Café-👋', 'plain', '100%'];
globalThis.document = { getElementById: (id) => (ids.includes(id) ? id : null) };

test('finds the element a fragment names', () => {
    assert.equal(fragmentTarget('#Caf%C3%A9-%F0%9F%91%8B'), 'Café-👋');
    assert.equal(fragmentTarget('#plain'), 'plain');
    assert.equal(fragmentTarget('#100%'), '100%');
    assert.equal(fragmentTarget('#missing'), null);
    assert.equal(fragmentTarget(''), null);
});
