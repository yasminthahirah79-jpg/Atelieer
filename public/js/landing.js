/* ATELIER — Landing page: Three.js (mannequin, satin ribbon, champagne elements) + GSAP ScrollTrigger */
(function () {
    'use strict';

    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var nav = document.getElementById('nav');
    var hasGsap = typeof window.gsap !== 'undefined' && typeof window.ScrollTrigger !== 'undefined';

    // Navbar berubah saat scroll
    function onScrollNav() { nav.classList.toggle('scrolled', window.scrollY > 40); }
    window.addEventListener('scroll', onScrollNav, { passive: true });
    onScrollNav();

    if (!hasGsap) { document.body.classList.add('no-webgl'); return; }
    gsap.registerPlugin(ScrollTrigger);

    // ---------- Animasi reveal teks ----------
    if (!reduceMotion) {
        gsap.utils.toArray('.reveal').forEach(function (el) {
            gsap.from(el, { y: 40, opacity: 0, duration: 1, ease: 'power3.out',
                scrollTrigger: { trigger: el, start: 'top 88%', toggleActions: 'play none none none' } });
        });
        // Intro judul huruf demi huruf
        gsap.from('.stage-title span', { yPercent: 60, opacity: 0, duration: 1.4, ease: 'power4.out', stagger: 0.08, delay: 0.2 });
        gsap.from('.hero-copy > *', { y: 30, opacity: 0, duration: 1, ease: 'power3.out', stagger: 0.12, delay: 0.9 });
    }

    // ---------- 3D ----------
    var canvas = document.getElementById('webgl');
    if (!window.THREE || !canvas) { document.body.classList.add('no-webgl'); return; }

    try { init3D(); } catch (err) {
        console.warn('ATELIER: WebGL tidak tersedia, memakai tampilan statis.', err);
        document.body.classList.add('no-webgl');
    }

    function init3D() {
        var isMobile = window.innerWidth < 992;
        var renderer = new THREE.WebGLRenderer({ canvas: canvas, antialias: true, alpha: true, powerPreference: 'high-performance' });
        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, isMobile ? 1.5 : 1.75));
        renderer.setSize(window.innerWidth, window.innerHeight, false);

        var scene = new THREE.Scene();
        var camera = new THREE.PerspectiveCamera(32, window.innerWidth / window.innerHeight, 0.1, 100);
        camera.position.set(0, 1.2, 10);

        // ----- Lingkungan (gradient + softbox) untuk pantulan logam & satin -----
        (function buildEnvironment() {
            var c = document.createElement('canvas'); c.width = 1024; c.height = 512;
            var g = c.getContext('2d');
            var grad = g.createLinearGradient(0, 0, 0, 512);
            grad.addColorStop(0, '#fff6df'); grad.addColorStop(0.45, '#d6c99f'); grad.addColorStop(0.7, '#74785c'); grad.addColorStop(1, '#22231f');
            g.fillStyle = grad; g.fillRect(0, 0, 1024, 512);
            g.fillStyle = '#ffffff';
            g.fillRect(120, 90, 160, 120); g.fillRect(620, 70, 220, 100); g.fillRect(430, 150, 80, 160);
            g.fillStyle = '#b9a477'; g.fillRect(820, 200, 120, 200);
            var tex = new THREE.CanvasTexture(c);
            tex.mapping = THREE.EquirectangularReflectionMapping;
            var pmrem = new THREE.PMREMGenerator(renderer);
            scene.environment = pmrem.fromEquirectangular(tex).texture;
            tex.dispose(); pmrem.dispose();
        })();

        // ----- Cahaya sinematik -----
        scene.add(new THREE.HemisphereLight(0xf4eedc, 0x343b2d, 0.55));
        var key = new THREE.DirectionalLight(0xfff0d0, 1.6); key.position.set(4, 6, 6); scene.add(key);
        var rim = new THREE.DirectionalLight(0xb9a477, 1.8); rim.position.set(-6, 3, -4); scene.add(rim);
        var glow = new THREE.PointLight(0xd6c99f, 1.2, 14); glow.position.set(0, 1, 3); scene.add(glow);

        // ----- Mannequin prosedural -----
        var world = new THREE.Group(); scene.add(world);
        var mannequin = new THREE.Group(); world.add(mannequin);
        var bodyMat = new THREE.MeshStandardMaterial({ color: 0xd6c99f, roughness: 0.5, metalness: 0.05, envMapIntensity: 0.7, side: THREE.DoubleSide });
        var metal = new THREE.MeshStandardMaterial({ color: 0xb9a477, metalness: 1, roughness: 0.22, envMapIntensity: 1.5 });

        var profile = [[0.02, -1.25], [0.38, -1.2], [0.46, -0.9], [0.42, -0.5], [0.3, -0.15], [0.27, 0.0], [0.31, 0.25], [0.4, 0.55],
            [0.42, 0.75], [0.38, 1.0], [0.3, 1.2], [0.2, 1.34], [0.12, 1.42], [0.02, 1.45]]
            .map(function (p) { return new THREE.Vector2(p[0], p[1]); });
        mannequin.add(new THREE.Mesh(new THREE.LatheGeometry(profile, isMobile ? 32 : 56), bodyMat));
        [-1, 1].forEach(function (s) {
            var sh = new THREE.Mesh(new THREE.SphereGeometry(0.14, 24, 16), bodyMat); sh.position.set(s * 0.33, 1.15, 0); sh.scale.set(1, 0.9, 0.9); mannequin.add(sh);
        });
        var neck = new THREE.Mesh(new THREE.CylinderGeometry(0.085, 0.1, 0.4, 24), bodyMat); neck.position.y = 1.62; mannequin.add(neck);
        var head = new THREE.Mesh(new THREE.SphereGeometry(0.17, 32, 24), bodyMat); head.scale.set(0.9, 1.2, 1); head.position.y = 1.98; mannequin.add(head);
        var pole = new THREE.Mesh(new THREE.CylinderGeometry(0.035, 0.035, 2.1, 16), metal); pole.position.y = -2.3; mannequin.add(pole);
        var base = new THREE.Mesh(new THREE.CylinderGeometry(0.62, 0.7, 0.07, 48), metal); base.position.y = -3.35; mannequin.add(base);
        mannequin.scale.setScalar(0.78);
        mannequin.position.y = 0.45;

        // ----- Kain satin olive (pita melingkar, dianimasikan di vertex) -----
        function makeRibbon(color, width, radius, phase, hSeg, wSeg) {
            var H = 5.2;
            var geo = new THREE.PlaneGeometry(width, H, wSeg, hSeg);
            var mat = new THREE.MeshPhysicalMaterial({ color: color, roughness: 0.3, metalness: 0.12, clearcoat: 0.7, clearcoatRoughness: 0.35, side: THREE.DoubleSide, envMapIntensity: 1.3 });
            var mesh = new THREE.Mesh(geo, mat);
            mesh.frustumCulled = false;
            world.add(mesh);
            return { mesh: mesh, geo: geo, base: geo.attributes.position.array.slice(), H: H, radius: radius, phase: phase };
        }
        var ribbons = [
            makeRibbon(0x74785c, 0.85, 1.35, 0, isMobile ? 60 : 110, isMobile ? 8 : 14),
            makeRibbon(0x343b2d, 0.6, 1.05, 2.2, isMobile ? 50 : 90, isMobile ? 6 : 10)
        ];
        function updateRibbon(r, t, s) {
            var pos = r.geo.attributes.position, b = r.base, n = pos.count;
            var rad0 = r.radius * (1.25 - 0.45 * s); // kain makin merapat saat scroll
            for (var i = 0; i < n; i++) {
                var bx = b[i * 3], by = b[i * 3 + 1];
                var v = by / r.H + 0.5;
                var ang = v * Math.PI * 2.6 + t * 0.35 + r.phase + s * 2.4;
                var rad = rad0 * (0.9 + 0.22 * Math.sin(v * 6 + t * 0.5 + r.phase));
                var wr = Math.sin(bx * 8 + v * 16 + t * 1.3) * 0.035;
                var y = by * 0.82 + Math.sin(v * 5 + t * 0.4 + r.phase) * 0.12 + 0.2;
                pos.setXYZ(i, Math.sin(ang) * (rad + wr) + Math.cos(ang) * bx, y, Math.cos(ang) * (rad + wr) - Math.sin(ang) * bx);
            }
            pos.needsUpdate = true;
            r.geo.computeVertexNormals();
        }

        // ----- Elemen champagne melayang -----
        var floaters = new THREE.Group(); world.add(floaters);
        var floatItems = [];
        function addFloater(geo, x, y, z, rs, scale) {
            var m = new THREE.Mesh(geo, metal); m.position.set(x, y, z); m.scale.setScalar(scale || 1);
            m.userData = { x: x, y: y, z: z, rs: rs, off: Math.random() * 6.28 };
            floaters.add(m); floatItems.push(m);
        }
        var ringGeo = new THREE.TorusGeometry(0.55, 0.028, 20, 90);
        addFloater(ringGeo, -1.9, 1.5, 0.4, 0.4, 1.2);
        addFloater(ringGeo, 2.1, -0.6, -0.5, -0.3, 0.8);
        addFloater(ringGeo, 0.2, 2.6, -1.2, 0.5, 1.7);
        var gem = new THREE.IcosahedronGeometry(0.12, 0);
        for (var k = 0; k < (isMobile ? 6 : 12); k++) {
            var a = (k / 12) * Math.PI * 2 + 0.4, r = 1.9 + (k % 3) * 0.45;
            addFloater(gem, Math.cos(a) * r, -1.4 + (k % 5) * 0.8, Math.sin(a) * r * 0.6 - 0.4, 0.6 + (k % 4) * 0.2, 0.7 + (k % 3) * 0.35);
        }
        addFloater(new THREE.SphereGeometry(0.18, 24, 16), 1.6, 2.0, 0.6, 0.2, 1);
        addFloater(new THREE.TorusKnotGeometry(0.22, 0.05, 80, 12), -2.4, -1.4, 0.3, 0.5, 1);

        // ----- State yang dianimasikan oleh scroll -----
        var desk = !isMobile;
        var state = { cx: 0, cy: 1.2, cz: 10.5, lookY: 0.25, rotY: 0, s: 0, mx: desk ? 1.5 : 0, fy: 0, discX: 0, discS: 1 };
        var pointer = { x: 0, y: 0, tx: 0, ty: 0 };
        window.addEventListener('pointermove', function (e) {
            pointer.tx = (e.clientX / window.innerWidth - 0.5); pointer.ty = (e.clientY / window.innerHeight - 0.5);
        }, { passive: true });

        var disc = document.querySelector('#stage .disc');
        var title = document.querySelector('#stage .stage-title');
        // Lingkaran Butter Cream berada di belakang mannequin dan mengikuti posisinya
        gsap.set(disc, { xPercent: -50, yPercent: -50, x: desk ? '14vw' : 0 });

        if (!reduceMotion) {
            var tl = gsap.timeline({ defaults: { ease: 'none' },
                scrollTrigger: { trigger: '#scene-wrap', start: 'top top', end: 'bottom bottom', scrub: 1.2 } });
            // 1) Hero -> Universe: kamera mendekat ke torso, kain merapat
            tl.to(state, { cz: 5.6, cy: 1.5, lookY: 0.9, rotY: 0.9, s: 0.4, mx: desk ? 1.7 : 0, fy: 0.8, duration: 1 }, 0)
              .to(disc, { scale: 1.35, x: desk ? '26vw' : 0, duration: 1 }, 0)
              .to(title, { opacity: 0, yPercent: -25, scale: 1.08, duration: 0.5 }, 0)
            // 2) Universe -> About: sudut pandang samping, mannequin berpindah ke kiri
              .to(state, { cx: desk ? 2.4 : 1.2, cy: 1.1, cz: 6.4, lookY: 0.6, rotY: 2.3, s: 0.8, mx: desk ? -1.7 : 0, fy: 1.6, duration: 1 }, 1)
              .to(disc, { scale: 1.05, x: desk ? '-24vw' : 0, duration: 1 }, 1)
            // 3) About -> keluar: kamera menjauh, elemen dekoratif berpindah
              .to(state, { cx: 0, cy: 2.6, cz: 10, lookY: 0.2, rotY: 3.6, s: 1, mx: 0, fy: 2.4, duration: 1 }, 2)
              .to(disc, { scale: 0.7, x: 0, duration: 1 }, 2);
        } else {
            state.cz = 8;
        }

        // ----- Resize -----
        function resize() {
            var w = window.innerWidth, h = window.innerHeight;
            renderer.setSize(w, h, false);
            camera.aspect = w / h; camera.updateProjectionMatrix();
            desk = w >= 992;
        }
        window.addEventListener('resize', resize);

        // ----- Render loop (hanya aktif selama panggung 3D terlihat) -----
        var active = true;
        ScrollTrigger.create({ trigger: '#scene-wrap', start: 'top bottom', end: 'bottom top',
            onToggle: function (self) { active = self.isActive; } });
        document.addEventListener('visibilitychange', function () { if (!document.hidden) clock.getDelta(); });

        var clock = new THREE.Clock();
        var elapsed = 0;
        var frame = 0;
        function loop() {
            requestAnimationFrame(loop);
            if (!active || document.hidden) return;
            var dt = Math.min(clock.getDelta(), 0.05);
            elapsed += dt;
            frame++;

            pointer.x += (pointer.tx - pointer.x) * 0.05; pointer.y += (pointer.ty - pointer.y) * 0.05;

            world.position.x = state.mx;
            mannequin.rotation.y = state.rotY + Math.sin(elapsed * 0.5) * 0.12;
            floaters.rotation.y = state.fy * 0.6 + elapsed * 0.05;

            camera.position.set(state.cx + pointer.x * 0.6, state.cy - pointer.y * 0.35, state.cz);
            camera.lookAt(state.mx * 0.3, state.lookY, 0);

            // Kain: perbarui vertex setiap frame (ringan: ~3 ribu vertex)
            if (!reduceMotion || frame === 1) {
                for (var i = 0; i < ribbons.length; i++) updateRibbon(ribbons[i], elapsed, state.s);
            }

            for (var j = 0; j < floatItems.length; j++) {
                var m = floatItems[j], d = m.userData;
                m.position.y = d.y + Math.sin(elapsed * 0.8 + d.off) * 0.18;
                m.rotation.x += 0.004 * d.rs; m.rotation.y += 0.006 * d.rs;
            }
            glow.position.x = Math.sin(elapsed * 0.4) * 2;

            renderer.render(scene, camera);
        }
        loop();
    }
})();
