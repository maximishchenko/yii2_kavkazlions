const {test} = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const path = require('node:path');

const source = fs.readFileSync(path.join(__dirname, '../../themes/v1/web/js/maps.js'), 'utf8');
const flush = () => new Promise(resolve => setImmediate(resolve));

function setup({observer = true, existingApi = false, count = 2} = {}) {
  const scripts = [], maps = [], observations = [], unobserved = [], errors = [];
  let intersect;
  const element = () => ({hidden: true, title: 'Fullscreen', addEventListener() {}});
  const frames = Array.from({length: count}, () => {
    const canvas = element(), error = element(), fullscreen = element();
    const tools = {...element(), querySelector: () => fullscreen};
    const panel = {...element(), querySelector: selector => selector === 'button' ? element() : {}};
    return {
      dataset: {mapsApiKey: 'test-key'}, canvas, error, tools,
      querySelector: selector => ({
        '.club-map__canvas': canvas, '.club-map__tools': tools,
        '.club-map__error': error, '.club-map__panel': panel,
      })[selector],
      querySelectorAll: () => [{dataset: {coordinates: '[43,44]', name: 'Test'}}],
      closest: () => ({dataset: {kind: 'venues'}}),
      addEventListener() {},
    };
  });
  const api = {
    ready: Promise.resolve(),
    YMap: class {
      constructor(canvas) {
        maps.push(canvas);
        this.zoom = 10;
        this.projection = {toWorldCoordinates: () => ({x: 0, y: 0})};
      }
      addChild() {}
    },
  };
  for (const name of ['YMapDefaultSchemeLayer', 'YMapDefaultFeaturesLayer', 'YMapMarker', 'YMapListener']) {
    api[name] = class {};
  }
  const document = {
    querySelectorAll: () => frames,
    querySelector: () => null,
    createElement: tag => tag === 'script' ? {} : {
      ...element(), setAttribute() {}, appendChild() {},
    },
    head: {appendChild: script => scripts.push(script)},
    addEventListener() {},
  };
  const window = {matchMedia: () => ({matches: false})};
  const context = {window, document, console: {error: error => errors.push(error)}};
  if (observer) {
    context.IntersectionObserver = window.IntersectionObserver = class {
      constructor(callback, options) {
        intersect = callback;
        assert.equal(options.rootMargin, '300px 0px');
      }
      observe(frame) { observations.push(frame); }
      unobserve(frame) { unobserved.push(frame); }
    };
  }
  function installApi() { context.ymaps3 = window.ymaps3 = api; }
  if (existingApi) installApi();
  vm.runInNewContext(source, context);
  return {
    frames, scripts, maps, observations, unobserved, errors,
    enter(index, visible = true) { intersect([{target: frames[index], isIntersecting: visible}]); },
    async ready() { installApi(); scripts[0].onload(); await flush(); },
  };
}

test('offscreen maps do not request the API; each map initializes only when approached', async () => {
  const state = setup();
  assert.equal(state.observations.length, 2);
  assert.equal(state.scripts.length, 0);
  state.enter(0, false);
  assert.equal(state.scripts.length, 0);
  state.enter(0);
  assert.equal(state.scripts.length, 1);
  assert.equal(state.maps.length, 0);
  await state.ready();
  assert.deepEqual(state.maps, [state.frames[0].canvas]);
  state.enter(0);
  state.enter(1);
  await flush();
  assert.equal(state.scripts.length, 1);
  assert.deepEqual(state.maps, state.frames.map(frame => frame.canvas));
  assert.deepEqual(state.errors, []);
  assert.ok(state.frames.every(frame => frame.error.hidden && !frame.tools.hidden));
});

test('simultaneous maps share one pending API request', async () => {
  const state = setup();
  state.enter(0);
  state.enter(1);
  assert.equal(state.scripts.length, 1);
  await state.ready();
  assert.equal(state.maps.length, 2);
  assert.deepEqual(state.errors, []);
});

test('API failure shows an error on approached maps, including later maps', async () => {
  const state = setup();
  state.enter(0);
  state.scripts[0].onerror();
  await flush();
  assert.equal(state.frames[0].error.hidden, false);
  assert.equal(state.frames[1].error.hidden, true);
  state.enter(1);
  await flush();
  assert.equal(state.frames[1].error.hidden, false);
  assert.equal(state.scripts.length, 1);
  assert.equal(state.maps.length, 0);
});

test('browsers without IntersectionObserver still initialize maps', async () => {
  const state = setup({observer: false});
  assert.equal(state.scripts.length, 1);
  await state.ready();
  assert.equal(state.maps.length, 2);
  assert.deepEqual(state.errors, []);
});

test('existing API is reused and pages without maps request nothing', async () => {
  const state = setup({existingApi: true});
  state.enter(0);
  await flush();
  assert.equal(state.scripts.length, 0);
  assert.equal(state.maps.length, 1);
  assert.deepEqual(state.errors, []);
  assert.equal(setup({count: 0}).scripts.length, 0);
});
