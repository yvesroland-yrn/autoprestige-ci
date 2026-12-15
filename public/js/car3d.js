// Vitrine 3D : voiture procédurale (Three.js), sol réfléchissant, lumières de studio.
import * as THREE from 'three';
import { OrbitControls } from 'three/addons/controls/OrbitControls.js';
import { RoomEnvironment } from 'three/addons/environments/RoomEnvironment.js';

function roundedProfile() {
    // Profil latéral de la caisse (x = longueur, y = hauteur), passages de roue inclus.
    const s = new THREE.Shape();
    s.moveTo(-2.28, 0.42);
    s.lineTo(-2.32, 0.92);
    s.quadraticCurveTo(-2.34, 1.08, -2.18, 1.1);
    s.lineTo(1.0, 1.08);
    s.quadraticCurveTo(2.0, 1.0, 2.3, 0.84);
    s.quadraticCurveTo(2.38, 0.6, 2.3, 0.42);
    s.lineTo(1.98, 0.36);
    s.absarc(1.42, 0.42, 0.53, 0, Math.PI, false);
    s.lineTo(-0.89, 0.36);
    s.absarc(-1.42, 0.42, 0.53, 0, Math.PI, false);
    s.lineTo(-2.28, 0.42);
    return s;
}

function cabinProfile() {
    const s = new THREE.Shape();
    s.moveTo(-2.15, 1.06);
    s.lineTo(-1.98, 1.52);
    s.quadraticCurveTo(-1.86, 1.68, -1.55, 1.69);
    s.lineTo(0.35, 1.68);
    s.quadraticCurveTo(0.62, 1.66, 0.82, 1.5);
    s.lineTo(1.32, 1.07);
    s.lineTo(-2.15, 1.06);
    return s;
}

function makeWheel(rimMat, tireMat) {
    const wheel = new THREE.Group();
    const tire = new THREE.Mesh(new THREE.TorusGeometry(0.33, 0.13, 24, 48), tireMat);
    tire.scale.z = 1.4;
    wheel.add(tire);
    const rim = new THREE.Mesh(new THREE.CylinderGeometry(0.29, 0.29, 0.22, 40), rimMat);
    rim.rotation.x = Math.PI / 2;
    wheel.add(rim);
    const hub = new THREE.Mesh(new THREE.CylinderGeometry(0.07, 0.07, 0.26, 20), new THREE.MeshStandardMaterial({ color: 0x222222, metalness: 1, roughness: 0.3 }));
    hub.rotation.x = Math.PI / 2;
    wheel.add(hub);
    const spokeMat = new THREE.MeshStandardMaterial({ color: 0x111111, metalness: 0.6, roughness: 0.4 });
    for (let i = 0; i < 5; i++) {
        const spoke = new THREE.Mesh(new THREE.BoxGeometry(0.05, 0.25, 0.04), spokeMat);
        spoke.position.z = 0.115;
        const pivot = new THREE.Group();
        pivot.rotation.z = (i / 5) * Math.PI * 2;
        spoke.position.y = 0.13;
        pivot.add(spoke);
        wheel.add(pivot);
    }
    // disque de frein + étrier
    const disc = new THREE.Mesh(new THREE.CylinderGeometry(0.22, 0.22, 0.02, 32), new THREE.MeshStandardMaterial({ color: 0x777777, metalness: 1, roughness: 0.35 }));
    disc.rotation.x = Math.PI / 2;
    disc.position.z = 0.06;
    wheel.add(disc);
    return wheel;
}

