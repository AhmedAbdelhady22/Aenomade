/**
 * Growth Core — Signal Lock
 *
 * Four incomplete axes (build / attract / convert / grow).
 * Pointer focuses the field. Scroll and audit lock it.
 * Not a torus. destroy() still owns this instance.
 */

import * as THREE from 'three';

const INK = 0x1a1714;
const ACCENT = 0xd24a2c;
const AXIS = 1.22;

const scenes = new WeakMap();
const live = new Set();

function axisEnds() {
    return [
        { id: 'build', from: [0, 0.72, 0], to: [0, AXIS, 0] },
        { id: 'attract', from: [0.72, 0, 0], to: [AXIS, 0, 0] },
        { id: 'convert', from: [0, -0.72, 0], to: [0, -AXIS, 0] },
        { id: 'grow', from: [-0.72, 0, 0], to: [-AXIS, 0, 0] },
    ];
}

function disposeOwnedGpuResources(rootObject) {
    const geometries = new Set();
    const materials = new Set();

    rootObject.traverse((child) => {
        if (child.geometry) {
            geometries.add(child.geometry);
        }

        const childMaterial = child.material;

        if (! childMaterial) {
            return;
        }

        (Array.isArray(childMaterial) ? childMaterial : [childMaterial]).forEach((material) => {
            materials.add(material);
        });
    });

    geometries.forEach((geometry) => geometry.dispose());
    materials.forEach((material) => material.dispose());
}

function noopDestroy() {}

export function destroyDisconnectedScenes() {
    [...live].forEach((instance) => {
        if (! instance.root.isConnected) {
            instance.destroy();
        }
    });
}

export function destroyAllScenes() {
    [...live].forEach((instance) => instance.destroy());
}

function makeLine(from, to, color, opacity = 0.92) {
    const geometry = new THREE.BufferGeometry().setFromPoints([
        new THREE.Vector3(...from),
        new THREE.Vector3(...to),
    ]);
    const material = new THREE.LineBasicMaterial({
        color,
        transparent: true,
        opacity,
        depthWrite: false,
    });

    return new THREE.Line(geometry, material);
}

