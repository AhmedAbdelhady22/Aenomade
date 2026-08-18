/**
 * Growth Core scene — the loop: BUILD → ATTRACT → CONVERT → GROW
 *
 * Pointer warps the orbit (field, not look-at).
 * Scroll and page state change flow speed.
 * destroy() releases resources owned by this instance.
 */

import * as THREE from 'three';

const ACCENT = 0xc8ff3d;
const INK = 0xf5f5f0;
const RADIUS = 1.18;

const scenes = new WeakMap();
const live = new Set();

function stageNodes() {
    return [
        { id: 'build', x: 0, y: RADIUS, z: 0 },
        { id: 'attract', x: RADIUS, y: 0, z: 0 },
        { id: 'convert', x: 0, y: -RADIUS, z: 0 },
        { id: 'grow', x: -RADIUS, y: 0, z: 0 },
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

export function mountScene(root, quality) {
    scenes.get(root)?.destroy();

    const canvas = root.querySelector('[data-growth-core-canvas]');
    const fallback = root.querySelector('[data-growth-core-fallback]');

    if (! canvas) {
        return { destroy: noopDestroy };
    }

    const particleCount = quality === 'high' ? 18 : 10;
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
    const camera = new THREE.PerspectiveCamera(32, 1, 0.1, 20);
    camera.position.set(0, 0, 4.6);
    camera.lookAt(0, 0, 0);

    const group = new THREE.Group();
    scene.add(group);

    scene.add(new THREE.AmbientLight(INK, 0.28));
    const keyLight = new THREE.PointLight(ACCENT, 1.4, 10);
    keyLight.position.set(0.6, 0.8, 2.6);
    scene.add(keyLight);

    const ring = new THREE.Mesh(
        new THREE.TorusGeometry(RADIUS, 0.016, 12, quality === 'high' ? 128 : 80),
        new THREE.MeshStandardMaterial({
            color: ACCENT,
            emissive: ACCENT,
            emissiveIntensity: 0.62,
            roughness: 0.32,
            metalness: 0.08,
        }),
    );
    group.add(ring);

    const halo = new THREE.Mesh(
        new THREE.TorusGeometry(RADIUS, 0.048, 8, 80),
        new THREE.MeshBasicMaterial({
            color: ACCENT,
            transparent: true,
            opacity: 0.1,
        }),
    );
    group.add(halo);

    const core = new THREE.Mesh(
        new THREE.SphereGeometry(0.1, 24, 24),
        new THREE.MeshStandardMaterial({
            color: ACCENT,
            emissive: ACCENT,
            emissiveIntensity: 0.9,
            roughness: 0.22,
            metalness: 0.05,
        }),
    );
    group.add(core);

    const pulseRings = [0.18, 0.26].map((radius, index) => {
        const pulse = new THREE.Mesh(
            new THREE.RingGeometry(radius, radius + 0.008, 48),
            new THREE.MeshBasicMaterial({
                color: ACCENT,
                transparent: true,
                opacity: 0.24 - index * 0.08,
                side: THREE.DoubleSide,
            }),
        );
        pulse.userData.phase = index * 1.1;
        group.add(pulse);

        return pulse;
    });

    const nodeMeshes = stageNodes().map((node) => {
        const orb = new THREE.Mesh(
            new THREE.SphereGeometry(0.048, 16, 16),
            new THREE.MeshStandardMaterial({
                color: INK,
                emissive: ACCENT,
                emissiveIntensity: 0.4,
                roughness: 0.3,
            }),
        );
        orb.position.set(node.x, node.y, node.z);
        group.add(orb);

        return orb;
    });

    const particlePositions = new Float32Array(particleCount * 3);
    const particleProgress = Array.from({ length: particleCount }, (_, index) => ({
        t: index / particleCount,
        speed: 0.07 + (index % 4) * 0.012,
    }));
    const particleGeometry = new THREE.BufferGeometry();
    particleGeometry.setAttribute('position', new THREE.BufferAttribute(particlePositions, 3));
    const particlePositionAttr = particleGeometry.attributes.position;
    const particles = new THREE.Points(
        particleGeometry,
        new THREE.PointsMaterial({
            color: ACCENT,
            size: 0.036,
            transparent: true,
            opacity: 0.92,
            sizeAttenuation: true,
            blending: THREE.AdditiveBlending,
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

    const setParticlePositions = (boost, delta) => {
        const positions = particlePositionAttr.array;
        const warp = hover ? 0.2 : 0.07;
        const radiusX = RADIUS * (1 + pointerNX * warp);
        const radiusY = RADIUS * (1 + pointerNY * warp * 0.55);
        const depth = pointerNX * 0.18;

        for (let index = 0; index < particleProgress.length; index += 1) {
            const particle = particleProgress[index];
            particle.t = (particle.t + particle.speed * delta * boost) % 1;
            const angle = particle.t * Math.PI * 2;
            const offset = index * 3;
            positions[offset] = Math.cos(angle) * radiusX;
            positions[offset + 1] = Math.sin(angle) * radiusY;
            positions[offset + 2] = Math.sin(angle) * depth;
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
        const boost = hover || state === 'hover' || state === 'success' ? 1.7 : state === 'scroll' || state === 'audit' ? 1.25 : 1;

        pointerNX += (pointerTX - pointerNX) * Math.min(1, delta * 6);
        pointerNY += (pointerTY - pointerNY) * Math.min(1, delta * 6);

        group.rotation.z = elapsed * 0.035 + pointerNX * 0.08;
        group.rotation.x = pointerNY * 0.14;
        group.rotation.y = pointerNX * 0.12;
        core.scale.setScalar(1 + Math.sin(elapsed * 2) * 0.05);

        nodeMeshes.forEach((mesh, index) => {
            mesh.scale.setScalar(1 + Math.sin(elapsed * 1.6 + index) * 0.08);
        });

        pulseRings.forEach((pulse) => {
            const phase = elapsed * 0.85 + pulse.userData.phase;
            pulse.scale.setScalar(1 + Math.sin(phase) * 0.07);
            pulse.material.opacity = 0.1 + Math.max(0, Math.sin(phase)) * 0.16;
        });

        setParticlePositions(boost, delta);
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
