// Showroom 3D : hall d'exposition, sol miroir, voiture .glb, vues caméra, peinture, phares, voiture suivante.
import * as THREE from 'three';
import { OrbitControls } from 'three/addons/controls/OrbitControls.js';
import { GLTFLoader } from 'three/addons/loaders/GLTFLoader.js';
import { RoomEnvironment } from 'three/addons/environments/RoomEnvironment.js';
import { MeshoptDecoder } from 'three/addons/libs/meshopt_decoder.module.js';
import { Reflector } from 'three/addons/objects/Reflector.js';

const root = document.getElementById('showroom');
const canvas = document.getElementById('srCanvas');
const cars = JSON.parse(root.dataset.cars);
let index = Math.max(0, cars.findIndex((c) => c.slug === root.dataset.current));
const $ = (s) => root.querySelector(s);
const $$ = (s) => [...root.querySelectorAll(s)];
const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
const fmt = (n) => Math.round(n).toLocaleString('fr-FR').replace(/ | /g, ' ');
const PAINTS = [['Blanc Glacier', '#e9e8e4'], ['Noir Onyx', '#101114'], ['Gris Aurore', '#9c9a95'], ['Bleu Acier', '#3f5a7a'], ['Rouge Carmin', '#8e1b22'], ['Vert Forêt', '#2f5a3c']];

// Rendu
let renderer;
try {
    renderer = new THREE.WebGLRenderer({ canvas, antialias: true, powerPreference: 'high-performance' });
} catch (e) {
    renderer = null;
}
if (!renderer) {
    // Pas de WebGL : on garde la page utile avec la vraie photo, la fiche et la navigation.
    root.classList.add('no-webgl');
    const photo = $('.sr-photo');
    const showPhoto = (i) => {
        index = (i + cars.length) % cars.length;
        renderPanel(cars[index]);
        photo.hidden = !cars[index].image;
        history.replaceState(null, '', cars[index].showroom);
    };
    $('[data-prev]').addEventListener('click', () => showPhoto(index - 1));
    $('[data-next]').addEventListener('click', () => showPhoto(index + 1));
    renderPanel(cars[index]);
    photo.hidden = !cars[index].image;
    throw new Error('WebGL indisponible : affichage photo.');
}
renderer.setPixelRatio(Math.min(devicePixelRatio, 2));
renderer.toneMapping = THREE.ACESFilmicToneMapping;
renderer.toneMappingExposure = 1.0;
renderer.shadowMap.enabled = true;
renderer.shadowMap.type = THREE.PCFSoftShadowMap;

const scene = new THREE.Scene();
scene.background = new THREE.Color(0x0c0c0c);
const pmrem = new THREE.PMREMGenerator(renderer);
scene.environment = pmrem.fromScene(new RoomEnvironment(), 0.04).texture;
scene.environmentIntensity = 0.9;

const camera = new THREE.PerspectiveCamera(30, 1, 0.1, 200);
camera.position.set(7, 2.2, 7);
const controls = new OrbitControls(camera, canvas);
controls.enableDamping = true;
controls.enablePan = false;
controls.minDistance = 4;
controls.maxDistance = 16;
controls.maxPolarAngle = Math.PI / 2.05;
controls.target.set(0, 0.7, 0);

// Hall : sol miroir sombre, mur de couleur avec la lettre de la marque, pilier
const floorMirror = new Reflector(new THREE.PlaneGeometry(60, 60), {
    textureWidth: 1024, textureHeight: 1024, color: 0x3a3a3a,
});
floorMirror.rotation.x = -Math.PI / 2;
scene.add(floorMirror);
const floorGloss = new THREE.Mesh(new THREE.PlaneGeometry(60, 60), new THREE.MeshBasicMaterial({ color: 0x050505, transparent: true, opacity: 0.78 }));
floorGloss.rotation.x = -Math.PI / 2;
floorGloss.position.y = 0.002;
scene.add(floorGloss);
const floorShadow = new THREE.Mesh(new THREE.PlaneGeometry(60, 60), new THREE.ShadowMaterial({ opacity: 0.55 }));
floorShadow.rotation.x = -Math.PI / 2;
floorShadow.position.y = 0.004;
floorShadow.receiveShadow = true;
scene.add(floorShadow);

