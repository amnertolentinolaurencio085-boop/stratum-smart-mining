import * as THREE from './vendor/three.module.js';

const K = 0.74;
const R = 36;
const LEVELS = 7;
const H = 2.1;
const RF = 10;
const STEP = (R - RF) / LEVELS;
const FACE = 1.3;
const DEPTH = LEVELS * H;
const RAMP_W = 1.35;
const RAMP_A0 = 0.35;
const RAMP_T = 1.32 * Math.PI * 2;
const T_MIN = -0.26;

const COLORS = {
  paint: '#e9a10f', paintDark: '#b9790a', steel: '#2b2f33', tire: '#161616', glass: '#1f2c33',
  ore: '#7a5636', light: '#fff4d6', beacon: '#ff6a1a', collar: '#ff8a1f',
  strata: ['#a7865d', '#9a6b45', '#8a5c3d', '#7f6c58', '#6e6862', '#5f6061', '#565452', '#5b5148'],
  surface: '#ad9068', berm: '#b89c76', road: '#b9b09d', dump: '#8f7a64'
};

function hash(x, y) { const s = Math.sin(x * 127.1 + y * 311.7) * 43758.5453; return s - Math.floor(s); }
function vnoise(x, y) {
  const xi = Math.floor(x), yi = Math.floor(y), xf = x - xi, yf = y - yi;
  const u = xf * xf * (3 - 2 * xf), v = yf * yf * (3 - 2 * yf);
  const a = hash(xi, yi), b = hash(xi + 1, yi), c = hash(xi, yi + 1), d = hash(xi + 1, yi + 1);
  return a + (b - a) * u + (c - a) * v + (a - b - c + d) * u * v;
}
function fbm(x, y, oct = 4) { let s = 0, a = .5, f = 1; for (let i = 0; i < oct; i++) { s += a * vnoise(x * f, y * f); f *= 2.03; a *= .5; } return s; }
const smooth = (a, b, x) => { const t = Math.min(1, Math.max(0, (x - a) / (b - a))); return t * t * (3 - 2 * t); };

const rampR = t => R - t * (R - RF);
const rampA = t => RAMP_A0 - t * RAMP_T;
const rampY = t => -Math.min(1, Math.max(0, t)) * DEPTH;
function rampWorld(t, out = new THREE.Vector3()) { const a = rampA(t), r = rampR(t); return out.set(Math.cos(a) * r, rampY(t), Math.sin(a) * r * K); }

function rampAt(theta, r) {
  let best = 0, y = 0;
  for (let n = -2; n <= 3; n++) {
    const t = (RAMP_A0 - theta + n * Math.PI * 2) / RAMP_T;
    if (t < T_MIN - .02 || t > 1.04) continue;
    const dr = Math.abs(r - rampR(t));
    const w = 1 - smooth(RAMP_W, RAMP_W + 1.4, dr);
    if (w > best) { best = w; y = rampY(t); }
  }
  return [best, y];
}

function baseHeight(theta, r, x, z) {
  const jitter = (fbm(Math.cos(theta) * 3 + 7, Math.sin(theta) * 3 + 3, 3) - .5) * .5;
  if (r < R) {
    const u = Math.max(0, (R - r) / STEP + jitter);
    const k = Math.floor(u), f = u - k, faceF = FACE / STEP;
    if (k >= LEVELS) return -DEPTH + (fbm(x * .4, z * .4, 2) - .5) * .25;
    const rough = (fbm(x * 1.6, z * 1.6, 3) - .5);
    if (f < faceF) { const t = f / faceF; return -(k + t * .92 + .04 * Math.sin(t * Math.PI)) * H + rough * .35; }
    return -(k + 1) * H + rough * .08;
  }
  const d = r - R;
  let y = .45 * Math.exp(-d / 5) + (fbm(x * .035 + 11, z * .035 + 4, 4) - .45) * 4.2 * smooth(4, 40, d);
  const dump = Math.hypot(x + 62, z - 40);
  y = Math.max(y, 7.5 * smooth(32, 22, dump) + (fbm(x * .3, z * .3, 2) - .5) * .4 * smooth(32, 22, dump));
  return y;
}

let terrainCache = null;
function terrainData() {
  if (terrainCache) return terrainCache;
  const SEG = 320, radii = [];
  for (let r = .22; r < R + 8; r += .2) radii.push(r);
  for (let r = R + 8.6; r < 150; r *= 1.045) radii.push(r);
  const rings = radii.length, count = 1 + rings * SEG;
  const pos = new Float32Array(count * 3), uv = new Float32Array(count * 2), road = new Float32Array(count);
  const set = (i, theta, r) => {
    const x = Math.cos(theta) * r, z = Math.sin(theta) * r * K;
    let y = baseHeight(theta, r, x, z);
    const [w, ry] = rampAt(theta, r);
    if (w > 0) y = y + (ry - y) * w;
    pos[i * 3] = x; pos[i * 3 + 1] = y; pos[i * 3 + 2] = z; uv[i * 2] = x / 5; uv[i * 2 + 1] = z / 5; road[i] = w;
  };
  set(0, 0, 0);
  for (let i = 0; i < rings; i++) for (let j = 0; j < SEG; j++) set(1 + i * SEG + j, j / SEG * Math.PI * 2, radii[i]);
  for (let j = 0; j < SEG; j++) {
    const th = j / SEG * Math.PI * 2, c = Math.cos(th), sn = Math.sin(th), norm = Math.hypot(c, sn * K);
    let s = 0, px = 0, py = pos[1], pz = 0;
    for (let i = 0; i < rings; i++) {
      const v = 1 + i * SEG + j, x = pos[v * 3], y = pos[v * 3 + 1], z = pos[v * 3 + 2];
      s += Math.hypot(x - px, y - py, z - pz); px = x; py = y; pz = z;
      const sr = s / norm; uv[v * 2] = c * sr / 5; uv[v * 2 + 1] = sn * K * sr / 5;
    }
  }
  const idx = [];
  for (let j = 0; j < SEG; j++) idx.push(0, 1 + (j + 1) % SEG, 1 + j);
  for (let i = 0; i < rings - 1; i++) for (let j = 0; j < SEG; j++) {
    const a = 1 + i * SEG + j, b = 1 + i * SEG + (j + 1) % SEG, c = a + SEG, d = b + SEG;
    idx.push(a, b, c, b, d, c);
  }
  const geo = new THREE.BufferGeometry();
  geo.setAttribute('position', new THREE.BufferAttribute(pos, 3));
  geo.setIndex(idx);
  geo.computeVertexNormals();
  const nrm = geo.getAttribute('normal').array;
  const col = new Float32Array(count * 3), c = new THREE.Color(), tmp = new THREE.Color();
  const strata = COLORS.strata.map(s => new THREE.Color(s)), surf = new THREE.Color(COLORS.surface), berm = new THREE.Color(COLORS.berm), roadC = new THREE.Color(COLORS.road), dumpC = new THREE.Color(COLORS.dump);
  for (let i = 0; i < count; i++) {
    const x = pos[i * 3], y = pos[i * 3 + 1], z = pos[i * 3 + 2], ny = nrm[i * 3 + 1];
    const rr = Math.hypot(x, z / K);
    if (rr > R + .5) { c.copy(surf); if (y > 2.5) c.lerp(dumpC, smooth(2.5, 5, y)); }
    else {
      const band = Math.min(strata.length - 1.001, Math.max(0, (-y + (fbm(x * .15, z * .15, 2) - .5) * 1.4) / H));
      c.copy(strata[Math.floor(band)]).lerp(strata[Math.ceil(band)], band % 1);
      c.lerp(berm, smooth(.75, .97, ny) * .55);
    }
    c.lerp(roadC, smooth(.35, .9, road[i]) * .92);
    const n = .86 + fbm(x * .9, z * .9, 3) * .28;
    tmp.copy(c).multiplyScalar(n);
    col[i * 3] = tmp.r; col[i * 3 + 1] = tmp.g; col[i * 3 + 2] = tmp.b;
  }
  terrainCache = { pos, nrm: new Float32Array(nrm), uv, col, idx: new Uint32Array(idx) };
  geo.dispose();
  return terrainCache;
}

