(() => {
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- state ---------- */
  const state = {
    style: 'classic', color: '#ffffff', colorName: 'Optic White', method: 'Screen',
    text: 'COASTAL RUN CLUB', font: 'Syne', fill: '#0F1B33', size: 42, arch: 14, emblem: true,
    name: '',
    artX: 0,
    artY: 0,
    artScale: 100,
  };
  const ui = { zoom: 100, view: 'front', grid: false, textVisible: true, shownPrice: 183200 };
  const SNAP = [
    'style', 'color', 'colorName', 'method',
    'text', 'font', 'fill', 'size', 'arch',
    'emblem', 'artX', 'artY', 'artScale', 'name'
  ];
  const past = [], future = [];
  let current = JSON.stringify(pick(state));

  function pick(o) { return Object.fromEntries(SNAP.map(k => [k, o[k]])); }

  /* ---------- helpers ---------- */
  const money = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');
  const projectNameEl = $('#projectName');
  const defaultProjectName = projectNameEl.textContent.trim();
  const styleBtn  = () => $(`[data-style="${state.style}"]`);
  const methodBtn = () => $(`[data-method="${state.method}"]`);
  const total = () => parseFloat(styleBtn().dataset.price) + parseFloat(methodBtn().dataset.adder);

  function moveThumb(box) {
    const on = $('button.active', box), t = $('.thumb', box);
    if (!on || !t) return;
    t.style.width = on.offsetWidth + 'px';
    t.style.transform = `translateX(${on.offsetLeft - 4}px)`;
  }

  function toast(msg) {
    const t = $('#toast'); t.textContent = msg; t.classList.add('show');
    clearTimeout(toast.id); toast.id = setTimeout(() => t.classList.remove('show'), 2200);
  }

  function setRange(el) {
    el.style.setProperty('--p', ((el.value - el.min) / (el.max - el.min) * 100) + '%');
  }

  function countTo(el, to) {
    const from = ui.shownPrice;
    if (reduce || from === to) { el.textContent = money(to); ui.shownPrice = to; return; }
    const t0 = performance.now(), dur = 550;
    el.classList.remove('bump'); void el.offsetWidth; el.classList.add('bump');
    (function tick(now) {
      const p = Math.min(1, (now - t0) / dur), e = 1 - Math.pow(1 - p, 3);
      el.textContent = money(from + (to - from) * e);
      if (p < 1) requestAnimationFrame(tick); else ui.shownPrice = to;
    })(t0);
  }



  /* ---------- render ---------- */
  function render() {
    // selection states
    $$('[data-style]').forEach(b => b.classList.toggle('selected', b.dataset.style === state.style));
    $$('#baseColors .swatch').forEach(b => b.classList.toggle('selected', b.dataset.hex === state.color));
    $$('#methods button').forEach(b => b.classList.toggle('active', b.dataset.method === state.method));
    $$('#fills .fill').forEach(b => b.classList.toggle('selected', b.dataset.hex === state.fill.toUpperCase()));
    moveThumb($('#methods'));

    // shirt + labels
    $('#shirtBody').style.fill = state.color;
    $('#colorName').textContent = state.colorName;
    $('#activeModel').textContent = `${styleBtn().dataset.model} • ${state.colorName}`;
    $('#methodNote').textContent = methodBtn().dataset.note;
    projectNameEl.textContent = state.name.trim() || defaultProjectName;

    // text on shirt (first word on line 1, the rest on line 2)
    const words = state.text.trim().split(/\s+/).filter(Boolean);
    const l1 = words[0] || '', l2 = words.slice(1).join(' ');
    const fs = state.size * 0.4, y1 = 168, y2 = y1 + fs * 1.25, bend = -state.arch * 1.4;
    $('#arc1').setAttribute('d', `M120 ${y1} Q200 ${y1 + bend} 280 ${y1}`);
    $('#arc2').setAttribute('d', `M120 ${y2} Q200 ${y2 + bend} 280 ${y2}`);
    $('#line1 textPath').textContent = l1;
    $('#line2 textPath').textContent = l2;
    $$('.art-text').forEach(t => { t.style.fontFamily = `'${state.font}', sans-serif`; t.style.fill = state.fill; t.style.fontSize = fs + 'px'; });
    $('#emblemLayer').classList.toggle('hidden', !state.emblem);
    $('#textLayer').classList.toggle('hidden', !ui.textVisible);

    // Position and scale uploaded artwork
    const artImage = $('#artImage');

    artImage.setAttribute(
      'transform',
      `translate(${state.artX} ${state.artY})
       translate(200 131)
       scale(${state.artScale / 100})
       translate(-200 -131)`
    );

    // inputs
    if ($('#textInput').value !== state.text) $('#textInput').value = state.text;
    if ($('#designName').value !== state.name) $('#designName').value = state.name;
    $('#fontSelect').value = state.font;
    $('#fillHex').textContent = state.fill.toUpperCase();
    $('#sizeRange').value = state.size; $('#sizeVal').textContent = state.size + ' pt';
    $('#archRange').value = state.arch; $('#archVal').textContent = state.arch + '°';

    setRange($('#sizeRange'));
    setRange($('#archRange'));

    // Artwork placement sliders
    $('#artXRange').value = state.artX;
    $('#artXVal').textContent = state.artX;

    $('#artYRange').value = state.artY;
    $('#artYVal').textContent = state.artY;

    $('#artScaleRange').value = state.artScale;
    $('#artScaleVal').textContent = state.artScale + '%';

    setRange($('#artXRange'));
    setRange($('#artYRange'));
    setRange($('#artScaleRange'));

    $('#layerText').textContent = state.text || '(empty)';
    $('#layerCount').textContent = (ui.textVisible ? 1 : 0) + (state.emblem ? 1 : 0);
    $$('.eye')[0].classList.toggle('on', ui.textVisible);
    $$('.eye')[1].classList.toggle('on', state.emblem);
    $('#fileChip').classList.toggle('gone', !state.emblem);
    $('#check').textContent = state.emblem ? '✓ Vector passes 300 DPI screen mesh rule' : 'Add artwork to run the 300 DPI check';

    countTo($('#price'), total());
    $('#undo').disabled = !past.length; $('#redo').disabled = !future.length;
  }

  function commit() {
    const snap = JSON.stringify(pick(state));
    if (snap === current) return;
    past.push(current); future.length = 0; current = snap; render();
  }
  function restore(json) { Object.assign(state, JSON.parse(json)); current = json; render(); }

  /* ---------- left panel ---------- */
  $('#styleList').addEventListener('click', e => {
    const b = e.target.closest('[data-style]'); if (!b) return;
    state.style = b.dataset.style; commit();
  });
  $('#baseColors').addEventListener('click', e => {
    const b = e.target.closest('.swatch'); if (!b) return;
    state.color = b.dataset.hex; state.colorName = b.dataset.name; commit();
  });
  $('#methods').addEventListener('click', e => {
    const b = e.target.closest('[data-method]'); if (!b) return;
    state.method = b.dataset.method; commit();
  });

  const dz = $('#dropzone'), fi = $('#fileInput');

  /* ---------- artwork: disimpan di localStorage ---------- */
  const ART_KEY = 'craftyman_artwork';
  const MAX_ART_BYTES = 1.5 * 1024 * 1024;   // base64 menambah ±33%, jadi dibatasi

  // Semua akses localStorage dibungkus try/catch: bisa gagal kalau penuh atau diblokir browser.
  function storeArtwork(name, dataUrl) {
    try { localStorage.setItem(ART_KEY, JSON.stringify({ name, dataUrl })); return true; }
    catch { return false; }
  }
  function readArtwork() {
    try { return JSON.parse(localStorage.getItem(ART_KEY)); } catch { return null; }
  }
  function forgetArtwork() {
    try { localStorage.removeItem(ART_KEY); } catch {}
  }

  function showArtwork(src) {
    $('#artImage').setAttribute('href', src);
    $('#artImage').classList.remove('hidden');
    $('#emblem').classList.add('hidden');
  }
  function clearArtwork() {
    $('#artImage').classList.add('hidden');
    $('#artImage').removeAttribute('href');
    $('#emblem').classList.remove('hidden');
    forgetArtwork();
  }

  function takeFile(f) {
    if (!f) return;
    if (!/\.(svg|png)$/i.test(f.name)) return toast('Use an SVG or PNG file.');
    if (f.size > MAX_ART_BYTES) return toast('File too large (max 1.5 MB).');

    const reader = new FileReader();
    reader.onload = () => {
      showArtwork(reader.result);
      const saved = storeArtwork(f.name, reader.result);
      $('#fileName').textContent = f.name; $('#layerFile').textContent = f.name;
      state.emblem = true; commit(); render();
      toast(saved ? `${f.name} added` : `${f.name} added (could not be saved)`);
    };
    reader.readAsDataURL(f);
    fi.value = '';
  }
  fi.addEventListener('change', () => takeFile(fi.files[0]));
  ['dragenter', 'dragover'].forEach(ev => dz.addEventListener(ev, e => { e.preventDefault(); dz.classList.add('over'); }));
  ['dragleave', 'drop'].forEach(ev => dz.addEventListener(ev, e => { e.preventDefault(); dz.classList.remove('over'); }));
  dz.addEventListener('drop', e => takeFile(e.dataTransfer.files[0]));
  $('#fileRemove').addEventListener('click', () => { clearArtwork(); state.emblem = false; commit(); });

  /* ---------- right panel ---------- */
  let typingTimer;
  $('#textInput').addEventListener('input', e => {
    state.text = e.target.value.toUpperCase(); render();
    clearTimeout(typingTimer); typingTimer = setTimeout(commit, 500);
  });
  let nameTimer;
  $('#designName').addEventListener('input', e => {
    state.name = e.target.value; render();
    clearTimeout(nameTimer); nameTimer = setTimeout(commit, 500);
  });
  $('#fontSelect').addEventListener('change', e => { state.font = e.target.value; commit(); });
  $('#fills').addEventListener('click', e => {
    const b = e.target.closest('.fill'); if (!b) return; state.fill = b.dataset.hex; commit();
  });
  [
      ['#sizeRange', 'size'],
      ['#archRange', 'arch'],
      ['#artXRange', 'artX'],
      ['#artYRange', 'artY'],
      ['#artScaleRange', 'artScale']
  ].forEach(([sel, key]) => {
          $(sel).addEventListener('input', e => { state[key] = Number(e.target.value); render(); });
          $(sel).addEventListener('change', commit);
      });

  $$('.layer').forEach(row => {
    row.addEventListener('click', () => { $$('.layer').forEach(r => r.classList.toggle('active', r === row)); });
    $('.eye', row).addEventListener('click', e => {
      e.stopPropagation();
      if (row.dataset.layer === 'textLayer') ui.textVisible = !ui.textVisible; else { state.emblem = !state.emblem; commit(); }
      render();
    });
  });

  /* ---------- canvas ---------- */
  const box = $('#printBox'), area = $('#printArea'), label = $('#areaLabel');
  const VIEWS = {
    front:  { x: 118, y: 108, w: 164, h: 132, text: 'Chest Area • 10.5" × 8.2"', on: true },
    back:   { x: 118, y: 90,  w: 164, h: 200, text: 'Back Area • 10.5" × 12.0"',  on: false },
    sleeve: { x: 326, y: 98,  w: 36,  h: 36,  text: 'Sleeve • 3.5" × 3.5"',        on: false },
  };
  function setView(name) {
    const v = VIEWS[name], mock = $('#mock');
    $$('#viewTabs button').forEach(b => b.classList.toggle('active', b.dataset.view === name));
    moveThumb($('#viewTabs'));
    if (!reduce) { mock.classList.remove('flip'); void mock.offsetWidth; mock.classList.add('flip'); }
    setTimeout(() => {
      box.style.x = v.x; box.style.y = v.y; box.style.width = v.w; box.style.height = v.h;
      label.textContent = v.text; label.setAttribute('y', v.y + v.h + 22);
      area.classList.toggle('off', !v.on);
      $$('.handle', area).forEach(h => h.style.display = v.on ? '' : 'none');
    }, reduce ? 0 : 270);
    ui.view = name;
  }
  $('#viewTabs').addEventListener('click', e => { const b = e.target.closest('[data-view]'); if (b) setView(b.dataset.view); });

  function setZoom(z) {
    ui.zoom = Math.max(50, Math.min(200, z));
    $('#mock').style.setProperty('--z', ui.zoom / 100);
    $('#zoomVal').textContent = ui.zoom + '%';
  }
  $('#zoomIn').addEventListener('click', () => setZoom(ui.zoom + 10));
  $('#zoomOut').addEventListener('click', () => setZoom(ui.zoom - 10));
  $('#gridBtn').addEventListener('click', e => {
    ui.grid = !ui.grid; e.currentTarget.classList.toggle('on', ui.grid); $('#gridlines').classList.toggle('on', ui.grid);
  });

  /* ---------- history + save ---------- */
  $('#undo').addEventListener('click', () => { if (past.length) { future.push(current); restore(past.pop()); } });
  $('#redo').addEventListener('click', () => { if (future.length) { past.push(current); restore(future.pop()); } });
  document.addEventListener('keydown', e => {
    if (!(e.ctrlKey || e.metaKey) || e.target.matches('input,select')) return;
    if (e.key === 'z') { e.preventDefault(); (e.shiftKey ? $('#redo') : $('#undo')).click(); }
  });

  async function saveDraft() {
    try {
      const res = await fetch(window.STUDIO.draftUrl, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json', Accept: 'application/json',
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({
          text: state.text, font: state.font, fill: state.fill, size: state.size, arch: state.arch,
          style: state.style, color: state.colorName, method: state.method,
          name: state.name,
          artX: state.artX,
          artY: state.artY,
          artScale: state.artScale,
        }),
      });
      if (!res.ok) throw new Error();
      const j = await res.json(); toast('Draft saved at ' + j.saved_at);
      return true;
    } catch { toast("Couldn't save the draft. Try again."); return false; }
  }
  $$('[data-save]').forEach(b => b.addEventListener('click', saveDraft));

  /* ---------- live vendor count ---------- */
  setInterval(() => { $('#vendors').textContent = 22 + Math.floor(Math.random() * 5); }, 4000);

    /* ---------- load saved draft ---------- */
  function loadDraft() {
    const d = window.STUDIO?.draft;
    if (!d) return;

    // 'color' disimpan sebagai nama warna, jadi cari swatch-nya untuk mendapat hex
    state.text = d.text ?? '';
    state.name = d.name ?? '';
    const sw = $$('#baseColors .swatch').find(b => b.dataset.name === d.color);
    if (sw) { state.color = sw.dataset.hex; state.colorName = sw.dataset.name; }
    if ($(`[data-style="${d.style}"]`)) state.style = d.style;
    if ($(`[data-method="${d.method}"]`)) state.method = d.method;

    state.text = d.text ?? '';
    state.font = d.font;
    state.fill = d.fill.toUpperCase();
    state.size = +d.size;
    state.arch = +d.arch;
    state.artX = Number(d.artX ?? 0);
    state.artY = Number(d.artY ?? 0);
    state.artScale = Number(d.artScale ?? 100);

    current = JSON.stringify(pick(state));   // jadikan ini titik awal undo/redo
    ui.shownPrice = total();                 // supaya harga tidak beranimasi dari 11.45
    toast('Draft restored');
  }

    function loadArtwork() {
    const a = readArtwork();
    if (!a || !a.dataUrl) return;
    showArtwork(a.dataUrl);
    $('#fileName').textContent = a.name; $('#layerFile').textContent = a.name;
  }

  /* ---------- init ---------- */
  window.addEventListener('resize', () => { moveThumb($('#methods')); moveThumb($('#viewTabs')); });
  loadDraft();
  loadArtwork();
  document.fonts.ready.then(() => { moveThumb($('#viewTabs')); render(); });
  render(); moveThumb($('#viewTabs'));
  $('#previewBtn').addEventListener('click', async () => {
    if (await saveDraft()) window.location.href = window.STUDIO.previewUrl;
  });
})();
