/* Pawana Communication — Digital Particle 3D Logo Reveal Engine (Three.js WebGL + Canvas 2D Fallback) */
(function () {
  'use strict';

  function sampleLogoTargets(img, stageW, stageH, maxParticles) {
    const aspect = 16 / 9;
    const sampleW = maxParticles > 3000 ? 280 : 200;
    const sampleH = Math.round(sampleW / aspect);

    const off = document.createElement('canvas');
    off.width = sampleW;
    off.height = sampleH;
    const ctx = off.getContext('2d', { willReadFrequently: true });
    if (!ctx) return [];

    ctx.drawImage(img, 0, 0, sampleW, sampleH);
    const data = ctx.getImageData(0, 0, sampleW, sampleH).data;

    // Collect candidate pixels belonging to the 3D logo (excluding #0b141d dark studio backdrop)
    const candidates = [];
    const cx = sampleW * 0.5;
    const cy = sampleH * 0.5;
    const rx = sampleW * 0.34;
    const ry = sampleH * 0.48;

    for (let y = 0; y < sampleH; y++) {
      for (let x = 0; x < sampleW; x++) {
        // Soft elliptical bounds covering globe + rings + PAWANA COMMUNICATION text
        const ex = (x - cx) / rx;
        const ey = (y - cy) / ry;
        if (ex * ex + ey * ey > 1.05) continue;

        const idx = (y * sampleW + x) * 4;
        const r = data[idx];
        const g = data[idx + 1];
        const b = data[idx + 2];

        // Background corner is ~rgb(11, 20, 29); separate logo highlights/metallics/text cleanly
        const lum = 0.2126 * r + 0.7152 * g + 0.0722 * b;
        const deltaBg = Math.abs(r - 11) + Math.abs(g - 20) + Math.abs(b - 29);
        if (lum < 26 && deltaBg < 34) continue;

        candidates.push({
          nx: x / sampleW - 0.5,       // [-0.5, 0.5]
          ny: y / sampleH - 0.5,       // [-0.5, 0.5]
          nz: (lum / 255) * 0.14,      // Subtle 3D relief depth from luminance
          r: r / 255,
          g: g / 255,
          b: b / 255,
          lum: lum / 255,
        });
      }
    }

    if (candidates.length === 0) return [];

    // Downsample uniformly if candidates exceed device particle budget
    const step = candidates.length > maxParticles ? candidates.length / maxParticles : 1;
    const out = [];
    for (let i = 0; i < candidates.length && out.length < maxParticles; i += step) {
      out.push(candidates[Math.floor(i)]);
    }
    return out;
  }

  function createFallbackTargets(maxParticles) {
    // Pure geometric globe + ring fallback if image fails to decode
    const count = Math.min(maxParticles, 1800);
    const out = [];
    for (let i = 0; i < count; i++) {
      const angle = (i / count) * Math.PI * 2 * 13;
      const ring = i % 3;
      const rad = ring === 0 ? 0.17 * Math.sqrt((i % 97) / 97) : (ring === 1 ? 0.23 : 0.28);
      out.push({
        nx: Math.cos(angle) * rad,
        ny: Math.sin(angle) * rad * 1.15,
        nz: (ring === 0 ? 0.08 : 0.03),
        r: ring === 0 ? 0.28 : 0.03,
        g: ring === 0 ? 0.69 : 0.45,
        b: ring === 0 ? 0.92 : 0.96,
        lum: 0.8,
      });
    }
    return out;
  }

  function startThreeEngine(canvas, stageEl, targets, state) {
    const THREE = window.THREE;
    let renderer;
    try {
      renderer = new THREE.WebGLRenderer({
        canvas: canvas,
        alpha: true,
        antialias: true,
        powerPreference: 'high-performance',
      });
    } catch (e) {
      return null;
    }
    if (!renderer || !renderer.getContext()) return null;

    const dpr = Math.min(window.devicePixelRatio || 1, 2);
    renderer.setPixelRatio(dpr);
    renderer.setSize(window.innerWidth, window.innerHeight, false);

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(45, window.innerWidth / window.innerHeight, 0.1, 50);
    camera.position.z = 6;

    const rootGroup = new THREE.Group();
    scene.add(rootGroup);

    const computeStageWorldScale = () => {
      const rect = stageEl ? stageEl.getBoundingClientRect() : { width: Math.min(window.innerWidth * 0.9, 760), height: Math.min(window.innerWidth * 0.9, 760) * 9 / 16 };
      const visH = 2 * Math.tan((45 * Math.PI) / 360) * camera.position.z;
      const visW = visH * (window.innerWidth / Math.max(window.innerHeight, 1));
      return {
        scaleX: (rect.width / Math.max(window.innerWidth, 1)) * visW,
        scaleY: (rect.height / Math.max(window.innerHeight, 1)) * visH,
      };
    };

    const count = targets.length;
    const startPos = new Float32Array(count * 3);
    const targetPos = new Float32Array(count * 3);
    const normY = new Float32Array(count);
    const colors = new Float32Array(count * 3);
    const seeds = new Float32Array(count);
    const delays = new Float32Array(count);
    const sizes = new Float32Array(count);

    let ws = computeStageWorldScale();
    const updateTargetPositions = () => {
      ws = computeStageWorldScale();
      for (let i = 0; i < count; i++) {
        const t = targets[i];
        targetPos[i * 3] = t.nx * ws.scaleX;
        targetPos[i * 3 + 1] = -t.ny * ws.scaleY;
        targetPos[i * 3 + 2] = t.nz;
      }
      if (logoGeo && logoGeo.attributes.aTargetPos) {
        logoGeo.attributes.aTargetPos.needsUpdate = true;
      }
    };

    for (let i = 0; i < count; i++) {
      const t = targets[i];
      // Start positions scattered across 3D volume from multiple directions
      const theta = Math.random() * Math.PI * 2;
      const phi = Math.acos(2 * Math.random() - 1);
      const radius = 2.4 + Math.random() * 4.2;
      startPos[i * 3] = radius * Math.sin(phi) * Math.cos(theta) * 1.45;
      startPos[i * 3 + 1] = radius * Math.sin(phi) * Math.sin(theta);
      startPos[i * 3 + 2] = (Math.random() - 0.35) * 4.8;

      targetPos[i * 3] = t.nx * ws.scaleX;
      targetPos[i * 3 + 1] = -t.ny * ws.scaleY;
      targetPos[i * 3 + 2] = t.nz;
      normY[i] = t.ny;

      // Boost blue/cyan luminosity subtly for digital particle glow
      colors[i * 3] = Math.min(1, t.r * 1.1 + 0.04);
      colors[i * 3 + 1] = Math.min(1, t.g * 1.12 + 0.06);
      colors[i * 3 + 2] = Math.min(1, t.b * 1.15 + 0.12);

      seeds[i] = Math.random();
      const distNorm = Math.min(1, Math.hypot(t.nx, t.ny) / 0.45);
      delays[i] = distNorm * 0.28 + Math.random() * 0.16;
      sizes[i] = (window.innerWidth < 768 ? 11.5 : 14.0) * (0.65 + t.lum * 0.65);
    }

    const logoGeo = new THREE.BufferGeometry();
    logoGeo.setAttribute('position', new THREE.BufferAttribute(startPos, 3));
    logoGeo.setAttribute('aStartPos', new THREE.BufferAttribute(startPos, 3));
    logoGeo.setAttribute('aTargetPos', new THREE.BufferAttribute(targetPos, 3));
    logoGeo.setAttribute('aNormY', new THREE.BufferAttribute(normY, 1));
    logoGeo.setAttribute('aColor', new THREE.BufferAttribute(colors, 3));
    logoGeo.setAttribute('aSeed', new THREE.BufferAttribute(seeds, 1));
    logoGeo.setAttribute('aDelay', new THREE.BufferAttribute(delays, 1));
    logoGeo.setAttribute('aSize', new THREE.BufferAttribute(sizes, 1));

    const uniforms = {
      uAssemble: { value: 0 },
      uDisperse: { value: 0 },
      uScanY: { value: -0.6 },
      uScanActive: { value: 0 },
      uTime: { value: 0 },
      uOpacity: { value: 1 },
      uPixelRatio: { value: dpr },
    };

    const logoMat = new THREE.ShaderMaterial({
      uniforms: uniforms,
      transparent: true,
      depthWrite: false,
      blending: THREE.AdditiveBlending,
      vertexShader: `
        attribute vec3 aStartPos;
        attribute vec3 aTargetPos;
        attribute float aNormY;
        attribute vec3 aColor;
        attribute float aSeed;
        attribute float aDelay;
        attribute float aSize;

        uniform float uAssemble;
        uniform float uDisperse;
        uniform float uScanY;
        uniform float uScanActive;
        uniform float uTime;
        uniform float uPixelRatio;

        varying vec3 vColor;
        varying float vAlpha;
        varying float vScanBoost;

        float easeOutCubic(float t) {
          float f = 1.0 - clamp(t, 0.0, 1.0);
          return 1.0 - f * f * f;
        }

        void main() {
          float prog = clamp((uAssemble * 1.44 - aDelay) / 0.86, 0.0, 1.0);
          float eased = easeOutCubic(prog);

          vec3 pos = mix(aStartPos, aTargetPos, eased);

          // Organic orbital light-trail swirl during flight
          float flightArc = sin(prog * 3.14159265);
          float swirlAngle = (1.0 - eased) * (1.8 + aSeed * 2.2);
          float cs = cos(swirlAngle * 0.35);
          float sn = sin(swirlAngle * 0.35);
          vec2 swirled = vec2(pos.x * cs - pos.y * sn, pos.x * sn + pos.y * cs);
          pos.xy = mix(pos.xy, swirled, flightArc * 0.45);
          pos.z += flightArc * (aSeed - 0.5) * 0.8;

          // Subtle pre-assembly ambient drift
          pos.x += sin(uTime * 1.4 + aSeed * 12.0) * 0.045 * (1.0 - eased);
          pos.y += cos(uTime * 1.2 + aSeed * 10.0) * 0.045 * (1.0 - eased);

          // Energy scanning wave interaction
          float scanDist = abs(aNormY - uScanY);
          float scanHit = (1.0 - smoothstep(0.0, 0.075, scanDist)) * uScanActive;
          pos.z += scanHit * 0.24;

          // Gentle outward particle dispersion after formation
          if (uDisperse > 0.001) {
            vec3 dir = normalize(vec3(aTargetPos.xy + vec2(0.0001), 0.15 + aSeed * 0.5));
            float spread = (0.45 + aSeed * 1.65) * uDisperse;
            pos += dir * spread;
          }

          vec4 mvPosition = modelViewMatrix * vec4(pos, 1.0);
          gl_Position = projectionMatrix * mvPosition;
          gl_PointSize = (aSize * (1.0 + scanHit * 0.65 + flightArc * 0.25)) * uPixelRatio * (4.8 / max(1.5, -mvPosition.z));

          vColor = mix(aColor, vec3(0.75, 0.94, 1.0), scanHit * 0.8);
          vScanBoost = scanHit;
          vAlpha = (0.35 + 0.65 * eased) * (1.0 - smoothstep(0.3, 1.0, uDisperse));
        }
      `,
      fragmentShader: `
        uniform float uOpacity;
        varying vec3 vColor;
        varying float vAlpha;
        varying float vScanBoost;

        void main() {
          vec2 uv = gl_PointCoord - vec2(0.5);
          float d = length(uv);
          if (d > 0.5) discard;
          float core = smoothstep(0.5, 0.06, d);
          float glow = pow(core, 1.65);
          vec3 col = vColor + vec3(0.25, 0.55, 0.95) * vScanBoost * 0.45;
          gl_FragColor = vec4(col, glow * vAlpha * uOpacity);
        }
      `,
    });

    const logoPoints = new THREE.Points(logoGeo, logoMat);
    rootGroup.add(logoPoints);

    // Ambient background digital particles & orbital light trails
    const ambCount = window.innerWidth < 768 ? 140 : 280;
    const ambPos = new Float32Array(ambCount * 3);
    const ambCol = new Float32Array(ambCount * 3);
    const ambSize = new Float32Array(ambCount);
    for (let i = 0; i < ambCount; i++) {
      ambPos[i * 3] = (Math.random() - 0.5) * 10.5;
      ambPos[i * 3 + 1] = (Math.random() - 0.5) * 6.5;
      ambPos[i * 3 + 2] = (Math.random() - 0.5) * 4.5 - 0.6;
      const isBright = Math.random() > 0.72;
      ambCol[i * 3] = isBright ? 0.35 : 0.05;
      ambCol[i * 3 + 1] = isBright ? 0.78 : 0.36;
      ambCol[i * 3 + 2] = 0.98;
      ambSize[i] = (isBright ? 14 : 9) * dpr;
    }
    const ambGeo = new THREE.BufferGeometry();
    ambGeo.setAttribute('position', new THREE.BufferAttribute(ambPos, 3));
    ambGeo.setAttribute('color', new THREE.BufferAttribute(ambCol, 3));
    const ambMat = new THREE.PointsMaterial({
      size: 0.045,
      vertexColors: true,
      transparent: true,
      opacity: 0.55,
      blending: THREE.AdditiveBlending,
      depthWrite: false,
    });
    const ambPoints = new THREE.Points(ambGeo, ambMat);
    rootGroup.add(ambPoints);

    // Subtle 3D orbital light trail rings around logo
    const createTrailRing = (radiusX, radiusY, tiltZ, colorHex) => {
      const pts = [];
      const segs = 90;
      for (let i = 0; i <= segs; i++) {
        const a = (i / segs) * Math.PI * 1.15;
        pts.push(new THREE.Vector3(Math.cos(a) * radiusX, Math.sin(a) * radiusY, Math.sin(a * 2) * 0.08));
      }
      const g = new THREE.BufferGeometry().setFromPoints(pts);
      const m = new THREE.LineBasicMaterial({
        color: colorHex,
        transparent: true,
        opacity: 0,
        blending: THREE.AdditiveBlending,
      });
      const line = new THREE.Line(g, m);
      line.rotation.z = tiltZ;
      return { line, g, m };
    };

    const trail1 = createTrailRing(ws.scaleX * 0.27, ws.scaleY * 0.44, 0.3, 0x38bdf8);
    const trail2 = createTrailRing(ws.scaleX * 0.31, ws.scaleY * 0.50, 3.4, 0x0755f5);
    rootGroup.add(trail1.line);
    rootGroup.add(trail2.line);

    const onResize = () => {
      camera.aspect = window.innerWidth / Math.max(window.innerHeight, 1);
      camera.updateProjectionMatrix();
      renderer.setSize(window.innerWidth, window.innerHeight, false);
      updateTargetPositions();
    };
    window.addEventListener('resize', onResize, { passive: true });

    let rafId = 0;
    let disposed = false;
    const startClock = performance.now();

    const renderLoop = (now) => {
      if (disposed) return;
      rafId = requestAnimationFrame(renderLoop);
      const elapsed = (now - startClock) * 0.001;

      uniforms.uTime.value = elapsed;
      uniforms.uAssemble.value = state.assemble;
      uniforms.uDisperse.value = state.disperse;
      uniforms.uScanY.value = state.scanY;
      uniforms.uScanActive.value = state.scanActive;
      uniforms.uOpacity.value = state.particleOpacity;

      // Subtle 3D parallax & orbital light trails
      rootGroup.rotation.y += (state.mouseX * 0.08 - rootGroup.rotation.y) * 0.06;
      rootGroup.rotation.x += (-state.mouseY * 0.06 - rootGroup.rotation.x) * 0.06;

      ambPoints.rotation.y = elapsed * 0.04;
      ambMat.opacity = 0.5 * state.ambientOpacity;

      trail1.line.rotation.z += 0.025;
      trail2.line.rotation.z -= 0.02;
      trail1.m.opacity = state.trailOpacity * 0.65;
      trail2.m.opacity = state.trailOpacity * 0.55;

      renderer.render(scene, camera);
    };
    rafId = requestAnimationFrame(renderLoop);

    return {
      dispose() {
        if (disposed) return;
        disposed = true;
        cancelAnimationFrame(rafId);
        window.removeEventListener('resize', onResize);
        logoGeo.dispose();
        logoMat.dispose();
        ambGeo.dispose();
        ambMat.dispose();
        trail1.g.dispose();
        trail1.m.dispose();
        trail2.g.dispose();
        trail2.m.dispose();
        renderer.dispose();
      }
    };
  }

  function startCanvas2DEngine(canvas, stageEl, targets, state) {
    const ctx = canvas.getContext('2d');
    if (!ctx) return null;

    const dpr = Math.min(window.devicePixelRatio || 1, 2);
    let w = window.innerWidth;
    let h = window.innerHeight;
    const resize = () => {
      w = window.innerWidth;
      h = window.innerHeight;
      canvas.width = Math.floor(w * dpr);
      canvas.height = Math.floor(h * dpr);
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    };
    resize();
    window.addEventListener('resize', resize, { passive: true });

    const particles = targets.slice(0, 2200).map((t) => {
      const a = Math.random() * Math.PI * 2;
      const dist = Math.max(w, h) * (0.35 + Math.random() * 0.5);
      return {
        sx: w * 0.5 + Math.cos(a) * dist,
        sy: h * 0.5 + Math.sin(a) * dist,
        nx: t.nx,
        ny: t.ny,
        color: `rgb(${Math.round(t.r * 255)}, ${Math.round(t.g * 255)}, ${Math.round(t.b * 255)})`,
        seed: Math.random(),
        delay: Math.random() * 0.25,
      };
    });

    let rafId = 0;
    let disposed = false;

    const tick = () => {
      if (disposed) return;
      rafId = requestAnimationFrame(tick);
      ctx.clearRect(0, 0, w, h);

      const rect = stageEl ? stageEl.getBoundingClientRect() : { width: Math.min(w * 0.9, 760), height: Math.min(w * 0.9, 760) * 9 / 16 };
      const cx = w * 0.5 + state.mouseX * 12;
      const cy = h * 0.5 + state.mouseY * 8;

      ctx.save();
      ctx.globalCompositeOperation = 'lighter';

      for (let i = 0; i < particles.length; i++) {
        const p = particles[i];
        const prog = Math.max(0, Math.min(1, (state.assemble * 1.35 - p.delay) / 0.85));
        const eased = 1 - Math.pow(1 - prog, 3);

        const tx = cx + p.nx * rect.width;
        const ty = cy + p.ny * rect.height;
        let px = p.sx + (tx - p.sx) * eased;
        let py = p.sy + (ty - p.sy) * eased;

        if (state.disperse > 0.001) {
          const ang = Math.atan2(p.ny, p.nx);
          px += Math.cos(ang) * state.disperse * (60 + p.seed * 180);
          py += Math.sin(ang) * state.disperse * (60 + p.seed * 180);
        }

        const scanBoost = state.scanActive > 0 && Math.abs(p.ny - state.scanY) < 0.07 ? 1 : 0;
        const alpha = (0.35 + 0.65 * eased) * (1 - state.disperse) * state.particleOpacity;
        if (alpha <= 0.01) continue;

        ctx.globalAlpha = alpha;
        ctx.fillStyle = scanBoost ? '#bae6fd' : p.color;
        ctx.beginPath();
        ctx.arc(px, py, scanBoost ? 2.4 : 1.7, 0, Math.PI * 2);
        ctx.fill();
      }
      ctx.restore();
    };
    rafId = requestAnimationFrame(tick);

    return {
      dispose() {
        if (disposed) return;
        disposed = true;
        cancelAnimationFrame(rafId);
        window.removeEventListener('resize', resize);
        ctx.clearRect(0, 0, w, h);
      }
    };
  }

  window.PawanaParticleIntro = {
    start(options) {
      const overlay = options.overlay;
      const onComplete = options.onComplete;
      const canvas = document.getElementById('intro-particle-canvas');
      const stageEl = document.getElementById('intro-logo-stage');
      const logoImg = document.getElementById('intro-logo-img');
      const glowEl = document.getElementById('intro-glow');
      const scanBeam = document.getElementById('intro-scan-beam');
      const energyRing = document.getElementById('intro-energy-ring');
      const sheenEl = document.getElementById('intro-logo-sheen');
      const progressBar = document.getElementById('intro-progress-bar');

      const gsap = window.gsap;
      if (!overlay || !canvas || !gsap) {
        if (typeof onComplete === 'function') onComplete();
        return { destroy() {} };
      }

      const logoSrc = overlay.getAttribute('data-logo-src') || '';
      const isMobile = window.innerWidth < 768;
      const cores = navigator.hardwareConcurrency || 4;
      const maxParticles = isMobile ? 2200 : (cores >= 6 ? 5600 : 3800);

      const state = {
        assemble: 0,
        disperse: 0,
        scanY: -0.55,
        scanActive: 0,
        particleOpacity: 1,
        ambientOpacity: 1,
        trailOpacity: 0,
        mouseX: 0,
        mouseY: 0,
      };

      const onPointerMove = (e) => {
        if (isMobile) return;
        state.mouseX = (e.clientX / Math.max(window.innerWidth, 1) - 0.5) * 2;
        state.mouseY = (e.clientY / Math.max(window.innerHeight, 1) - 0.5) * 2;
        if (stageEl) {
          gsap.to(stageEl, {
            rotateY: state.mouseX * 4,
            rotateX: -state.mouseY * 3,
            duration: 0.6,
            ease: 'power2.out',
            overwrite: 'auto',
          });
        }
      };
      window.addEventListener('pointermove', onPointerMove, { passive: true });

      let engine = null;
      let tl = null;
      let destroyed = false;

      const destroy = () => {
        if (destroyed) return;
        destroyed = true;
        window.removeEventListener('pointermove', onPointerMove);
        if (tl) {
          tl.kill();
          tl = null;
        }
        if (engine) {
          engine.dispose();
          engine = null;
        }
      };

      const launchSequence = (targets) => {
        if (destroyed) return;

        if (window.THREE) {
          engine = startThreeEngine(canvas, stageEl, targets, state);
        }
        if (!engine) {
          engine = startCanvas2DEngine(canvas, stageEl, targets, state);
        }

        // 5.2-second cinematic sequence (0-1s appear, 1-3s converge, 3-4s scan reveal, 4-5.2s disperse + hold + transition)
        tl = gsap.timeline({
          onComplete: () => {
            if (typeof onComplete === 'function') onComplete();
          }
        });

        // 0.0 - 1.0s: Ambient glow & initial particle field
        tl.to(glowEl, { opacity: 0.9, scale: 1.05, duration: 0.9, ease: 'power2.out' }, 0)
          .to(progressBar, { width: '100%', duration: 4.5, ease: 'power1.inOut' }, 0.1)

        // 0.7 - 3.0s: Particles converge into exact logo silhouette + light trails sweep
          .to(state, { assemble: 1, duration: 2.35, ease: 'power2.inOut' }, 0.65)
          .to(state, { trailOpacity: 1, duration: 0.6, ease: 'power2.out' }, 1.1)
          .to(state, { trailOpacity: 0, duration: 0.7, ease: 'power2.in' }, 2.7)

        // 2.9 - 4.0s: Digital energy scanning beam sweeps & reveals the sharp 3D logo
          .set(scanBeam, { top: '12%', opacity: 0 }, 2.85)
          .to(state, { scanActive: 1, duration: 0.15 }, 2.85)
          .to(scanBeam, { opacity: 0.95, duration: 0.18, ease: 'power2.out' }, 2.85)
          .to(scanBeam, { top: '86%', duration: 0.95, ease: 'power2.inOut' }, 2.9)
          .to(state, { scanY: 0.52, duration: 0.95, ease: 'power2.inOut' }, 2.9)
          .fromTo(logoImg, { opacity: 0, scale: 0.96 }, { opacity: 1, scale: 1, duration: 0.85, ease: 'power2.out' }, 3.0)
          .to(scanBeam, { opacity: 0, duration: 0.2, ease: 'power2.in' }, 3.75)
          .to(state, { scanActive: 0, duration: 0.15 }, 3.85)

        // 3.7 - 4.4s: Holographic pulse ring, metallic sheen sweep & gentle particle dispersion
          .fromTo(energyRing, { opacity: 0.85, scale: 0.78 }, { opacity: 0, scale: 1.32, duration: 0.85, ease: 'power2.out' }, 3.65)
          .fromTo(sheenEl, { left: '-35%', opacity: 0 }, { left: '115%', opacity: 0.8, duration: 0.75, ease: 'power2.inOut' }, 3.7)
          .to(state, { disperse: 1, particleOpacity: 0, ambientOpacity: 0.25, duration: 0.95, ease: 'power2.out' }, 3.65)

        // 4.4 - 5.25s: Crisp stationary hold of complete logo before transitioning to homepage
          .to({}, { duration: 0.85 });
      };

      // Load and sample the exact uploaded 3D logo (with safety timeout so rendering never stalls)
      let started = false;
      const beginWithFallback = () => {
        if (started || destroyed) return;
        started = true;
        launchSequence(createFallbackTargets(maxParticles));
      };

      const img = new Image();
      const timeoutId = setTimeout(beginWithFallback, 1200);
      img.onload = () => {
        if (started || destroyed) return;
        started = true;
        clearTimeout(timeoutId);
        const rect = stageEl ? stageEl.getBoundingClientRect() : { width: 760, height: 428 };
        const sampled = sampleLogoTargets(img, rect.width, rect.height, maxParticles);
        launchSequence(sampled.length > 100 ? sampled : createFallbackTargets(maxParticles));
      };
      img.onerror = () => {
        clearTimeout(timeoutId);
        beginWithFallback();
      };
      img.src = logoSrc;

      return { destroy };
    }
  };
})();
