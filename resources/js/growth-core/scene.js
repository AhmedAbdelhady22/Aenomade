/**
 * Growth Core — paper volumes
 *
 * A small cluster of 3D forms behind type. Pointer displaces the field;
 * Lenis velocity shears it. Not a fullscreen shader wallpaper.
 * destroy() still owns this instance.
 */

import * as THREE from 'three';
import { RoomEnvironment } from 'three/addons/environments/RoomEnvironment.js';
import { getScrollVelocity } from '../support/scroll-velocity';

const scenes = new WeakMap();
const live = new Set();

const PALETTE = {
    paper: 0xf2ebe1,
    sand: 0xd2bea0,
    sage: 0x8c937d,
    oxide: 0xd24a2c,
    ink: 0x1a1714,
};

function physicalMaterial(color, extras = {}) {
    return new THREE.MeshPhysicalMaterial({
        color,
        roughness: 0.46,
        metalness: 0.03,
        clearcoat: 0.18,
        clearcoatRoughness: 0.62,
        sheen: 0.35,
        sheenColor: PALETTE.paper,
        sheenRoughness: 0.85,
        ...extras,
    });
}

function attachBreath(material) {
    material.onBeforeCompile = (shader) => {
        shader.uniforms.uTime = { value: 0 };
        shader.vertexShader = `uniform float uTime;\n${shader.vertexShader}`.replace(
            '#include <begin_vertex>',
            `
            #include <begin_vertex>
            transformed += normal * (sin(position.y * 2.15 + uTime * 0.55) * 0.045);
            `,
        );
        material.userData.shader = shader;
    };

    return material;
}

