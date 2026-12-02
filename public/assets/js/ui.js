import { createMine } from './mine.js';

const $ = s => document.querySelector(s);
let mine = null;

const host = $('.mine-host');
const fleetPanel = $('#fleet-panel');
let fleet = null;
try { const raw = $('#flota-3d'); if (raw) fleet = JSON.parse(raw.textContent); } catch { fleet = null; }

const fmt = (v, unit = '', dec = 0) => v === null || v === undefined || v === '' ? '—' : Number(v).toLocaleString('es-PE', { maximumFractionDigits: dec }) + (unit ? ' ' + unit : '');
const el = (tag, cls, txt) => { const n = document.createElement(tag); if (cls) n.className = cls; if (txt !== undefined) n.textContent = txt; return n; };

function showVehicle(rec) {
  const box = $('#fleet-detail');
  document.querySelectorAll('.fleet-chip').forEach(c => c.classList.toggle('active', !!rec && c.dataset.fleetId === String(rec.id)));
  if (!rec) {
    box.replaceChildren(el('p', 'fleet-hint', 'Toca un camión en el modelo 3D o elige uno de la lista para ver su información.'));
    return;
  }
  const base = fleetPanel.dataset.base;
  const head = el('div', 'fleet-title');
  const t = el('div');
  t.append(el('strong', '', rec.codigo), el('span', 'subtitle', rec.descripcion || ''));
  const badge = el('span', 'badge s' + rec.estado_id); badge.append(el('i', 'dot'), document.createTextNode(rec.estado));
  head.append(t, badge);

  const dl = el('dl', 'fleet-data');
  const rows = [
    ['Equipo', rec.equipo || '—'], ['Ruta', rec.ruta || '—'], ['Velocidad', fmt(rec.velocidad, 'km/h', 1)],
    ['Tiempo de ciclo', fmt(rec.ciclo, 'min', 1)], ['Operador', rec.operador || '—'], ['Horómetro', fmt(rec.horometro, 'h', 1)],
    ['Responsable', rec.responsable || '—'],
  ];
  rows.forEach(([k, v]) => dl.append(el('dt', '', k), el('dd', '', v)));

  const fuel = el('div', 'fleet-fuel');
  const pct = rec.combustible === null ? null : Math.max(0, Math.min(100, Number(rec.combustible)));
  const lab = el('div', 'fleet-fuel-label'); lab.append(el('span', '', 'Combustible'), el('b', '', pct === null ? 'Sin dato' : fmt(pct, '%')));
  const bar = el('div', 'fleet-bar'); const fill = el('i'); fill.style.width = (pct ?? 0) + '%'; if (pct !== null && pct < 25) fill.className = 'low'; bar.append(fill);
  fuel.append(lab, bar);

  const acts = el('div', 'fleet-actions');
  const follow = el('button', 'button', 'Seguir en el mapa'); follow.type = 'button'; follow.dataset.fleetFollow = rec.id;
  const ficha = el('a', 'button', 'Ver ficha'); ficha.href = `${base}/ficha/${rec.id}`; ficha.target = '_blank'; ficha.rel = 'noopener';
  acts.append(follow, ficha);
  if (fleetPanel.dataset.editar === '1') { const ed = el('a', 'button', 'Editar'); ed.href = `${base}/editar/${rec.id}`; acts.append(ed); }

  box.replaceChildren(head, dl, fuel, acts);
}

if (host) {
  try {
    mine = createMine(host, { large: host.dataset.large === '1', mode: Number(host.dataset.mode) || 1, fleet, onSelect: fleetPanel ? showVehicle : null });
  } catch (err) {
    host.innerHTML = '<div class="empty">No fue posible iniciar WebGL. Revisa la aceleración gráfica del navegador.</div>';
    console.error(err);
  }
}
$('#speed')?.addEventListener('input', e => { mine?.speed(Number(e.target.value)); $('#speed-value').textContent = e.target.value + '×'; });
$('#route-layer')?.addEventListener('change', e => mine?.layer(e.target.checked));

document.addEventListener('click', async e => {
  const chip = e.target.closest('[data-fleet-id]');
  if (chip) { if (!mine?.select(chip.dataset.fleetId, true)) showVehicle(fleet?.find(f => String(f.id) === chip.dataset.fleetId) || null); return; }
  const fol = e.target.closest('[data-fleet-follow]');
  if (fol) { mine?.select(fol.dataset.fleetFollow, true); return; }
  const t = e.target.closest('[data-action]');
  if (!t) { if (!e.target.closest('.sidebar')) $('.sidebar')?.classList.remove('open'); return; }
  switch (t.dataset.action) {
    case 'menu': e.stopPropagation(); $('.sidebar').classList.toggle('open'); break;
    case 'theme': {
      const root = document.documentElement;
      const dark = root.dataset.theme ? root.dataset.theme === 'dark' : matchMedia('(prefers-color-scheme: dark)').matches;
      root.dataset.theme = dark ? 'light' : 'dark';
      try { localStorage.setItem('stratum.theme', root.dataset.theme); } catch { }
      break;
    }
    case 'pause': if (mine) t.innerHTML = t.innerHTML.replace(/<path d="[^"]*"/, `<path d="${mine.pause() ? 'M7 4v16M17 4v16' : 'm8 4 12 8-12 8z'}"`); break;
    case 'reset3d': mine?.reset(); break;
    case 'vr': try { await mine?.vr(); } catch (err) { toast(err.message); } break;
  }
});

document.addEventListener('submit', e => {
  const f = e.target;
  if (f.dataset.confirm && !confirm(f.dataset.confirm)) e.preventDefault();
  else f.querySelector('[type=submit]')?.setAttribute('disabled', '');
});

function toast(msg) { const el = $('#toast'); if (!el) return; el.textContent = msg; el.classList.add('show'); clearTimeout(toast.t); toast.t = setTimeout(() => el.classList.remove('show'), 3500); }
if ($('#toast.show')) toast.t = setTimeout(() => $('#toast').classList.remove('show'), 3500);

document.querySelector('.record-form .invalid')?.focus();

// Asignación de módulos (pantalla de Usuarios)
const asig = document.querySelector('[data-asignacion]');
if (asig) {
  const cajas = [...asig.querySelectorAll('input[name="modulos[]"]')];
  const total = asig.querySelector('[data-asig-total]');
  const rol = document.querySelector('select[name="rol"]');
  const pintar = () => {
    const n = cajas.filter(c => c.checked).length;
    const admin = rol?.value === 'admin';
    total.textContent = admin ? 'El administrador tiene acceso a los 20 módulos.' : `${n} de ${cajas.length} módulos asignados`;
    asig.querySelector('.asig-grid').classList.toggle('asig-off', admin);
  };
  asig.addEventListener('click', ev => {
    const b = ev.target.closest('[data-asig]');
    if (!b) return;
    cajas.forEach(c => { c.checked = b.dataset.asig === 'todos'; });
    pintar();
  });
  asig.addEventListener('change', pintar);
  rol?.addEventListener('change', pintar);
  pintar();
}

addEventListener('pagehide', () => mine?.dispose());