let texCache = null;
function periodicNoise(S, base, oct, seed = 0) {
  const h = new Float32Array(S * S);
  for (let y = 0; y < S; y++) for (let x = 0; x < S; x++) {
    const fx = x / S, fy = y / S; let s = 0, a = .5;
    for (let o = 0, f = base; o < oct; o++, f *= 2, a *= .5) {
      const px = fx * f, py = fy * f;
      const v = (xx, yy) => hash((((xx % f) + f) % f) + seed, (((yy % f) + f) % f) - seed);
      const xi = Math.floor(px), yi = Math.floor(py), xf = px - xi, yf = py - yi, u = xf * xf * (3 - 2 * xf), w = yf * yf * (3 - 2 * yf);
      const A = v(xi, yi), B = v(xi + 1, yi), C = v(xi, yi + 1), D = v(xi + 1, yi + 1);
      s += a * (A + (B - A) * u + (C - A) * w + (A - B - C + D) * u * w);
    }
    h[y * S + x] = s;
  }
  return h;
}
function canvas(w, h = w) { const c = document.createElement('canvas'); c.width = w; c.height = h; return c; }
function normalFromHeight(h, S, strength) {
  const c = canvas(S), ctx = c.getContext('2d'), img = ctx.createImageData(S, S);
  for (let y = 0; y < S; y++) for (let x = 0; x < S; x++) {
    const l = h[y * S + (x - 1 + S) % S], r = h[y * S + (x + 1) % S], t = h[((y - 1 + S) % S) * S + x], b = h[((y + 1) % S) * S + x];
    const nx = (l - r) * strength, ny = (b - t) * strength, len = Math.hypot(nx, ny, 1);
    img.data.set([(nx / len * .5 + .5) * 255, (ny / len * .5 + .5) * 255, (1 / len * .5 + .5) * 255, 255], (y * S + x) * 4);
  }
  ctx.putImageData(img, 0, 0); return c;
}
function textureCanvases() {
  if (texCache) return texCache;
  const S = 512, base = periodicNoise(S, 4, 6), fine = periodicNoise(S, 32, 2, 7);
  let seed = 1; const rnd = () => (seed = (seed * 16807) % 2147483647) / 2147483647;
  function worley(cells) {
    const fp = new Float32Array(cells * cells * 3);
    for (let i = 0; i < cells * cells; i++) fp.set([rnd(), rnd(), rnd()], i * 3);
    const edge = new Float32Array(S * S), tone = new Float32Array(S * S), cs = S / cells;
    for (let y = 0; y < S; y++) for (let x = 0; x < S; x++) {
      const gx = Math.floor(x / cs), gy = Math.floor(y / cs); let f1 = 1e9, f2 = 1e9, t = 0;
      for (let oy = -1; oy <= 1; oy++) for (let ox = -1; ox <= 1; ox++) {
        const cx = gx + ox, cy = gy + oy, wx = (cx + cells) % cells, wy = (cy + cells) % cells, k = (wy * cells + wx) * 3;
        const px = (cx + .1 + fp[k] * .8) * cs, py = (cy + .1 + fp[k + 1] * .8) * cs, d = Math.hypot(px - x, py - y);
        if (d < f1) { f2 = f1; f1 = d; t = fp[k + 2]; } else if (d < f2) f2 = d;
      }
      edge[y * S + x] = Math.min(1, (f2 - f1) / cs * 2.2); tone[y * S + x] = t;
    }
    return [edge, tone];
  }
  const [e1, t1] = worley(24), [e2, t2] = worley(64);
  const height = new Float32Array(S * S);
  const albedo = canvas(S), actx = albedo.getContext('2d'), aimg = actx.createImageData(S, S);
  for (let i = 0; i < S * S; i++) {
    const v = base[i] * .7 + fine[i] * .3;
    const crev1 = Math.min(1, e1[i] * 5), crev2 = Math.min(1, e2[i] * 5);
    const stone = (t1[i] - .5) * 30 + (t2[i] - .5) * 22;
    const g = 196 + (v - .5) * 50 + stone - (1 - crev1) * 10 - (1 - crev2) * 5;
    const warm = (t1[i] > .82 ? -10 : t1[i] < .12 ? 12 : 0);
    aimg.data.set([g + 6 + warm * .3, g - 1, g - 10 - warm * .4, 255], i * 4);
    height[i] = v * .7 + Math.sqrt(crev1) * .28 + Math.sqrt(crev2) * .14 + t1[i] * .1;
  }
  actx.putImageData(aimg, 0, 0);
  const normal = normalFromHeight(height, S, 6);

  const P = 256, paint = canvas(P), pctx = paint.getContext('2d'), pn = periodicNoise(P, 8, 4, 3), pimg = pctx.createImageData(P, P);
  for (let y = 0; y < P; y++) for (let x = 0; x < P; x++) {
    const i = y * P + x, v = pn[i], mud = Math.min(1, Math.max(0, (y / P - .55) / .45)) ** 1.4 * (.7 + v * .6);
    const g = 238 + (v - .5) * 26;
    pimg.data.set([g * (1 - mud) + 120 * mud, g * (1 - mud) + 92 * mud, g * (1 - mud) + 64 * mud, 255], i * 4);
  }
  pctx.putImageData(pimg, 0, 0);
  for (let n = 0; n < 260; n++) {
    const x = rnd() * P, y = P * (.45 + rnd() ** .6 * .55), r = .6 + rnd() * 3.2;
    pctx.fillStyle = `rgba(${95 + rnd() * 30},${72 + rnd() * 20},${50 + rnd() * 15},${.35 + rnd() * .5})`; pctx.beginPath(); pctx.arc(x, y, r, 0, 7); pctx.fill();
  }
  pctx.lineCap = 'round';
  for (let n = 0; n < 70; n++) {
    const x = rnd() * P, y = rnd() * P, l = 4 + rnd() * 22, a = rnd() * Math.PI;
    pctx.strokeStyle = `rgba(${rnd() < .5 ? '70,66,60' : '250,246,236'},${.25 + rnd() * .35})`; pctx.lineWidth = .6 + rnd() * 1.2;
    pctx.beginPath(); pctx.moveTo(x, y); pctx.lineTo(x + Math.cos(a) * l, y + Math.sin(a) * l); pctx.stroke();
  }
  for (let n = 0; n < 40; n++) {
    const x = rnd() * P, y = rnd() * P * .5, l = 20 + rnd() * 60;
    const gr = pctx.createLinearGradient(0, y, 0, y + l); gr.addColorStop(0, 'rgba(110,85,60,0)'); gr.addColorStop(1, 'rgba(110,85,60,.35)');
    pctx.fillStyle = gr; pctx.fillRect(x, y, 1 + rnd() * 2, l);
  }

  const tread = canvas(256, 64), tctx = tread.getContext('2d');
  tctx.fillStyle = '#4a4a4a'; tctx.fillRect(0, 0, 256, 64);
  tctx.fillStyle = '#d8d8d8';
  for (let i = 0; i < 16; i++) {
    const x = i * 16;
    for (const [dir, y0] of [[1, 0], [-1, 64]]) {
      tctx.beginPath(); tctx.moveTo(x, y0); tctx.lineTo(x + 9, y0); tctx.lineTo(x + 14, y0 + dir * 29); tctx.lineTo(x + 5, y0 + dir * 29); tctx.closePath(); tctx.fill();
    }
  }
  tctx.fillStyle = '#d8d8d8'; tctx.fillRect(0, 29, 256, 6);
  const side = canvas(128), sctx = side.getContext('2d');
  sctx.fillStyle = '#9a9a9a'; sctx.fillRect(0, 0, 128, 128);
  sctx.strokeStyle = '#6a6a6a'; sctx.lineWidth = 2; for (const r of [62, 54, 46]) { sctx.beginPath(); sctx.arc(64, 64, r, 0, 7); sctx.stroke(); }

  const grille = canvas(128), gctx = grille.getContext('2d');
  gctx.fillStyle = '#16181a'; gctx.fillRect(0, 0, 128, 128);
  for (let y = 6; y < 128; y += 9) { gctx.fillStyle = '#3c4044'; gctx.fillRect(6, y, 116, 4); gctx.fillStyle = '#0b0c0d'; gctx.fillRect(6, y + 4, 116, 2); }
  gctx.strokeStyle = '#5a5e62'; gctx.lineWidth = 6; gctx.strokeRect(3, 3, 122, 122);

  const sky = canvas(2, 256), sg = sky.getContext('2d'), grad = sg.createLinearGradient(0, 0, 0, 256);
  grad.addColorStop(0, '#4f78a6'); grad.addColorStop(.5, '#9fb6c8'); grad.addColorStop(.78, '#dccaa8'); grad.addColorStop(1, '#c9ab84');
  sg.fillStyle = grad; sg.fillRect(0, 0, 2, 256);
  const dot = canvas(32), dg = dot.getContext('2d'), rg = dg.createRadialGradient(16, 16, 0, 16, 16, 16);
  rg.addColorStop(0, 'rgba(255,255,255,1)'); rg.addColorStop(1, 'rgba(255,255,255,0)'); dg.fillStyle = rg; dg.fillRect(0, 0, 32, 32);
  texCache = { albedo, normal, paint, tread, side, grille, sky, dot };
  return texCache;
}
function plateCanvas(text) {
  const c = canvas(128, 64), x = c.getContext('2d');
  x.fillStyle = '#121314'; x.fillRect(0, 0, 128, 64); x.strokeStyle = '#e9e5dc'; x.lineWidth = 4; x.strokeRect(4, 4, 120, 56);
  x.fillStyle = '#f4f1ea'; x.textAlign = 'center'; x.textBaseline = 'middle';
  let fs = 40; do { x.font = `700 ${fs}px Barlow, Arial, sans-serif`; fs -= 2; } while (fs > 14 && x.measureText(text).width > 108);
  x.fillText(text, 64, 34);
  return c;
}