export function buildCar(color = '#c0c0c0') {
    const car = new THREE.Group();
    const paint = new THREE.MeshPhysicalMaterial({
        color, metalness: 0.75, roughness: 0.28, clearcoat: 1, clearcoatRoughness: 0.05,
    });
    const glass = new THREE.MeshPhysicalMaterial({ color: 0x0b0f16, metalness: 0.2, roughness: 0.05, transmission: 0, opacity: 0.92, transparent: true, clearcoat: 1 });
    const black = new THREE.MeshStandardMaterial({ color: 0x0c0c0e, metalness: 0.4, roughness: 0.55 });
    const chrome = new THREE.MeshStandardMaterial({ color: 0xffffff, metalness: 1, roughness: 0.12 });
    const tireMat = new THREE.MeshStandardMaterial({ color: 0x151515, roughness: 0.85 });
    const rimMat = new THREE.MeshStandardMaterial({ color: 0xd6d9de, metalness: 1, roughness: 0.22 });
    const headMat = new THREE.MeshStandardMaterial({ color: 0xffffff, emissive: 0xdff3ff, emissiveIntensity: 2.2 });
    const tailMat = new THREE.MeshStandardMaterial({ color: 0xff2030, emissive: 0xff1020, emissiveIntensity: 2.4 });

    const width = 1.72;
    const body = new THREE.Mesh(
        new THREE.ExtrudeGeometry(roundedProfile(), { depth: width, bevelEnabled: true, bevelThickness: 0.1, bevelSize: 0.08, bevelSegments: 6, curveSegments: 32 }),
        paint,
    );
    body.position.z = -width / 2;
    body.castShadow = true;
    car.add(body);

    const cabinW = 1.5;
    const cabin = new THREE.Mesh(
        new THREE.ExtrudeGeometry(cabinProfile(), { depth: cabinW, bevelEnabled: true, bevelThickness: 0.06, bevelSize: 0.05, bevelSegments: 4, curveSegments: 24 }),
        glass,
    );
    cabin.position.z = -cabinW / 2;
    car.add(cabin);

    // toit peint + barres de toit
    const roof = new THREE.Mesh(new THREE.BoxGeometry(2.0, 0.05, cabinW + 0.06), paint);
    roof.position.set(-0.6, 1.73, 0);
    car.add(roof);
    // montants (piliers)
    for (const z of [-0.77, 0.77]) {
        const pillar = new THREE.Mesh(new THREE.BoxGeometry(0.12, 0.6, 0.03), black);
        pillar.position.set(-0.55, 1.38, z);
        car.add(pillar);
    }

    // baguette chromée de ceinture
    for (const z of [-0.87, 0.87]) {
        const trim = new THREE.Mesh(new THREE.BoxGeometry(3.3, 0.025, 0.02), chrome);
        trim.position.set(-0.4, 1.09, z);
        car.add(trim);
    }

    // signature lumineuse avant
    for (const z of [-0.58, 0.58]) {
        const head = new THREE.Mesh(new THREE.BoxGeometry(0.06, 0.06, 0.42), headMat);
        head.position.set(2.33, 0.86, z);
        head.rotation.y = z > 0 ? 0.25 : -0.25;
        car.add(head);
    }
    const drl = new THREE.Mesh(new THREE.BoxGeometry(0.03, 0.02, 0.9), headMat);
    drl.position.set(2.36, 0.9, 0);
    car.add(drl);
    // calandre + bas de caisse
    const grille = new THREE.Mesh(new THREE.BoxGeometry(0.08, 0.22, 1.1), black);
    grille.position.set(2.32, 0.58, 0);
    car.add(grille);
    const skirt = new THREE.Mesh(new THREE.BoxGeometry(2.2, 0.1, width + 0.2), black);
    skirt.position.set(0, 0.36, 0);
    car.add(skirt);

    // feux arrière traversants
    const tail = new THREE.Mesh(new THREE.BoxGeometry(0.04, 0.06, 1.6), tailMat);
    tail.position.set(-2.37, 0.98, 0);
    car.add(tail);

    // rétroviseurs + poignées
    for (const z of [-0.95, 0.95]) {
        const mirror = new THREE.Mesh(new THREE.BoxGeometry(0.2, 0.1, 0.16), paint);
        mirror.position.set(1.05, 1.12, z);
        car.add(mirror);
        for (const x of [0.3, -0.85]) {
            const h = new THREE.Mesh(new THREE.BoxGeometry(0.2, 0.03, 0.02), chrome);
            h.position.set(x, 0.98, z > 0 ? 0.95 : -0.95);
            car.add(h);
        }
    }

    const wheels = [];
    for (const [x, z] of [[1.42, 0.84], [1.42, -0.84], [-1.42, 0.84], [-1.42, -0.84]]) {
        const w = makeWheel(rimMat, tireMat);
        w.position.set(x, 0.43, z);
        if (z < 0) w.rotation.y = Math.PI;
        w.traverse((o) => { o.castShadow = true; });
        car.add(w);
        wheels.push(w);
    }

    car.userData = { paint, wheels };
    return car;
}

function rockPedestal() {
    // Socle de roche sombre facetté, cerclé d'un filet de glace lumineux
    const geo = new THREE.CylinderGeometry(3.3, 3.9, 0.9, 22, 3);
    const p = geo.attributes.position;
    for (let i = 0; i < p.count; i++) {
        const y = p.getY(i);
        const k = y > 0.44 ? 0.08 : 0.32;
        p.setX(i, p.getX(i) + (Math.random() - 0.5) * k);
        p.setZ(i, p.getZ(i) + (Math.random() - 0.5) * k);
        if (y < 0.44) p.setY(i, y + (Math.random() - 0.5) * 0.18);
    }
    geo.computeVertexNormals();
    const rock = new THREE.Mesh(geo, new THREE.MeshStandardMaterial({ color: 0x0b1519, roughness: 0.75, metalness: 0.35, flatShading: true }));
    rock.position.y = -0.37;
    return rock;
}

