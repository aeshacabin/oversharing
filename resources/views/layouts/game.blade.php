@php
    $stageNum = $currentStage ?? 1;
    $monsters = [
        1 => ['key' => '1_lidah_tinta_v2', 'name' => 'Lidah Tinta', 'bg' => 'tinta', 'tagline' => 'Ia ingin kamu menumpahkan semuanya.'],
        2 => ['key' => '2_si_dua_mulut_v2', 'name' => 'Si Dua Mulut', 'bg' => 'topeng', 'tagline' => 'Wajah ramahnya menyembunyikan kata yang berbahaya.'],
        3 => ['key' => '3_mata_pengintai_v2', 'name' => 'Mata Pengintai', 'bg' => 'mata', 'tagline' => 'Ia membaca foto, lokasi, dan jammu.'],
        4 => ['key' => '4_gema', 'name' => 'Gema', 'bg' => 'gema', 'tagline' => 'Sekali terdengar, tidak bisa ditarik lagi.'],
    ];
    $mon = $monsters[$stageNum] ?? $monsters[1];
    $isResultPage = request()->routeIs('game.result');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Pikir Sebelum Posting — Oversharing Filter')</title>
    <link rel="stylesheet" href="{{ asset('css/game.css') }}">
    <style>
        .intro-stage1-wrap {
            width: min(720px, 94vw);
            position: relative;
            z-index: 5;
            animation: cardIn .24s cubic-bezier(.16, 1, .3, 1);
        }

        .intro-stage1-box {
            background: rgba(8, 6, 14, 0.96);
            color: #ebe7f7;
            padding: 22px 24px 20px;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .intro-stage1-body {
            display: grid;
            grid-template-columns: 220px minmax(0, 1fr);
            gap: 22px;
            align-items: center;
            text-align: left;
        }

        .intro-mon-frame {
            position: relative;
            width: 100%;
            aspect-ratio: 1 / 1;
            background: radial-gradient(circle at 50% 52%, rgba(192, 64, 90, 0.22) 0%, #090710 72%);
            border: 2px solid #58507a;
            box-shadow: 0 0 0 2px #000, 0 8px 20px rgba(0, 0, 0, 0.85);
            display: grid;
            place-items: center;
            padding: 12px;
            overflow: hidden;
        }

        .intro-mon-frame img,
        .intro-mon-frame canvas {
            width: 100%;
            height: 100%;
            object-fit: contain;
            image-rendering: pixelated;
            image-rendering: crisp-edges;
            filter: drop-shadow(0 6px 14px rgba(0, 0, 0, 0.95));
            animation: introMonFloat 4.2s ease-in-out infinite;
        }

        @keyframes introMonFloat {
            0%, 100% { transform: translateY(0) scale(1); }
            50%      { transform: translateY(-5px) scale(1.02); }
        }

        .intro-info-col {
            display: flex;
            flex-direction: column;
            gap: 10px;
            min-width: 0;
        }

        .intro-kicker {
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: #ff9eb1;
        }

        .intro-mon-name {
            margin: 0;
            font-size: clamp(24px, 3.6vw, 34px);
            line-height: 1.08;
            color: #ffffff;
            text-shadow: 3px 3px 0 #000;
        }

        .intro-tagline {
            font-size: 16px;
            line-height: 1.55;
            color: #e2dcf0;
            text-shadow: 1px 1px 0 #000;
        }

        .intro-stage1-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding-top: 14px;
            border-top: 1px solid rgba(174, 180, 204, 0.22);
        }

        .intro-back-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #0d0a16;
            color: #e2dcf0;
            border: 2px solid #7d7594;
            padding: 9px 15px;
            font: inherit;
            font-size: 14px;
            box-shadow: 0 0 0 2px #000;
            text-decoration: none;
            transition: background .15s ease, border-color .15s ease, color .15s ease, transform .12s ease;
        }

        .intro-back-btn:hover,
        .intro-back-btn:focus-visible {
            background: #231b38;
            border-color: #ffffff;
            color: #ffffff;
            transform: translateY(-1px);
            outline: none;
        }

        .intro-hadapi-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #61192e;
            color: #ffffff;
            border: 2px solid #ff5c7c;
            padding: 10px 22px;
            font: inherit;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.05em;
            box-shadow: 0 0 0 2px #000, 0 0 14px rgba(255, 92, 124, 0.3);
            cursor: pointer;
            transition: background .15s ease, border-color .15s ease, transform .12s ease, box-shadow .15s ease;
        }

        .intro-hadapi-btn:hover,
        .intro-hadapi-btn:focus-visible {
            background: #872340;
            border-color: #ff9eb1;
            transform: translateY(-2px);
            box-shadow: 0 0 0 2px #000, 0 4px 0 #000, 0 0 22px rgba(255, 92, 124, 0.55);
            outline: none;
        }

        .intro-hadapi-btn .btn-arrow {
            display: inline-block;
            transition: transform .18s ease;
        }

        .intro-hadapi-btn:hover .btn-arrow {
            transform: translateX(4px);
        }

        @media (max-width: 640px) {
            .intro-stage1-box {
                padding: 16px;
            }

            .intro-stage1-body {
                grid-template-columns: 1fr;
                gap: 14px;
                text-align: center;
            }

            .intro-mon-frame {
                width: min(190px, 56vw);
                margin: 0 auto;
            }

            .intro-stage1-actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .intro-back-btn,
            .intro-hadapi-btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
    @yield('styles')
</head>
<body>
<svg class="svg-filters" width="0" height="0" style="position:absolute;width:0;height:0;overflow:hidden" aria-hidden="true">
    <defs>
        <filter id="omori-turb-0">
            <feTurbulence type="fractalNoise" baseFrequency="0.032" numOctaves="2" seed="1" result="noise"/>
            <feDisplacementMap in="SourceGraphic" in2="noise" scale="1.7" xChannelSelector="R" yChannelSelector="G"/>
        </filter>
        <filter id="omori-turb-1">
            <feTurbulence type="fractalNoise" baseFrequency="0.032" numOctaves="2" seed="2" result="noise"/>
            <feDisplacementMap in="SourceGraphic" in2="noise" scale="1.7" xChannelSelector="R" yChannelSelector="G"/>
        </filter>
        <filter id="omori-turb-2">
            <feTurbulence type="fractalNoise" baseFrequency="0.032" numOctaves="2" seed="3" result="noise"/>
            <feDisplacementMap in="SourceGraphic" in2="noise" scale="1.7" xChannelSelector="R" yChannelSelector="G"/>
        </filter>
        <filter id="omori-turb-heavy-0">
            <feTurbulence type="fractalNoise" baseFrequency="0.038" numOctaves="2" seed="4" result="noise"/>
            <feDisplacementMap in="SourceGraphic" in2="noise" scale="2.6" xChannelSelector="R" yChannelSelector="G"/>
        </filter>
        <filter id="omori-turb-heavy-1">
            <feTurbulence type="fractalNoise" baseFrequency="0.038" numOctaves="2" seed="5" result="noise"/>
            <feDisplacementMap in="SourceGraphic" in2="noise" scale="2.6" xChannelSelector="R" yChannelSelector="G"/>
        </filter>
        <filter id="omori-turb-heavy-2">
            <feTurbulence type="fractalNoise" baseFrequency="0.038" numOctaves="2" seed="6" result="noise"/>
            <feDisplacementMap in="SourceGraphic" in2="noise" scale="2.6" xChannelSelector="R" yChannelSelector="G"/>
        </filter>
    </defs>
</svg>
<div id="game">
    <img id="bg" src="{{ asset('assets/latar/' . ($isResultPage ? 'fajar' : $mon['bg']) . '.png') }}" alt="">
    <canvas id="fx" width="240" height="135"></canvas>

    @hasSection('fullpage')
        <div class="screen" id="page">
            @yield('fullpage')
        </div>
    @else
        <!-- Intro Monster Card -->
        <div class="screen" id="stageIntro">
            <div class="intro-stage1-wrap" role="region" aria-label="Intro Stage {{ $stageNum }}">
                <div class="omori-nameplate sketch-frame">STAGE {{ $stageNum }} / 4</div>
                <div class="omori-chatbox sketch-frame intro-stage1-box">
                    <div class="intro-stage1-body">
                        <div class="intro-mon-frame">
                            @hasSection('intro_monster')
                                @yield('intro_monster')
                            @else
                                <img src="{{ asset('assets/monster/' . $mon['key'] . '.png') }}" alt="Monster {{ $mon['name'] }}">
                            @endif
                        </div>
                        <div class="intro-info-col">
                            <span class="intro-kicker">Bayangan Menunggu</span>
                            <h2 class="intro-mon-name">{{ $mon['name'] }}</h2>
                            <p class="intro-tagline" id="stageIntroTagline" data-fulltext="“{{ $mon['tagline'] }}”" style="min-height:2.4em"></p>
                        </div>
                    </div>

                    <div class="intro-stage1-actions">
                        <a class="intro-back-btn" href="{{ route('welcome') }}">
                            <span aria-hidden="true">&larr;</span>
                            <span>Menu utama</span>
                        </a>
                        <button type="button" class="intro-hadapi-btn" id="hadapiBtn">
                            <span>Hadapi</span>
                            <span class="btn-arrow" aria-hidden="true">&rarr;</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Play Grid -->
        @hasSection('custom_stage')
            <div id="play" class="omori-stage" hidden>
                @yield('custom_stage')
            </div>
        @else
            <div id="play" hidden>
                <div id="hud" class="box">
                    <div class="hud-group">
                        <span>
                            Stage
                            <span id="slots">
                                @for ($i = 1; $i <= 4; $i++)
                                    <a href="{{ route('stage.show', $i) }}"
                                       class="slot {{ $i === $stageNum ? 'now' : '' }}"
                                       data-stage="{{ $i }}"
                                       title="Stage {{ $i }}">{{ $i }}</a>
                                @endfor
                            </span>
                        </span>
                        <span>Luka lama <span class="meter" id="luka"></span></span>
                        <span>Skor <strong id="hudTotalScore">0</strong></span>
                    </div>
                    <div class="row">
                        <button type="button" id="sfxBtn" style="padding:6px 10px;font-size:14px">Suara: ON</button>
                        <button type="button" id="pauseBtn">Jeda</button>
                    </div>
                </div>

                <div id="world">
                    <div id="mname" class="box">{{ $mon['name'] }}</div>
                    <img id="mon" src="{{ asset('assets/monster/' . $mon['key'] . '.png') }}" alt="Monster {{ $mon['name'] }}" title="Klik untuk melihat bisikan monster">
                    <img id="ch" src="{{ asset('assets/tubuh/berdiri.png') }}" alt="Naya" title="Klik untuk menyemangati Naya">
                </div>

                <div id="dialog" class="box" aria-live="polite" title="Klik untuk menampilkan teks penuh">
                    <img id="face" src="{{ asset('assets/potret/01_trauma_awal_v3.png') }}" alt="Naya">
                    <div>
                        <b>Naya</b>
                        <p id="say">...</p>
                    </div>
                </div>

                <div id="task" class="box">
                    @yield('content')
                </div>
            </div>
        @endif

        <!-- Pause Overlay -->
        <div class="screen" id="over" hidden>
            <div class="box card">
                <h2>Jeda</h2>
                <div class="menu">
                    <button type="button" class="main" id="resumeBtn">Lanjutkan</button>
                    <button type="button" id="retryStageBtn">Ulangi stage</button>
                    <a class="btn" href="{{ route('welcome') }}">Menu utama</a>
                </div>
            </div>
        </div>
    @endif

    @yield('modals')
</div>

<script src="{{ asset('js/game-assets.js') }}"></script>
<script>
    window.CURRENT_STAGE = {{ $stageNum }};
    window.GAME_LOG_ENDPOINT = @json(route('game.log.score'));
    window.setScene = window.initPixelFx(@json($isResultPage ? 'fajar' : $mon['bg']));
    window.initParallax();

    window.StageUI = (function () {
        let typeTimer = null;
        let fullSayText = '';

        function stopType() {
            if (typeTimer) {
                clearInterval(typeTimer);
                typeTimer = null;
            }
        }

        function triggerClass(el, cls, ms) {
            if (!el) return;
            el.classList.remove(cls);
            void el.offsetWidth;
            el.classList.add(cls);
            if (ms) {
                setTimeout(() => el.classList.remove(cls), ms);
            }
        }

        function spawnBadge(text, kind) {
            const worldEl = document.getElementById('world');
            if (!worldEl) return;
            const badge = document.createElement('div');
            badge.className = `float-badge ${kind}`;
            badge.textContent = text;
            badge.style.left = kind === 'good' ? '62%' : '18%';
            badge.style.top = kind === 'good' ? '34%' : '40%';
            worldEl.appendChild(badge);
            setTimeout(() => badge.remove(), 1100);
        }

        return {
            completeText() {
                stopType();
                const sayEl = document.getElementById('say');
                if (sayEl) {
                    sayEl.classList.remove('typing');
                    sayEl.textContent = fullSayText;
                }
            },

            setFace(portraitKey, sayText) {
                if (typeof window.onCustomFace === 'function') {
                    window.onCustomFace(portraitKey, sayText);
                    return;
                }
                const faceEl = document.getElementById('face');
                const chEl = document.getElementById('ch');
                const sayEl = document.getElementById('say');

                if (faceEl && window.GAME_ASSETS.ch[portraitKey]) {
                    const nextSrc = window.GAME_ASSETS.ch[portraitKey];
                    if (!faceEl.src.endsWith(nextSrc)) {
                        faceEl.src = nextSrc;
                        triggerClass(faceEl, 'face-pop', 260);
                    }
                    faceEl.alt = 'Naya: ' + portraitKey.slice(3).replace(/_/g, ' ');
                }
                if (chEl) {
                    const poseKey = window.NayaPoseMap[portraitKey.slice(0, 2)] || 'berdiri';
                    chEl.src = window.GAME_ASSETS.body[poseKey];
                }
                if (sayEl && sayText !== undefined) {
                    stopType();
                    fullSayText = sayText;
                    if (window.matchMedia('(prefers-reduced-motion:reduce)').matches) {
                        sayEl.textContent = sayText;
                        return;
                    }
                    sayEl.textContent = '';
                    sayEl.classList.add('typing');
                    let i = 0;
                    typeTimer = setInterval(() => {
                        i++;
                        sayEl.textContent = sayText.slice(0, i);
                        if (i % 3 === 0) window.Sfx.play('type');
                        if (i >= sayText.length) {
                            stopType();
                            sayEl.classList.remove('typing');
                        }
                    }, 18);
                }
            },

            pulse(kind, badgeText) {
                const monEl = document.getElementById('mon');
                const chEl = document.getElementById('ch');
                const gameEl = document.getElementById('game');

                if (kind === 'good') {
                    window.Sfx.play('good');
                    triggerClass(monEl, 'mon-hit', 450);
                    triggerClass(chEl, 'react-good', 450);
                    window.spawnFxBurst('#8fbfae', 14, 0.36, 0.42);
                    if (badgeText) spawnBadge(badgeText, 'good');
                } else if (kind === 'bad') {
                    window.Sfx.play('bad');
                    triggerClass(monEl, 'mon-lunge', 500);
                    triggerClass(chEl, 'react-bad', 420);
                    triggerClass(gameEl, 'shake-screen', 380);
                    window.spawnFxBurst('#ff7088', 14, 0.22, 0.45);
                    if (badgeText) spawnBadge(badgeText, 'bad');
                } else {
                    window.Sfx.play('click');
                }
            },

            reactMonster(ratio) {
                const monEl = document.getElementById('mon');
                if (!monEl) return;
                if (ratio >= 1) {
                    monEl.style.opacity = '0';
                    monEl.style.transform = 'translateY(40px) scale(.5)';
                    this.setFace('11_lega', 'Dia lenyap. Aku tidak harus menuruti dorongan itu.');
                    window.Sfx.play('win');
                    window.spawnFxBurst('#8fbfae', 28, 0.36, 0.4);
                    spawnBadge('Monster lenyap!', 'good');
                } else if (ratio >= 0.6) {
                    monEl.style.opacity = '0.45';
                    monEl.style.transform = 'scale(.7)';
                    this.setFace('12_melawan', 'Dia mengecil, tapi belum pergi. Ada yang aku lewatkan.');
                    window.Sfx.play('good');
                    window.spawnFxBurst('#d99a2b', 18, 0.36, 0.4);
                    spawnBadge('Monster melemah', 'good');
                } else {
                    monEl.style.opacity = '1';
                    monEl.style.transform = 'scale(1.12)';
                    window.setScene('luka');
                    this.setFace('02_menangis_kilas_balik', 'Luka itu terbuka lagi... Aku harus coba sekali lagi.');
                    window.Sfx.play('lose');
                    triggerClass(document.getElementById('game'), 'shake-screen', 400);
                    window.spawnFxBurst('#ff7088', 24, 0.24, 0.45);
                    spawnBadge('Luka lama terbuka!', 'bad');
                }
            },

            resetMonster() {
                const monEl = document.getElementById('mon');
                const meta = window.STAGE_MONSTERS[window.CURRENT_STAGE];
                if (monEl) {
                    monEl.style.opacity = '1';
                    monEl.style.transform = 'none';
                }
                if (meta) {
                    window.setScene(meta.bg);
                }
            },

            hush() {
                try {
                    if ('speechSynthesis' in window) {
                        window.speechSynthesis.cancel();
                    }
                } catch (e) {}
            }
        };
    })();

    document.addEventListener('DOMContentLoaded', () => {
        window.MiniGame.renderHud(window.CURRENT_STAGE);

        const introEl = document.getElementById('stageIntro');
        const playEl = document.getElementById('play');
        const hadapiBtn = document.getElementById('hadapiBtn');
        const pauseBtn = document.getElementById('pauseBtn');
        const sfxBtn = document.getElementById('sfxBtn');
        const overEl = document.getElementById('over');
        const resumeBtn = document.getElementById('resumeBtn');
        const retryStageBtn = document.getElementById('retryStageBtn');
        const dialogEl = document.getElementById('dialog');
        const chEl = document.getElementById('ch');
        const monEl = document.getElementById('mon');

        if (sfxBtn) {
            const syncSfxLabel = () => {
                const muted = window.Sfx.isMuted();
                if (sfxBtn.dataset.iconOnly === '1') {
                    sfxBtn.classList.toggle('is-muted', muted);
                    sfxBtn.setAttribute('aria-label', muted ? 'Nyalakan suara' : 'Matikan suara');
                    sfxBtn.setAttribute('title', muted ? 'Suara: OFF (klik untuk nyalakan)' : 'Suara: ON (klik untuk matikan)');
                } else {
                    sfxBtn.textContent = muted ? 'Suara: OFF' : 'Suara: ON';
                }
                if (typeof window.onSfxStateChange === 'function') {
                    window.onSfxStateChange(muted);
                }
            };
            syncSfxLabel();
            sfxBtn.onclick = () => {
                window.Sfx.toggle();
                syncSfxLabel();
            };
        }

        if (hadapiBtn && introEl && playEl) {
            const introTagEl = document.getElementById('stageIntroTagline');
            let introTagTimer = null;
            if (introTagEl) {
                const fullTag = introTagEl.getAttribute('data-fulltext') || '';
                if (window.matchMedia('(prefers-reduced-motion:reduce)').matches) {
                    introTagEl.textContent = fullTag;
                } else {
                    introTagEl.textContent = '';
                    introTagEl.classList.add('typing');
                    let ti = 0;
                    introTagTimer = setInterval(() => {
                        ti++;
                        introTagEl.textContent = fullTag.slice(0, ti);
                        if (ti % 2 === 0 && window.Sfx && window.Sfx.play) {
                            window.Sfx.play('type');
                        }
                        if (ti >= fullTag.length) {
                            clearInterval(introTagTimer);
                            introTagTimer = null;
                            introTagEl.classList.remove('typing');
                        }
                    }, 22);
                    introTagEl.addEventListener('click', () => {
                        if (introTagTimer) {
                            clearInterval(introTagTimer);
                            introTagTimer = null;
                        }
                        introTagEl.classList.remove('typing');
                        introTagEl.textContent = fullTag;
                    }, { once: true });
                }
            }

            hadapiBtn.onclick = () => {
                if (introTagTimer) {
                    clearInterval(introTagTimer);
                    introTagTimer = null;
                }
                window.Sfx.play('good');
                window.spawnFxBurst('#aeb4cc', 20, 0.5, 0.5);
                introEl.hidden = true;
                playEl.hidden = false;
                playEl.classList.remove('stage-entering');
                void playEl.offsetWidth;
                playEl.classList.add('stage-entering');
                if (typeof window.onStageEnter === 'function') {
                    window.onStageEnter();
                }
            };
        }

        if (dialogEl) {
            dialogEl.onclick = () => window.StageUI.completeText();
        }

        if (chEl) {
            chEl.onclick = () => {
                window.StageUI.pulse('good', 'Fokus!');
                window.StageUI.setFace('12_melawan', 'Aku bisa mengendalikan apa yang kubagikan.');
            };
        }

        if (monEl) {
            monEl.onclick = () => {
                const meta = window.STAGE_MONSTERS[window.CURRENT_STAGE];
                window.StageUI.pulse('bad', meta ? meta.name : 'Waspada!');
                if (meta) {
                    window.StageUI.setFace('04_cemas', `${meta.name}: "${meta.tagline}"`);
                }
            };
        }

        if (pauseBtn && overEl) {
            pauseBtn.onclick = () => {
                window.Sfx.play('click');
                window.StageUI.hush();
                overEl.hidden = false;
                if (typeof window.onPauseStateChange === 'function') {
                    window.onPauseStateChange(true);
                }
                if (resumeBtn) resumeBtn.focus();
            };
        }

        if (resumeBtn && overEl) {
            resumeBtn.onclick = () => {
                window.Sfx.play('click');
                overEl.hidden = true;
                if (typeof window.onPauseStateChange === 'function') {
                    window.onPauseStateChange(false);
                }
            };
        }

        if (retryStageBtn) {
            retryStageBtn.onclick = () => {
                window.Sfx.play('click');
                window.StageUI.hush();
                if (typeof window.onStageReset === 'function') {
                    window.onStageReset();
                    if (overEl) overEl.hidden = true;
                    if (typeof window.onPauseStateChange === 'function') {
                        window.onPauseStateChange(false);
                    }
                } else {
                    window.location.reload();
                }
            };
        }
    });
</script>
@yield('scripts')
</body>
</html>
