<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pikir Sebelum Posting — Oversharing Filter (Mini PBL)</title>
    <link rel="stylesheet" href="{{ asset('css/game.css') }}">
</head>
<body>
<div id="game">
    <img id="bg" src="{{ asset('assets/latar/judul.png') }}" alt="">
    <canvas id="fx" width="240" height="135"></canvas>

    <div id="menus">
        <img id="shade" src="{{ asset('assets/monster/1_lidah_tinta.png') }}" alt="">
        <img id="hero" src="{{ asset('assets/tubuh/tudung.png') }}" alt="Naya">
    </div>

    <div class="screen" id="page"></div>
</div>

<script src="{{ asset('js/game-assets.js') }}"></script>
<script>
    const setScene = window.initPixelFx('judul');
    window.initParallax();
    const pageEl = document.getElementById('page');
    const menusEl = document.getElementById('menus');
    let storyTimer = null;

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

    function soundLabel() {
        return window.Sfx.isMuted() ? 'Suara: OFF' : 'Suara: ON';
    }

    function renderTitle() {
        stopTypewriter();
        setScene('judul');
        menusEl.hidden = false;
        pageEl.style.cssText = 'align-items:flex-start;text-align:left;padding-left:7vw';
        pageEl.innerHTML = `
            <h1>Pikir<br>Sebelum<br>Posting</h1>
            <p class="muted">Labirin di dalam kepala Naya &bull; Oversharing Filter</p>
            <div class="menu">
                <button type="button" class="main" id="btnStart">Masuki labirin</button>
                <button type="button" id="btnStages">Daftar stage</button>
                <button type="button" id="btnHow">Cara bermain</button>
                <button type="button" id="btnGallery">Galeri</button>
                <button type="button" id="btnSfx">${soundLabel()}</button>
            </div>
        `;

        document.getElementById('btnStart').onclick = () => {
            window.Sfx.play('good');
            window.spawnFxBurst('#c0405a', 22, 0.25, 0.55);
            window.MiniGame.resetProgress();
            window.location.href = ONBOARDING_URL;
        };
        document.getElementById('btnStages').onclick = () => { window.Sfx.play('click'); renderStages(); };
        document.getElementById('btnHow').onclick = () => { window.Sfx.play('click'); renderHow(); };
        document.getElementById('btnGallery').onclick = () => { window.Sfx.play('click'); renderGallery(); };
        document.getElementById('btnSfx').onclick = (e) => {
            window.Sfx.toggle();
            e.currentTarget.textContent = soundLabel();
        };
    }

    function renderStory(index) {
        menusEl.hidden = true;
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

    renderTitle();
    if (AUTO_START_STORY) {
        window.MiniGame.resetProgress();
        renderStory(0);
    }
</script>
</body>
</html>