function fadeTexture() {
    const c = document.createElement('canvas');
    c.width = c.height = 256;
    const g = c.getContext('2d');
    const grad = g.createRadialGradient(128, 128, 20, 128, 128, 128);
    grad.addColorStop(0, '#fff');
    grad.addColorStop(0.55, '#777');
    grad.addColorStop(1, '#000');
    g.fillStyle = grad;
    g.fillRect(0, 0, 256, 256);
    return new THREE.CanvasTexture(c);
}

function iceFloorTexture() {
    const c = document.createElement('canvas');
    c.width = c.height = 512;
    const g = c.getContext('2d');
    g.fillStyle = '#061a22';
    g.fillRect(0, 0, 512, 512);
    g.strokeStyle = 'rgba(150,235,255,0.16)';
    for (let i = 0; i < 70; i++) {
        g.lineWidth = Math.random() * 1.6;
        g.beginPath();
        let x = Math.random() * 512, y = Math.random() * 512;
        g.moveTo(x, y);
        for (let j = 0; j < 5; j++) { x += (Math.random() - 0.5) * 120; y += (Math.random() - 0.5) * 120; g.lineTo(x, y); }
        g.stroke();
    }
    const t = new THREE.CanvasTexture(c);
    t.wrapS = t.wrapT = THREE.RepeatWrapping;
    t.repeat.set(4, 4);
    t.colorSpace = THREE.SRGBColorSpace;
    return t;
}

function shadowTexture() {
    const c = document.createElement('canvas');
    c.width = c.height = 256;
    const g = c.getContext('2d');
    const grad = g.createRadialGradient(128, 128, 10, 128, 128, 128);
    grad.addColorStop(0, 'rgba(0,0,0,0.85)');
    grad.addColorStop(1, 'rgba(0,0,0,0)');
    g.fillStyle = grad;
    g.fillRect(0, 0, 256, 256);
    return new THREE.CanvasTexture(c);
}

function gridTexture() {
    const c = document.createElement('canvas');
    c.width = c.height = 512;
    const g = c.getContext('2d');
    g.fillStyle = '#07090d';
    g.fillRect(0, 0, 512, 512);
    g.strokeStyle = 'rgba(80,160,255,0.22)';
    g.lineWidth = 2;
    for (let i = 0; i <= 512; i += 64) {
        g.beginPath(); g.moveTo(i, 0); g.lineTo(i, 512); g.stroke();
        g.beginPath(); g.moveTo(0, i); g.lineTo(512, i); g.stroke();
    }
    const t = new THREE.CanvasTexture(c);
    t.wrapS = t.wrapT = THREE.RepeatWrapping;
    t.repeat.set(14, 14);
    t.colorSpace = THREE.SRGBColorSpace;
    return t;
}

/**
 * Monte une scène 3D dans un <canvas>.
 * options: { color, controls, autoRotate, scrollZoom, accent }
 */