let routeCache = null;
function routeData() {
  if (routeCache) return routeCache;
  const pts = [];
  for (let i = 0; i <= 220; i++) { const t = T_MIN + (1 - T_MIN) * i / 220; pts.push(rampWorld(t)); }
  const end = rampWorld(1), dir = new THREE.Vector3(-end.x, 0, -end.z).normalize();
  pts.push(end.clone().addScaledVector(dir, 2.4), end.clone().addScaledVector(dir, 4.6));
  pts.forEach(p => { p.y += .02; });
  const curve = new THREE.CatmullRomCurve3(pts, false, 'centripetal');
  routeCache = { curve, samples: curve.getSpacedPoints(600) };
  return routeCache;
}

function box(w, h, d, mat, x = 0, y = 0, z = 0) { const m = new THREE.Mesh(new THREE.BoxGeometry(w, h, d), mat); m.position.set(x, y, z); m.castShadow = true; m.receiveShadow = true; return m; }
function cyl(r, len, mat, seg = 12) { const g = new THREE.CylinderGeometry(r, r, len, seg); const m = new THREE.Mesh(g, mat); m.castShadow = true; return m; }
function panel(profile, t, mat, x) {
  const s = new THREE.Shape(profile.map(([z, y]) => new THREE.Vector2(z, y)));
  const g = new THREE.ExtrudeGeometry(s, { depth: t, bevelEnabled: false }); g.rotateY(-Math.PI / 2); g.translate(x + t / 2, 0, 0);
  const m = new THREE.Mesh(g, mat); m.castShadow = m.receiveShadow = true; return m;
}
function otrWheel(M, r, w) {
  const g = new THREE.Group(), spin = new THREE.Group(); g.add(spin);
  const tg = new THREE.CylinderGeometry(r, r, w, 28, 1, false); tg.rotateZ(Math.PI / 2);
  const tire = new THREE.Mesh(tg, [M.tread, M.sidewall, M.sidewall]); tire.castShadow = tire.receiveShadow = true; spin.add(tire);
  for (const s of [-1, 1]) {
    const rim = cyl(r * .56, .02, M.paint, 20); rim.rotation.z = Math.PI / 2; rim.position.x = s * (w / 2 + .005); spin.add(rim);
    const hub = cyl(r * .22, .05, M.steel, 12); hub.rotation.z = Math.PI / 2; hub.position.x = s * (w / 2 + .02); spin.add(hub);
    for (let k = 0; k < 6; k++) { const a = k / 6 * Math.PI * 2, bolt = box(.012, .03, .03, M.steel, s * (w / 2 + .03), Math.cos(a) * r * .32, Math.sin(a) * r * .32); bolt.castShadow = false; spin.add(bolt); }
  }
  return { group: g, spin, r };
}