const wallCanvas = document.createElement('canvas');
wallCanvas.width = 1024; wallCanvas.height = 512;
const wallTex = new THREE.CanvasTexture(wallCanvas);
wallTex.colorSpace = THREE.SRGBColorSpace;
const wall = new THREE.Mesh(new THREE.PlaneGeometry(26, 13), new THREE.MeshStandardMaterial({ map: wallTex, roughness: 0.9 }));
wall.position.set(2, 6.5, -6.5);
scene.add(wall);
const sideWall = new THREE.Mesh(new THREE.PlaneGeometry(30, 13), new THREE.MeshStandardMaterial({ color: 0x141414, roughness: 0.95 }));
sideWall.position.set(-9, 6.5, 0);
sideWall.rotation.y = Math.PI / 2;
scene.add(sideWall);
const pillar = new THREE.Mesh(new THREE.BoxGeometry(0.7, 13, 0.7), new THREE.MeshStandardMaterial({ color: 0x2a2a2a, roughness: 0.6, metalness: 0.2 }));
pillar.position.set(-3.2, 6.5, -5.2);
pillar.castShadow = true;
scene.add(pillar);

const WALLS = { jaune: ['#f2b705', '#c98f00'], blanc: ['#ecebe7', '#cfccc5'], ardoise: ['#2b2f36', '#3c424c'], orange: ['#ff5b1f', '#d8430b'] };
let wallKey = 'jaune';
function paintWall(letter) {
    const g = wallCanvas.getContext('2d');
    const [bg, fg] = WALLS[wallKey];
    g.fillStyle = bg;
    g.fillRect(0, 0, 1024, 512);
    g.fillStyle = fg;
    g.font = '800 420px Manrope, Arial, sans-serif';
    g.textBaseline = 'middle';
    g.textAlign = 'center';
    g.fillText(letter, 640, 330);
    wallTex.needsUpdate = true;
}

// Lumières de studio
scene.add(new THREE.HemisphereLight(0xffffff, 0x222222, 0.35));
const key = new THREE.SpotLight(0xffffff, 260, 30, Math.PI / 5, 0.5, 1.4);
key.position.set(3, 9, 4);
key.castShadow = true;
key.shadow.mapSize.set(2048, 2048);
key.shadow.bias = -0.0004;
scene.add(key);
const rim = new THREE.DirectionalLight(0xffffff, 1.2);
rim.position.set(-6, 5, -6);
scene.add(rim);
const fill = new THREE.DirectionalLight(0xfff1dd, 0.6);
fill.position.set(6, 3, 2);
scene.add(fill);

// Phares
const beams = new THREE.Group();
scene.add(beams);

// Voiture
const loader = new GLTFLoader();
loader.setMeshoptDecoder(MeshoptDecoder);
const cache = new Map();
let car = null, carInfo = null, paintMats = [], headMats = [], lightsOn = false, loadToken = 0;

function loadModel(url) {
    if (!cache.has(url)) {
        cache.set(url, new Promise((resolve, reject) => loader.load(url, resolve, (e) => {
            if (e.total) $('[data-progress]').textContent = `${Math.round(e.loaded / e.total * 100)} %`;
        }, reject)));
    }
    return cache.get(url);
}

function prepare(gltf) {
    const obj = gltf.scene.clone(true);
    paintMats = []; headMats = [];
    obj.traverse((o) => {
        if (!o.isMesh) return;
        o.castShadow = true;
        o.receiveShadow = true;
        const mats = Array.isArray(o.material) ? o.material : [o.material];
        const cloned = mats.map((m) => {
            const c = m.clone();
            const n = (m.name || '').toLowerCase();
            if (n.startsWith('paint') || n.includes('body') || n.includes('carpaint')) paintMats.push(c);
            if (n.includes('headlight')) headMats.push(c);
            return c;
        });
        o.material = Array.isArray(o.material) ? cloned : cloned[0];
    });
    // Mise à l'échelle (≈ 4,7 m de long) et pose au sol
    let box = new THREE.Box3().setFromObject(obj, true);
    const size = box.getSize(new THREE.Vector3());
    const s = 4.7 / Math.max(size.x, size.z);
    obj.scale.setScalar(s);
    box = new THREE.Box3().setFromObject(obj, true);
    const center = box.getCenter(new THREE.Vector3());
    obj.position.x -= center.x;
    obj.position.z -= center.z;
    obj.position.y -= box.min.y;
    box = new THREE.Box3().setFromObject(obj, true);
    const sz = box.getSize(new THREE.Vector3());
    // Sens de la voiture : l'axe le plus long, orienté vers les phares s'ils existent
    const along = sz.x > sz.z ? new THREE.Vector3(1, 0, 0) : new THREE.Vector3(0, 0, 1);
    let front = along.clone();
    const hl = [];
    obj.traverse((o) => { if (o.isMesh && headMats.includes(o.material)) hl.push(new THREE.Box3().setFromObject(o, true).getCenter(new THREE.Vector3())); });
    if (hl.length) { const c = hl[0]; if (c.dot(along) < 0) front.negate(); }
    const hy = hl.length ? hl.reduce((a, v) => a + v.y, 0) / hl.length : sz.y * 0.45;
    return { obj, front, hy, height: sz.y, length: Math.max(sz.x, sz.z), width: Math.min(sz.x, sz.z) };
}