export function mountShowroom(canvas, options = {}) {
    const opts = { color: '#c0c0c0', controls: false, autoRotate: true, scrollZoom: false, accent: 0x7fe7f2, theme: 'ice', ...options };
    const ice = opts.theme === 'ice';
    const renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: true });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.05;
    renderer.shadowMap.enabled = true;
    renderer.shadowMap.type = THREE.PCFSoftShadowMap;

    const scene = new THREE.Scene();
    scene.fog = new THREE.Fog(ice ? 0x04141b : 0x05070b, ice ? 12 : 9, ice ? 30 : 26);
    const pmrem = new THREE.PMREMGenerator(renderer);
    scene.environment = pmrem.fromScene(new RoomEnvironment(), 0.04).texture;

    const camera = new THREE.PerspectiveCamera(32, 1, 0.1, 100);
    camera.position.set(6.2, 2.4, 6.4);

    // lumières de studio
    scene.add(new THREE.HemisphereLight(0xbfd8ff, 0x101018, 0.6));
    const key = new THREE.DirectionalLight(0xffffff, 2.2);
    key.position.set(5, 8, 4);
    key.castShadow = true;
    key.shadow.mapSize.set(1024, 1024);
    key.shadow.camera.left = key.shadow.camera.bottom = -5;
    key.shadow.camera.right = key.shadow.camera.top = 5;
    scene.add(key);
    const rim = new THREE.PointLight(opts.accent, 14, 14);
    rim.position.set(-5, 4.5, -4);
    scene.add(rim);
    const warm = new THREE.PointLight(ice ? 0xffd9e4 : 0xffb36b, 18, 10);
    warm.position.set(3, 1.5, -4);
    scene.add(warm);

    // sol : grille lumineuse (thème classique) ou eau glacée sombre qui se fond dans le décor (thème glace)
    const grid = ice ? iceFloorTexture() : gridTexture();
    const floor = new THREE.Mesh(new THREE.CircleGeometry(ice ? 11 : 30, 64), new THREE.MeshStandardMaterial(ice
        ? { map: grid, alphaMap: fadeTexture(), transparent: true, metalness: 0.9, roughness: 0.18, depthWrite: false }
        : { map: grid, metalness: 0.6, roughness: 0.35 }));
    floor.rotation.x = -Math.PI / 2;
    floor.position.y = ice ? -0.6 : 0;
    floor.receiveShadow = true;
    scene.add(floor);
    const turntable = ice ? rockPedestal() : new THREE.Mesh(new THREE.CylinderGeometry(3.4, 3.5, 0.08, 96), new THREE.MeshStandardMaterial({ color: 0x0d1118, metalness: 0.9, roughness: 0.2 }));
    if (!ice) turntable.position.y = 0.04;
    turntable.receiveShadow = true;
    scene.add(turntable);
    const ring = new THREE.Mesh(new THREE.TorusGeometry(3.45, 0.018, 8, 160), new THREE.MeshBasicMaterial({ color: opts.accent }));
    ring.rotation.x = Math.PI / 2;
    ring.position.y = 0.085;
    scene.add(ring);

    const stage = new THREE.Group();
    stage.position.y = 0.08;
    scene.add(stage);
    const car = buildCar(opts.color);
    stage.add(car);
    const shadow = new THREE.Mesh(new THREE.PlaneGeometry(6, 3), new THREE.MeshBasicMaterial({ map: shadowTexture(), transparent: true, depthWrite: false }));
    shadow.rotation.x = -Math.PI / 2;
    shadow.position.y = 0.01;
    stage.add(shadow);

    // particules flottantes
    const pts = new THREE.BufferGeometry();
    const n = 260;
    const pos = new Float32Array(n * 3);
    for (let i = 0; i < n; i++) {
        pos[i * 3] = (Math.random() - 0.5) * 20;
        if (ice) pos[i * 3 + 1] = Math.random() * 9;
        pos[i * 3 + 1] = Math.random() * 6;
        pos[i * 3 + 2] = (Math.random() - 0.5) * 20;
    }
    pts.setAttribute('position', new THREE.BufferAttribute(pos, 3));
    const particles = new THREE.Points(pts, new THREE.PointsMaterial({ color: ice ? 0xe8fbff : opts.accent, size: ice ? 0.045 : 0.035, transparent: true, opacity: 0.7, depthWrite: false }));
    scene.add(particles);

    let controls = null;
    if (opts.controls) {
        controls = new OrbitControls(camera, canvas);
        controls.enableDamping = true;
        controls.enablePan = false;
        controls.minDistance = 4.5;
        controls.maxDistance = 12;
        controls.maxPolarAngle = Math.PI / 2.05;
        controls.target.set(0, 0.8, 0);
        controls.autoRotate = opts.autoRotate;
        controls.autoRotateSpeed = 1.2;
    }

    const state = { spin: 0, driving: false, speed: 0, mouseX: 0, mouseY: 0, scroll: 0, targetColor: new THREE.Color(opts.color) };
    window.addEventListener('pointermove', (e) => {
        state.mouseX = (e.clientX / window.innerWidth) * 2 - 1;
        state.mouseY = (e.clientY / window.innerHeight) * 2 - 1;
    });
    if (opts.scrollZoom) {
        window.addEventListener('scroll', () => { state.scroll = Math.min(window.scrollY / window.innerHeight, 1); }, { passive: true });
    }

    function resize() {
        const w = canvas.clientWidth, h = canvas.clientHeight;
        if (canvas.width !== Math.floor(w * renderer.getPixelRatio()) || canvas.height !== Math.floor(h * renderer.getPixelRatio())) {
            renderer.setSize(w, h, false);
            camera.aspect = w / h;
            // Accueil : on décale la voiture vers la droite pour laisser la place au texte
            if (opts.shiftRight && w > 900) camera.setViewOffset(w, h, -w * 0.17, 0, w, h);
            // Mobile : la voiture remonte au-dessus de la carte d'infos
            else if (opts.shiftRight && w < 700) camera.setViewOffset(w, h, 0, h * 0.2, w, h);
            else camera.clearViewOffset();
            camera.fov = w < 700 ? (opts.shiftRight ? 52 : 42) : 32;
            camera.updateProjectionMatrix();
        }
    }

    const clock = new THREE.Clock();
    let visible = true;
    new IntersectionObserver(([e]) => { visible = e.isIntersecting; }).observe(canvas);

    function tick() {
        requestAnimationFrame(tick);
        if (!visible) return;
        const dt = Math.min(clock.getDelta(), 0.05);
        const t = clock.elapsedTime;
        resize();

        state.speed += ((state.driving ? 1 : 0) - state.speed) * dt * 1.5;
        car.userData.wheels.forEach((w, i) => { w.rotateZ(-state.speed * dt * 18 * (i % 2 === 0 ? 1 : -1)); });
        grid.offset.x -= state.speed * dt * 1.2;
        car.position.y = Math.sin(t * 22) * 0.006 * state.speed;
        car.userData.paint.color.lerp(state.targetColor, dt * 4);
        particles.rotation.y += dt * 0.03;
        if (ice) {
            // neige qui tombe doucement
            for (let i = 1; i < pos.length; i += 3) { pos[i] -= dt * 0.25; if (pos[i] < -0.5) pos[i] = 9; }
            pts.attributes.position.needsUpdate = true;
        }
        if (state.spin > 0.001) { const d = state.spin * dt * 5; stage.rotation.y += d; state.spin -= d; }

        if (controls) {
            controls.update();
        } else {
            if (opts.autoRotate && !state.driving) stage.rotation.y += dt * 0.25;
            if (state.driving) {
                const base = -0.55, turn = Math.PI * 2;
                const target = Math.round((stage.rotation.y - base) / turn) * turn + base;
                stage.rotation.y += (target - stage.rotation.y) * dt * 2;
            }
            const dist = 11 - state.scroll * 3;
            camera.position.x += (Math.sin(0.78 + state.mouseX * 0.18) * dist - camera.position.x) * dt * 2.5;
            camera.position.z += (Math.cos(0.78 + state.mouseX * 0.18) * dist - camera.position.z) * dt * 2.5;
            camera.position.y += (2.3 - state.mouseY * 0.5 + state.scroll * 0.6 - camera.position.y) * dt * 2.5;
            camera.lookAt(0, 0.75, 0);
        }
        renderer.render(scene, camera);
    }
    tick();

    return {
        setColor(hex) { state.targetColor.set(hex); },
        toggleDrive() { state.driving = !state.driving; return state.driving; },
        spin(turns = 1) { state.spin += Math.PI * 2 * turns; },
        setAutoRotate(on) { if (controls) controls.autoRotate = on; else opts.autoRotate = on; },
    };
}

