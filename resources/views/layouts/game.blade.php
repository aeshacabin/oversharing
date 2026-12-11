@php
    $stageNum = $currentStage ?? 1;
    $monsters = [
        1 => ['key' => '1_lidah_tinta', 'name' => 'Lidah Tinta', 'bg' => 'tinta', 'tagline' => 'Ia ingin kamu menumpahkan semuanya.'],
        2 => ['key' => '2_si_dua_mulut', 'name' => 'Si Dua Mulut', 'bg' => 'topeng', 'tagline' => 'Wajah ramahnya menyembunyikan kata yang berbahaya.'],
        3 => ['key' => '3_mata_pengintai', 'name' => 'Mata Pengintai', 'bg' => 'mata', 'tagline' => 'Ia membaca foto, lokasi, dan jammu.'],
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
    <title>@yield('title', 'Pikir Sebelum Posting — Oversharing Filter')</title>
    <link rel="stylesheet" href="{{ asset('css/game.css') }}">
    @yield('styles')
</head>
<body>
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
            <div class="box card">
                <p class="muted">Stage {{ $stageNum }} dari 4</p>
                <img src="{{ asset('assets/monster/' . $mon['key'] . '.png') }}" alt="Monster {{ $mon['name'] }}" style="height:min(300px,38vh)">
                <h2>{{ $mon['name'] }}</h2>
                <p>{{ $mon['tagline'] }}</p>
                <div class="row">
                    <a class="btn" href="{{ route('welcome') }}">Menu utama</a>
                    <button type="button" class="main" id="hadapiBtn">Hadapi</button>
                </div>
            </div>
        </div>

        <!-- Main Play Grid -->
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
                    <button type="button" id="pauseBtn">Jeda</button>
                </div>
            </div>

            <div id="world">
                <div id="mname" class="box">{{ $mon['name'] }}</div>
                <img id="mon" src="{{ asset('assets/monster/' . $mon['key'] . '.png') }}" alt="Monster {{ $mon['name'] }}">
                <img id="ch" src="{{ asset('assets/tubuh/berdiri.png') }}" alt="Naya">
            </div>

            <div id="dialog" class="box" aria-live="polite">
                <img id="face" src="{{ asset('assets/potret/05_datar.png') }}" alt="Naya">
                <div>
                    <b>Naya</b>
                    <p id="say">...</p>
                </div>
            </div>

            <div id="task" class="box">
                @yield('content')
            </div>
        </div>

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
    window.setScene = window.initPixelFx(@json($isResultPage ? 'fajar' : $mon['bg']));

    window.StageUI = {
        setFace(portraitKey, sayText) {
            const faceEl = document.getElementById('face');
            const chEl = document.getElementById('ch');
            const sayEl = document.getElementById('say');

            if (faceEl && window.GAME_ASSETS.ch[portraitKey]) {
                faceEl.src = window.GAME_ASSETS.ch[portraitKey];
                faceEl.alt = 'Naya: ' + portraitKey.slice(3).replace(/_/g, ' ');
            }
            if (chEl) {
                const poseKey = window.NayaPoseMap[portraitKey.slice(0, 2)] || 'berdiri';
                chEl.src = window.GAME_ASSETS.body[poseKey];
            }
            if (sayEl && sayText !== undefined) {
                sayEl.textContent = sayText;
            }
        },

        reactMonster(ratio) {
            const monEl = document.getElementById('mon');
            if (!monEl) return;
            if (ratio >= 1) {
                monEl.style.opacity = '0';
                monEl.style.transform = 'translateY(40px) scale(.5)';
                this.setFace('11_lega', 'Dia lenyap. Aku tidak harus menuruti dorongan itu.');
            } else if (ratio >= 0.6) {
                monEl.style.opacity = '0.45';
                monEl.style.transform = 'scale(.7)';
                this.setFace('12_melawan', 'Dia mengecil, tapi belum pergi. Ada yang aku lewatkan.');
            } else {
                monEl.style.opacity = '1';
                monEl.style.transform = 'scale(1.12)';
                window.setScene('luka');
                this.setFace('02_menangis_kilas_balik', 'Luka itu terbuka lagi... Aku harus coba sekali lagi.');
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

    document.addEventListener('DOMContentLoaded', () => {
        window.MiniGame.renderHud(window.CURRENT_STAGE);

        const introEl = document.getElementById('stageIntro');
        const playEl = document.getElementById('play');
        const hadapiBtn = document.getElementById('hadapiBtn');
        const pauseBtn = document.getElementById('pauseBtn');
        const overEl = document.getElementById('over');
        const resumeBtn = document.getElementById('resumeBtn');
        const retryStageBtn = document.getElementById('retryStageBtn');

        if (hadapiBtn && introEl && playEl) {
            hadapiBtn.onclick = () => {
                introEl.hidden = true;
                playEl.hidden = false;
            };
        }

        if (pauseBtn && overEl) {
            pauseBtn.onclick = () => {
                window.StageUI.hush();
                overEl.hidden = false;
                if (resumeBtn) resumeBtn.focus();
            };
        }

        if (resumeBtn && overEl) {
            resumeBtn.onclick = () => {
                overEl.hidden = true;
            };
        }

        if (retryStageBtn) {
            retryStageBtn.onclick = () => {
                window.StageUI.hush();
                if (typeof window.onStageReset === 'function') {
                    window.onStageReset();
                    if (overEl) overEl.hidden = true;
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
