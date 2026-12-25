import assert from 'node:assert/strict';
import test from 'node:test';

import { bindForms, bindPasswords } from '../../resources/js/animations/auth/controls.js';

test('keeps password toggles without a matching input hidden', () => {
    const toggles = ['missing-password', 'existing-password'].map(id => {
        const toggle = new EventTarget();
        toggle.hidden = true;
        toggle.dataset = { label: 'password' };
        toggle.getAttribute = () => id;
        toggle.setAttribute = () => {};

        return toggle;
    });
    const documentInputs = new Map([['existing-password', { type: 'password' }]]);

    globalThis.document = {
        getElementById: id => documentInputs.get(id) ?? null,
    };
    globalThis.window = new EventTarget();

    const root = {
        querySelectorAll: selector => selector === '[data-password-toggle]' ? toggles : [],
    };

    bindPasswords(root, new AbortController().signal);

    assert.equal(toggles[0].hidden, true);
    assert.equal(toggles[1].hidden, false);
});

test('does not attach loading UI to submit controls without a label hook', () => {
    const submit = new EventTarget();
    const children = [];
    submit.querySelector = () => null;
    submit.append = child => children.push(child);
    submit.hasAttribute = () => true;
    submit.id = '';

    globalThis.document = {
        createElement: () => ({ hidden: true, dataset: {}, textContent: '' }),
    };
    globalThis.window = new EventTarget();

    const root = new EventTarget();
    root.dataset = { authPage: 'login' };
    root.querySelectorAll = selector => selector === '[data-auth-submit]' ? [submit] : [];

    bindForms(root, new AbortController().signal);

    assert.equal(children.length, 0);
});
