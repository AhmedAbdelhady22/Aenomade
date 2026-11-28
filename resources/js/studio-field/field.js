/**
 * Site-wide plaster field with a cursor uncover.
 *
 * Quiet paper skin by default. Moving the pointer peels it and shows the
 * sculpted color field underneath. The trail heals. Original, not a clone.
 */

import { getScrollVelocity } from '../support/scroll-velocity';

function compile(gl, type, source) {
    const shader = gl.createShader(type);
    gl.shaderSource(shader, source);
    gl.compileShader(shader);

    if (! gl.getShaderParameter(shader, gl.COMPILE_STATUS)) {
        gl.deleteShader(shader);

        throw new Error('studio-field shader failed');
    }

    return shader;
}

const vertexSource = `
attribute vec2 aPos;
varying vec2 vUv;

void main() {
  vUv = aPos * 0.5 + 0.5;
  gl_Position = vec4(aPos, 0.0, 1.0);
}
`;

const fragmentSource = `
precision highp float;

uniform float uTime;
uniform float uDetail;
uniform vec2 uResolution;
uniform vec2 uPointer;
uniform float uScroll;
uniform sampler2D uTrail;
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
    p *= 2.02;
    amp *= 0.5;
  }

  return value / max(maxAmp, 0.001);
}

float orb(vec2 p, vec2 center, float radius) {
  vec2 d = p - center;
  return exp(-dot(d, d) / max(radius * radius, 0.0001));
}

void main() {
  vec2 uv = vUv;
  float aspect = uResolution.x / max(uResolution.y, 1.0);
  vec2 p = (uv - 0.5) * vec2(aspect, 1.0);
  float t = uTime * 0.038;
  p.y += uScroll * 0.08;

  float plaster = fbm(p * 0.55 + vec2(t * 0.18, -t * 0.12));
  float height = fbm(p * 1.15 + vec2(-t * 0.1, t * 0.08));
  float hx = fbm(p * 1.15 + vec2(0.03, 0.0) + vec2(-t * 0.1, t * 0.08));
  float hy = fbm(p * 1.15 + vec2(0.0, 0.03) + vec2(-t * 0.1, t * 0.08));
  vec3 normal = normalize(vec3(height - hx, height - hy, 0.22));
  float lit = clamp(dot(normal, normalize(vec3(-0.35, 0.62, 0.82))), 0.0, 1.0);

  vec2 driftA = vec2(sin(t * 0.55), cos(t * 0.42)) * 0.1;
  vec2 driftB = vec2(cos(t * 0.36), sin(t * 0.5)) * 0.08;
  float sandOrb = orb(p, vec2(-0.38, 0.06) + driftA, 0.7);
  float sageOrb = orb(p, vec2(0.48, -0.1) + driftB, 0.78);
  float rustOrb = orb(p, vec2(0.06, 0.4) + driftA * -0.5, 0.4);

  vec3 skin = mix(vec3(0.910, 0.898, 0.878), vec3(0.855, 0.843, 0.824), plaster * 0.4);
  vec3 paper = vec3(0.949, 0.922, 0.882);
  vec3 sand = vec3(0.824, 0.745, 0.627);
  vec3 sage = vec3(0.549, 0.576, 0.490);
  vec3 rust = vec3(0.824, 0.290, 0.173);

  vec3 world = mix(paper, sand, height * 0.55);
  world = mix(world, sand, sandOrb * 0.88);
  world = mix(world, sage, sageOrb * 0.78);
  world = mix(world, rust, rustOrb * 0.32);
  world *= 0.52 + lit * 0.78;

  float trail = texture2D(uTrail, vec2(uv.x, 1.0 - uv.y)).r;
  vec2 mouseUv = vec2(uPointer.x * 0.5 + 0.5, 1.0 - (uPointer.y * 0.5 + 0.5));
  vec2 lens = (uv - mouseUv) * vec2(aspect, 1.0);
  float hole = smoothstep(0.34, 0.04, length(lens));
  float uncover = max(trail, hole);

  vec3 color = mix(skin, world, smoothstep(0.04, 0.78, uncover));

  gl_FragColor = vec4(color, 1.0);
}
`;

