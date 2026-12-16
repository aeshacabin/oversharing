<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Identitas Pengunjung — Oversharing Detective')</title>
    <link rel="stylesheet" href="{{ asset('css/game.css') }}">
    <style>
        .onboarding-crt {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 15;
            background:
                radial-gradient(circle at 52% 48%, transparent 42%, rgba(2, 1, 6, 0.72) 100%),
                repeating-linear-gradient(
                    to bottom,
                    rgba(0, 0, 0, 0) 0px,
                    rgba(0, 0, 0, 0) 2px,
                    rgba(0, 0, 0, 0.2) 3px,
                    rgba(0, 0, 0, 0.2) 4px
                );
        }

        .onboarding-mist {
            position: fixed;
            inset: auto -15% 0 -15%;
            height: 44%;
            pointer-events: none;
            z-index: 2;
            background:
                radial-gradient(ellipse 38% 55% at 18% 82%, rgba(125, 110, 175, 0.14), transparent 70%),
                radial-gradient(ellipse 36% 52% at 82% 80%, rgba(125, 110, 175, 0.14), transparent 70%),
                radial-gradient(ellipse 45% 40% at 50% 95%, rgba(192, 64, 90, 0.08), transparent 75%);
            animation: onboardingMistDrift 14s ease-in-out infinite alternate;
        }

        @keyframes onboardingMistDrift {
            0%   { transform: translateX(-2.5%) translateY(0px); opacity: 0.75; }
            50%  { transform: translateX(2.5%) translateY(-8px); opacity: 1; }
            100% { transform: translateX(-1.5%) translateY(3px); opacity: 0.8; }
        }

        .onboarding-topbar {
            position: fixed;
            top: 20px;
            left: 24px;
            z-index: 22;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .onboarding-topbar .icon-btn .icon-off {
            display: none;
        }

        .onboarding-topbar .icon-btn.is-muted .icon-on {
            display: none;
        }

        .onboarding-topbar .icon-btn.is-muted .icon-off {
            display: block;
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
    <img id="bg" src="{{ asset('assets/latar/judul.png') }}" alt="">
    <div class="omori-dark-vignette" aria-hidden="true"></div>
    <div class="onboarding-mist" aria-hidden="true"></div>
    <canvas id="fx" width="240" height="135"></canvas>
    <div class="onboarding-crt" aria-hidden="true"></div>

    <div class="onboarding-topbar">
        <button type="button" class="icon-btn" id="btnOnboardingSfx" title="Suara: ON" aria-label="Matikan atau nyalakan suara">
            <svg class="icon-on" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3A4.5 4.5 0 0 0 14 7.97v8.05c1.48-.73 2.5-2.25 2.5-4.02zM14 3.23v2.06a7 7 0 0 1 0 13.42v2.06A9 9 0 0 0 14 3.23z"/></svg>
            <svg class="icon-off" viewBox="0 0 24 24" aria-hidden="true"><path d="M16.5 12c0-1.77-1.02-3.29-2.5-4.03v2.21l2.45 2.45c.03-.2.05-.41.05-.63zm2.5 0c0 .94-.2 1.82-.54 2.64l1.51 1.51A8.8 8.8 0 0 0 21 12c0-4.28-2.99-7.86-7-8.77v2.06c2.89.86 5 3.54 5 6.71zM4.27 3L3 4.27 7.73 9H3v6h4l5 5v-6.73l4.25 4.25c-.67.52-1.42.93-2.25 1.18v2.06a8.99 8.99 0 0 0 3.69-1.81L19.73 21 21 19.73l-9-9L4.27 3zM12 4L9.91 6.09 12 8.18V4z"/></svg>
        </button>
    </div>

    <main class="screen">
        @yield('content')
    </main>
</div>

<script src="{{ asset('js/game-assets.js') }}"></script>
<script>
    window.initPixelFx('judul');
    window.initParallax();

    (function () {
        const sfxBtn = document.getElementById('btnOnboardingSfx');
        if (!sfxBtn || !window.Sfx) return;

        function syncSfxBtn() {
            const muted = window.Sfx.isMuted();
            sfxBtn.classList.toggle('is-muted', muted);
            sfxBtn.title = muted ? 'Suara: OFF' : 'Suara: ON';
            sfxBtn.setAttribute('aria-label', muted ? 'Nyalakan suara' : 'Matikan suara');
        }

        syncSfxBtn();
        sfxBtn.addEventListener('click', function () {
            window.Sfx.setMuted(!window.Sfx.isMuted());
            syncSfxBtn();
            if (!window.Sfx.isMuted() && window.Sfx.click) {
                window.Sfx.click();
            }
        });
    })();

    window.typeOnboardingText = function (el, fullText) {
        if (!el) return;
        if (window.matchMedia('(prefers-reduced-motion:reduce)').matches) {
            el.textContent = fullText;
            return;
        }
        el.textContent = '';
        el.classList.add('typing');
        let idx = 0;
        const timer = setInterval(function () {
            idx++;
            el.textContent = fullText.slice(0, idx);
            if (idx % 2 === 0 && window.Sfx && window.Sfx.play) {
                window.Sfx.play('type');
            }
            if (idx >= fullText.length) {
                clearInterval(timer);
                el.classList.remove('typing');
            }
        }, 22);
        el.addEventListener('click', function () {
            clearInterval(timer);
            el.classList.remove('typing');
            el.textContent = fullText;
        }, { once: true });
    };
</script>
@yield('scripts')
</body>
</html>