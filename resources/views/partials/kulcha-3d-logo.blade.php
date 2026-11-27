{{-- Kulcha 3D Glowing Amber-Orange Winter Logo + Gently Falling Snow (Footer #3A180F) --}}
{{-- Olib tashlash uchun welcome.blade.php dagi @include('partials.kulcha-3d-logo') qatorini o'chirish kifoya --}}
<style>
.kulcha-3d-footer-badge {
    position: relative;
    flex: 0 0 84px;
    width: 84px;
    height: 84px;
    cursor: grab;
    touch-action: pan-y;
    display: grid;
    place-items: center;
    overflow: visible;
}
.kulcha-3d-footer-badge:active { cursor: grabbing; }
.kulcha-3d-footer-badge::before {
    content: "";
    position: absolute;
    inset: -16%;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(255, 166, 20, 0.46) 0%, rgba(236, 98, 6, 0.18) 46%, transparent 72%);
    pointer-events: none;
    filter: blur(9px);
    animation: kulcha3dFooterAura 3.2s ease-in-out infinite alternate;
}
@keyframes kulcha3dFooterAura {
    from { opacity: 0.76; transform: scale(0.95); }
    to   { opacity: 1;    transform: scale(1.09); }
}
.kulcha-3d-footer-badge canvas {
    position: relative;
    z-index: 1;
    width: 100% !important;
    height: 100% !important;
    display: block;
    filter: drop-shadow(0 0 7px rgba(255, 154, 18, 0.45)) drop-shadow(0 0 16px rgba(238, 104, 8, 0.22));
}
@media (max-width: 600px) {
    .kulcha-3d-footer-badge {
        flex-basis: 62px;
        width: 62px;
        height: 62px;
    }
    .kulcha-3d-footer-badge::before {
        inset: -8%;
    }
}
@media (max-width: 420px) {
    .kulcha-3d-footer-badge {
        flex-basis: 56px;
        width: 56px;
        height: 56px;
    }
}
@media (prefers-reduced-motion: reduce) {
    .kulcha-3d-footer-badge::before { animation: none; }
}
</style>

<div class="kulcha-3d-footer-badge" id="kulcha3dLogoWrap" aria-label="Kulcha 3D qishki logotipi" title="Sichqoncha bilan burib ko‘ring">
    <canvas id="kulcha3dCanvas"></canvas>
</div>

<script>
(function () {
    const wrap = document.getElementById('kulcha3dLogoWrap');
    const canvas = document.getElementById('kulcha3dCanvas');
    if (!wrap || !canvas) return;

    let initialized = false;
    let isVisible = false;

    function parseGLB(buffer) {
        const dv = new DataView(buffer);
        if (dv.getUint32(0, true) !== 0x46546C67) throw new Error('Invalid GLB');
        const jsonLen = dv.getUint32(12, true);
        const jsonText = new TextDecoder().decode(new Uint8Array(buffer, 20, jsonLen));
        const gltf = JSON.parse(jsonText);
        const binOffset = 20 + jsonLen;
        const binLen = dv.getUint32(binOffset, true);
        const binStart = binOffset + 8;
        const binBuf = buffer.slice(binStart, binStart + binLen);

        function readAccessor(idx) {
            const acc = gltf.accessors[idx];
            const bv = gltf.bufferViews[acc.bufferView];
            const offset = (bv.byteOffset || 0) + (acc.byteOffset || 0);
            const comps = { SCALAR: 1, VEC2: 2, VEC3: 3, VEC4: 4 }[acc.type];
            const len = acc.count * comps;
            if (acc.componentType === 5126) return new Float32Array(binBuf, offset, len);
            if (acc.componentType === 5123) return new Uint16Array(binBuf, offset, len);
            if (acc.componentType === 5125) return new Uint32Array(binBuf, offset, len);
            return new Uint16Array(binBuf, offset, len);
        }

        const parts = [];
        (gltf.nodes || []).forEach((node) => {
            if (node.mesh === undefined) return;
            const mesh = gltf.meshes[node.mesh];
            const nodeName = node.name || '';
            const isOuter = nodeName.includes('Outer');
            (mesh.primitives || []).forEach((prim) => {
                const matName = prim.material !== undefined && gltf.materials[prim.material]
                    ? (gltf.materials[prim.material].name || '')
                    : '';
                let matType = 0.0; // warm honey-amber extruded edge
                if (matName.includes('Snow') || nodeName.includes('Snow')) {
                    matType = 2.0; // winter snow cap
                } else if (matName.includes('Face')) {
                    matType = 1.0; // glowing amber-orange front & back faces
                }
                parts.push({
                    isOuter,
                    matType,
                    positions: readAccessor(prim.attributes.POSITION),
                    normals: readAccessor(prim.attributes.NORMAL),
                    indices: readAccessor(prim.indices),
                });
            });
        });
        return parts;
    }

    function mat4Multiply(a, b) {
        const out = new Float32Array(16);
        for (let c = 0; c < 4; c++) {
            for (let r = 0; r < 4; r++) {
                out[c * 4 + r] =
                    a[0 * 4 + r] * b[c * 4 + 0] +
                    a[1 * 4 + r] * b[c * 4 + 1] +
                    a[2 * 4 + r] * b[c * 4 + 2] +
                    a[3 * 4 + r] * b[c * 4 + 3];
            }
        }
        return out;
    }
    function mat4Perspective(fovRad, aspect, near, far) {
        const f = 1.0 / Math.tan(fovRad / 2);
        const nf = 1 / (near - far);
        return new Float32Array([
            f / aspect, 0, 0, 0,
            0, f, 0, 0,
            0, 0, (far + near) * nf, -1,
            0, 0, 2 * far * near * nf, 0,
        ]);
    }
    function mat4Translate(x, y, z) {
        return new Float32Array([1,0,0,0, 0,1,0,0, 0,0,1,0, x,y,z,1]);
    }
    function mat4RotateX(a) {
        const c = Math.cos(a), s = Math.sin(a);
        return new Float32Array([1,0,0,0, 0,c,s,0, 0,-s,c,0, 0,0,0,1]);
    }
    function mat4RotateY(a) {
        const c = Math.cos(a), s = Math.sin(a);
        return new Float32Array([c,0,-s,0, 0,1,0,0, s,0,c,0, 0,0,0,1]);
    }
    function mat4RotateZ(a) {
        const c = Math.cos(a), s = Math.sin(a);
        return new Float32Array([c,s,0,0, -s,c,0,0, 0,0,1,0, 0,0,0,1]);
    }

    async function initKulcha3D() {
        if (initialized) return;
        initialized = true;

        const gl = canvas.getContext('webgl', { alpha: true, antialias: true, premultipliedAlpha: false });
        if (!gl) return;

        function compile(type, src) {
            const s = gl.createShader(type);
            gl.shaderSource(s, src);
            gl.compileShader(s);
            return s;
        }

        // 1) Main 3D logo (double-sided glowing golden-orange) + snow cap shader
        const vsSrc = `
            attribute vec3 aPos;
            attribute vec3 aNorm;
            uniform mat4 uProj;
            uniform mat4 uModel;
            varying vec3 vNorm;
            varying vec3 vWorldPos;
            void main() {
                vec4 wp = uModel * vec4(aPos, 1.0);
                vWorldPos = wp.xyz;
                vNorm = normalize(mat3(uModel) * aNorm);
                gl_Position = uProj * wp;
            }
        `;
        const fsSrc = `
            precision highp float;
            varying vec3 vNorm;
            varying vec3 vWorldPos;
            uniform float uMatType;
            void main() {
                vec3 N = normalize(vNorm);
                vec3 V = normalize(vec3(0.0, 0.0, 4.1) - vWorldPos);
                vec3 L1 = normalize(vec3(0.55, 0.78, 0.95));
                vec3 L2 = normalize(vec3(-0.75, -0.45, 0.55));

                float diff1 = max(dot(N, L1), 0.0);
                float diff2 = max(dot(N, L2), 0.0);
                float fresnel = pow(1.0 - max(dot(N, V), 0.0), 2.2);

                vec3 H = normalize(L1 + V);
                float spec = pow(max(dot(N, H), 0.0), 42.0);
                float coat = pow(max(dot(N, H), 0.0), 110.0);

                vec3 color;
                if (uMatType > 1.5) {
                    // Crisp fluffy winter snow catching warm amber bounce from below & cool sky light above
                    vec3 snowTop = vec3(0.97, 0.985, 1.0);
                    vec3 snowShadow = vec3(0.78, 0.84, 0.93);
                    vec3 warmBounce = vec3(1.0, 0.68, 0.24) * max(-N.y, 0.0) * 0.26;
                    color = mix(snowShadow, snowTop, 0.44 + 0.56 * diff1) + warmBounce + vec3(1.0) * spec * 0.30;
                } else if (uMatType > 0.5) {
                    // Rich golden-amber with subtle warm inner lamp glow (not washed out)
                    vec3 faceCore = vec3(0.97, 0.60, 0.05);
                    vec3 faceEdge = vec3(0.86, 0.30, 0.01);
                    vec3 faceCol = mix(faceCore, faceEdge, clamp(fresnel * 1.15, 0.0, 1.0));
                    vec3 innerGlow = vec3(0.08, 0.035, 0.0);
                    color = faceCol * (0.86 + 0.22 * diff1) + innerGlow + vec3(1.0, 0.92, 0.72) * (spec * 0.28 + coat * 0.54);
                } else {
                    // Deeper warm caramel-amber 3D extruded edges
                    vec3 sideBase = vec3(0.76, 0.30, 0.015);
                    vec3 sideDeep = vec3(0.46, 0.14, 0.006);
                    vec3 sideCol = mix(sideDeep, sideBase, 0.40 + 0.60 * diff1 + 0.22 * diff2);
                    color = sideCol + vec3(0.96, 0.52, 0.10) * fresnel * 0.30 + vec3(1.0, 0.86, 0.60) * spec * 0.28;
                }
                gl_FragColor = vec4(clamp(color, 0.0, 1.0), 1.0);
            }
        `;
        const prog = gl.createProgram();
        gl.attachShader(prog, compile(gl.VERTEX_SHADER, vsSrc));
        gl.attachShader(prog, compile(gl.FRAGMENT_SHADER, fsSrc));
        gl.linkProgram(prog);

        const aPos = gl.getAttribLocation(prog, 'aPos');
        const aNorm = gl.getAttribLocation(prog, 'aNorm');
        const uProj = gl.getUniformLocation(prog, 'uProj');
        const uModel = gl.getUniformLocation(prog, 'uModel');
        const uMatType = gl.getUniformLocation(prog, 'uMatType');

        // 2) Soft falling 3D snowflakes shader
        const snowVs = `
            attribute vec3 aSnowPos;
            attribute float aSnowSize;
            uniform mat4 uSnowProj;
            uniform float uDpr;
            varying float vAlpha;
            void main() {
                vec4 viewPos = vec4(aSnowPos, 1.0);
                gl_Position = uSnowProj * viewPos;
                gl_PointSize = aSnowSize * uDpr * (4.0 / max(1.0, -aSnowPos.z));
                float edgeFade = smoothstep(-1.55, -0.95, aSnowPos.y) * smoothstep(1.55, 0.95, aSnowPos.y);
                vAlpha = edgeFade * 0.88;
            }
        `;
        const snowFs = `
            precision mediump float;
            varying float vAlpha;
            void main() {
                float d = length(gl_PointCoord - vec2(0.5));
                if (d > 0.5) discard;
                float soft = smoothstep(0.5, 0.08, d);
                gl_FragColor = vec4(0.97, 0.985, 1.0, soft * vAlpha);
            }
        `;
        const snowProg = gl.createProgram();
        gl.attachShader(snowProg, compile(gl.VERTEX_SHADER, snowVs));
        gl.attachShader(snowProg, compile(gl.FRAGMENT_SHADER, snowFs));
        gl.linkProgram(snowProg);

        const aSnowPos = gl.getAttribLocation(snowProg, 'aSnowPos');
        const aSnowSize = gl.getAttribLocation(snowProg, 'aSnowSize');
        const uSnowProj = gl.getUniformLocation(snowProg, 'uSnowProj');
        const uDpr = gl.getUniformLocation(snowProg, 'uDpr');

        const SNOW_COUNT = window.innerWidth < 600 ? 20 : 36;
        const snowSeeds = [];
        const snowPosArr = new Float32Array(SNOW_COUNT * 3);
        const snowSizeArr = new Float32Array(SNOW_COUNT);
        for (let i = 0; i < SNOW_COUNT; i++) {
            snowSeeds.push({
                x: (Math.random() - 0.5) * 2.8,
                y0: (Math.random() - 0.5) * 3.1,
                z: -3.2 - Math.random() * 1.9,
                speed: 0.22 + Math.random() * 0.24,
                swayAmp: 0.08 + Math.random() * 0.14,
                swayFreq: 0.7 + Math.random() * 1.0,
                phase: Math.random() * Math.PI * 2,
            });
            snowSizeArr[i] = 2.0 + Math.random() * 2.6;
        }
        const snowPosBuf = gl.createBuffer();
        const snowSizeBuf = gl.createBuffer();
        gl.bindBuffer(gl.ARRAY_BUFFER, snowSizeBuf);
        gl.bufferData(gl.ARRAY_BUFFER, snowSizeArr, gl.STATIC_DRAW);

        let drawables = [];
        try {
            const res = await fetch("{{ asset('models/kulcha-logo.glb') }}?v=winter2");
            const buf = await res.arrayBuffer();
            const parts = parseGLB(buf);
            drawables = parts.map((p) => {
                const posBuf = gl.createBuffer();
                gl.bindBuffer(gl.ARRAY_BUFFER, posBuf);
                gl.bufferData(gl.ARRAY_BUFFER, p.positions, gl.STATIC_DRAW);

                const normBuf = gl.createBuffer();
                gl.bindBuffer(gl.ARRAY_BUFFER, normBuf);
                gl.bufferData(gl.ARRAY_BUFFER, p.normals, gl.STATIC_DRAW);

                const idxBuf = gl.createBuffer();
                gl.bindBuffer(gl.ELEMENT_ARRAY_BUFFER, idxBuf);
                gl.bufferData(gl.ELEMENT_ARRAY_BUFFER, p.indices, gl.STATIC_DRAW);

                return {
                    isOuter: p.isOuter,
                    matType: p.matType,
                    posBuf,
                    normBuf,
                    idxBuf,
                    count: p.indices.length,
                    idxType: p.indices instanceof Uint32Array ? gl.UNSIGNED_INT : gl.UNSIGNED_SHORT,
                };
            });
        } catch (err) {
            console.warn('Kulcha 3D logo yuklanmadi:', err);
            return;
        }

        let currentDpr = Math.min(window.devicePixelRatio || 1, 2);
        function resize() {
            currentDpr = Math.min(window.devicePixelRatio || 1, 2);
            const w = Math.max(64, wrap.clientWidth || 84);
            const h = Math.max(64, wrap.clientHeight || 84);
            canvas.width = Math.round(w * currentDpr);
            canvas.height = Math.round(h * currentDpr);
            gl.viewport(0, 0, canvas.width, canvas.height);
        }
        resize();
        window.addEventListener('resize', resize, { passive: true });

        gl.enable(gl.DEPTH_TEST);
        gl.enable(gl.BLEND);
        gl.blendFunc(gl.SRC_ALPHA, gl.ONE_MINUS_SRC_ALPHA);
        gl.clearColor(0, 0, 0, 0);

        let rotX = 0.08, rotY = 0;
        let isDragging = false, prevX = 0, prevY = 0;
        let dragX = 0, dragY = 0;

        wrap.addEventListener('pointerdown', (e) => {
            isDragging = true;
            prevX = e.clientX;
            prevY = e.clientY;
            wrap.setPointerCapture(e.pointerId);
        });
        wrap.addEventListener('pointermove', (e) => {
            if (!isDragging) return;
            dragY += (e.clientX - prevX) * 0.022;
            dragX += (e.clientY - prevY) * 0.016;
            dragX = Math.max(-0.55, Math.min(0.55, dragX));
            prevX = e.clientX;
            prevY = e.clientY;
        });
        wrap.addEventListener('pointerup', () => { isDragging = false; });
        wrap.addEventListener('pointerleave', () => { isDragging = false; });

        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const startTime = performance.now();

        function easeInOutCubic(x) {
            return x < 0.5 ? 4 * x * x * x : 1 - Math.pow(-2 * x + 2, 3) / 2;
        }

        function render(now) {
            requestAnimationFrame(render);
            if (!isVisible || !drawables.length) return;

            const t = (now - startTime) * 0.001;

            // Cinematic 6.5s cycle: graceful front-face linger/sway -> silky eased 360° showcase turn
            let autoSpinY = 0;
            let autoTiltX = 0.06;
            let autoRollZ = 0;
            if (!reducedMotion) {
                const cycleDur = 6.5;
                const cycleIdx = Math.floor(t / cycleDur);
                const localT = (t % cycleDur) / cycleDur;
                let spinProg = 0;
                if (localT < 0.42) {
                    spinProg = 0;
                    autoSpinY = Math.sin((localT / 0.42) * Math.PI) * 0.22;
                } else {
                    const u = (localT - 0.42) / 0.58;
                    spinProg = easeInOutCubic(u);
                }
                autoSpinY += (cycleIdx + spinProg) * Math.PI * 2;
                autoTiltX = 0.08 + Math.sin(t * 0.95) * 0.11;
                autoRollZ = Math.sin(t * 0.65) * 0.045;
            }

            if (!isDragging) {
                dragX *= 0.95;
            }

            rotY += (autoSpinY + dragY - rotY) * 0.10;
            rotX += (autoTiltX + dragX - rotX) * 0.09;
            const floatY = reducedMotion ? 0 : Math.sin(t * 1.35) * 0.045;

            const proj = mat4Perspective(38 * Math.PI / 180, canvas.width / canvas.height, 0.1, 50.0);

            gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);

            // Draw 3D Logo + Snow Caps cleanly locked together
            gl.useProgram(prog);
            gl.uniformMatrix4fv(uProj, false, proj);

            const viewM = mat4Translate(0, floatY, -4.15);
            const rotM = mat4Multiply(mat4RotateY(rotY), mat4Multiply(mat4RotateX(rotX), mat4RotateZ(autoRollZ)));
            const modelM = mat4Multiply(viewM, rotM);
            gl.uniformMatrix4fv(uModel, false, modelM);

            for (let i = 0; i < drawables.length; i++) {
                const d = drawables[i];
                gl.uniform1f(uMatType, d.matType);

                gl.bindBuffer(gl.ARRAY_BUFFER, d.posBuf);
                gl.enableVertexAttribArray(aPos);
                gl.vertexAttribPointer(aPos, 3, gl.FLOAT, false, 0, 0);

                gl.bindBuffer(gl.ARRAY_BUFFER, d.normBuf);
                gl.enableVertexAttribArray(aNorm);
                gl.vertexAttribPointer(aNorm, 3, gl.FLOAT, false, 0, 0);

                gl.bindBuffer(gl.ELEMENT_ARRAY_BUFFER, d.idxBuf);
                gl.drawElements(gl.TRIANGLES, d.count, d.idxType, 0);
            }

            // Draw gently falling 3D snowflakes
            if (!reducedMotion) {
                for (let i = 0; i < SNOW_COUNT; i++) {
                    const s = snowSeeds[i];
                    const span = 3.1;
                    let y = s.y0 - ((t * s.speed) % span);
                    if (y < -1.55) y += span;
                    const x = s.x + Math.sin(t * s.swayFreq + s.phase) * s.swayAmp;
                    snowPosArr[i * 3 + 0] = x;
                    snowPosArr[i * 3 + 1] = y;
                    snowPosArr[i * 3 + 2] = s.z;
                }

                gl.useProgram(snowProg);
                gl.depthMask(false);
                gl.uniformMatrix4fv(uSnowProj, false, proj);
                gl.uniform1f(uDpr, currentDpr);

                gl.bindBuffer(gl.ARRAY_BUFFER, snowPosBuf);
                gl.bufferData(gl.ARRAY_BUFFER, snowPosArr, gl.DYNAMIC_DRAW);
                gl.enableVertexAttribArray(aSnowPos);
                gl.vertexAttribPointer(aSnowPos, 3, gl.FLOAT, false, 0, 0);

                gl.bindBuffer(gl.ARRAY_BUFFER, snowSizeBuf);
                gl.enableVertexAttribArray(aSnowSize);
                gl.vertexAttribPointer(aSnowSize, 1, gl.FLOAT, false, 0, 0);

                gl.drawArrays(gl.POINTS, 0, SNOW_COUNT);
                gl.depthMask(true);
            }
        }
        requestAnimationFrame(render);
    }

    const obs = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            isVisible = entry.isIntersecting;
            if (isVisible && !initialized) initKulcha3D();
        });
    }, { rootMargin: '250px' });
    obs.observe(wrap);
})();
</script>