function makeTruck(M, warn, plate) {
  const g = new THREE.Group(), wheels = [];
  g.add(box(.16, .14, 1.75, M.steel, -.24, .42, -.02), box(.16, .14, 1.75, M.steel, .24, .42, -.02));
  g.add(box(.9, .1, .12, M.steel, 0, .32, .62), box(.9, .14, .16, M.steel, 0, .32, -.48));
  for (const [x, z, w] of [[-.47, .62, .2], [.47, .62, .2], [-.4, -.48, .17], [.4, -.48, .17], [-.59, -.48, .17], [.59, -.48, .17]]) {
    const wh = otrWheel(M, .3, w); wh.group.position.set(x, .3, z); g.add(wh.group); wheels.push(wh);
  }
  g.add(box(.56, .42, .34, M.paint, 0, .62, .78));
  const gr = new THREE.Mesh(new THREE.PlaneGeometry(.46, .34), M.grille); gr.position.set(0, .62, .955); g.add(gr);
  const pl = new THREE.Mesh(new THREE.PlaneGeometry(.2, .1), plate); pl.position.set(0, .4, .957); g.add(pl);
  g.add(box(1.02, .1, .1, M.steel, 0, .34, .95));
  g.add(box(1.16, .05, .5, M.paint, 0, .85, .72));
  for (const x of [-.56, -.28, 0, .28, .56]) g.add(box(.02, .14, .02, M.steel, x, .94, .965));
  g.add(box(1.14, .025, .025, M.steel, 0, 1.01, .965), box(.025, .025, .5, M.steel, .57, 1.01, .72));
  const lad = new THREE.Group(); lad.position.set(.2, .58, .99); lad.rotation.z = -.72; g.add(lad);
  lad.add(box(.6, .025, .02, M.steel, 0, .07, 0), box(.6, .025, .02, M.steel, 0, -.07, 0));
  for (let k = -2; k <= 2; k++) lad.add(box(.02, .14, .02, M.steel, k * .12, 0, 0));
  g.add(box(.38, .34, .36, M.paint, -.34, 1.05, .74));
  g.add(box(.3, .17, .01, M.glass, -.34, 1.1, .925), box(.01, .17, .26, M.glass, -.53, 1.1, .74), box(.01, .17, .26, M.glass, -.15, 1.1, .74));
  g.add(box(.42, .03, .4, M.steel, -.34, 1.235, .74));
  for (const x of [-.48, .48]) { const l = box(.09, .06, .02, M.light, x, .9, .99); l.castShadow = false; g.add(l); }
  for (const x of [-.5, .5]) { const l = box(.06, .05, .02, M.tail, x, .55, -.98); l.castShadow = false; g.add(l); }
  const bed = new THREE.Group(); bed.position.set(0, 0, 0); g.add(bed);
  const prof = [[-.98, .82], [-.62, .56], [.44, .56], [.44, 1.06], [1.0, 1.12], [1.0, 1.18], [.38, 1.16], [-.98, 1.02]];
  bed.add(panel(prof, .05, M.paint, -.56), panel(prof, .05, M.paint, .56));
  const floor = box(1.1, .05, 1.1, M.paint, 0, .55, -.08); bed.add(floor);
  const tail = box(1.1, .05, .45, M.paint, 0, .68, -.79); tail.rotation.x = .62; bed.add(tail);
  bed.add(box(1.1, .52, .05, M.paint, 0, .82, .43));
  bed.add(box(1.16, .04, .62, M.paint, 0, 1.15, .7));
  for (const x of [-.6, .6]) for (const z of [-.6, -.2, .2]) bed.add(box(.04, .38, .05, M.paintDark, x, .78, z));
  bed.add(box(.04, .05, 1.42, M.paintDark, -.6, 1.0, -.28), box(.04, .05, 1.42, M.paintDark, .6, 1.0, -.28));
  const lg = new THREE.IcosahedronGeometry(.5, 2), lp = lg.getAttribute('position');
  for (let i = 0; i < lp.count; i++) { const x = lp.getX(i), y = lp.getY(i), z = lp.getZ(i), n = .78 + vnoise(x * 5 + 3, z * 5 + y * 3) * .4; lp.setXYZ(i, x * n, y * n, z * n); }
  lg.computeVertexNormals();
  const load = new THREE.Mesh(lg, M.ore); load.scale.set(1.05, .55, 1.3); load.position.set(0, .82, -.12); load.castShadow = true; bed.add(load);
  let beacon = null;
  if (warn) { beacon = new THREE.Mesh(new THREE.SphereGeometry(.05, 10, 8), M.beacon.clone()); beacon.position.set(-.34, 1.28, .74); g.add(beacon); }
  return { group: g, load, beacon, wheels, last: new THREE.Vector3(), first: true };
}

function makeLoader(M, plate) {
  const g = new THREE.Group(), wheels = [];
  for (const [x, z] of [[-.56, .62], [.56, .62], [-.56, -.78], [.56, -.78]]) { const wh = otrWheel(M, .4, .3); wh.group.position.set(x, .4, z); g.add(wh.group); wheels.push(wh); }
  g.add(box(.78, .5, 1.05, M.paint, 0, .75, -.82), box(.86, .08, 1.1, M.paintDark, 0, 1.03, -.82));
  g.add(box(1.0, .42, .26, M.paint, 0, .55, -1.36));
  const rg = new THREE.Mesh(new THREE.PlaneGeometry(.6, .32), M.grille); rg.position.set(0, .8, -1.351); rg.rotation.y = Math.PI; g.add(rg);
  const ex = cyl(.04, .3, M.steel); ex.position.set(.22, 1.2, -.62); g.add(ex);
  for (const z of [.62, -.78]) for (const x of [-.56, .56]) g.add(box(.34, .03, .62, M.paintDark, x, .84, z));
  g.add(box(1.12, .06, .62, M.paint, 0, .78, -.06), box(.5, .36, .9, M.steel, 0, .5, -.1));
  g.add(box(.62, .58, .6, M.paint, 0, 1.11, -.08));
  g.add(box(.54, .34, .01, M.glass, 0, 1.2, .225), box(.01, .34, .5, M.glass, -.315, 1.2, -.08), box(.01, .34, .5, M.glass, .315, 1.2, -.08));
  g.add(box(.7, .04, .7, M.steel, 0, 1.42, -.08));
  for (const x of [-.6, .6]) { const lad = box(.04, .5, .12, M.steel, x, .52, -.06); lad.rotation.x = -.2; g.add(lad); }
  for (const x of [-.24, .24]) { const l = box(.07, .05, .02, M.light, x, 1.42, .28); l.castShadow = false; g.add(l); }
  g.add(box(.5, .34, .7, M.paint, 0, .56, .52), cyl(.12, .22, M.steel));
  g.children[g.children.length - 1].position.set(0, .56, .18);
  const arm = new THREE.Group(); arm.position.set(0, .95, .3); g.add(arm);
  for (const x of [-.32, .32]) { const a = box(.1, .16, 1.55, M.paint, x, 0, .76); arm.add(a); }
  arm.add(cyl(.05, .64, M.steel)); arm.children[arm.children.length - 1].rotation.z = Math.PI / 2; arm.children[arm.children.length - 1].position.set(0, 0, .55);
  const num = new THREE.Mesh(new THREE.PlaneGeometry(.26, .13), plate); num.position.set(.376, .02, .7); num.rotation.y = Math.PI / 2; arm.add(num);
  for (const x of [-.22, .22]) { const c = cyl(.035, .7, M.steelLight); c.rotation.x = Math.PI / 2 - .3; c.position.set(x, -.16, .42); arm.add(c); }
  const bucket = new THREE.Group(); bucket.position.set(0, 0, 1.52); arm.add(bucket);
  const bk = new THREE.Group(); bk.position.set(0, -.05, 0); bucket.add(bk);
  bk.add(box(1.36, .05, .56, M.steel, 0, -.22, .22));
  const back = box(1.36, .5, .05, M.paint, 0, .02, -.04); back.rotation.x = .25; bk.add(back);
  bk.add(box(1.36, .06, .2, M.paint, 0, .27, .02));
  for (const x of [-.68, .68]) bk.add(panel([[-.06, -.25], [.5, -.25], [.2, .3], [-.06, .3]], .04, M.paint, x));
  for (let k = 0; k < 7; k++) bk.add(box(.08, .04, .14, M.steel, -.57 + k * .19, -.22, .55));
  const lg = new THREE.IcosahedronGeometry(.36, 1), lp = lg.getAttribute('position');
  for (let i = 0; i < lp.count; i++) { const x = lp.getX(i), y = lp.getY(i), z = lp.getZ(i), n = .75 + vnoise(x * 6, z * 6 + y) * .45; lp.setXYZ(i, x * n, y * n, z * n); }
  lg.computeVertexNormals();
  const load = new THREE.Mesh(lg, M.ore); load.scale.set(1.6, .5, .7); load.position.set(0, -.08, .2); load.castShadow = true; bk.add(load);
  return { group: g, arm, bucket, load, wheels };
}