function volumeSpecs(quality) {
    const detail = quality === 'high' ? 2 : 1;

    return [
        {
            geometry: new THREE.IcosahedronGeometry(1.35, detail),
            material: attachBreath(physicalMaterial(PALETTE.sand)),
            position: new THREE.Vector3(0.08, 0.12, 0),
            scale: 1,
            spin: 0.08,
            field: 0.42,
        },
        {
            geometry: new THREE.SphereGeometry(0.82, quality === 'high' ? 32 : 20, quality === 'high' ? 24 : 16),
            material: attachBreath(physicalMaterial(PALETTE.sage, { roughness: 0.58 })),
            position: new THREE.Vector3(-1.15, -0.55, -0.85),
            scale: 1,
            spin: 0.05,
            field: 0.28,
        },
        {
            geometry: new THREE.IcosahedronGeometry(0.62, detail),
            material: attachBreath(physicalMaterial(PALETTE.oxide, { roughness: 0.32, clearcoat: 0.4 })),
            position: new THREE.Vector3(1.05, -0.72, 0.55),
            scale: 1,
            spin: 0.14,
            field: 0.55,
        },
        {
            geometry: new THREE.IcosahedronGeometry(0.48, 1),
            material: attachBreath(physicalMaterial(PALETTE.paper, { roughness: 0.7 })),
            position: new THREE.Vector3(-0.35, 0.95, 0.7),
            scale: 1,
            spin: 0.11,
            field: 0.33,
        },
        {
            geometry: new THREE.SphereGeometry(0.38, 16, 12),
            material: attachBreath(physicalMaterial(PALETTE.ink, { roughness: 0.4, metalness: 0.08 })),
            position: new THREE.Vector3(0.72, 0.55, -1.1),
            scale: quality === 'high' ? 1 : 0,
            spin: 0.07,
            field: 0.22,
        },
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

    const pixelRatio = Math.min(window.devicePixelRatio || 1, quality === 'high' ? 1.5 : 1);
    const isField = root.classList.contains('growth-core--field');

    const renderer = new THREE.WebGLRenderer({
        canvas,
        alpha: true,
        antialias: quality === 'high',
        powerPreference: 'high-performance',
    });
    renderer.setPixelRatio(pixelRatio);
    renderer.setClearColor(0x000000, 0);
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.04;

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(28, 1, 0.1, 40);
    camera.position.set(0, 0.12, 7.4);

    const pmrem = new THREE.PMREMGenerator(renderer);
    const room = new RoomEnvironment();
    const envMap = pmrem.fromScene(room, 0.04).texture;
    scene.environment = envMap;
    scene.environmentIntensity = 0.55;
    room.dispose();

    scene.add(new THREE.AmbientLight(PALETTE.paper, 0.42));
    const hemi = new THREE.HemisphereLight(0xfff8ee, PALETTE.sage, 0.7);
    scene.add(hemi);
    const key = new THREE.DirectionalLight(0xfff4e8, 1.15);
    key.position.set(3.4, 5.2, 4.2);
    scene.add(key);
    const fill = new THREE.DirectionalLight(PALETTE.sage, 0.28);
    fill.position.set(-3.2, -0.8, 1.6);
    scene.add(fill);
    const rim = new THREE.DirectionalLight(PALETTE.oxide, 0.22);
    rim.position.set(-2.4, 2.8, -3.6);
    scene.add(rim);

    const cluster = new THREE.Group();
    const restX = isField ? 0.62 : 0;
    const restY = isField ? 0.06 : 0;
    cluster.position.set(restX, restY, 0);
    scene.add(cluster);

    const volumes = volumeSpecs(quality)
        .filter((spec) => spec.scale > 0)
        .map((spec) => {
            const mesh = new THREE.Mesh(spec.geometry, spec.material);
            mesh.position.copy(spec.position);
            mesh.scale.setScalar(spec.scale);
            cluster.add(mesh);

            return { mesh, spec, rest: spec.position.clone() };
        });

    const timer = new THREE.Timer();
    timer.connect(document);
    let playing = true;
    let raf = 0;
    let lastWidth = 0;
    let lastHeight = 0;
    let destroyed = false;
    let resizeObserver = null;
    let visibility = null;
    let pointerTX = 0;
    let pointerTY = 0;
    let pointerX = 0;
    let pointerY = 0;
    let shearX = 0;
    let shearZ = 0;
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
        camera.aspect = width / height;
        camera.updateProjectionMatrix();
        renderer.setSize(width, height, false);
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
        const lock = state === 'hover' || state === 'success' || state === 'audit' ? 1 : state === 'scroll' ? 0.45 : 0;
        const ease = Math.min(1, delta * 3.1);

        pointerX += (pointerTX - pointerX) * ease;
        pointerY += (pointerTY - pointerY) * ease;

        const velocity = getScrollVelocity();
        const targetShearX = THREE.MathUtils.clamp(velocity * 0.012, -0.42, 0.42);
        const targetShearZ = THREE.MathUtils.clamp(velocity * 0.006, -0.22, 0.22);
        shearX += (targetShearX - shearX) * Math.min(1, delta * 4.2);
        shearZ += (targetShearZ - shearZ) * Math.min(1, delta * 4.2);

        cluster.position.x = restX + pointerX * 0.55;
        cluster.position.y = restY + pointerY * 0.32;
        cluster.rotation.y = elapsed * 0.045 + pointerX * 0.22;
        cluster.rotation.x = shearX + pointerY * 0.08;
        cluster.rotation.z = shearZ;
        const lockScale = 1 + lock * 0.06;
        cluster.scale.setScalar(lockScale);

        volumes.forEach(({ mesh, spec, rest }) => {
            const shader = mesh.material.userData.shader;

            if (shader) {
                shader.uniforms.uTime.value = elapsed;
            }

            mesh.rotation.x += delta * spec.spin;
            mesh.rotation.y += delta * spec.spin * 0.7;
            mesh.position.x = rest.x + pointerX * spec.field;
            mesh.position.y = rest.y + pointerY * spec.field * 0.65;
        });

        renderer.render(scene, camera);
        raf = window.requestAnimationFrame(render);
    };

    const onPointerMove = (event) => {
        pointerTX = (event.clientX / Math.max(window.innerWidth, 1)) * 2 - 1;
        pointerTY = -((event.clientY / Math.max(window.innerHeight, 1)) * 2 - 1);
    };

    const onPointerEnter = () => {
        if (root.dataset.state === 'idle') {
            root.dataset.state = 'hover';
        }
    };

    const onPointerLeave = () => {
        pointerTX = 0;
        pointerTY = 0;
        if (root.dataset.state === 'hover') {
            root.dataset.state = 'idle';
        }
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

        window.removeEventListener('pointermove', onPointerMove);
        window.removeEventListener('pointerleave', onPointerLeave);
        window.removeEventListener('resize', onWindowResize);
        window.removeEventListener('scroll', onScroll);
        root.removeEventListener('pointerenter', onPointerEnter);
        resizeObserver?.disconnect();
        resizeObserver = null;
        visibility?.disconnect();
        visibility = null;
        timer.dispose();

        scene.environment = null;
        envMap.dispose();
        pmrem.dispose();
        disposeOwnedGpuResources(scene);
        renderer.dispose();
    }

    instance.destroy = destroy;

    resize();
    canvas.hidden = false;
    if (fallback) {
        fallback.classList.add('opacity-0');
    }

    window.addEventListener('pointermove', onPointerMove, { passive: true });
    window.addEventListener('pointerleave', onPointerLeave);
    window.addEventListener('resize', onWindowResize, { passive: true });
    window.addEventListener('scroll', onScroll, { passive: true });
    root.addEventListener('pointerenter', onPointerEnter);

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