function setPaint(hex) {
    paintMats.forEach((m) => { m.color.set(hex); if (m.iridescence !== undefined) m.iridescence = 0; m.needsUpdate = true; });
}

let _glow = null;
function glowTexture() {
    if (_glow) return _glow;
    const c = document.createElement('canvas'); c.width = c.height = 128;
    const g = c.getContext('2d');
    const r = g.createRadialGradient(64, 64, 0, 64, 64, 64);
    r.addColorStop(0, 'rgba(255,255,255,1)'); r.addColorStop(0.25, 'rgba(255,250,235,0.55)'); r.addColorStop(1, 'rgba(255,240,210,0)');
    g.fillStyle = r; g.fillRect(0, 0, 128, 128);
    _glow = new THREE.CanvasTexture(c); _glow.colorSpace = THREE.SRGBColorSpace;
    return _glow;
}
function setLights(on) {
    lightsOn = on;
    headMats.forEach((m) => { m.emissive = new THREE.Color(on ? 0xffffff : 0x000000); m.emissiveIntensity = on ? 6 : 0; });
    beams.clear();
    if (on && carInfo) {
        const { front, width, length } = carInfo;
        const side = new THREE.Vector3().crossVectors(front, new THREE.Vector3(0, 1, 0)).normalize();
        const glowMap = glowTexture();
        [-1, 1].forEach((k) => {
            const glow = new THREE.Sprite(new THREE.SpriteMaterial({ map: glowMap, color: 0xfff6e8, blending: THREE.AdditiveBlending, depthWrite: false, transparent: true }));
            glow.position.copy(front.clone().multiplyScalar(length / 2 - 0.05)).add(side.clone().multiplyScalar(k * width * 0.3)).setY(carInfo.hy);
            glow.scale.set(0.38, 0.38, 1);
            beams.add(glow);
            const sp = new THREE.SpotLight(0xfff4e0, 60, 14, Math.PI / 7, 0.6, 1.2);
            sp.position.copy(front.clone().multiplyScalar(length / 2 - 0.2)).add(side.clone().multiplyScalar(k * width * 0.32)).setY(0.7);
            sp.target.position.copy(sp.position).add(front.clone().multiplyScalar(6)).setY(0);
            beams.add(sp, sp.target);
        });
    }
}

// Vues caméra
let camGoal = null;
function view(name) {
    if (!carInfo) return;
    const { front, length } = carInfo;
    const side = new THREE.Vector3().crossVectors(new THREE.Vector3(0, 1, 0), front).normalize();
    const d = Math.max(length * 1.85, 8.5);
    const dirs = {
        troisquarts: front.clone().multiplyScalar(0.8).add(side.clone().multiplyScalar(1)).normalize().multiplyScalar(d).setY(1.9),
        avant: front.clone().multiplyScalar(d * 0.95).setY(1.3),
        cote: side.clone().multiplyScalar(d).setY(1.2),
        arriere: front.clone().multiplyScalar(-d * 0.95).setY(1.5),
        dessus: front.clone().multiplyScalar(0.01).add(new THREE.Vector3(0, d * 1.05, 0)),
    };
    camGoal = dirs[name] || dirs.troisquarts;
    $$('[data-view]').forEach((b) => b.classList.toggle('on', b.dataset.view === name));
}
$$('[data-view]').forEach((b) => b.addEventListener('click', () => view(b.dataset.view)));
controls.addEventListener('start', () => { camGoal = null; $$('[data-view]').forEach((b) => b.classList.remove('on')); });

// Interface

function renderPanel(c) {
    $('[data-f="brand"]').textContent = `${c.brand} · ${c.year} · ${c.body}`;
    $('[data-f="name"]').textContent = c.name;
    $('[data-f="desc"]').textContent = c.description || '';
    const rows = [
        ['Prix', c.price_f], ['Mensualité dès', `${c.monthly_f}/mois`], ['Énergie', c.fuel],
        ['Puissance', c.power ? `${c.power} ch` : '—'], ['Autonomie', c.range ? `${fmt(c.range)} km` : '—'],
        ['Boîte', c.transmission], ['Places', c.seats], ['Kilométrage', `${fmt(c.mileage)} km`],
    ];
    $('[data-f="specs"]').innerHTML = rows.map(([k, v]) => `<div><span>${k}</span><strong>${String(v ?? '—').replace(/</g, '&lt;')}</strong></div>`).join('');
    const paints = [[c.color, c.color_hex], ...PAINTS.filter(([, h]) => h.toLowerCase() !== (c.color_hex || '').toLowerCase())].slice(0, 6);
    $('[data-f="paints"]').innerHTML = paints.map(([n, h], i) => `<button class="sr-swatch${i === 0 ? ' on' : ''}" style="background:${h}" data-paint="${h}" data-name="${n}" aria-label="${n}" title="${n}"></button>`).join('');
    $('[data-f="paintName"]').textContent = c.color;
    $('[data-f="book"]').href = `${c.url}#essai`;
    $$('[data-f="sheet"]').forEach((a) => { a.href = c.url; });
    const wa = document.body.dataset.wa;
    $('[data-f="wa"]').href = `https://wa.me/${wa}?text=${encodeURIComponent(`Bonjour, je viens de voir la ${c.name} dans votre showroom 3D (${c.price_f}). Je souhaite un devis.\n${c.url}`)}`;
    $('[data-f="illus"]').hidden = !!c.glb_exact;
    $('[data-f="credit"]').hidden = !/demo-car\.glb$/.test(c.glb);
    const photo = $('[data-f="photo"]');
    photo.hidden = !c.image;
    if (c.image) $('.sr-photo img').src = c.image;
    $('[data-f="count"]').textContent = `${index + 1} / ${cars.length}`;
    $('[data-f="prevName"]').textContent = cars[(index - 1 + cars.length) % cars.length].name;
    $('[data-f="nextName"]').textContent = cars[(index + 1) % cars.length].name;
    if (renderer) paintWall((c.brand || 'A').trim().charAt(0).toUpperCase());
    document.title = `${c.name} en 3D · Showroom`;
}