function makeDrill(M) {
  const g = new THREE.Group();
  g.add(box(.9, .22, 1.3, M.steel, 0, .15, 0), box(.8, .35, 1.1, M.paint, 0, .45, -.05), box(.32, .3, .3, M.paint, -.22, .78, .35), box(.32, .14, .02, M.glass, -.22, .84, .51));
  g.add(box(.12, 2.6, .12, M.paintDark, .25, 1.6, .5));
  return g;
}

function makePlant(M) {
  const g = new THREE.Group();
  g.add(box(4, 3.2, 3.2, M.concrete, 0, 1.6, 0), box(4.4, .4, 3.6, M.steelLight, 0, 3.4, 0), box(1.6, 1.6, 1.6, M.paint, -.8, 3.9, 0));
  const conv = box(.5, .3, 18, M.steelLight, 0, 4.9, -9.5); conv.rotation.x = .1; g.add(conv);
  for (let i = 1; i < 5; i++) { const hgt = 4.6 - i * .45; g.add(box(.18, hgt, .18, M.steel, 0, hgt / 2, -i * 4)); }
  const pile = new THREE.Mesh(new THREE.ConeGeometry(5.2, 4.6, 32), M.pile); pile.position.set(0, 2.1, -20); pile.receiveShadow = pile.castShadow = true; g.add(pile);
  return g;
}

function makeCamp(M) {
  const g = new THREE.Group();
  [[0, 0, 5, 2.2], [6.5, 1, 4, 1.8], [0, 5, 6, 2.6]].forEach(([x, z, w, d]) => g.add(box(w, 1.3, d, M.building, x, .65, z), box(w + .2, .12, d + .2, M.roof, x, 1.36, z)));
  const tank = new THREE.Mesh(new THREE.CylinderGeometry(1.1, 1.1, 2.4, 24), M.steelLight); tank.position.set(7, 1.2, 5.5); tank.castShadow = true; g.add(tank);
  return g;
}

