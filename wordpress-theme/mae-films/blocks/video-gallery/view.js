/* Video gallery: category filters and the pop-up player. */
(function () {
  'use strict';

  var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var esc = function (s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  };
  var fmt = function (str) {
    var args = Array.prototype.slice.call(arguments, 1), i = 0;
    return String(str).replace(/%(\d\$)?[sd]/g, function (m, pos) {
      return pos ? args[parseInt(pos, 10) - 1] : args[i++];
    });
  };
  var PLAY_ICON = '<svg viewBox="0 0 18 18" aria-hidden="true"><path d="M3 1.5v15l13-7.5z" fill="currentColor"/></svg>';

  /* Thumbnail fallback. YouTube's large thumbnail does not exist for every
     video: it answers with a 404 or with a 120px grey placeholder. */
  function fallbackThumb(img) {
    var alt = img.getAttribute('data-fallback');
    if (!alt || img.dataset.fellBack) return;
    img.dataset.fellBack = '1';
    img.src = alt;
  }
  function checkThumb(img) {
    if (img.complete && (img.naturalWidth === 0 || img.naturalWidth <= 120)) fallbackThumb(img);
  }
  document.addEventListener('error', function (e) {
    if (e.target.matches && e.target.matches('img[data-fallback]')) fallbackThumb(e.target);
  }, true);
  document.addEventListener('load', function (e) {
    var t = e.target;
    if (t.matches && t.matches('img[data-fallback]') && t.naturalWidth && t.naturalWidth <= 120) fallbackThumb(t);
  }, true);

  function creditLine(w) {
    var tail = [w.client ? 'for ' + w.client : '', w.year || ''].filter(Boolean).join(', ');
    return [w.roles, tail].filter(Boolean).join(' — ');
  }

  function init(root) {
    var dataEl = root.querySelector('.mae-gallery-data');
    if (!dataEl) return;
    var data = JSON.parse(dataEl.textContent);
    var works = data.works, LARGE = data.large, L = data.labels;

    var gridFeature = root.querySelector('.grid--feature');
    var gridCompact = root.querySelector('.grid--compact');
    var gridDivider = root.querySelector('.grid-divider');
    var dividerText = gridDivider.textContent.trim();
    var grids = root.querySelector('.grids');
    var filtersEl = root.querySelector('.filters');
    var filterStatus = root.querySelector('.filter-status');
    var currentFilter = '__all';
    var currentList = [];

    root.querySelectorAll('img[data-fallback]').forEach(checkThumb);

    function cardHTML(w, index, large, layout, order) {
      var tags = '<span class="tag">' + esc(w.cat) + '</span>' +
        (w.mature ? '<span class="tag tag--mature">' + esc(L.mature) + '</span>' : '');
      var blurb = (large && w.blurb) ? '<p class="card__blurb">' + esc(w.blurb) + '</p>' : '';
      var img = w.thumb ? '<img src="' + esc(w.thumb) + '"' + (w.fallback ? ' data-fallback="' + esc(w.fallback) + '"' : '') +
        ' alt="" width="1280" height="720" loading="lazy" decoding="async">' : '';
      return '' +
        '<li class="reveal ' + layout + '" style="--i:' + Math.min(order, 5) + '">' +
          '<article class="card">' +
            '<button class="card__btn" type="button" data-play="' + index + '" aria-label="' + esc(fmt(L.play, w.title + (w.year ? ', ' + w.year : ''))) + '">' +
              '<span class="frame"><span class="frame__img">' + img +
                '<span class="play' + (large ? '' : ' play--sm') + '">' + PLAY_ICON + '</span>' +
              '</span></span>' +
            '</button>' +
            '<div class="card__body">' +
              '<div class="card__tags">' + tags + '</div>' +
              '<h3 class="card__title">' + esc(w.title) + '</h3>' +
              '<p class="mono card__credit">' + esc(creditLine(w)) + '</p>' +
              blurb +
            '</div>' +
          '</article>' +
        '</li>';
    }

    function split() {
      var list = works.filter(function (w) { return currentFilter === '__all' || w.cat === currentFilter; });
      var large = list.filter(function (w) { return LARGE.indexOf(w.cat) !== -1; });
      var compact = list.filter(function (w) { return LARGE.indexOf(w.cat) === -1; });
      if (large.length > 1 && large[0].mature) {
        var swap = large.findIndex(function (w) { return !w.mature; });
        if (swap > 0) large.unshift(large.splice(swap, 1)[0]);
      }
      return { large: large, compact: compact };
    }

    function render() {
      var s = split(), large = s.large, compact = s.compact;
      currentList = large.concat(compact);
      var hasLead = large.length % 2 === 1;
      gridFeature.innerHTML = large.map(function (w, i) {
        var layout = 'work--lead';
        if (!(hasLead && i === 0)) {
          var n = hasLead ? i - 1 : i;
          var pair = Math.floor(n / 2), first = n % 2 === 0;
          layout = (pair % 2 === 0) === first ? 'work--wide' : 'work--narrow';
        }
        return cardHTML(w, i, true, layout, i % 2);
      }).join('');
      gridCompact.innerHTML = compact.map(function (w, i) { return cardHTML(w, large.length + i, false, '', i % 3); }).join('');
      gridFeature.hidden = !large.length;
      gridCompact.hidden = !compact.length;
      gridDivider.hidden = !(large.length && compact.length && dividerText);
      if (window.maeFilmsReveal) window.maeFilmsReveal(grids);
      else grids.querySelectorAll('.reveal').forEach(function (el) { el.classList.add('is-visible'); });
    }

    // The server already rendered the "All" view; just record its order.
    (function () { var s = split(); currentList = s.large.concat(s.compact); })();

    function setFilter(cat) {
      if (cat === currentFilter) return;
      currentFilter = cat;
      filtersEl.querySelectorAll('.chip').forEach(function (c) { c.setAttribute('aria-pressed', String(c.dataset.cat === cat)); });
      grids.classList.add('is-switching');
      window.setTimeout(function () {
        render();
        grids.classList.remove('is-switching');
        var n = currentList.length;
        filterStatus.textContent = fmt(L.showing, n, n === 1 ? L.film : L.films) + (cat === '__all' ? '' : ' ' + fmt(L['in'], cat));
      }, reducedMotion ? 0 : 240);
    }

    filtersEl.addEventListener('click', function (e) {
      var chip = e.target.closest('.chip');
      if (chip) setFilter(chip.dataset.cat);
    });
    grids.addEventListener('click', function (e) {
      var btn = e.target.closest('[data-play]');
      if (btn) openPlayer(currentList, Number(btn.dataset.play), btn);
    });

    /* ---------- Player ---------- */
    var player = root.querySelector('.modal');
    var q = function (sel) { return player.querySelector(sel); };
    var playerVideo = q('.modal__video'), playerTitle = q('.modal__title'), playerCredit = q('.modal__credit');
    var playerBlurb = q('.modal__blurb'), playerOpen = q('.modal__yt'), playerOpenLabel = q('.modal__yt-label');
    var playerNav = q('.modal__nav'), playerCount = q('.modal__count'), closeBtn = q('.modal__close');
    var playerList = [], playerIndex = 0, playerTrigger = null;

    // Keep the dialog outside transformed/animated ancestors.
    document.body.appendChild(player);

    function mediaFor(w) {
      if (w.provider === 'file') {
        var v = document.createElement('video');
        v.src = w.vid; v.controls = true; v.autoplay = true; v.playsInline = true;
        if (w.thumb) v.poster = w.thumb;
        return v;
      }
      var iframe = document.createElement('iframe');
      if (w.provider === 'vimeo') {
        var parts = String(w.vid).split(':');
        iframe.src = 'https://player.vimeo.com/video/' + encodeURIComponent(parts[0]) + '?autoplay=1&dnt=1' + (parts[1] ? '&h=' + encodeURIComponent(parts[1]) : '');
      } else {
        iframe.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(w.vid) + '?autoplay=1&rel=0&modestbranding=1';
      }
      iframe.title = w.title;
      iframe.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
      iframe.allowFullscreen = true;
      iframe.referrerPolicy = 'strict-origin-when-cross-origin';
      return iframe;
    }

    function showVideo(i) {
      var n = playerList.length;
      playerIndex = (i + n) % n;
      var w = playerList[playerIndex];
      playerVideo.replaceChildren(mediaFor(w)); // created on demand, never preloaded
      playerTitle.textContent = w.title;
      playerCredit.textContent = creditLine(w);
      playerBlurb.textContent = w.blurb || '';
      if (w.open) {
        var site = w.provider === 'vimeo' ? 'Vimeo' : 'YouTube';
        playerOpen.hidden = false;
        playerOpen.href = w.open;
        playerOpenLabel.textContent = fmt(L.openOn, site);
        playerOpen.setAttribute('aria-label', fmt(L.openOn, w.title + ' — ' + site) + ' ' + L.newTab);
      } else {
        playerOpen.hidden = true;
      }
      playerNav.hidden = n < 2;
      playerCount.textContent = String(playerIndex + 1).padStart(2, '0') + ' / ' + String(n).padStart(2, '0');
    }

    function openPlayer(list, index, trigger) {
      if (!list.length) return;
      playerList = list;
      playerTrigger = trigger || null;
      showVideo(index);
      document.documentElement.classList.add('is-locked');
      if (typeof player.showModal === 'function') player.showModal(); else player.setAttribute('open', '');
      closeBtn.focus();
    }
    function closePlayer() {
      if (typeof player.close === 'function' && player.open) player.close();
      else { player.removeAttribute('open'); onClosed(); }
    }
    function onClosed() {
      playerVideo.replaceChildren(); // removes the player so the sound stops
      document.documentElement.classList.remove('is-locked');
      if (playerTrigger && document.contains(playerTrigger)) playerTrigger.focus();
      playerTrigger = null;
    }

    player.addEventListener('close', onClosed);
    player.addEventListener('click', function (e) { if (e.target === player) closePlayer(); });
    closeBtn.addEventListener('click', closePlayer);
    q('.modal__prev').addEventListener('click', function () { showVideo(playerIndex - 1); });
    q('.modal__next').addEventListener('click', function () { showVideo(playerIndex + 1); });
    player.addEventListener('keydown', function (e) {
      if (playerList.length < 2) return;
      if (e.key === 'ArrowLeft') { e.preventDefault(); showVideo(playerIndex - 1); }
      if (e.key === 'ArrowRight') { e.preventDefault(); showVideo(playerIndex + 1); }
    });
  }

  function boot() { document.querySelectorAll('.mae-gallery').forEach(init); }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot); else boot();
})();