root.addEventListener('click', (e) => {
    const sw = e.target.closest('[data-paint]');
    if (sw) {
        setPaint(sw.dataset.paint);
        $$('[data-paint]').forEach((b) => b.classList.toggle('on', b === sw));
        $('[data-f="paintName"]').textContent = sw.dataset.name;
    }
    const w = e.target.closest('[data-wall]');
    if (w) {
        wallKey = w.dataset.wall;
        $$('[data-wall]').forEach((b) => b.classList.toggle('on', b === w));
        paintWall((cars[index].brand || 'A').trim().charAt(0).toUpperCase());
    }
});
$('[data-lights]').addEventListener('change', (e) => setLights(e.target.checked));
$('[data-f="photo"]').addEventListener('click', () => { $('.sr-photo').hidden = false; });
$('.sr-photo').addEventListener('click', () => { $('.sr-photo').hidden = true; });

async function show(i, first = false) {
    index = (i + cars.length) % cars.length;
    const c = cars[index];
    const token = ++loadToken;
    renderPanel(c);
    if (!first) history.replaceState(null, '', c.showroom);
    root.classList.add('loading');
    try {
        const gltf = await loadModel(c.glb);
        if (token !== loadToken) return;
        if (car) scene.remove(car);
        carInfo = prepare(gltf);
        car = carInfo.obj;
        scene.add(car);
        setPaint(c.color_hex || '#cccccc');
        setLights(lightsOn);
        const t = new THREE.Vector3(0, carInfo.height * 0.45, 0);
        controls.target.copy(t);
        if (first) { view('troisquarts'); camera.position.copy(camGoal.clone().multiplyScalar(1.35)); } else { view($('[data-view].on')?.dataset.view || 'troisquarts'); }
        root.classList.remove('loading');
        root.classList.add('ready');
        // Petite entrée en scène
        if (!reduce) { car.position.x -= carInfo.front.x * 1.2; car.position.z -= carInfo.front.z * 1.2; car.userData.slide = 1.2; }
    } catch (err) {
        console.error(err);
        root.classList.remove('loading');
        root.classList.add('error');
    }
}
$('[data-prev]').addEventListener('click', () => show(index - 1));
$('[data-next]').addEventListener('click', () => show(index + 1));
addEventListener('keydown', (e) => {
    if (e.target.closest('input, textarea, select')) return;
    if (e.key === 'ArrowRight') show(index + 1);
    if (e.key === 'ArrowLeft') show(index - 1);
});

function resize() {
    const w = canvas.clientWidth, h = canvas.clientHeight;
    if (canvas.width !== Math.floor(w * renderer.getPixelRatio()) || canvas.height !== Math.floor(h * renderer.getPixelRatio())) {
        renderer.setSize(w, h, false);
        camera.aspect = w / h;
        camera.fov = w / h < 1 ? 42 : 30;
        camera.updateProjectionMatrix();
    }
}

const clock = new THREE.Clock();
renderer.setAnimationLoop(() => {
    const dt = Math.min(clock.getDelta(), 0.05);
    resize();
    if (camGoal) {
        camera.position.lerp(camGoal, 1 - Math.exp(-dt * 3.2));
        if (camera.position.distanceTo(camGoal) < 0.02) camGoal = null;
    }
    if (car?.userData.slide > 0.001) {
        const step = car.userData.slide * (1 - Math.exp(-dt * 4));
        car.position.x += carInfo.front.x * step; car.position.z += carInfo.front.z * step;
        car.userData.slide -= step;
    }
    controls.update();
    renderer.render(scene, camera);
});

show(index, true);