export function createMine(host, { large = false, mode = 1, fleet = null, onSelect = null } = {}) {
  const small = host.clientWidth < 700 || matchMedia('(pointer:coarse)').matches;
  const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: false, powerPreference: 'high-performance' });
  renderer.setPixelRatio(Math.min(devicePixelRatio, small ? 1.5 : 1.75));
  renderer.outputColorSpace = THREE.SRGBColorSpace;
  renderer.toneMapping = THREE.ACESFilmicToneMapping; renderer.toneMappingExposure = 1.05;
  renderer.shadowMap.enabled = true; renderer.shadowMap.type = THREE.PCFSoftShadowMap;
  renderer.xr.enabled = true;
  const canvas = renderer.domElement;
  canvas.tabIndex = 0;
  canvas.setAttribute('role', 'img');
  canvas.setAttribute('aria-label', 'Modelo minero 3D interactivo. Arrastra para girar, rueda o pellizco para acercar, clic derecho, Mayús o dos dedos para desplazar. Flechas del teclado para girar.');
  host.appendChild(canvas);

  const tex = textureCanvases(), owned = [];
  const mkTex = (cv, srgb, rep = true) => { const t = new THREE.CanvasTexture(cv); if (srgb) t.colorSpace = THREE.SRGBColorSpace; if (rep) { t.wrapS = t.wrapT = THREE.RepeatWrapping; t.anisotropy = Math.min(8, renderer.capabilities.getMaxAnisotropy()); } owned.push(t); return t; };

  const scene = new THREE.Scene();
  scene.background = mkTex(tex.sky, true, false);
  scene.fog = new THREE.Fog('#cdb391', 120, 290);
  const camera = new THREE.PerspectiveCamera(40, 1, .5, 900);

  scene.add(new THREE.HemisphereLight('#d9e2ea', '#6b5440', 1.15));
  const sun = new THREE.DirectionalLight('#ffe2b8', 3.1);
  sun.position.set(-48, 62, 30); sun.castShadow = true;
  const sm = small ? 1024 : 2048; sun.shadow.mapSize.set(sm, sm);
  Object.assign(sun.shadow.camera, { left: -58, right: 58, top: 50, bottom: -50, near: 10, far: 200 });
  sun.shadow.bias = -.0004; sun.shadow.normalBias = .04;
  scene.add(sun);
  const fill = new THREE.DirectionalLight('#9fb3c8', .45); fill.position.set(40, 25, -35); scene.add(fill);

  const world = new THREE.Group(); scene.add(world);

  const td = terrainData();
  const tgeo = new THREE.BufferGeometry();
  tgeo.setAttribute('position', new THREE.BufferAttribute(td.pos, 3));
  tgeo.setAttribute('normal', new THREE.BufferAttribute(td.nrm, 3));
  tgeo.setAttribute('uv', new THREE.BufferAttribute(td.uv, 2));
  tgeo.setAttribute('color', new THREE.BufferAttribute(td.col, 3));
  tgeo.setIndex(new THREE.BufferAttribute(td.idx, 1));
  tgeo.computeBoundingSphere();
  const terrainMat = new THREE.MeshStandardMaterial({ vertexColors: true, map: mkTex(tex.albedo, true), normalMap: mkTex(tex.normal, false), normalScale: new THREE.Vector2(1.3, 1.3), roughness: .95, metalness: 0 });
  const terrain = new THREE.Mesh(tgeo, terrainMat); terrain.receiveShadow = true; terrain.castShadow = true; world.add(terrain);

  const paintTex = mkTex(tex.paint, true), rockTex = terrainMat.map, rockNrm = terrainMat.normalMap;
  const treadTex = mkTex(tex.tread, true); treadTex.repeat.set(2, 1);
  const M = {
    paint: new THREE.MeshStandardMaterial({ color: COLORS.paint, map: paintTex, roughness: .5, metalness: .2 }),
    paintDark: new THREE.MeshStandardMaterial({ color: COLORS.paintDark, map: paintTex, roughness: .55, metalness: .25 }),
    steel: new THREE.MeshStandardMaterial({ color: COLORS.steel, map: paintTex, roughness: .55, metalness: .65 }),
    tread: new THREE.MeshStandardMaterial({ color: '#3a3a3a', map: treadTex, bumpMap: treadTex, bumpScale: 3, roughness: .95 }),
    sidewall: new THREE.MeshStandardMaterial({ color: '#2c2c2c', map: mkTex(tex.side, true, false), roughness: .9 }),
    grille: new THREE.MeshStandardMaterial({ map: mkTex(tex.grille, true, false), roughness: .6, metalness: .5 }),
    tail: new THREE.MeshStandardMaterial({ color: '#ff3b2f', emissive: '#ff2a1a', emissiveIntensity: 1.6 }),
    muck: new THREE.MeshStandardMaterial({ color: '#8a6a4c', map: rockTex, normalMap: rockNrm, roughness: 1, flatShading: true }),
    steelLight: new THREE.MeshStandardMaterial({ color: '#8b9096', roughness: .45, metalness: .65 }),
    glass: new THREE.MeshStandardMaterial({ color: COLORS.glass, roughness: .12, metalness: .4, emissive: '#0d1a22' }),
    light: new THREE.MeshStandardMaterial({ color: COLORS.light, emissive: COLORS.light, emissiveIntensity: 2.2 }),
    beacon: new THREE.MeshStandardMaterial({ color: COLORS.beacon, emissive: COLORS.beacon, emissiveIntensity: 3 }),
    ore: new THREE.MeshStandardMaterial({ color: '#a07a55', map: rockTex, normalMap: rockNrm, roughness: 1, flatShading: true }),
    concrete: new THREE.MeshStandardMaterial({ color: '#a7a198', roughness: .9 }),
    building: new THREE.MeshStandardMaterial({ color: '#d8d2c6', roughness: .8 }),
    roof: new THREE.MeshStandardMaterial({ color: '#4d5a63', roughness: .6, metalness: .5 }),
    pile: new THREE.MeshStandardMaterial({ color: '#8f6c4e', map: rockTex, normalMap: rockNrm, roughness: 1, flatShading: true }),
    collar: new THREE.MeshStandardMaterial({ color: COLORS.collar, emissive: COLORS.collar, emissiveIntensity: 1.4, roughness: .6 })
  };

  const { curve, samples } = routeData();
  const routeGeo = new THREE.BufferGeometry().setFromPoints(samples.map(p => p.clone().setY(p.y + .14)));
  const path = new THREE.Line(routeGeo, new THREE.LineDashedMaterial({ color: '#ffc21a', dashSize: .9, gapSize: .6 }));
  path.computeLineDistances(); world.add(path);
  const road = new THREE.Mesh(new THREE.TubeGeometry(curve, 400, .045, 5, false), new THREE.MeshStandardMaterial({ color: '#ffb000', emissive: '#7a4a00', emissiveIntensity: .6, roughness: .6, transparent: true, opacity: .5 }));
  road.position.y = .06; world.add(road);

  const edge = samples.filter((p, i) => i % 3 === 0 && p.y < -.3 && p.y > -DEPTH + .5).map((p, i, arr) => {
    const n = arr[Math.min(i + 1, arr.length - 1)].clone().sub(arr[Math.max(i - 1, 0)]); n.y = 0; n.normalize();
    const inward = new THREE.Vector3(-n.z, 0, n.x); if (inward.dot(p) > 0) inward.negate();
    return p.clone().addScaledVector(inward, 1.75 * K).setY(p.y + .12);
  });
  const windrow = new THREE.Mesh(new THREE.TubeGeometry(new THREE.CatmullRomCurve3(edge), 500, .2, 6, false), new THREE.MeshStandardMaterial({ color: '#8d7a62', roughness: 1 }));
  windrow.castShadow = windrow.receiveShadow = true; world.add(windrow);

  const start = rampWorld(T_MIN), plant = makePlant(M);
  plant.position.set(start.x * 1.1, 0, start.z * 1.1); plant.lookAt(0, 0, 0); plant.rotateY(Math.PI / 2.4); world.add(plant);
  const camp = makeCamp(M); camp.position.set(30, .3, -40); camp.rotation.y = -.5; world.add(camp);

  const UPV = new THREE.Vector3(0, 1, 0), plateTex = txt => mkTex(plateCanvas(txt), true, false);
  const stopT = curve.getTangentAt(1).setY(0).normalize(), stopN = new THREE.Vector3().crossVectors(stopT, UPV).normalize();
  const stopP = curve.getPointAt(1).addScaledVector(stopN, .55);
  const rad = p => Math.hypot(p.x, p.z / K), cand = sg => stopP.clone().addScaledVector(stopN, 2.9 * sg);
  const sideSign = rad(cand(-1)) < rad(cand(1)) ? -1 : 1;
  const loaderBase = cand(sideSign).setY(-DEPTH);
  const pileDir = stopT.clone().addScaledVector(stopN, sideSign * .35).normalize();
  const yawTruck = Math.atan2(stopP.x - loaderBase.x, stopP.z - loaderBase.z), yawPile = Math.atan2(pileDir.x, pileDir.z);
  const loader = makeLoader(M, new THREE.MeshStandardMaterial({ map: plateTex('99'), roughness: .6 }));
  loader.group.position.copy(loaderBase); loader.group.rotation.y = yawPile; world.add(loader.group);
  const mg = new THREE.IcosahedronGeometry(1, 3), mp = mg.getAttribute('position');
  for (let i = 0; i < mp.count; i++) { const x = mp.getX(i), y = mp.getY(i), z = mp.getZ(i), n = .8 + fbm(x * 2.5 + 5, z * 2.5 + y * 2, 3) * .45; mp.setXYZ(i, x * n, Math.max(-.1, y * n), z * n); }
  mg.computeVertexNormals(); { const uv = mg.getAttribute('uv'); for (let i = 0; i < uv.count; i++) uv.setXY(i, uv.getX(i) * 5, uv.getY(i) * 2.5); }
  const muck = new THREE.Mesh(mg, M.muck); muck.scale.set(1.9, 1.05, 1.55); muck.position.copy(loaderBase).addScaledVector(pileDir, 3.3); muck.position.y = -DEPTH; muck.rotation.y = yawPile; muck.castShadow = muck.receiveShadow = true; world.add(muck);
  const ga = Math.atan2(-stopP.z / K, -stopP.x);
  const gridC = new THREE.Vector3(Math.cos(ga) * 5.6, -DEPTH, Math.sin(ga) * 5.6 * K);
  const toC = new THREE.Vector3(-Math.cos(ga), 0, -Math.sin(ga) * K).normalize();

  const holes = new THREE.Group();
  const side = new THREE.Vector3(-toC.z, 0, toC.x);
  const collarGeo = new THREE.CylinderGeometry(.13, .13, .5, 10), ringGeo = new THREE.RingGeometry(.2, .3, 16); ringGeo.rotateX(-Math.PI / 2);
  for (let i = 0; i < 7; i++) for (let j = 0; j < 5; j++) {
    const p = gridC.clone().addScaledVector(side, (i - 3) * .85).addScaledVector(toC, (j - 2) * .85);
    const h = new THREE.Mesh(collarGeo, M.collar); h.position.set(p.x, -DEPTH + .2, p.z); holes.add(h);
    const ring = new THREE.Mesh(ringGeo, M.collar); ring.position.set(p.x, -DEPTH + .03, p.z); holes.add(ring);
  }
  const drill = makeDrill(M); drill.position.set(gridC.x + side.x * 4, -DEPTH, gridC.z + side.z * 4); drill.lookAt(gridC.x, -DEPTH, gridC.z); holes.add(drill);
  world.add(holes); holes.visible = mode === 3;

  const records = Array.isArray(fleet) ? fleet.slice(0, 24) : null;
  const isLoader = r => /excavadora|cargador|pala|loader|shovel/i.test(`${r.equipo || ''} ${r.descripcion || ''}`);
  const loaderRec = records ? records.find(isLoader) || null : null;
  const truckRecs = records ? records.filter(r => r !== loaderRec) : Array(6).fill(null);
  const hits = [], hitGeo = new THREE.BoxGeometry(2.4, 2.2, 3.4), hitMat = new THREE.MeshBasicMaterial({ visible: false });
  const addHit = (entry, y = 1) => { const h = new THREE.Mesh(hitGeo, hitMat); h.position.y = y; h.userData.entry = entry; entry.group.add(h); hits.push(h); };
  let parkCount = 0;
  const trucks = truckRecs.map((rec, i) => {
    const est = rec ? Number(rec.estado_id) : 1, vel = rec ? Number(rec.velocidad) || 0 : 30;
    const label = rec ? String(rec.codigo || rec.equipo || '').toUpperCase().slice(0, 8) : String(101 + i);
    const t = makeTruck(M, rec ? est === 4 : i === 2, new THREE.MeshStandardMaterial({ map: plateTex(label), roughness: .6 }));
    t.rec = rec;
    t.ph = (i * 2 / Math.max(1, truckRecs.length)) % 2;
    t.parked = est === 3 || est === 5;
    t.moving = !t.parked && (est === 1 || est === 2) && vel > 0;
    t.factor = Math.min(1.6, Math.max(.5, vel / 30));
    t.slot = t.parked ? parkCount++ : -1;
    world.add(t.group);
    if (rec) addHit(t);
    return t;
  });
  if (loaderRec) addHit({ group: loader.group, rec: loaderRec }, 1.2);

  const accentMat = () => new THREE.MeshBasicMaterial({ color: '#f2a900', transparent: true, opacity: .95, depthWrite: false, side: THREE.DoubleSide });
  const selRing = new THREE.Mesh(new THREE.RingGeometry(1.55, 1.9, 48), accentMat());
  selRing.geometry.rotateX(-Math.PI / 2); selRing.renderOrder = 5; selRing.visible = false; world.add(selRing);
  const selPin = new THREE.Mesh(new THREE.ConeGeometry(.38, .9, 20), accentMat());
  selPin.rotation.x = Math.PI; selPin.visible = false; world.add(selPin);
  let selected = null, follow = false;
  function select(entry, focus = false) {
    selected = entry || null;
    selRing.visible = selPin.visible = !!selected;
    follow = !!(selected && focus);
    if (follow) tgt.dist = Math.min(tgt.dist, 24);
    onSelect?.(selected ? selected.rec : null);
  }
  const findEntry = id => { const h = hits.find(x => String(x.userData.entry.rec.id) === String(id)); return h ? h.userData.entry : null; };

  const dustN = small ? 140 : 260, dustPos = new Float32Array(dustN * 3), dustSeed = new Float32Array(dustN);
  for (let i = 0; i < dustN; i++) { const a = Math.random() * Math.PI * 2, r = Math.random() * 30; dustPos.set([Math.cos(a) * r, -DEPTH + Math.random() * 14, Math.sin(a) * r * K], i * 3); dustSeed[i] = Math.random() * 100; }
  const dustGeo = new THREE.BufferGeometry(); dustGeo.setAttribute('position', new THREE.BufferAttribute(dustPos, 3));
  const dust = new THREE.Points(dustGeo, new THREE.PointsMaterial({ size: 1.4, map: mkTex(tex.dot, true, false), color: '#d9bf98', transparent: true, opacity: .16, depthWrite: false }));
  world.add(dust);

  const home = { az: .9, el: .62, dist: large ? 82 : 92, tx: 0, tz: 0 };
  const tgt = { ...home }, cur = { ...home };
  let playing = true, speed = 1, disposed = false, last = performance.now(), progress = 0, visible = true, lastInput = 0, clock = 0;
  const groundY = (x, z) => { const th = Math.atan2(z / K, x), r = Math.hypot(x, z / K); let y = baseHeight(th, r, x, z); const [w, ry] = rampAt(th, r); return y + (ry - y) * w; };
  const lookY = () => { const near = 1 - smooth(14, 60, cur.dist); return near ? -6 + (groundY(cur.tx, cur.tz) + .6 + 6) * near : -6; };
  function applyCamera() {
    camera.position.set(cur.tx + Math.cos(cur.az) * Math.cos(cur.el) * cur.dist, lookY() + Math.sin(cur.el) * cur.dist, cur.tz + Math.sin(cur.az) * Math.cos(cur.el) * cur.dist);
    camera.lookAt(cur.tx, lookY(), cur.tz);
  }
  const clampT = () => { tgt.el = Math.min(1.42, Math.max(.14, tgt.el)); tgt.dist = Math.min(170, Math.max(7, tgt.dist)); const l = Math.hypot(tgt.tx, tgt.tz); if (l > 70) { tgt.tx *= 70 / l; tgt.tz *= 70 / l; } };
  function pan(dx, dy) { const s = cur.dist * .0016, ca = Math.cos(cur.az), sa = Math.sin(cur.az); tgt.tx += (-sa * dx - ca * dy) * s; tgt.tz += (ca * dx - sa * dy) * s; clampT(); }
  applyCamera();

  const pointers = new Map(); let pinch = 0, panMode = false, downAt = null, hoverT = 0;
  const ray = new THREE.Raycaster(), ndc = new THREE.Vector2();
  function pick(e) {
    if (!hits.length) return null;
    const r = canvas.getBoundingClientRect();
    ndc.set((e.clientX - r.left) / r.width * 2 - 1, -(e.clientY - r.top) / r.height * 2 + 1);
    ray.setFromCamera(ndc, camera);
    const h = ray.intersectObjects(hits, false)[0];
    return h ? h.object.userData.entry : null;
  }
  canvas.style.touchAction = 'none';
  canvas.addEventListener('contextmenu', e => e.preventDefault());
  canvas.addEventListener('pointerdown', e => { downAt = pointers.size ? null : { x: e.clientX, y: e.clientY, b: e.button }; canvas.setPointerCapture(e.pointerId); pointers.set(e.pointerId, [e.clientX, e.clientY]); panMode = e.button === 2 || e.shiftKey; lastInput = clock; if (pointers.size === 2) { const [a, b] = [...pointers.values()]; pinch = Math.hypot(a[0] - b[0], a[1] - b[1]); } });
  canvas.addEventListener('pointermove', e => {
    const prev = pointers.get(e.pointerId);
    if (!prev) {
      if (hits.length && clock - hoverT > .08) { hoverT = clock; canvas.style.cursor = pick(e) ? 'pointer' : ''; }
      return;
    }
    const dx = e.clientX - prev[0], dy = e.clientY - prev[1]; lastInput = clock;
    if (downAt && Math.hypot(e.clientX - downAt.x, e.clientY - downAt.y) > 6) { downAt = null; follow = false; }
    pointers.set(e.pointerId, [e.clientX, e.clientY]);
    if (pointers.size === 2) {
      const [a, b] = [...pointers.values()], d = Math.hypot(a[0] - b[0], a[1] - b[1]);
      if (pinch && d) tgt.dist *= pinch / d; pinch = d; pan(dx / 2, dy / 2); clampT(); return;
    }
    if (panMode) pan(dx, dy); else { tgt.az += dx * .006; tgt.el += dy * .0045; clampT(); }
  });
  const up = e => {
    pointers.delete(e.pointerId); pinch = 0;
    if (e.type === 'pointerup' && downAt && downAt.b === 0 && !pointers.size && hits.length) select(pick(e));
    downAt = null;
  };
  canvas.addEventListener('pointerup', up); canvas.addEventListener('pointercancel', up);
  canvas.addEventListener('wheel', e => { e.preventDefault(); tgt.dist *= Math.exp(e.deltaY * .0012); clampT(); lastInput = clock; }, { passive: false });
  canvas.addEventListener('keydown', e => {
    if (e.key === 'Escape' && selected) { select(null); return; }
    const k = { ArrowLeft: () => tgt.az -= .12, ArrowRight: () => tgt.az += .12, ArrowUp: () => tgt.el += .08, ArrowDown: () => tgt.el -= .08, '+': () => tgt.dist *= .88, '=': () => tgt.dist *= .88, '-': () => tgt.dist *= 1.12 }[e.key];
    if (k) { e.preventDefault(); k(); clampT(); lastInput = clock; }
  });

  const resize = new ResizeObserver(() => {
    if (disposed) return; const w = host.clientWidth, h = host.clientHeight; if (!w || !h) return;
    renderer.setSize(w, h, false); camera.aspect = w / h; camera.fov = Math.min(64, 40 * Math.max(1, 1.55 / (w / h))); camera.updateProjectionMatrix();
  });
  resize.observe(host);
  const io = new IntersectionObserver(([e]) => { visible = e.isIntersecting; }); io.observe(host);

  const P = new THREE.Vector3(), T = new THREE.Vector3(), N = new THREE.Vector3(), UP = new THREE.Vector3(0, 1, 0), L = new THREE.Vector3();
  const dwell = s => Math.min(1, Math.max(0, (s - .04) / .92));
  const ease = t => t * t * (3 - 2 * t), lerpA = (a, b, t) => a + Math.atan2(Math.sin(b - a), Math.cos(b - a)) * t;
  let loaderPhase = 0, loaderD = 0;
  function loaderPose(c) {
    const sg = (a, b) => ease(Math.min(1, Math.max(0, (c - a) / (b - a))));
    const LOW = .42, HIGH = -.55, CARRY = -.35, DUMP = .95;
    if (c < .2) return [sg(0, .2) * .9, yawPile, LOW, -.1 * sg(.12, .2), c > .15];
    if (c < .45) { const u = sg(.2, .45); return [.9 * (1 - u), lerpA(yawPile, yawTruck, u), LOW + (HIGH - LOW) * u, CARRY, true]; }
    if (c < .55) return [sg(.45, .55) * .7, yawTruck, HIGH, CARRY, true];
    if (c < .65) { const u = sg(.55, .65); return [.7, yawTruck, HIGH, CARRY + (DUMP - CARRY) * u, u < .5]; }
    if (c < .9) { const u = sg(.65, .9); return [.7 * (1 - u), lerpA(yawTruck, yawPile, u), HIGH + (LOW - HIGH) * u, DUMP * (1 - u), false]; }
    return [0, yawPile, LOW, 0, false];
  }
  renderer.setAnimationLoop(now => {
    const dt = Math.min((now - last) / 1000, .1); last = now; clock += dt;
    if (!renderer.xr.isPresenting && (!visible || document.hidden)) return;
    if (playing) progress += dt * .012 * speed;
    trucks.forEach(tr => {
      if (tr.parked) {
        if (!tr.placed) {
          curve.getPointAt(0, P); curve.getTangentAt(0, T); T.setY(0).normalize(); N.crossVectors(T, UP).normalize();
          const row = Math.floor(tr.slot / 4), col = tr.slot % 4;
          P.addScaledVector(N, -(3.2 + col * 2.1)).addScaledVector(T, -row * 3.6);
          P.y = groundY(P.x, P.z);
          tr.group.position.copy(P); L.copy(P).add(N); tr.group.lookAt(L);
          tr.load.visible = false; tr.placed = true;
        }
        return;
      }
      if (playing && tr.moving) tr.ph = (tr.ph + dt * .012 * speed * tr.factor) % 2;
      const ph = tr.ph, down = ph < 1, s = dwell(down ? ph : 2 - ph);
      curve.getPointAt(s, P); curve.getTangentAt(s, T);
      if (!down) T.negate();
      N.crossVectors(T, UP).normalize();
      P.addScaledVector(N, tr.moving ? .55 : 1.25);
      if (!tr.first) { const dd = P.distanceTo(tr.last); tr.wheels.forEach(w => { w.spin.rotation.x += dd / w.r; }); }
      tr.first = false; tr.last.copy(P);
      tr.group.position.copy(P);
      L.copy(P).add(T); tr.group.lookAt(L);
      tr.load.visible = !down;
      if (tr.beacon) tr.beacon.material.emissiveIntensity = Math.sin(clock * 9) > 0 ? 4 : .2;
    });
    if (playing) {
      loaderPhase = (loaderPhase + dt * speed / 11) % 1;
      const [d, yaw, arm, tilt, loaded] = loaderPose(loaderPhase);
      loader.wheels.forEach(w => { w.spin.rotation.x += (d - loaderD) / w.r; }); loaderD = d;
      loader.group.rotation.y = yaw;
      loader.group.position.set(loaderBase.x + Math.sin(yaw) * d, -DEPTH, loaderBase.z + Math.cos(yaw) * d);
      loader.arm.rotation.x = arm; loader.bucket.rotation.x = -arm + tilt; loader.load.visible = loaded;
      const a = dustGeo.getAttribute('position');
      for (let i = 0; i < dustN; i++) { a.array[i * 3] += Math.sin(clock * .3 + dustSeed[i]) * dt * .4; a.array[i * 3 + 1] += dt * .05; if (a.array[i * 3 + 1] > -1) a.array[i * 3 + 1] = -DEPTH; }
      a.needsUpdate = true;
      if (clock - lastInput > 9 && !pointers.size) tgt.az += dt * .025;
    }
    if (selected) {
      const sp = selected.group.position, pulse = 1 + Math.sin(clock * 4) * .06;
      selRing.position.set(sp.x, sp.y + .08, sp.z); selRing.scale.setScalar(pulse);
      selPin.position.set(sp.x, sp.y + 3.3 + Math.sin(clock * 3) * .25, sp.z);
      if (follow) { tgt.tx = sp.x; tgt.tz = sp.z; clampT(); lastInput = clock; }
    }
    const k = 1 - Math.exp(-dt * 7);
    for (const key in cur) cur[key] += (tgt[key] - cur[key]) * k;
    applyCamera();
    renderer.render(scene, camera);
  });

  return {
    pause() { playing = !playing; return playing; },
    speed(v) { speed = v; },
    layer(v) { path.visible = v; road.visible = v; },
    mode(v) { holes.visible = v === 3; },
    reset() { follow = false; Object.assign(tgt, home); lastInput = clock; },
    select(id, focus = true) { const e = findEntry(id); select(e, focus); return !!e; },
    clearSelection() { select(null); },
    get vehicles() { return hits.length; },
    async vr() {
      if (!navigator.xr || !await navigator.xr.isSessionSupported('immersive-vr')) throw Error('Realidad virtual no disponible. Abre la web con un visor y un navegador WebXR compatible.');
      const session = await navigator.xr.requestSession('immersive-vr', { optionalFeatures: ['local-floor'] });
      world.scale.setScalar(.03); world.position.set(0, 1, -2);
      await renderer.xr.setSession(session);
      session.addEventListener('end', () => { world.scale.setScalar(1); world.position.set(0, 0, 0); });
    },
    dispose() {
      disposed = true; resize.disconnect(); io.disconnect(); renderer.setAnimationLoop(null);
      const mats = new Set();
      scene.traverse(o => { o.geometry?.dispose(); (Array.isArray(o.material) ? o.material : [o.material]).forEach(m => m && mats.add(m)); });
      mats.forEach(m => m.dispose()); owned.forEach(t => t.dispose());
      renderer.dispose(); renderer.forceContextLoss(); canvas.remove();
    }
  };
}
