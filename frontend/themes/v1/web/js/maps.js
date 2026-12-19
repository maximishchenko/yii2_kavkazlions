(function () {
  'use strict';

  var frames = document.querySelectorAll('.club-map__frame[data-maps-api-key]');
  if (!frames.length) return;

  // Плавающие ссылки сайта не должны закрывать элементы Яндекс Карт.
  var floating = document.querySelector('.float-btns');
  if (floating) {
    var updateFloating = function () {
      var rect = floating.getBoundingClientRect();
      var covered = Array.prototype.some.call(frames, function (frame) {
        var box = frame.getBoundingClientRect();
        return box.top < rect.bottom && box.bottom > rect.top && box.right > rect.left;
      });
      floating.style.visibility = covered ? 'hidden' : '';
    };
    window.addEventListener('scroll', updateFloating, {passive: true});
    window.addEventListener('resize', updateFloating);
    window.addEventListener('load', updateFloating);
    updateFloating();
  }

  var apiReady;
  var started = new WeakSet();

  function loadApi() {
    if (!apiReady) {
      apiReady = new Promise(function (resolve, reject) {
        if (window.ymaps3) {
          window.ymaps3.ready.then(resolve, reject);
          return;
        }
        var script = document.createElement('script');
        script.src = 'https://api-maps.yandex.ru/v3/?apikey=' + encodeURIComponent(frames[0].dataset.mapsApiKey) + '&lang=ru_RU';
        script.async = true;
        script.onerror = function () { reject(new Error('Map API failed to load')); };
        script.onload = function () {
          if (!window.ymaps3) return reject(new Error('Map API unavailable'));
          window.ymaps3.ready.then(resolve, reject);
        };
        document.head.appendChild(script);
      });
    }
    return apiReady;
  }

  function loadMap(frame) {
    if (started.has(frame)) return;
    started.add(frame);
    loadApi().then(function () {
      try {
        initMap(frame);
      } catch (error) {
        showError(frame);
        console.error(error);
      }
    }, function () { showError(frame); });
  }

  if ('IntersectionObserver' in window) {
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        observer.unobserve(entry.target);
        loadMap(entry.target);
      });
    }, {rootMargin: '300px 0px'});
    frames.forEach(function (frame) { observer.observe(frame); });
  } else {
    frames.forEach(loadMap);
  }

  function showError(frame) {
    frame.querySelector('.club-map__error').hidden = false;
    frame.querySelector('.club-map__tools').hidden = true;
  }

  function locationFor(points, singleZoom) {
    var first = points[0].coordinates;
    var min = first.slice(), max = first.slice();
    points.forEach(function (point) {
      point.coordinates.forEach(function (value, axis) {
        min[axis] = Math.min(min[axis], value);
        max[axis] = Math.max(max[axis], value);
      });
    });
    if (min[0] === max[0] && min[1] === max[1]) return {center: first, zoom: singleZoom};
    return {bounds: [min, max]};
  }

  // Группируем логотипы по расстоянию в пикселях при текущем масштабе.
  function groupCities(points, zoom) {
    var scale = Math.pow(2, zoom + 7);
    var groups = [];
    points.forEach(function (point) {
      var group = groups.find(function (item) {
        return Math.hypot(item.x - point.world.x, item.y - point.world.y) * scale < 68;
      });
      if (!group) {
        group = {x: point.world.x, y: point.world.y, points: []};
        groups.push(group);
      }
      group.points.push(point);
      group.x += (point.world.x - group.x) / group.points.length;
      group.y += (point.world.y - group.y) / group.points.length;
    });
    return groups;
  }

  function initMap(frame) {
    var canvas = frame.querySelector('.club-map__canvas');
    var tools = frame.querySelector('.club-map__tools');
    var panel = frame.querySelector('.club-map__panel');
    var details = panel.querySelector('.club-map__details');
    var closeButton = panel.querySelector('button');
    var isCalendar = frame.closest('.club-map').dataset.kind === 'events';
    var points = Array.from(frame.querySelectorAll('template[data-coordinates]'), function (template) {
      return {coordinates: JSON.parse(template.dataset.coordinates), name: template.dataset.name, template: template};
    });
    var initial = locationFor(points, isCalendar ? 10 : 16);
    var map = new ymaps3.YMap(canvas, {
      location: initial,
      theme: 'dark',
      zoomRounding: 'smooth',
      margin: [56, 44, 78, 92],
      behaviors: ['drag', 'pinchZoom', 'dblClick']
    });

    map.addChild(new ymaps3.YMapDefaultSchemeLayer({
      customization: [
        {elements: 'geometry', stylers: [{saturation: -0.85}, {lightness: -0.12}]},
        {tags: {all: ['land']}, elements: 'geometry', stylers: [{color: '#202125'}]},
        {tags: {all: ['vegetation']}, elements: 'geometry', stylers: [{color: '#242e2d'}]},
        {tags: {all: ['water']}, elements: 'geometry', stylers: [{color: '#182b39'}]},
        {tags: {all: ['road']}, elements: 'geometry.fill', stylers: [{saturation: -1}]},
        {elements: 'label.text.fill', stylers: [{color: '#d3d5da'}]}
      ]
    }));
    map.addChild(new ymaps3.YMapDefaultFeaturesLayer({}));
    // Map tiles are decorative; the map itself already has an accessible name.
    function describeTiles() {
      canvas.querySelectorAll('img:not([alt])').forEach(function (image) {
        image.setAttribute('alt', '');
      });
    }
    if (window.MutationObserver) {
      new window.MutationObserver(describeTiles).observe(canvas, {childList: true, subtree: true});
      describeTiles();
    }
    tools.hidden = false;
    var active, markers = [], lastZoom;
    var duration = window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 350;

    function closePanel(restoreFocus) {
      if (!active) return;
      panel.hidden = true;
      active.setAttribute('aria-expanded', 'false');
      if (restoreFocus) active.focus({preventScroll: true});
      active = null;
    }

    function showPanel(button, items) {
      if (active === button) return closePanel(true);
      closePanel(false);
      active = button;
      active.setAttribute('aria-expanded', 'true');
      details.replaceChildren();
      items.forEach(function (point) {
        details.appendChild(point.template.content.cloneNode(true));
      });
      panel.hidden = false;
      details.scrollTop = 0;
      closeButton.focus({preventScroll: true});
    }

    function move(location) {
      closePanel(false);
      map.setLocation(Object.assign({duration: duration}, location));
    }

    function addMarker(group) {
      var items = group.points;
      var cluster = items.length > 1;
      var coordinates = cluster ? map.projection.fromWorldCoordinates({x: group.x, y: group.y}) : items[0].coordinates;
      var button = document.createElement('button');
      button.type = 'button';
      button.className = 'club-pin';
      button.title = items.map(function (item) { return item.name; }).join(', ');
      button.setAttribute('aria-label', button.title);
      button.setAttribute('aria-expanded', 'false');
      if (cluster) {
        var count = document.createElement('span');
        count.textContent = items.length;
        button.appendChild(count);
      }
      button.addEventListener('click', function (event) {
        event.stopPropagation();
        if (cluster && map.zoom < 19) {
          move(locationFor(items, 19));
        } else {
          showPanel(button, items);
        }
      });
      var marker = new ymaps3.YMapMarker({coordinates: coordinates}, button);
      map.addChild(marker);
      markers.push(marker);
    }

    points.forEach(function (point) {
      point.world = map.projection.toWorldCoordinates(point.coordinates);
    });

    function renderMarkers() {
      var zoom = Math.floor(map.zoom * 4) / 4;
      if (lastZoom === zoom) return;
      lastZoom = zoom;
      closePanel(false);
      markers.forEach(function (marker) { map.removeChild(marker); });
      markers = [];
      groupCities(points, zoom).forEach(addMarker);
    }

    renderMarkers();
    map.addChild(new ymaps3.YMapListener({
      onResize: function () {
        // Сначала API обновляет размеры проекции, затем можно пересчитать границы.
        requestAnimationFrame(function () {
          map.setLocation(Object.assign({duration: 0}, initial));
          if (floating) updateFloating();
        });
      },
      onUpdate: function (event) {
        if (!event.mapInAction) renderMarkers();
      }
    }));
    closeButton.addEventListener('click', function () { closePanel(true); });
    canvas.addEventListener('click', function () { closePanel(false); });

    var fullscreen = tools.querySelector('[data-action="fullscreen"]');
    var expandLabel = fullscreen.title;
    function setExpanded(expanded) {
      frame.classList.toggle('is-expanded', expanded);
      fullscreen.title = expanded ? tools.dataset.collapse : expandLabel;
      fullscreen.setAttribute('aria-label', fullscreen.title);
      fullscreen.setAttribute('aria-pressed', String(expanded));
    }
    document.addEventListener('fullscreenchange', function () {
      setExpanded(document.fullscreenElement === frame);
    });
    frame.addEventListener('keydown', function (event) {
      if (event.key !== 'Escape') return;
      if (active) closePanel(true);
      else if (!document.fullscreenElement) setExpanded(false);
    });
    tools.addEventListener('click', function (event) {
      var button = event.target.closest('button');
      if (!button) return;
      switch (button.dataset.action) {
        case 'zoom-in': move({zoom: map.zoom + 1}); break;
        case 'zoom-out': move({zoom: map.zoom - 1}); break;
        case 'fit': move(initial); break;
        case 'fullscreen':
          if (document.fullscreenElement === frame) document.exitFullscreen();
          else if (frame.classList.contains('is-expanded')) setExpanded(false);
          else if (frame.requestFullscreen && document.fullscreenEnabled) {
            frame.requestFullscreen().catch(function () { setExpanded(true); });
          } else setExpanded(true);
          break;
      }
    });
  }
})();
