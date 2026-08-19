
<div class="sigpad-wrap">
  <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px">
    <b>✍️ Signature pad</b>
    <button type="button" id="sigpad-clear" class="btn btn-ghost btn-sm">↺ Clear</button>
  </div>
  <canvas id="sigpad" style="width:100%;height:190px;background:#fff;border:2px dashed var(--line, #22314f);border-radius:10px;touch-action:none;cursor:crosshair;display:block"></canvas>
  <input type="hidden" name="signature_png" id="sigpad-data">
  <p class="faint" style="margin:6px 0 0" id="sigpad-hint">Draw with mouse, finger or stylus — this image is sealed into the record forever.</p>
</div>
<script>
(function () {
  var canvas = document.getElementById('sigpad');
  if (!canvas || canvas.dataset.bound) return; canvas.dataset.bound = '1';
  var hidden = document.getElementById('sigpad-data');
  var clearBtn = document.getElementById('sigpad-clear');
  var hint = document.getElementById('sigpad-hint');
  var ctx = canvas.getContext('2d');
  var drawing = false, strokes = 0, last = null;

  function fit() {
    var dpr = window.devicePixelRatio || 1;
    var w = canvas.clientWidth, h = canvas.clientHeight;
    if (!w) return;
    canvas.width = Math.round(w * dpr);
    canvas.height = Math.round(h * dpr);
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    ctx.lineWidth = 2.6; ctx.lineCap = 'round'; ctx.lineJoin = 'round';
    ctx.strokeStyle = '#0a1730';
    strokes = 0; hidden.value = '';
  }

  function pos(e) {
    var r = canvas.getBoundingClientRect();
    return { x: e.clientX - r.left, y: e.clientY - r.top };
  }

  function exportPng() {
    if (!strokes) { hidden.value = ''; return; }
    var out = document.createElement('canvas');
    out.width = canvas.width; out.height = canvas.height;
    var octx = out.getContext('2d');
    octx.fillStyle = '#ffffff';
    octx.fillRect(0, 0, out.width, out.height); // ink on paper, never transparent
    octx.drawImage(canvas, 0, 0);
    hidden.value = out.toDataURL('image/png');
  }

  canvas.addEventListener('pointerdown', function (e) {
    e.preventDefault();
    drawing = true; last = pos(e);
    try { canvas.setPointerCapture(e.pointerId); } catch (_) {}
  });
  canvas.addEventListener('pointermove', function (e) {
    if (!drawing) return;
    var p = pos(e);
    ctx.beginPath(); ctx.moveTo(last.x, last.y); ctx.lineTo(p.x, p.y); ctx.stroke();
    last = p; strokes++;
    if (hint && strokes === 1) hint.textContent = 'Looking good — submit when ready.';
  });
  function end() { if (drawing) { drawing = false; exportPng(); } }
  canvas.addEventListener('pointerup', end);
  canvas.addEventListener('pointercancel', end);
  canvas.addEventListener('pointerleave', end);
  if (clearBtn) clearBtn.addEventListener('click', function () {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    strokes = 0; hidden.value = '';
    if (hint) hint.textContent = 'Draw with mouse, finger or stylus — this image is sealed into the record forever.';
  });
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', fit); else fit();
  window.addEventListener('resize', function () { if (!strokes) fit(); });

  /* Helper for host pages: returns true when the pad has ink. */
  window.sigpadHasInk = function () { return strokes > 0 && hidden.value !== ''; };
  window.sigpadError = function (msg) {
    if (hint) { hint.textContent = '⚠️ ' + msg; hint.style.color = 'var(--bad, #f87171)'; }
    canvas.style.borderColor = 'var(--bad, #f87171)';
    canvas.scrollIntoView({ block: 'center', behavior: 'smooth' });
  };
})();
</script>
<?php /**PATH /home/user/rextech/stormops/storm-ops/resources/views/partials/signature-pad.blade.php ENDPATH**/ ?>