// Montage automatique : <canvas data-showroom data-color="#..." data-controls>
document.querySelectorAll('canvas[data-showroom]').forEach((canvas) => {
    try {
        const api = mountShowroom(canvas, {
            color: canvas.dataset.color || '#c0c0c0',
            controls: canvas.hasAttribute('data-controls'),
            scrollZoom: canvas.hasAttribute('data-scroll'),
            shiftRight: canvas.hasAttribute('data-shift'),
        });
        canvas.showroom = api;
        canvas.closest('.scene-wrap')?.classList.add('ready');
        document.querySelectorAll(`[data-target="${canvas.id}"][data-color-swatch]`).forEach((btn) => {
            btn.addEventListener('click', () => {
                api.setColor(btn.dataset.colorSwatch);
                document.querySelectorAll(`[data-target="${canvas.id}"][data-color-swatch]`).forEach((b) => b.classList.toggle('active', b === btn));
                const input = document.querySelector('input[name="color_choice"]');
                if (input) input.value = btn.dataset.colorName || btn.dataset.colorSwatch;
                const label = document.querySelector('[data-color-label]');
                if (label) label.textContent = btn.dataset.colorName || '';
            });
        });
        document.querySelectorAll(`[data-target="${canvas.id}"][data-drive]`).forEach((btn) => {
            btn.addEventListener('click', () => {
                const on = api.toggleDrive();
                btn.classList.toggle('active', on);
                btn.querySelector('span').textContent = on ? 'Arrêter le moteur' : 'Démarrer le moteur';
            });
        });
    } catch (e) {
        console.error(e);
        canvas.closest('.scene-wrap')?.classList.add('no-webgl');
    }
});
