'use strict';
const { test } = require('node:test');
const assert = require('node:assert/strict');
const { readFileSync } = require('node:fs');
const { join } = require('node:path');
const { runInNewContext } = require('node:vm');
const source = readFileSync(join(__dirname, '../web/pwa/register.js'), 'utf8');

function harness({ installed = false, dismissed = false, agent = 'Android Chrome' } = {}) {
    const events = {};
    const elements = Object.fromEntries(['pwa-install', 'pwa-install-button', 'pwa-install-help', 'pwa-install-close'].map(id => [id, {
        hidden: true, handlers: {}, attributes: {},
        addEventListener(name, handler) { this.handlers[name] = handler; },
        setAttribute(name, value) { this.attributes[name] = value; }
    }]));
    const stored = {};
    runInNewContext(source, {
        window: { isSecureContext: true, matchMedia: () => ({ matches: installed, addEventListener() {} }), addEventListener(name, handler) { events[name] = handler; } },
        document: { getElementById: id => elements[id] },
        navigator: { userAgent: agent },
        sessionStorage: { getItem: () => dismissed ? '1' : null, setItem(key, value) { stored[key] = value; } },
        console: { warn() {} }
    });
    return { events, elements, stored, click: id => elements[id].handlers.click() };
}

function installEvent() {
    let resolve;
    const event = {
        prevented: false, calls: 0,
        preventDefault() { this.prevented = true; },
        userChoice: new Promise(done => { resolve = done; }),
        prompt() { this.calls++; resolve({ outcome: 'dismissed' }); return Promise.resolve(); }
    };
    return { event, resolve };
}

test('Android offers instructions even before Chrome allows a prompt', async () => {
    const app = harness();
    assert.equal(app.elements['pwa-install'].hidden, false);
    await app.click('pwa-install-button');
    assert.equal(app.elements['pwa-install-help'].hidden, false);
    assert.match(app.elements['pwa-install-help'].textContent, /Chrome/);
});

test('does not suppress the native banner and invokes the prompt once on click', async () => {
    const app = harness();
    const { event } = installEvent();
    app.events.beforeinstallprompt(event);
    assert.equal(event.prevented, false);
    await app.click('pwa-install-button');
    assert.equal(event.calls, 1);
    await app.click('pwa-install-button');
    assert.equal(event.calls, 1);
    assert.equal(app.elements['pwa-install-help'].hidden, false);
});

test('native browser installation consumes the event and hides the offer', async () => {
    const app = harness();
    const { event, resolve } = installEvent();
    app.events.beforeinstallprompt(event);
    resolve({ outcome: 'accepted' });
    await event.userChoice;
    assert.equal(app.elements['pwa-install'].hidden, true);
    assert.equal(event.calls, 0);
});

test('close persists for this tab and standalone mode stays hidden', () => {
    const app = harness();
    app.click('pwa-install-close');
    assert.equal(app.elements['pwa-install'].hidden, true);
    assert.equal(app.stored['pwa-install-dismissed'], '1');
    assert.equal(harness({ dismissed: true }).elements['pwa-install'].hidden, true);
    assert.equal(harness({ installed: true }).elements['pwa-install'].hidden, true);
});
