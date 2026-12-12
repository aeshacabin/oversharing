<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OVER/SHARE — Labirin di Dalam Kepala Naya</title>
    <link rel="stylesheet" href="{{ asset('css/game.css') }}">
    <style>
        /* Scanline & vignette sinematik */
        .crt-overlay {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 15;
            background:
                radial-gradient(circle at 52% 48%, transparent 40%, rgba(2, 1, 6, 0.72) 100%),
                repeating-linear-gradient(
                    to bottom,
                    rgba(0, 0, 0, 0) 0px,
                    rgba(0, 0, 0, 0) 2px,
                    rgba(0, 0, 0, 0.22) 3px,
                    rgba(0, 0, 0, 0.22) 4px
                );
        }

        /* Kedipan bayangan halus saat pergantian */
        .horror-flash {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 16;
            opacity: 0;
            background: radial-gradient(circle at 22% 52%, rgba(192, 64, 90, 0.28), rgba(0, 0, 0, 0.72));
        }

        .horror-flash.active {
            animation: shadowShiftFlash 0.36s steps(3) forwards;
        }

        @keyframes shadowShiftFlash {
            0% { opacity: 0.65; }
            50% { opacity: 0.2; }
            100% { opacity: 0; }
        }

        /* Partikel kunang-kunang / abu cahaya melayang ke atas */
        #emberCanvas {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 3;
            image-rendering: pixelated;
        }

        /* Naya berdiri di depan kawanan bayangan */
        #hero {
            right: auto;
            left: 20%;
            bottom: 5%;
            height: 67%;
            z-index: 4;
            pointer-events: auto;
            cursor: pointer;
            filter: drop-shadow(0 6px 14px rgba(0, 0, 0, 0.95));
            transition: filter .25s ease;
        }

        #hero.pose-swap {
            animation: nayaSwap 0.38s steps(3);
        }

        @keyframes nayaSwap {
            0% { opacity: 0.45; transform: translateX(6px) scale(0.99); filter: brightness(0.65); }
            60% { opacity: 0.9; transform: translateX(-2px); filter: brightness(1.15); }
            100% { opacity: 1; transform: translateX(0) scale(1); filter: brightness(1); }
        }

        /* Pendar cahaya lentera / layar ponsel Naya */
        .prop-glow {
            position: absolute;
            left: 23%;
            bottom: 24%;
            width: 195px;
            height: 195px;
            border-radius: 50%;
            pointer-events: none;
            z-index: 3;
            background: radial-gradient(circle, rgba(255, 200, 110, 0.28) 0%, rgba(255, 165, 75, 0.08) 45%, transparent 72%);
            animation: glowPulse 3.2s ease-in-out infinite;
            transition: background .35s ease;
        }

        .prop-glow.phone-mode {
            background: radial-gradient(circle, rgba(140, 195, 255, 0.32) 0%, rgba(110, 165, 255, 0.09) 45%, transparent 72%);
        }

        .prop-glow.dim-mode {
            background: radial-gradient(circle, rgba(192, 64, 90, 0.16) 0%, transparent 65%);
        }

        @keyframes glowPulse {
            0%, 100% { transform: scale(1); opacity: 0.85; }
            50% { transform: scale(1.12); opacity: 1; }
        }

        /* Formasi 4 Monster */
        .lurk-monster {
            position: absolute;
            bottom: 4%;
            pointer-events: auto;
            cursor: pointer;
            transition: left 0.48s cubic-bezier(0.22, 1, 0.36, 1),
                        bottom 0.48s cubic-bezier(0.22, 1, 0.36, 1),
                        height 0.48s cubic-bezier(0.22, 1, 0.36, 1),
                        opacity 0.4s ease,
                        filter 0.4s ease;
        }

        /* Siluet gelap misterius di latar dengan ritme melayang beda-beda */
        .lurk-monster.lurking {
            opacity: 0.34;
            height: 62%;
            bottom: 12%;
            z-index: 1;
            filter: brightness(0.18) contrast(1.4) drop-shadow(0 0 10px #000);
        }

        .lurk-monster.lurking:hover {
            opacity: 0.58;
            filter: brightness(0.45) drop-shadow(0 0 12px rgba(192, 64, 90, 0.5));
        }

        .lurk-monster.slot-0 { left: -2%; animation: float 6.2s ease-in-out infinite; }
        .lurk-monster.slot-1 { left: 10%; animation: float 7.4s ease-in-out infinite reverse; }
        .lurk-monster.slot-2 { left: 26%; animation: float 5.8s ease-in-out infinite; }
        .lurk-monster.slot-3 { left: 36%; animation: float 8.1s ease-in-out infinite reverse; }

        /* Monster aktif: maju paling depan tepat di belakang Naya */
        .lurk-monster.active-front {
            left: 2% !important;
            bottom: 1% !important;
            height: 91% !important;
            opacity: 0.85;
            z-index: 2;
            filter: brightness(1) drop-shadow(0 0 22px rgba(0, 0, 0, 0.98));
            animation: shadePulse 5.2s ease-in-out infinite !important;
        }

        /* Top bar minimal */
        .top-hud {
            position: fixed;
            top: 20px;
            left: 26px;
            z-index: 20;
        }

        .sfx-corner {
            background: rgba(10, 8, 18, 0.88);
            border: 2px solid var(--line);
            padding: 6px 12px;
            font-size: 13px;
            color: var(--ink);
        }

        #page.title-mode {
            pointer-events: none;
            z-index: 5;
        }
        #page.title-mode .console-wrap {
            pointer-events: auto;
        }

        /* Desain UI Kanan: Ramping & Bersih */
        .console-wrap {
            width: min(520px, 100%);
            display: flex;
            flex-direction: column;
            gap: 26px;
            position: relative;
        }

        .hero-header {
            display: flex;
            flex-direction: column;
            gap: 12px;
            padding: 14px 16px;
            border-radius: 4px;
            background: radial-gradient(ellipse at 45% 45%, rgba(6, 5, 12, 0.78) 0%, rgba(6, 5, 12, 0.4) 65%, transparent 100%);
        }

        .eyebrow {
            display: inline-block;
            width: fit-content;
            font-size: 13px;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            color: #ff7a95;
            font-weight: 700;
            background: rgba(8, 6, 14, 0.88);
            padding: 4px 10px;
            border-left: 3px solid #ff5678;
            text-shadow: 2px 2px 0 #000;
        }

        .hero-title {
            font-size: clamp(44px, 5.8vw, 76px);
            line-height: 0.95;
            letter-spacing: 0.04em;
            white-space: nowrap;
            color: #ffffff;
            text-shadow:
                -3px -3px 0 #05040a,
                 3px -3px 0 #05040a,
                -3px  3px 0 #05040a,
                 3px  3px 0 #05040a,
                 0px  6px 0 #05040a,
                 6px  6px 0 #05040a,
                 0 0 26px rgba(0, 0, 0, 0.95);
        }

        .hero-title .slash {
            color: #ff4769;
            display: inline-block;
            animation: glitchSkew 3.5s infinite steps(2);
        }

        .hero-title .share-word {
            color: #d6ddf2;
        }

        .subtitle {
            font-size: 16px;
            color: #f2effa;
            line-height: 1.55;
            max-width: 470px;
            background: rgba(8, 7, 15, 0.86);
            border-left: 3px solid var(--line);
            padding: 10px 14px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.7);
            text-shadow: 1px 1px 0 #000;
        }

        .action-area {
            display: flex;
            flex-direction: column;
            gap: 12px;
            padding: 0 16px;
        }

        .btn-enter {
            width: 100%;
            justify-content: space-between;
            padding: 16px 22px;
            font-size: 20px;
            background: #61192e;
            border: 2px solid #ff5c7c;
            color: #fff;
            letter-spacing: 0.04em;
            box-shadow: 0 0 0 2px #000, 0 8px 26px rgba(192, 64, 90, 0.55);
        }

        .btn-enter:hover {
            background: #7d203b;
            border-color: #ff94a8;
        }

        .sub-nav {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }

        .sub-btn {
            background: rgba(16, 13, 28, 0.92);
            border: 2px solid #58507a;
            padding: 11px 10px;
            font-size: 14px;
            color: #ebe7f7;
            justify-content: center;
        }

        .sub-btn:hover {
            border-color: #fff;
            color: #fff;
            background: #231d3b;
        }

        @keyframes glitchSkew {
            0%, 92%, 100% { transform: skewX(0deg); }
            94% { transform: skewX(-12deg); text-shadow: 2px 0 #8fbfae; }
            96% { transform: skewX(10deg); text-shadow: -2px 0 #c0405a; }
        }

        @media (max-width: 800px) {
            #hero { left: 10%; height: 34%; }
            .lurk-monster.active-front { left: -2% !important; height: 46% !important; }
            .lurk-monster.lurking { height: 32%; }
            .prop-glow { left: 8%; bottom: 12%; width: 120px; height: 120px; }
            .hero-title { white-space: normal; }
            .sub-nav { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div id="game">
    <img id="bg" src="{{ asset('assets/latar/judul.png') }}" alt="">
    <canvas id="fx" width="240" height="135"></canvas>
    <canvas id="emberCanvas" width="320" height="180"></canvas>
    <div class="crt-overlay"></div>
    <div class="horror-flash" id="horrorFlash"></div>

    <div class="top-hud">
        <button type="button" class="sfx-corner" id="btnSfxCorner">SFX: ON</button>
    </div>

    <div id="menus">
        <div class="prop-glow" id="propGlow"></div>
        <img class="lurk-monster slot-0 active-front" data-idx="0" src="{{ asset('assets/monster/1_lidah_tinta.png') }}" alt="Lidah Tinta">
        <img class="lurk-monster slot-1 lurking" data-idx="1" src="{{ asset('assets/monster/2_si_dua_mulut.png') }}" alt="Si Dua Mulut">
        <img class="lurk-monster slot-2 lurking" data-idx="2" src="{{ asset('assets/monster/3_mata_pengintai.png') }}" alt="Mata Pengintai">
        <img class="lurk-monster slot-3 lurking" data-idx="3" src="{{ asset('assets/monster/4_gema.png') }}" alt="Gema">

        <img id="hero" src="{{ asset('assets/tubuh/lentera.png') }}" alt="Naya">
    </div>

    <div class="screen" id="page"></div>
</div>

<script src="{{ asset('js/game-assets.js') }}"></script>
<script>
    const setScene = window.initPixelFx('judul');
    window.initParallax();
    const pageEl = document.getElementById('page');
    const menusEl = document.getElementById('menus');
    const heroEl = document.getElementById('hero');
    const glowEl = document.getElementById('propGlow');
    const flashEl = document.getElementById('horrorFlash');
    const sfxBtn = document.getElementById('btnSfxCorner');
    const monsterEls = Array.from(document.querySelectorAll('.lurk-monster'));

    const NAYA_STATES = [
        { naya: "{{ asset('assets/tubuh/lentera.png') }}", glow: 'lantern', col: '#ffd280', burst: '#c0405a' },
        { naya: "{{ asset('assets/tubuh/ponsel.png') }}",  glow: 'phone',   col: '#96e6c8', burst: '#8fbfae' },
        { naya: "{{ asset('assets/tubuh/ponsel.png') }}",  glow: 'phone',   col: '#b8dcff', burst: '#eef6ff' },
        { naya: "{{ asset('assets/tubuh/terpuruk.png') }}",glow: 'dim',     col: '#c4aef8', burst: '#b49cf0' }
    ];

    let activeMonsterIdx = 0;
    let lastShiftTime = 0;
    let storyTimer = null;

    function bringMonsterForward(idx, withEffect = true) {
        const now = performance.now();
        if (withEffect && now - lastShiftTime < 220) return;
        lastShiftTime = now;

        activeMonsterIdx = (idx + monsterEls.length) % monsterEls.length;
        const st = NAYA_STATES[activeMonsterIdx];

        monsterEls.forEach((el, i) => {
            if (i === activeMonsterIdx) {
                el.classList.remove('lurking');
                el.classList.add('active-front');
            } else {
                el.classList.remove('active-front');
                el.classList.add('lurking');
            }
        });

        heroEl.src = st.naya;
        glowEl.classList.remove('phone-mode', 'dim-mode');
        if (st.glow === 'phone') glowEl.classList.add('phone-mode');
        if (st.glow === 'dim') glowEl.classList.add('dim-mode');

        if (!withEffect) return;

        flashEl.classList.remove('active');
        heroEl.classList.remove('pose-swap');
        void flashEl.offsetWidth;

        flashEl.classList.add('active');
        heroEl.classList.add('pose-swap');
        window.Sfx.play('click');
        window.spawnFxBurst(st.burst, 16, 0.16, 0.50);
    }

    monsterEls.forEach((el, i) => {
        el.onclick = () => {
            if (i === activeMonsterIdx) {
                bringMonsterForward(activeMonsterIdx + 1, true);
            } else {
                bringMonsterForward(i, true);
            }
        };
    });
    heroEl.onclick = () => bringMonsterForward(activeMonsterIdx + 1, true);

    // Partikel kunang-kunang / abu cahaya pixel yang naik dari bawah ke langit atas
    (function initFloatingEmbers() {
        const ec = document.getElementById('emberCanvas');
        if (!ec) return;
        const ctx = ec.getContext('2d');
        const W = ec.width, H = ec.height;

        const embers = Array.from({ length: 34 }, (_, i) => ({
            x: (i * 19.3) % W,
            y: (i * 11.7) % H,
            vy: 0.12 + (i % 4) * 0.06,
            swayAmp: 0.18 + (i % 3) * 0.1,
            phase: i * 0.85,
            size: i % 6 === 0 ? 2 : 1,
            baseAlpha: 0.25 + (i % 4) * 0.14
        }));

        let t = 0;
        function drawEmbers() {
            t += 0.04;
            ctx.clearRect(0, 0, W, H);
            const activeColor = NAYA_STATES[activeMonsterIdx].col;

            for (const p of embers) {
                p.y -= p.vy;
                p.x += Math.sin(t + p.phase) * p.swayAmp;

                if (p.y < -4) {
                    p.y = H + 4;
                    p.x = (p.x + 53) % W;
                }
                if (p.x < 0) p.x += W;
                if (p.x > W) p.x -= W;

                const flicker = 0.55 + 0.45 * Math.sin(t * 1.8 + p.phase);
                ctx.globalAlpha = p.baseAlpha * flicker;
                ctx.fillStyle = activeColor;
                ctx.fillRect(Math.round(p.x), Math.round(p.y), p.size, p.size);

                if (p.size === 2) {
                    ctx.globalAlpha = p.baseAlpha * flicker * 0.28;
                    ctx.fillRect(Math.round(p.x) - 1, Math.round(p.y), 4, 2);
                }
            }
            ctx.globalAlpha = 1;

            if (!window.matchMedia('(prefers-reduced-motion:reduce)').matches) {
                requestAnimationFrame(drawEmbers);
            }
        }
        drawEmbers();
    })();

    const STAGE_URLS = {
        1: @json(route('stage.show', 1)),
        2: @json(route('stage.show', 2)),
        3: @json(route('stage.show', 3)),
        4: @json(route('stage.show', 4))
    };
    const ONBOARDING_URL = @json(route('onboarding.category'));
    const AUTO_START_STORY = @json((bool) session('start_story', false));

    const STORY = [
        ['01_trauma_awal', 'Dulu, setiap kali kesepian, Naya menumpahkan segalanya ke ruang publik: suasana hati, lokasi, konflik keluarga, rahasia.'],
        ['02_menangis_kilas_balik', 'Satu unggahan yang terlalu terbuka memicu kejaran, fitnah, dan pengkhianatan.'],
        ['03_takut_panik', 'Kini setiap godaan untuk bercerita tanpa batas menjelma monster.'],
        ['12_melawan', 'Empat monster menunggu di dalam labirin. Kali ini Naya memilih melawan.']
    ];

    function updateSfxBtn() {
        sfxBtn.textContent = window.Sfx.isMuted() ? 'SFX: OFF' : 'SFX: ON';
    }

    sfxBtn.onclick = () => {
        window.Sfx.toggle();
        updateSfxBtn();
    };

    function stopTypewriter() {
        if (storyTimer) {
            clearInterval(storyTimer);
            storyTimer = null;
        }
    }

    function typeInto(el, fullText) {
        stopTypewriter();
        if (!el) return;
        if (window.matchMedia('(prefers-reduced-motion:reduce)').matches) {
            el.textContent = fullText;
            return;
        }
        el.textContent = '';
        el.classList.add('typing');
        let idx = 0;
        storyTimer = setInterval(() => {
            idx++;
            el.textContent = fullText.slice(0, idx);
            if (idx % 2 === 0) window.Sfx.play('type');
            if (idx >= fullText.length) {
                stopTypewriter();
                el.classList.remove('typing');
            }
        }, 22);
    }

    function renderTitle() {
        stopTypewriter();
        setScene('judul');
        menusEl.hidden = false;
        pageEl.classList.add('title-mode');
        pageEl.style.cssText = 'align-items:flex-end;justify-content:center;text-align:left;padding-right:6vw';
        pageEl.innerHTML = `
            <div class="console-wrap">
                <div class="hero-header">
                    <span class="eyebrow">Pikir Sebelum Posting</span>
                    <h1 class="hero-title">OVER<span class="slash">/</span><span class="share-word">SHARE</span></h1>
                    <p class="subtitle">Labirin di dalam kepala Naya. Saring setiap kata sebelum jejak digitalmu menjelma monster.</p>
                </div>

                <div class="action-area">
                    <button type="button" class="main btn-enter" id="btnStart">
                        <span>MASUKI LABIRIN</span>
                        <span>[ ENTER &rarr; ]</span>
                    </button>
                    <div class="sub-nav">
                        <button type="button" class="sub-btn" id="btnStages">Daftar Stage</button>
                        <button type="button" class="sub-btn" id="btnHow">Cara Bermain</button>
                        <button type="button" class="sub-btn" id="btnGallery">Galeri</button>
                    </div>
                </div>
            </div>
        `;

        bringMonsterForward(activeMonsterIdx, false);

        ['btnStart', 'btnStages', 'btnHow', 'btnGallery'].forEach((id) => {
            const btn = document.getElementById(id);
            btn.onmouseenter = () => bringMonsterForward(activeMonsterIdx + 1, true);
        });

        document.getElementById('btnStart').onclick = () => {
            window.Sfx.play('good');
            window.spawnFxBurst('#c0405a', 22, 0.72, 0.55);
            window.MiniGame.resetProgress();
            window.location.href = ONBOARDING_URL;
        };
        document.getElementById('btnStages').onclick = () => { window.Sfx.play('click'); renderStages(); };
        document.getElementById('btnHow').onclick = () => { window.Sfx.play('click'); renderHow(); };
        document.getElementById('btnGallery').onclick = () => { window.Sfx.play('click'); renderGallery(); };
    }

    function renderStory(index) {
        menusEl.hidden = true;
        pageEl.classList.remove('title-mode');
        setScene(index === 1 || index === 2 ? 'luka' : 'judul');
        pageEl.style.cssText = '';
        pageEl.innerHTML = `
            <div class="box card">
                <img src="${window.GAME_ASSETS.ch[STORY[index][0]]}" alt="Naya" style="width:min(256px,60vw)">
                <p id="storyText" style="min-height:3em"></p>
                <div class="row">
                    <a class="btn" href="${STAGE_URLS[1]}">Lewati</a>
                    <button type="button" class="main" id="btnNextStory">Lanjut</button>
                </div>
            </div>
        `;
        const storyTextEl = document.getElementById('storyText');
        typeInto(storyTextEl, STORY[index][1]);
        storyTextEl.onclick = () => {
            stopTypewriter();
            storyTextEl.classList.remove('typing');
            storyTextEl.textContent = STORY[index][1];
        };

        document.getElementById('btnNextStory').onclick = () => {
            window.Sfx.play('click');
            if (index < STORY.length - 1) {
                renderStory(index + 1);
            } else {
                window.location.href = STAGE_URLS[1];
            }
        };
    }

    function renderStages() {
        menusEl.hidden = true;
        pageEl.classList.remove('title-mode');
        setScene('judul');
        pageEl.style.cssText = '';
        pageEl.innerHTML = `
            <div class="box card">
                <h2>Pilih Stage Labirin</h2>
                <p class="muted">Klik salah satu stage untuk langsung mencoba atau lanjutkan dari awal.</p>
                <div class="stage-grid">
                    <a class="stage-link" href="${STAGE_URLS[1]}">
                        <span class="muted">Stage 1 &bull; Lidah Tinta</span>
                        <strong>Coret Kata Yang Sensitif</strong>
                    </a>
                    <a class="stage-link" href="${STAGE_URLS[2]}">
                        <span class="muted">Stage 2 &bull; Si Dua Mulut</span>
                        <strong>Pilih Kata Yang Aman</strong>
                    </a>
                    <a class="stage-link" href="${STAGE_URLS[3]}">
                        <span class="muted">Stage 3 &bull; Mata Pengintai</span>
                        <strong>Periksa Ulang Postingan</strong>
                    </a>
                    <a class="stage-link" href="${STAGE_URLS[4]}">
                        <span class="muted">Stage 4 &bull; Gema</span>
                        <strong>Suaramu Ceritamu</strong>
                    </a>
                </div>
                <div class="row">
                    <button type="button" class="main" id="btnBack">Kembali</button>
                </div>
            </div>
        `;
        document.getElementById('btnBack').onclick = () => { window.Sfx.play('click'); renderTitle(); };
    }

    function renderHow() {
        menusEl.hidden = true;
        pageEl.classList.remove('title-mode');
        setScene('judul');
        pageEl.style.cssText = '';
        pageEl.innerHTML = `
            <div class="box card">
                <h2>Cara bermain</h2>
                <p>
                    Stage 1: coret kalimat yang sensitif.<br>
                    Stage 2: pilih kata yang aman lewat 2 pop-up opsi.<br>
                    Stage 3: periksa ulang tiga postingan.<br>
                    Stage 4: bungkam audio yang oversharing.
                </p>
                <p class="muted">Jawaban kurang tepat mengisi bar Luka lama. Semua nama dan data di game ini rekaan.</p>
                <button type="button" class="main" id="btnBack">Kembali</button>
            </div>
        `;
        document.getElementById('btnBack').onclick = () => { window.Sfx.play('click'); renderTitle(); };
    }

    function renderGallery() {
        menusEl.hidden = true;
        pageEl.classList.remove('title-mode');
        setScene('judul');
        pageEl.style.cssText = 'justify-content:flex-start';
        const formatGroup = (obj, prefix) => Object.entries(obj)
            .map(([k, v]) => `<figure><img src="${v}" alt=""><figcaption>${prefix}${k.replace(/^\d+_/, '').replace(/_/g, ' ')}</figcaption></figure>`)
            .join('');

        pageEl.innerHTML = `
            <h2>Galeri</h2>
            <div class="gal">
                ${formatGroup(window.GAME_ASSETS.ch, '')}
                ${formatGroup(window.GAME_ASSETS.body, 'tubuh ')}
                ${formatGroup(window.GAME_ASSETS.mon, '')}
                ${formatGroup(window.GAME_ASSETS.bg, 'latar ')}
            </div>
            <button type="button" class="main" id="btnBack">Kembali</button>
        `;
        document.getElementById('btnBack').onclick = () => { window.Sfx.play('click'); renderTitle(); };
    }

    updateSfxBtn();
    renderTitle();
    if (AUTO_START_STORY) {
        window.MiniGame.resetProgress();
        renderStory(0);
    }
</script>
</body>
</html>