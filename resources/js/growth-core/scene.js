/**
 * Growth Core scene
 *
 * Visual metaphor: traffic nodes feed a system, convert, then compound.
 * Not a globe, sphere, cubes, or decorative blob.
 *
 * quality: "high" | "medium"
 * Pause rendering when the canvas leaves the viewport.
 */

import * as THREE from 'three';

const ACCENT = 0xc8ff3d;
const MUTED = 0x686b72;
const INK = 0xf5f5f0;

function nodeLayout() {
    return [
        { id: 'traffic', x: -1.35, y: 0.55, z: 0 },
        { id: 'system', x: 0, y: 1.05, z: 0.15 },
        { id: 'convert', x: 1.35, y: 0.55, z: 0 },
        { id: 'grow', x: 0, y: -0.85, z: -0.1 },
        { id: 'core', x: 0, y: 0.15, z: 0.25 },
    ];
}

function edgeList() {
    return [
        ['traffic', 'system'],
        ['system', 'convert'],
        ['convert', 'grow'],
        ['grow', 'traffic'],
        ['traffic', 'core'],
        ['system', 'core'],
        ['convert', 'core'],
        ['grow', 'core'],
    ];
}

export function mountScene(root, quality) {
    const canvas = root.querySelector('[data-growth-core-canvas]');
    const fallback = root.querySelector('[data-growth-core-fallback]');

    if (! canvas) {
        return;
    }

    const particlesPerEdge = quality === 'high' ? 5 : 3;
    const pixelRatio = Math.min(window.devicePixelRatio || 1, quality === 'high' ? 1.5 : 1);

    const nodes = nodeLayout();
    const nodeIndex = Object.fromEntries(nodes.map((node) => [node.id, node]));
    const edges = edgeList().filter(([from, to]) => nodeIndex[from] && nodeIndex[to]);

    const renderer = new THREE.WebGLRenderer({
        canvas,
        alpha: true,
        antialias: quality === 'high',
        powerPreference: 'high-performance',
    });
    renderer.setPixelRatio(pixelRatio);
    renderer.setClearColor(0x000000, 0);

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(38, 1, 0.1, 20);
    camera.position.set(0, 0.1, 4.2);

    const group = new THREE.Group();
    scene.add(group);

    scene.add(new THREE.AmbientLight(INK, 0.35));
    const light = new THREE.PointLight(ACCENT, 1.4, 12);
    light.position.set(1.5, 2, 3);
    scene.add(light);

    const nodeMeshes = nodes.map((node) => {
        const mesh = new THREE.Mesh(
            new THREE.IcosahedronGeometry(node.id === 'core' ? 0.1 : 0.055, 0),
            new THREE.MeshStandardMaterial({
                color: node.id === 'core' ? ACCENT : INK,
                emissive: node.id === 'core' ? ACCENT : MUTED,
                emissiveIntensity: node.id === 'core' ? 0.55 : 0.15,
                roughness: 0.35,
                metalness: 0.1,
            }),
        );
        mesh.position.set(node.x, node.y, node.z);
        group.add(mesh);

        return mesh;
    });

    const lineMaterial = new THREE.LineBasicMaterial({
        color: ACCENT,
        transparent: true,
        opacity: 0.28,
    });

    edges.forEach(([from, to]) => {
        const a = nodeIndex[from];
        const b = nodeIndex[to];
        const geometry = new THREE.BufferGeometry().setFromPoints([
            new THREE.Vector3(a.x, a.y, a.z),
            new THREE.Vector3(b.x, b.y, b.z),
        ]);
        group.add(new THREE.Line(geometry, lineMaterial));
    });

    const particleCount = edges.length * particlesPerEdge;
    const particlePositions = new Float32Array(particleCount * 3);
    const particleProgress = [];

    edges.forEach((edge) => {
        for (let i = 0; i < particlesPerEdge; i += 1) {
            particleProgress.push({
                from: nodeIndex[edge[0]],
                to: nodeIndex[edge[1]],
                t: i / particlesPerEdge,
                speed: 0.12 + (i % 3) * 0.04,
            });
        }
    });

    const particleGeometry = new THREE.BufferGeometry();
    particleGeometry.setAttribute('position', new THREE.BufferAttribute(particlePositions, 3));
    const particles = new THREE.Points(
        particleGeometry,
        new THREE.PointsMaterial({
            color: ACCENT,
            size: 0.045,
            transparent: true,
            opacity: 0.9,
            sizeAttenuation: true,
        }),
    );
    group.add(particles);

    const timer = new THREE.Timer();
    timer.connect(document);
    let playing = true;
    let hover = false;
    let raf = 0;

    const resize = () => {
        const width = root.clientWidth || 1;
        const height = root.clientHeight || 1;
        renderer.setSize(width, height, false);
        camera.aspect = width / height;
        camera.updateProjectionMatrix();
    };

    const setParticlePositions = (boost, delta) => {
        const positions = particleGeometry.attributes.position.array;

        particleProgress.forEach((particle, index) => {
            particle.t += particle.speed * delta * boost;
            if (particle.t > 1) {
                particle.t -= 1;
            }

            const { from, to, t } = particle;
            positions[index * 3] = from.x + (to.x - from.x) * t;
            positions[index * 3 + 1] = from.y + (to.y - from.y) * t;
            positions[index * 3 + 2] = from.z + (to.z - from.z) * t;
        });

        particleGeometry.attributes.position.needsUpdate = true;
    };

    const render = () => {
        if (! playing) {
            return;
        }

        timer.update();
        const delta = timer.getDelta();
        const elapsed = timer.getElapsed();
        const state = root.dataset.state || 'idle';
        const boost = hover || state === 'hover' || state === 'success' ? 2.1 : state === 'scroll' || state === 'audit' ? 1.45 : state === 'loading' ? 0.6 : 1;
        const sway = hover || state === 'hover' ? 0.42 : 0.28;

        group.rotation.y = Math.sin(elapsed * 0.18) * sway;
        group.rotation.x = Math.sin(elapsed * 0.12) * 0.08;
        nodeMeshes.forEach((mesh, index) => {
            mesh.scale.setScalar(1 + Math.sin(elapsed * 2 + index) * 0.06);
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
        if (root.dataset.state === 'hover') {
            root.dataset.state = 'idle';
        }
    };

    const onScroll = () => {
        if (root.dataset.state === 'hover' || root.dataset.state === 'audit' || root.dataset.state === 'success') {
            return;
        }

        root.dataset.state = window.scrollY > 40 ? 'scroll' : 'idle';
    };

    resize();
    canvas.hidden = false;
    if (fallback) {
        fallback.classList.add('opacity-0');
    }

    canvas.addEventListener('pointerenter', onPointerEnter);
    canvas.addEventListener('pointerleave', onPointerLeave);
    window.addEventListener('resize', resize, { passive: true });
    window.addEventListener('scroll', onScroll, { passive: true });

    const visibility = new IntersectionObserver((entries) => {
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

    raf = window.requestAnimationFrame(render);
}
