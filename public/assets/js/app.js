/* Storm-Ops Phase-1 UI behaviours — zero-dependency vanilla JS */
(function () {
  'use strict';

  var body = document.body;

  /* mobile sidebar */
  function toggleNav(force) {
    var open = typeof force === 'boolean' ? force : !body.classList.contains('nav-open');
    body.classList.toggle('nav-open', open);
  }
  document.addEventListener('click', function (e) {
    if (e.target.closest('[data-nav-toggle]')) toggleNav();
    if (e.target.closest('.scrim')) toggleNav(false);
    if (e.target.closest('.nav a')) toggleNav(false);
  });

  /* destructive-action confirm */
  document.addEventListener('submit', function (e) {
    var msg = e.target.getAttribute('data-confirm');
    if (msg && !window.confirm(msg)) e.preventDefault();
  });

  /* flash auto-dismiss */
  window.setTimeout(function () {
    document.querySelectorAll('.flash').forEach(function (f) {
      f.style.transition = 'opacity .5s, transform .5s';
      f.style.opacity = '0';
      f.style.transform = 'translateY(-6px)';
      window.setTimeout(function () { f.remove(); }, 500);
    });
  }, 4600);

  /* ---------- slice D: kanban drag & drop (mouse + touch + pen, pointer events) ---------- */
  var board = document.querySelector('[data-kanban]');
  if (board && board.getAttribute('data-can-drag') === '1') {
    var drag = null;
    var csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';

    function laneFromPoint(x, y) {
      var el = document.elementFromPoint(x, y);
      return el ? el.closest('.lane') : null;
    }
    function clearHints() {
      board.querySelectorAll('.lane.drop-hint').forEach(function (l) { l.classList.remove('drop-hint'); });
    }
    function tidyLane(body) {
      if (!body) return;
      var lane = body.closest('.lane');
      var n = body.querySelectorAll('.kan-card').length;
      var counter = lane.querySelector('[data-count]');
      if (counter) counter.textContent = n;
      var empty = body.querySelector('.lane-empty');
      if (n === 0 && !empty) {
        var d = document.createElement('div');
        d.className = 'lane-empty';
        d.textContent = 'Drop repairs here';
        body.appendChild(d);
      } else if (n > 0 && empty) {
        empty.remove();
      }
    }
    function toast(msg, bad) {
      var t = document.createElement('div');
      t.className = 'kan-toast';
      if (bad) { t.style.borderColor = 'rgba(248,113,113,.5)'; t.style.color = 'var(--bad)'; }
      t.textContent = msg;
      document.body.appendChild(t);
      window.setTimeout(function () {
        t.style.transition = 'opacity .4s'; t.style.opacity = '0';
        window.setTimeout(function () { t.remove(); }, 420);
      }, 2400);
    }
    function restoreCard(d) {
      if (d.originNext && d.originNext.parentElement === d.originBody) {
        d.originBody.insertBefore(d.card, d.originNext);
      } else {
        d.originBody.appendChild(d.card);
      }
      d.card.setAttribute('data-stage', d.originStage);
      tidyLane(d.originBody);
    }

    board.addEventListener('pointerdown', function (e) {
      if (e.pointerType === 'mouse' && e.button !== 0) return;
      var card = e.target.closest('.kan-card.draggable');
      if (!card || e.target.closest('a,button,input,select,textarea,label')) return;
      drag = { card: card, pid: e.pointerId, startX: e.clientX, startY: e.clientY, moved: false, ghost: null };
    });

    window.addEventListener('pointermove', function (e) {
      if (!drag || e.pointerId !== drag.pid) return;
      var dx = e.clientX - drag.startX, dy = e.clientY - drag.startY;
      if (!drag.moved) {
        if (Math.abs(dx) < 8 && Math.abs(dy) < 8) return;
        if (Math.abs(dy) > Math.abs(dx) + 6) { drag = null; return; } // vertical scroll intent wins
        var card = drag.card, r = card.getBoundingClientRect();
        drag.grabX = e.clientX - r.left;
        drag.grabY = e.clientY - r.top;
        drag.originBody = card.parentElement;
        drag.originNext = card.nextElementSibling;
        drag.originStage = card.getAttribute('data-stage');
        var ghost = card.cloneNode(true);
        ghost.classList.add('kan-ghost');
        ghost.classList.remove('draggable');
        ghost.style.width = r.width + 'px';
        ghost.style.left = r.left + 'px';
        ghost.style.top = r.top + 'px';
        document.body.appendChild(ghost);
        card.classList.add('drag-src');
        drag.ghost = ghost;
        drag.moved = true;
      }
      drag.ghost.style.left = (e.clientX - drag.grabX) + 'px';
      drag.ghost.style.top = (e.clientY - drag.grabY) + 'px';
      clearHints();
      var lane = laneFromPoint(e.clientX, e.clientY);
      if (lane) lane.classList.add('drop-hint');
      var r2 = board.getBoundingClientRect();
      if (e.clientX > r2.right - 44) board.scrollLeft += 14;
      else if (e.clientX < r2.left + 44) board.scrollLeft -= 14;
      if (e.cancelable) e.preventDefault(); // keep the page from scrolling mid-drag
    }, { passive: false });

    function swallowClick(ev) { ev.preventDefault(); ev.stopPropagation(); }

    function endDrag(e, cancelled) {
      if (!drag || e.pointerId !== drag.pid) return;
      var d = drag; drag = null;
      if (!d.moved) return;
      if (e.cancelable) e.preventDefault();
      d.ghost.remove();
      d.card.classList.remove('drag-src');
      clearHints();
      window.addEventListener('click', swallowClick, true);
      window.setTimeout(function () { window.removeEventListener('click', swallowClick, true); }, 120);

      var lane = cancelled ? null : laneFromPoint(e.clientX, e.clientY);
      if (!lane || lane.getAttribute('data-stage') === d.originStage) { d.card.classList.remove('kan-lands'); return; }

      var newBody = lane.querySelector('.lane-body');
      var prevBody = d.card.parentElement;
      newBody.appendChild(d.card);
      d.card.setAttribute('data-stage', lane.getAttribute('data-stage'));
      tidyLane(prevBody); tidyLane(newBody);

      var fd = new FormData();
      fd.append('_method', 'PATCH');
      fd.append('_token', csrf);
      fd.append('stage', lane.getAttribute('data-stage'));

      fetch(d.card.getAttribute('data-move-url'), {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
        body: fd,
        credentials: 'same-origin'
      }).then(function (res) {
        if (!res.ok) throw new Error('HTTP ' + res.status);
        return res.json();
      }).then(function (json) {
        d.card.classList.add('kan-lands');
        window.setTimeout(function () { d.card.classList.remove('kan-lands'); }, 480);
        toast('✅ ' + json.ro_no + ' → ' + json.label);
      }).catch(function () {
        restoreCard(d);
        tidyLane(newBody);
        toast('⚠️ Move failed — card put back. Try again.', true);
      });
    }

    window.addEventListener('pointerup', function (e) { endDrag(e, false); });
    window.addEventListener('pointercancel', function (e) { endDrag(e, true); });
  }
})();