function createTrail(width, height) {
    const canvas = document.createElement('canvas');
    const ctx = canvas.getContext('2d', { alpha: false });
    canvas.width = width;
    canvas.height = height;
    ctx.fillStyle = '#000';
    ctx.fillRect(0, 0, width, height);

    return { canvas, ctx };
}

export function mountField(root, quality) {
    const canvas = root.querySelector('[data-studio-field-canvas]');
    const fallback = root.querySelector('[data-studio-field-fallback]');

    if (! canvas) {
        return { destroy() {} };
    }

    const gl = canvas.getContext('webgl', {
        alpha: false,
        antialias: false,
        depth: false,
        stencil: false,
        powerPreference: 'high-performance',
        preserveDrawingBuffer: false,
    });

    if (! gl) {
        return { destroy() {} };
    }

    const program = gl.createProgram();
    const vs = compile(gl, gl.VERTEX_SHADER, vertexSource);
    const fs = compile(gl, gl.FRAGMENT_SHADER, fragmentSource);
    gl.attachShader(program, vs);
    gl.attachShader(program, fs);
    gl.linkProgram(program);

    if (! gl.getProgramParameter(program, gl.LINK_STATUS)) {
        gl.deleteProgram(program);

        return { destroy() {} };
    }

    gl.useProgram(program);

    const buffer = gl.createBuffer();
    gl.bindBuffer(gl.ARRAY_BUFFER, buffer);
    gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([
        -1, -1,
        1, -1,
        -1, 1,
        -1, 1,
        1, -1,
        1, 1,
    ]), gl.STATIC_DRAW);

    const aPos = gl.getAttribLocation(program, 'aPos');
    gl.enableVertexAttribArray(aPos);
    gl.vertexAttribPointer(aPos, 2, gl.FLOAT, false, 0, 0);

    const uTime = gl.getUniformLocation(program, 'uTime');
    const uDetail = gl.getUniformLocation(program, 'uDetail');
    const uResolution = gl.getUniformLocation(program, 'uResolution');
    const uPointer = gl.getUniformLocation(program, 'uPointer');
    const uScroll = gl.getUniformLocation(program, 'uScroll');
    const uTrail = gl.getUniformLocation(program, 'uTrail');

    gl.uniform1f(uDetail, quality === 'high' ? 5 : 3);
    gl.uniform1i(uTrail, 0);

    const trail = createTrail(320, 180);
    const trailTexture = gl.createTexture();
    gl.bindTexture(gl.TEXTURE_2D, trailTexture);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, gl.LINEAR);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MAG_FILTER, gl.LINEAR);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_S, gl.CLAMP_TO_EDGE);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_T, gl.CLAMP_TO_EDGE);

    const pixelRatio = Math.min(window.devicePixelRatio || 1, quality === 'high' ? 1.25 : 1);
    let lastWidth = 0;
    let lastHeight = 0;
    let pointerTX = 0;
    let pointerTY = 0;
    let pointerX = 0;
    let pointerY = 0;
    let hasPointer = false;
    let scrollShift = 0;
    let raf = 0;
    let playing = false;
    let destroyed = false;
    let idleTimer = 0;
    const start = performance.now();

    const resize = () => {
        if (destroyed) {
            return;
        }

        const width = Math.max(window.innerWidth, 1);
        const height = Math.max(window.innerHeight, 1);

        if (width === lastWidth && height === lastHeight) {
            return;
        }

        lastWidth = width;
        lastHeight = height;
        canvas.width = Math.round(width * pixelRatio);
        canvas.height = Math.round(height * pixelRatio);
        gl.viewport(0, 0, canvas.width, canvas.height);
        gl.uniform2f(uResolution, width, height);

        const trailHeight = Math.max(1, Math.round(320 * (height / width)));

        if (trail.canvas.height !== trailHeight) {
            trail.canvas.width = 320;
            trail.canvas.height = trailHeight;
            trail.ctx.fillStyle = '#000';
            trail.ctx.fillRect(0, 0, 320, trailHeight);
        }
    };

    const stampTrail = () => {
        const { ctx, canvas: trailCanvas } = trail;
        const width = trailCanvas.width;
        const height = trailCanvas.height;

        ctx.globalCompositeOperation = 'source-over';
        ctx.fillStyle = 'rgba(0, 0, 0, 0.045)';
        ctx.fillRect(0, 0, width, height);

        if (! hasPointer) {
            return;
        }

        const x = (pointerX * 0.5 + 0.5) * width;
        const y = (1 - (pointerY * 0.5 + 0.5)) * height;
        const radius = Math.min(width, height) * 0.3;
        const gradient = ctx.createRadialGradient(x, y, 0, x, y, radius);
        gradient.addColorStop(0, 'rgba(255, 255, 255, 0.92)');
        gradient.addColorStop(0.38, 'rgba(255, 255, 255, 0.42)');
        gradient.addColorStop(1, 'rgba(255, 255, 255, 0)');
        ctx.globalCompositeOperation = 'lighter';
        ctx.fillStyle = gradient;
        ctx.beginPath();
        ctx.arc(x, y, radius, 0, Math.PI * 2);
        ctx.fill();
        ctx.globalCompositeOperation = 'source-over';
    };

    const render = (now) => {
        raf = 0;

        if (destroyed || ! root.isConnected) {
            destroy();

            return;
        }

        if (! playing) {
            return;
        }

        const elapsed = (now - start) / 1000;
        pointerX += (pointerTX - pointerX) * 0.085;
        pointerY += (pointerTY - pointerY) * 0.085;
        const velocity = getScrollVelocity();
        scrollShift += (Math.max(-1.6, Math.min(1.6, velocity * 0.04)) - scrollShift) * 0.04;

        stampTrail();
        gl.activeTexture(gl.TEXTURE0);
        gl.bindTexture(gl.TEXTURE_2D, trailTexture);
        gl.texImage2D(gl.TEXTURE_2D, 0, gl.RGB, gl.RGB, gl.UNSIGNED_BYTE, trail.canvas);

        gl.uniform1f(uTime, elapsed);
        gl.uniform2f(uPointer, hasPointer ? pointerX : 99.0, hasPointer ? pointerY : 99.0);
        gl.uniform1f(uScroll, scrollShift);
        gl.drawArrays(gl.TRIANGLES, 0, 6);

        if (playing) {
            raf = window.requestAnimationFrame(render);
        }
    };

    const kick = () => {
        if (destroyed) {
            return;
        }

        window.clearTimeout(idleTimer);

        if (! playing) {
            playing = true;

            if (! raf) {
                raf = window.requestAnimationFrame(render);
            }
        }

        idleTimer = window.setTimeout(() => {
            playing = false;
        }, 1400);
    };

    const onPointerMove = (event) => {
        const nextX = (event.clientX / Math.max(window.innerWidth, 1)) * 2 - 1;
        const nextY = -((event.clientY / Math.max(window.innerHeight, 1)) * 2 - 1);

        if (! hasPointer) {
            pointerX = nextX;
            pointerY = nextY;
            hasPointer = true;
        }

        pointerTX = nextX;
        pointerTY = nextY;
        kick();
    };

    const onPointerLeave = () => {
        hasPointer = false;
    };

    const onVisibility = () => {
        if (document.visibilityState === 'hidden') {
            playing = false;
            window.clearTimeout(idleTimer);

            return;
        }

        kick();
    };

    function destroy() {
        if (destroyed) {
            return;
        }

        destroyed = true;
        playing = false;
        window.clearTimeout(idleTimer);
        window.cancelAnimationFrame(raf);
        raf = 0;
        window.removeEventListener('pointermove', onPointerMove);
        window.removeEventListener('pointerleave', onPointerLeave);
        window.removeEventListener('wheel', kick);
        window.removeEventListener('resize', resize);
        document.removeEventListener('visibilitychange', onVisibility);
        gl.deleteTexture(trailTexture);
        gl.deleteBuffer(buffer);
        gl.deleteShader(vs);
        gl.deleteShader(fs);
        gl.deleteProgram(program);
        const lose = gl.getExtension('WEBGL_lose_context');
        lose?.loseContext();
    }

    resize();
    canvas.hidden = false;

    if (fallback) {
        fallback.classList.add('opacity-0');
    }

    window.addEventListener('pointermove', onPointerMove, { passive: true });
    window.addEventListener('pointerleave', onPointerLeave);
    window.addEventListener('wheel', kick, { passive: true });
    window.addEventListener('resize', resize, { passive: true });
    document.addEventListener('visibilitychange', onVisibility);
    kick();

    return { destroy };
}
