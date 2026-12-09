export function initHeroGlobe() {
    const canvas = document.getElementById('ranusa-hero-globe');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const landPolygons = [
        // Indonesia archipelago (indices 0..4 highlighted in Spice Gold)
        [[95.3, 5.5], [98.5, 3.6], [102.2, 0.8], [105.8, -5.8], [103.6, -4.5], [100.1, -0.9], [97.1, 2.2]],
        [[105.4, -6.1], [108.5, -6.8], [112.7, -7.2], [114.5, -8.1], [115.6, -8.5], [119.5, -8.6], [123.5, -10.2], [120.0, -9.6], [114.0, -8.6], [108.0, -7.7], [105.9, -6.9]],
        [[109.2, 1.4], [111.5, 2.5], [115.2, 4.8], [118.6, 5.8], [118.9, 1.2], [117.4, -2.5], [114.5, -3.5], [110.2, -3.0]],
        [[119.3, -5.5], [120.2, -2.5], [122.0, 1.2], [125.1, 1.5], [124.5, 0.4], [121.8, -0.9], [122.9, -3.8], [121.4, -4.8], [119.8, -5.6]],
        [[130.8, -1.5], [134.2, -0.8], [138.0, -2.2], [141.0, -2.6], [141.0, -8.8], [137.8, -7.9], [134.5, -4.5], [132.0, -2.8]],
        // Eurasia, Australia, Africa, Americas
        [[92, 22], [98, 25], [105, 22], [114, 22], [121, 31], [126, 38], [135, 48], [142, 54], [130, 56], [112, 52], [98, 42], [88, 28], [97, 16], [102, 12], [104, 1.4], [100, 6], [96, 16]],
        [[68, 24], [76, 32], [86, 26], [88, 21], [78, 8], [72, 19]],
        [[114, -22], [122, -16], [131, -12], [137, -15], [143, -11], [150, -22], [153, -29], [147, -38], [138, -36], [129, -32], [115, -34], [113, -27]],
        [[34, 31], [44, 28], [59, 22], [50, 12], [41, 2], [40, -11], [35, -24], [27, -33], [18, -34], [14, -22], [10, -2], [2, 6], [-16, 14], [-13, 28], [-5, 35], [12, 37], [25, 32]],
        [[-9, 37], [-9, 43], [-4, 48], [6, 54], [12, 58], [24, 66], [38, 66], [42, 46], [28, 41], [18, 40], [10, 44], [3, 43], [-5, 36]],
        [[-166, 65], [-135, 68], [-95, 68], [-65, 52], [-70, 42], [-80, 26], [-90, 21], [-104, 19], [-117, 32], [-125, 48], [-150, 60]],
        [[-79, 10], [-62, 10], [-48, -1], [-35, -8], [-40, -22], [-53, -33], [-66, -48], [-70, -54], [-75, -42], [-71, -18], [-80, -3]],
    ];

    const heritageBeacons = [
        { lat: -7.7956, lng: 110.3695 },  // Yogyakarta
        { lat: -6.9175, lng: 107.6191 },  // Bandung
        { lat: -7.5755, lng: 110.8243 },  // Surakarta
        { lat: -8.5069, lng: 115.2625 },  // Ubud
        { lat: -0.3055, lng: 100.3692 },  // Bukittinggi
        { lat: -8.7042, lng: 116.2712 },  // Lombok
        { lat: -5.1477, lng: 119.4327 },  // Makassar
        { lat: -0.0263, lng: 109.3425 },  // Pontianak
        { lat: -2.5916, lng: 140.6690 },  // Jayapura
    ];

    const arcPairs = [
        [0, 1],
        [0, 3],
        [1, 4],
        [3, 5],
        [2, 6],
        [6, 8],
        [4, 7],
    ];

    const pointInPoly = (lng, lat, poly) => {
        let inside = false;
        for (let i = 0, j = poly.length - 1; i < poly.length; j = i++) {
            const xi = poly[i][0], yi = poly[i][1];
            const xj = poly[j][0], yj = poly[j][1];
            const intersect = ((yi > lat) !== (yj > lat)) && (lng < ((xj - xi) * (lat - yi)) / ((yj - yi) || 1e-9) + xi);
            if (intersect) inside = !inside;
        }
        return inside;
    };

    // Precompute Fibonacci dot-matrix nodes across the globe
    const fibNodes = [];
    const totalSamples = 1350;
    const goldenAngle = Math.PI * (3 - Math.sqrt(5));
    for (let i = 0; i < totalSamples; i++) {
        const y = 1 - (i / (totalSamples - 1)) * 2;
        const r = Math.sqrt(Math.max(0, 1 - y * y));
        const theta = goldenAngle * i;
        const lat = (Math.asin(y) * 180) / Math.PI;
        const lng = (Math.atan2(Math.sin(theta) * r, Math.cos(theta) * r) * 180) / Math.PI;

        let kind = 'ocean';
        for (let p = 0; p < landPolygons.length; p++) {
            if (pointInPoly(lng, lat, landPolygons[p])) {
                kind = p <= 4 ? 'indonesia' : 'land';
                break;
            }
        }
        if (kind !== 'ocean' || i % 4 === 0) {
            fibNodes.push({ lng, lat, kind });
        }
    }

    let size = 470;
    let dpr = Math.min(window.devicePixelRatio || 1, 2);

    const resize = () => {
        const containerWidth = canvas.parentElement?.clientWidth || window.innerWidth;
        const isMobile = window.innerWidth < 1024;
        const target = isMobile
            ? Math.min(320, Math.max(250, containerWidth - 20))
            : Math.min(510, Math.max(370, containerWidth));

        size = target;
        dpr = Math.min(window.devicePixelRatio || 1, 2);
        canvas.width = size * dpr;
        canvas.height = size * dpr;
        canvas.style.width = `${size}px`;
        canvas.style.height = `${size}px`;
    };

    resize();
    window.addEventListener('resize', resize);

    let rotLng = -114;
    let tiltDeg = -13;
    let isDragging = false;
    let dragStartX = 0;
    let dragStartY = 0;
    let pointerNormX = 0;
    let pointerNormY = 0;
    let hoverYawOffset = 0;
    let hoverTiltOffset = 0;

    canvas.style.cursor = 'grab';
    canvas.addEventListener('pointerdown', (e) => {
        isDragging = true;
        dragStartX = e.clientX;
        dragStartY = e.clientY;
        canvas.style.cursor = 'grabbing';
    });

    const heroScope = canvas.closest('section') || window;
    heroScope.addEventListener('pointermove', (e) => {
        if (prefersReducedMotion || isDragging) return;
        const rect = heroScope.getBoundingClientRect ? heroScope.getBoundingClientRect() : { left: 0, top: 0, width: window.innerWidth, height: window.innerHeight };
        pointerNormX = ((e.clientX - rect.left) / Math.max(1, rect.width) - 0.5) * 2;
        pointerNormY = ((e.clientY - rect.top) / Math.max(1, rect.height) - 0.5) * 2;
    });
    heroScope.addEventListener('pointerleave', () => {
        pointerNormX = 0;
        pointerNormY = 0;
    });

    window.addEventListener('pointermove', (e) => {
        if (!isDragging) return;
        const dx = e.clientX - dragStartX;
        const dy = e.clientY - dragStartY;
        dragStartX = e.clientX;
        dragStartY = e.clientY;
        rotLng = (rotLng + dx * 0.35) % 360;
        tiltDeg = Math.max(-35, Math.min(25, tiltDeg + dy * 0.25));
    });
    window.addEventListener('pointerup', () => {
        if (isDragging) {
            isDragging = false;
            canvas.style.cursor = 'grab';
        }
    });

    const project = (lngDeg, latDeg, centerLngDeg, radius, cx, cy, cosT, sinT, altitude = 1) => {
        const lambda = ((lngDeg - centerLngDeg) * Math.PI) / 180;
        const phi = (latDeg * Math.PI) / 180;

        const x = Math.cos(phi) * Math.sin(lambda) * altitude;
        const y0 = Math.sin(phi) * altitude;
        const z0 = Math.cos(phi) * Math.cos(lambda) * altitude;

        const y = y0 * cosT - z0 * sinT;
        const z = y0 * sinT + z0 * cosT;

        return {
            x: cx + x * radius,
            y: cy - y * radius,
            z,
        };
    };

    const draw = (time) => {
        ctx.save();
        ctx.scale(dpr, dpr);
        ctx.clearRect(0, 0, size, size);

        const cx = size / 2;
        const cy = size / 2;
        const radius = size * 0.39;
        const activeTilt = Math.max(-38, Math.min(28, tiltDeg + hoverTiltOffset));
        const tiltRad = (activeTilt * Math.PI) / 180;
        const cosT = Math.cos(tiltRad);
        const sinT = Math.sin(tiltRad);
        const centerLng = -(rotLng + hoverYawOffset);

        // Futuristic atmospheric aura (subtle Spice Gold + Heritage Olive)
        const aura = ctx.createRadialGradient(cx, cy, radius * 0.82, cx, cy, radius * 1.28);
        aura.addColorStop(0, 'rgba(180, 122, 69, 0.16)');
        aura.addColorStop(0.55, 'rgba(89, 103, 71, 0.08)');
        aura.addColorStop(1, 'rgba(245, 240, 229, 0)');
        ctx.fillStyle = aura;
        ctx.beginPath();
        ctx.arc(cx, cy, radius * 1.28, 0, Math.PI * 2);
        ctx.fill();

        // Dual futuristic gyroscopic telemetry rings
        const ringPhase1 = (time * 0.0004) % (Math.PI * 2);
        const ringPhase2 = (-time * 0.00055) % (Math.PI * 2);

        const drawOrbitRing = (rx, ry, rotAngle, phase, color, dotColor) => {
            ctx.save();
            ctx.translate(cx, cy);
            ctx.rotate(rotAngle);

            ctx.strokeStyle = color;
            ctx.lineWidth = 1;
            ctx.setLineDash([3, 5]);
            ctx.beginPath();
            ctx.ellipse(0, 0, rx, ry, 0, 0, Math.PI * 2);
            ctx.stroke();
            ctx.setLineDash([]);

            const sx = Math.cos(phase) * rx;
            const sy = Math.sin(phase) * ry;
            ctx.fillStyle = dotColor;
            ctx.beginPath();
            ctx.arc(sx, sy, 3.2, 0, Math.PI * 2);
            ctx.fill();

            ctx.strokeStyle = 'rgba(180, 122, 69, 0.35)';
            ctx.lineWidth = 1;
            ctx.beginPath();
            ctx.arc(sx, sy, 6.5, 0, Math.PI * 2);
            ctx.stroke();

            ctx.restore();
        };

        drawOrbitRing(radius * 1.18, radius * 0.33, -0.28, ringPhase1, 'rgba(180, 122, 69, 0.40)', '#B47A45');
        drawOrbitRing(radius * 1.12, radius * 0.42, 0.38, ringPhase2, 'rgba(89, 103, 71, 0.28)', '#596747');

        // Clean light-surface holographic sphere
        const sphereGrad = ctx.createRadialGradient(
            cx - radius * 0.32,
            cy - radius * 0.32,
            radius * 0.08,
            cx,
            cy,
            radius
        );
        sphereGrad.addColorStop(0, 'rgba(255, 255, 255, 0.96)');
        sphereGrad.addColorStop(0.55, 'rgba(241, 237, 226, 0.92)');
        sphereGrad.addColorStop(1, 'rgba(208, 213, 196, 0.90)');

        ctx.save();
        ctx.beginPath();
        ctx.arc(cx, cy, radius, 0, Math.PI * 2);
        ctx.fillStyle = sphereGrad;
        ctx.fill();
        ctx.clip();

        // Fine futuristic geodesic graticule
        ctx.strokeStyle = 'rgba(89, 103, 71, 0.12)';
        ctx.lineWidth = 0.7;

        for (let lat = -60; lat <= 60; lat += 20) {
            ctx.beginPath();
            let started = false;
            for (let lng = -180; lng <= 180; lng += 6) {
                const pt = project(lng, lat, centerLng, radius, cx, cy, cosT, sinT);
                if (pt.z >= 0) {
                    if (!started) {
                        ctx.moveTo(pt.x, pt.y);
                        started = true;
                    } else {
                        ctx.lineTo(pt.x, pt.y);
                    }
                } else {
                    started = false;
                }
            }
            ctx.stroke();
        }

        for (let lng = -180; lng < 180; lng += 20) {
            ctx.beginPath();
            let started = false;
            for (let lat = -84; lat <= 84; lat += 6) {
                const pt = project(lng, lat, centerLng, radius, cx, cy, cosT, sinT);
                if (pt.z >= 0) {
                    if (!started) {
                        ctx.moveTo(pt.x, pt.y);
                        started = true;
                    } else {
                        ctx.lineTo(pt.x, pt.y);
                    }
                } else {
                    started = false;
                }
            }
            ctx.stroke();
        }

        // Translucent landmass silhouettes
        landPolygons.forEach((poly, idx) => {
            const isIndonesia = idx <= 4;
            const projected = poly.map(([lng, lat]) => project(lng, lat, centerLng, radius, cx, cy, cosT, sinT));
            if (!projected.some((p) => p.z > 0)) return;

            ctx.beginPath();
            projected.forEach((p, i) => {
                if (i === 0) ctx.moveTo(p.x, p.y);
                else ctx.lineTo(p.x, p.y);
            });
            ctx.closePath();

            ctx.fillStyle = isIndonesia ? 'rgba(180, 122, 69, 0.24)' : 'rgba(89, 103, 71, 0.14)';
            ctx.strokeStyle = isIndonesia ? 'rgba(180, 122, 69, 0.65)' : 'rgba(89, 103, 71, 0.30)';
            ctx.lineWidth = isIndonesia ? 1.1 : 0.6;
            ctx.fill();
            ctx.stroke();
        });

        // Futuristic Fibonacci Dot-Matrix Earth
        fibNodes.forEach((node) => {
            const pt = project(node.lng, node.lat, centerLng, radius, cx, cy, cosT, sinT);
            if (pt.z <= 0) return;

            const depthAlpha = 0.25 + 0.75 * pt.z;
            if (node.kind === 'indonesia') {
                ctx.fillStyle = `rgba(180, 122, 69, ${depthAlpha})`;
                ctx.beginPath();
                ctx.arc(pt.x, pt.y, 1.9, 0, Math.PI * 2);
                ctx.fill();
            } else if (node.kind === 'land') {
                ctx.fillStyle = `rgba(89, 103, 71, ${0.75 * depthAlpha})`;
                ctx.beginPath();
                ctx.arc(pt.x, pt.y, 1.45, 0, Math.PI * 2);
                ctx.fill();
            } else {
                ctx.fillStyle = `rgba(89, 103, 71, ${0.18 * depthAlpha})`;
                ctx.beginPath();
                ctx.arc(pt.x, pt.y, 0.85, 0, Math.PI * 2);
                ctx.fill();
            }
        });

        // Animated Great-Circle Data Arcs across Indonesia
        arcPairs.forEach(([aIdx, bIdx], idx) => {
            const a = heritageBeacons[aIdx];
            const b = heritageBeacons[bIdx];
            const steps = 18;
            const pts = [];
            for (let s = 0; s <= steps; s++) {
                const t = s / steps;
                const lng = a.lng + (b.lng - a.lng) * t;
                const lat = a.lat + (b.lat - a.lat) * t;
                const alt = 1 + Math.sin(t * Math.PI) * 0.14;
                pts.push(project(lng, lat, centerLng, radius, cx, cy, cosT, sinT, alt));
            }
            if (!pts.some((p) => p.z > 0.05)) return;

            ctx.beginPath();
            pts.forEach((p, i) => {
                if (i === 0) ctx.moveTo(p.x, p.y);
                else ctx.lineTo(p.x, p.y);
            });
            ctx.strokeStyle = 'rgba(180, 122, 69, 0.55)';
            ctx.lineWidth = 1.1;
            ctx.stroke();

            // Moving telemetry packet along the arc
            const packetT = ((time * 0.0005 + idx * 0.19) % 1);
            const pIdx = Math.min(steps, Math.floor(packetT * steps));
            const packetPt = pts[pIdx];
            if (packetPt && packetPt.z > 0.05) {
                ctx.fillStyle = '#252820';
                ctx.beginPath();
                ctx.arc(packetPt.x, packetPt.y, 2.2, 0, Math.PI * 2);
                ctx.fill();
            }
        });

        // Nusantara Heritage Beacon Nodes
        heritageBeacons.forEach((b, i) => {
            const pt = project(b.lng, b.lat, centerLng, radius, cx, cy, cosT, sinT);
            if (pt.z <= 0.12) return;

            const pulse = 0.55 + 0.45 * Math.sin(time * 0.004 + i);
            ctx.strokeStyle = `rgba(180, 122, 69, ${0.65 * pulse})`;
            ctx.lineWidth = 1.2;
            ctx.beginPath();
            ctx.arc(pt.x, pt.y, 4 + 4 * pulse, 0, Math.PI * 2);
            ctx.stroke();

            ctx.fillStyle = '#B47A45';
            ctx.beginPath();
            ctx.arc(pt.x, pt.y, 2.6, 0, Math.PI * 2);
            ctx.fill();
        });

        ctx.restore();

        // Crisp futuristic outer rim
        ctx.strokeStyle = 'rgba(89, 103, 71, 0.38)';
        ctx.lineWidth = 1.4;
        ctx.beginPath();
        ctx.arc(cx, cy, radius, 0, Math.PI * 2);
        ctx.stroke();

        ctx.restore();
    };

    if (prefersReducedMotion) {
        draw(0);
        return;
    }

    let lastTime = performance.now();
    const tick = (now) => {
        const dt = Math.min(50, now - lastTime);
        lastTime = now;
        if (!isDragging) {
            rotLng = (rotLng + dt * 0.015) % 360;
        }
        hoverYawOffset += (pointerNormX * 14 - hoverYawOffset) * 0.08;
        hoverTiltOffset += (pointerNormY * 8 - hoverTiltOffset) * 0.08;
        draw(now);
        requestAnimationFrame(tick);
    };

    requestAnimationFrame(tick);
}