export function mountScene(root, quality) {
    scenes.get(root)?.destroy();

    const canvas = root.querySelector('[data-growth-core-canvas]');
    const fallback = root.querySelector('[data-growth-core-fallback]');

    if (! canvas) {
        return { destroy: noopDestroy };
    }

    const particleCount = quality === 'high' ? 16 : 9;
    const pixelRatio = Math.min(window.devicePixelRatio || 1, quality === 'high' ? 1.5 : 1);

    const renderer = new THREE.WebGLRenderer({
        canvas,
        alpha: true,
        antialias: quality === 'high',
        powerPreference: 'high-performance',
    });
    renderer.setPixelRatio(pixelRatio);
    renderer.setClearColor(0x000000, 0);

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(28, 1, 0.1, 20);
    camera.position.set(0, 0, 5.1);
    camera.lookAt(0, 0, 0);

    const group = new THREE.Group();
    scene.add(group);

    const axes = axisEnds().map((axis) => {
        const line = makeLine(axis.from, axis.to, INK, 0.88);
        line.userData.id = axis.id;
        group.add(line);

        return line;
    });

    const scan = makeLine([-AXIS, 0, 0], [AXIS, 0, 0], ACCENT, 0.55);
    group.add(scan);

    const core = new THREE.Mesh(
        new THREE.SphereGeometry(0.035, 16, 16),
        new THREE.MeshBasicMaterial({ color: INK }),
    );
    group.add(core);

    const particlePositions = new Float32Array(particleCount * 3);
    const particleProgress = Array.from({ length: particleCount }, (_, index) => ({
        t: index / particleCount,
        lane: index % 4,
        speed: 0.05 + (index % 3) * 0.012,
    }));
    const particleGeometry = new THREE.BufferGeometry();
    particleGeometry.setAttribute('position', new THREE.BufferAttribute(particlePositions, 3));
    const particlePositionAttr = particleGeometry.attributes.position;
    const particles = new THREE.Points(
        particleGeometry,
        new THREE.PointsMaterial({
            color: INK,
            size: 0.028,
            transparent: true,
            opacity: 0.7,
            sizeAttenuation: true,
            depthWrite: false,
        }),
    );
    group.add(particles);

    const timer = new THREE.Timer();
    timer.connect(document);
    let playing = true;
    let hover = false;
    let raf = 0;
    let lastWidth = 0;
    let lastHeight = 0;
    let destroyed = false;
    let resizeObserver = null;
    let visibility = null;
    let pointerTX = 0;
    let pointerTY = 0;
    let pointerNX = 0;
    let pointerNY = 0;
    const instance = { root, destroy: noopDestroy };

    const resize = () => {
        if (destroyed) {
            return;
        }

        const width = root.clientWidth || 1;
        const height = root.clientHeight || 1;

        if (width === lastWidth && height === lastHeight) {
            return;
        }

        lastWidth = width;
        lastHeight = height;
        renderer.setSize(width, height, false);
        camera.aspect = width / height;
        camera.updateProjectionMatrix();
    };

    const setParticlePositions = (lock, delta) => {
        const positions = particlePositionAttr.array;
        const lanes = axisEnds();
        const pull = hover || lock ? 0.22 : 0.06;

        for (let index = 0; index < particleProgress.length; index += 1) {
            const particle = particleProgress[index];
            particle.t = (particle.t + particle.speed * delta * (lock ? 1.45 : 0.85)) % 1;
            const lane = lanes[particle.lane];
            const offset = index * 3;
            const x = lane.from[0] + (lane.to[0] - lane.from[0]) * particle.t + pointerNX * pull;
            const y = lane.from[1] + (lane.to[1] - lane.from[1]) * particle.t + pointerNY * pull;
            positions[offset] = x;
            positions[offset + 1] = y;
            positions[offset + 2] = pointerNX * 0.12 * (particle.t - 0.5);
        }

        particlePositionAttr.needsUpdate = true;
    };

    const render = () => {
        raf = 0;

        if (destroyed || ! root.isConnected) {
            destroy();

            return;
        }

        if (! playing) {
            return;
        }

        timer.update();
        const delta = timer.getDelta();
        const elapsed = timer.getElapsed();
        const state = root.dataset.state || 'idle';
        const lock = hover || state === 'hover' || state === 'success' || state === 'audit';

        pointerNX += (pointerTX - pointerNX) * Math.min(1, delta * 5);
        pointerNY += (pointerTY - pointerNY) * Math.min(1, delta * 5);

        group.rotation.z = elapsed * (lock ? 0.02 : 0.045) + pointerNX * 0.1;
        group.rotation.x = pointerNY * 0.16;
        group.rotation.y = pointerNX * 0.12;
        scan.rotation.z = elapsed * 0.35 + pointerNX * 0.4;
        scan.material.opacity = lock ? 0.82 : 0.38;
        scan.material.color.setHex(lock ? ACCENT : INK);
        core.scale.setScalar(lock ? 1.35 : 1 + Math.sin(elapsed * 1.4) * 0.08);

        axes.forEach((line, index) => {
            line.scale.setScalar(1 + Math.sin(elapsed * 1.1 + index) * (lock ? 0.02 : 0.05));
        });

        setParticlePositions(lock, delta);
        renderer.render(scene, camera);
        raf = window.requestAnimationFrame(render);
    };

    const onPointerEnter = () => {
        hover = true;
        if (root.dataset.state === 'idle') {
            root.dataset.state = 'hover';
        }
    };

    const onPointerLeave = () => {
        hover = false;
        pointerTX = 0;
        pointerTY = 0;
        if (root.dataset.state === 'hover') {
            root.dataset.state = 'idle';
        }
    };

    const onPointerMove = (event) => {
        const rect = canvas.getBoundingClientRect();
        const width = rect.width || 1;
        const height = rect.height || 1;
        pointerTX = ((event.clientX - rect.left) / width) * 2 - 1;
        pointerTY = -(((event.clientY - rect.top) / height) * 2 - 1);
    };

    const onScroll = () => {
        if (destroyed) {
            return;
        }

        if (root.dataset.state === 'hover' || root.dataset.state === 'audit' || root.dataset.state === 'success') {
            return;
        }

        root.dataset.state = window.scrollY > 40 ? 'scroll' : 'idle';
    };

    const onWindowResize = () => resize();

    function destroy() {
        if (destroyed) {
            return;
        }

        destroyed = true;
        playing = false;
        live.delete(instance);

        if (scenes.get(root) === instance) {
            scenes.delete(root);
        }

        window.cancelAnimationFrame(raf);
        raf = 0;

        canvas.removeEventListener('pointerenter', onPointerEnter);
        canvas.removeEventListener('pointerleave', onPointerLeave);
        canvas.removeEventListener('pointermove', onPointerMove);
        window.removeEventListener('resize', onWindowResize);
        window.removeEventListener('scroll', onScroll);
        resizeObserver?.disconnect();
        resizeObserver = null;
        visibility?.disconnect();
        visibility = null;
        timer.dispose();

        disposeOwnedGpuResources(scene);
        renderer.dispose();
    }

    instance.destroy = destroy;

    resize();
    canvas.hidden = false;
    if (fallback) {
        fallback.classList.add('opacity-0');
    }

    canvas.addEventListener('pointerenter', onPointerEnter);
    canvas.addEventListener('pointerleave', onPointerLeave);
    canvas.addEventListener('pointermove', onPointerMove, { passive: true });
    window.addEventListener('resize', onWindowResize, { passive: true });
    window.addEventListener('scroll', onScroll, { passive: true });

    if (typeof ResizeObserver === 'function') {
        resizeObserver = new ResizeObserver(resize);
        resizeObserver.observe(root);
    }

    visibility = new IntersectionObserver((entries) => {
        if (destroyed) {
            return;
        }

        playing = entries.some((entry) => entry.isIntersecting);

        if (playing && ! raf) {
            timer.update();
            raf = window.requestAnimationFrame(render);
        }

        if (! playing) {
            window.cancelAnimationFrame(raf);
            raf = 0;
        }
    });
    visibility.observe(root);

    live.add(instance);
    scenes.set(root, instance);
    raf = window.requestAnimationFrame(render);

    return { destroy };
}
