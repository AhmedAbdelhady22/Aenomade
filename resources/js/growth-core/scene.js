/**
 * Growth Core — paper field
 *
 * Full-bleed organic shader, in the spirit of a studio environment:
 * slow volumes, grain-adjacent color, pointer as a current — not a torus.
 * destroy() still owns this instance.
 */

import * as THREE from 'three';

const scenes = new WeakMap();
const live = new Set();

const vertexShader = /* glsl */ `
  varying vec2 vUv;

  void main() {
    vUv = uv;
    gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.0);
  }
`;

const fragmentShader = /* glsl */ `
  precision highp float;

  uniform float uTime;
  uniform float uLock;
  uniform float uDetail;
  uniform vec2 uPointer;
  varying vec2 vUv;

  float hash(vec2 p) {
    return fract(sin(dot(p, vec2(127.1, 311.7))) * 43758.5453123);
  }

  float noise(vec2 p) {
    vec2 i = floor(p);
    vec2 f = fract(p);
    float a = hash(i);
    float b = hash(i + vec2(1.0, 0.0));
    float c = hash(i + vec2(0.0, 1.0));
    float d = hash(i + vec2(1.0, 1.0));
    vec2 u = f * f * (3.0 - 2.0 * f);

    return mix(a, b, u.x) + (c - a) * u.y * (1.0 - u.x) + (d - b) * u.x * u.y;
  }

  float fbm(vec2 p) {
    float value = 0.0;
    float amp = 0.5;
    float maxAmp = 0.0;

    for (int i = 0; i < 5; i += 1) {
      if (float(i) >= uDetail) {
        break;
      }

      value += amp * noise(p);
      maxAmp += amp;
      p *= 2.03;
      amp *= 0.5;
    }

    return value / max(maxAmp, 0.001);
  }

  void main() {
    vec2 uv = vUv;
    vec2 p = (uv - 0.5) * vec2(1.7, 1.0);
    vec2 mouse = uPointer * 0.42;
    float t = uTime * 0.07;
    float field = fbm(p + t + mouse);
    float ribbon = fbm(p * 1.55 - t * 0.65 - mouse.yx * 0.8);
    float lock = mix(0.0, 0.22, uLock);
    float volume = smoothstep(0.32 - lock, 0.74, field);
    float current = smoothstep(0.46, 0.66, ribbon);

    vec3 paper = vec3(0.949, 0.922, 0.882);
    vec3 sand = vec3(0.824, 0.745, 0.627);
    vec3 sage = vec3(0.55, 0.58, 0.49);
    vec3 rust = vec3(0.824, 0.29, 0.173);

    vec3 color = paper;
    color = mix(color, sand, volume * 0.9);
    color = mix(color, sage, current * 0.38);
    color = mix(color, rust, pow(field * ribbon, 2.6) * (0.22 + uLock * 0.28));

    gl_FragColor = vec4(color, 0.94);
  }
`;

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

    const renderer = new THREE.WebGLRenderer({
        canvas,
        alpha: true,
        antialias: quality === 'high',
        powerPreference: 'high-performance',
    });
    renderer.setPixelRatio(pixelRatio);
    renderer.setClearColor(0x000000, 0);

    const scene = new THREE.Scene();
    const camera = new THREE.OrthographicCamera(-1, 1, 1, -1, 0, 1);
    const uniforms = {
        uTime: { value: 0 },
        uLock: { value: 0 },
        uDetail: { value: quality === 'high' ? 5 : 3 },
        uPointer: { value: new THREE.Vector2(0, 0) },
    };
    const material = new THREE.ShaderMaterial({
        uniforms,
        vertexShader,
        fragmentShader,
        transparent: true,
        depthWrite: false,
    });
    const mesh = new THREE.Mesh(new THREE.PlaneGeometry(2, 2), material);
    scene.add(mesh);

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

        uniforms.uTime.value = elapsed;
        uniforms.uLock.value += (lock - uniforms.uLock.value) * Math.min(1, delta * 2.4);
        uniforms.uPointer.value.x += (pointerTX - uniforms.uPointer.value.x) * Math.min(1, delta * 3.2);
        uniforms.uPointer.value.y += (pointerTY - uniforms.uPointer.value.y) * Math.min(1, delta * 3.2);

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
