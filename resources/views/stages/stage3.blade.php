@extends('layouts.game')

@section('title', 'Stage 3: Meja Detektif — Mata Pengintai')

@section('styles')
<style>
    /* =========================================================
       STAGE 3: MEJA DETEKTIF (Memakai struktur & kartu Stage 1)
       ========================================================= */
    .s3-warm-lamp {
        position: absolute;
        inset: 0;
        pointer-events: none;
        z-index: 1;
        background:
            radial-gradient(ellipse 46% 52% at 50% 42%, rgba(255, 204, 112, 0.24) 0%, rgba(214, 140, 62, 0.12) 44%, rgba(6, 5, 14, 0.45) 78%, rgba(2, 1, 7, 0.78) 100%),
            radial-gradient(circle 180px at 50% 10%, rgba(255, 224, 150, 0.14) 0%, transparent 72%);
    }

    .s3-fireflies {
        position: absolute;
        inset: 0;
        pointer-events: none;
        z-index: 2;
        overflow: hidden;
    }

    .s3-firefly {
        position: absolute;
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: #ffe694;
        box-shadow: 0 0 8px 2px rgba(255, 222, 120, 0.75);
        opacity: 0.25;
        animation: s3FireflyFloat var(--dur, 7s) ease-in-out var(--delay, 0s) infinite;
    }

    @keyframes s3FireflyFloat {
        0%, 100% { transform: translate(0, 0) scale(0.8); opacity: 0.2; }
        35%      { transform: translate(var(--dx, 14px), var(--dy, -18px)) scale(1.15); opacity: 0.85; }
        70%      { transform: translate(calc(var(--dx, 14px) * -0.6), calc(var(--dy, -18px) * 0.5)) scale(0.95); opacity: 0.5; }
    }

    /* Kolom kiri bawah kartu Naya: 2 foto bukti kecil + benang merah */
    .s3-evidence-area {
        position: relative;
        width: 100%;
        height: 112px;
        pointer-events: none;
    }

    .s3-evidence-threads {
        position: absolute;
        inset: -10px -90px -8px -10px;
        width: calc(100% + 100px);
        height: calc(100% + 18px);
        overflow: visible;
        z-index: 1;
    }

    .s3-evidence-threads path {
        fill: none;
        stroke: #c0405a;
        stroke-width: 2.4;
        stroke-linecap: round;
        filter: drop-shadow(0 1px 3px rgba(0, 0, 0, 0.75));
    }

    .s3-mini-polaroid {
        position: absolute;
        width: 114px;
        background: #f5efe2;
        color: #161224;
        border: 2px solid #000;
        box-shadow: 0 5px 14px rgba(0, 0, 0, 0.78);
        padding: 5px 5px 4px;
        text-align: center;
        z-index: 2;
    }

    .s3-mini-polaroid.is-where {
        left: 6px;
        top: 0;
        transform: rotate(-5deg);
    }

    .s3-mini-polaroid.is-when {
        right: 4px;
        top: 40px;
        transform: rotate(4deg);
    }

    .s3-mini-pin {
        position: absolute;
        top: -5px;
        left: 50%;
        transform: translateX(-50%);
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: #d13850;
        border: 1.5px solid #000;
    }

    .s3-mini-frame {
        height: 36px;
        border: 1.5px solid #161224;
        display: grid;
        place-items: center;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.14em;
        color: #f4ede0;
    }

    .s3-mini-polaroid.is-where .s3-mini-frame {
        background: #2f5241;
    }

    .s3-mini-polaroid.is-when .s3-mini-frame {
        background: #463252;
    }

    .s3-mini-caption {
        margin-top: 3px;
        font-size: 11px;
        font-weight: 700;
        color: #211b2e;
        line-height: 1.1;
    }

    /* Kolom kanan: kartu Mata Pengintai + 2 stempel di bawahnya */
    .s3-right-stack {
        display: flex;
        flex-direction: column;
        gap: 10px;
        align-self: start;
        z-index: 3;
    }

    .s3-stamps-panel {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
        padding: 0 2px;
    }

    .s3-stamps-hint {
        font-size: 12px;
        font-weight: 700;
        color: #f5efe2;
        text-shadow: 1px 1px 0 #000;
        letter-spacing: 0.03em;
        text-align: center;
    }

    .s3-stamps-row {
        display: flex;
        justify-content: center;
        gap: 14px;
        width: 100%;
    }

    .s3-stamp-tool {
        display: flex;
        flex-direction: column;
        align-items: center;
        background: transparent;
        border: 0;
        box-shadow: none;
        padding: 2px;
        cursor: grab;
        touch-action: none;
        user-select: none;
        transition: transform 0.14s ease, filter 0.15s ease;
    }

    .s3-stamp-tool:hover:not(:disabled) {
        transform: translateY(-3px);
        background: transparent;
    }

    .s3-stamp-tool:active:not(:disabled) {
        cursor: grabbing;
        box-shadow: none;
    }

    .s3-stamp-tool:disabled {
        opacity: 0.45;
        cursor: default;
    }

    .s3-stamp-tool.is-selected {
        transform: translateY(-4px) scale(1.06);
        filter: drop-shadow(0 0 10px rgba(255, 224, 130, 0.85));
    }

    .s3-stamp-knob {
        width: 26px;
        height: 20px;
        border-radius: 50% 50% 42% 42%;
        background: radial-gradient(circle at 35% 30%, #b57b4a 0%, #804f29 65%, #4d2c12 100%);
        border: 2px solid #000;
        box-shadow: inset 0 2px 3px rgba(255, 220, 180, 0.28);
    }

    .s3-stamp-neck {
        width: 11px;
        height: 11px;
        background: linear-gradient(90deg, #5e3819 0%, #8c5830 55%, #4a2a11 100%);
        border-left: 2px solid #000;
        border-right: 2px solid #000;
        margin-top: -2px;
    }

    .s3-stamp-pad {
        min-width: 80px;
        padding: 5px 11px;
        border: 2.5px solid #000;
        border-radius: 6px;
        color: #fff;
        font-size: 12.5px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-align: center;
        box-shadow: 0 4px 0 #000, 0 8px 14px rgba(0, 0, 0, 0.65);
        margin-top: -1px;
    }

    .s3-stamp-tool.is-safe .s3-stamp-pad {
        background: linear-gradient(180deg, #278055 0%, #175437 100%);
    }

    .s3-stamp-tool.is-leak .s3-stamp-pad {
        background: linear-gradient(180deg, #bf3249 0%, #85182b 100%);
    }

    /* Ghost stempel saat di-drag */
    .s3-drag-ghost {
        position: fixed;
        left: 0;
        top: 0;
        z-index: 80;
        pointer-events: none;
        transform: translate(-50%, -55%) rotate(-6deg) scale(1.06);
        padding: 5px 14px;
        border: 3px solid currentColor;
        font-size: 15px;
        font-weight: 700;
        letter-spacing: 0.1em;
        background: rgba(250, 244, 232, 0.94);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.65);
    }

    .s3-drag-ghost.is-safe { color: #196b45; }
    .s3-drag-ghost.is-leak { color: #a81c36; }

    /* Tengah: Map Berkas Cokelat & Kartu Postingan IG */
    .s3-center-col {
        justify-content: center;
        align-items: center;
        padding-bottom: 0;
        min-height: 0;
        max-height: 100%;
    }

    .s3-dossier-folder {
        position: relative;
        width: min(560px, 100%);
        max-height: 100%;
        background: linear-gradient(165deg, #d0a262 0%, #b88747 100%);
        border: 3px solid #2b1a09;
        border-radius: 6px 10px 8px 8px;
        box-shadow: 0 0 0 2px #000, 0 18px 40px rgba(0, 0, 0, 0.9);
        padding: 8px 10px 10px;
        display: flex;
        flex-direction: column;
        min-height: 0;
        transform-origin: left center;
    }

    .s3-dossier-folder.is-flipping {
        animation: s3FolderFlip 0.45s cubic-bezier(0.22, 1, 0.36, 1);
    }

    @keyframes s3FolderFlip {
        0%   { transform: perspective(1000px) rotateY(0deg) scale(1); }
        45%  { transform: perspective(1000px) rotateY(-14deg) scale(0.97); }
        100% { transform: perspective(1000px) rotateY(0deg) scale(1); }
    }

    .s3-dossier-paper {
        position: relative;
        flex: 1;
        min-height: 0;
        background:
            radial-gradient(circle at 88% 12%, rgba(182, 136, 74, 0.14) 0%, transparent 28%),
            radial-gradient(circle at 10% 88%, rgba(154, 112, 58, 0.12) 0%, transparent 25%),
            #f3ead5;
        border: 2px solid #593b18;
        padding: 8px 14px 12px;
        display: flex;
        flex-direction: column;
        gap: 6px;
        overflow: hidden;
    }

    .s3-dossier-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
    }

    .s3-dossier-case {
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.04em;
        color: #70491e;
    }

    .s3-secret-stamp {
        padding: 2px 10px;
        border: 2px solid #b53445;
        color: #b53445;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.1em;
        transform: rotate(7deg);
        background: rgba(255, 250, 240, 0.72);
        flex: none;
    }

    /* Postingan IG miring dengan selotip */
    .s3-ig-wrap {
        position: relative;
        width: min(440px, 95%);
        margin: 0 auto;
        transform: rotate(-1.4deg);
        transition: transform 0.2s ease;
    }

    .s3-ig-tape {
        position: absolute;
        top: -10px;
        left: 36%;
        width: 78px;
        height: 18px;
        background: rgba(232, 221, 188, 0.84);
        border: 1px solid rgba(50, 36, 18, 0.45);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.28);
        transform: rotate(-5deg);
        z-index: 5;
        pointer-events: none;
    }

    .s3-ig-card {
        position: relative;
        background: #ffffff;
        color: #161224;
        border: 2px solid #161224;
        box-shadow: 0 8px 18px rgba(24, 16, 8, 0.26);
        padding: 8px 11px 9px;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
        gap: 5px;
        font-size: 13px;
        line-height: 1.32;
    }

    .s3-ig-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .s3-ig-user {
        display: flex;
        align-items: center;
        gap: 7px;
        min-width: 0;
    }

    .s3-ig-avatar {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        border: 1.5px solid #161224;
        object-fit: cover;
        background: #e6dfd2;
        flex: none;
    }

    .s3-ig-username {
        font-size: 13px;
        font-weight: 700;
        color: #161224;
    }

    .s3-ig-scenario {
        font-size: 11px;
        color: #6b6182;
    }

    /* Foto blur bertuliskan FOTO TERKUNCI */
    .s3-ig-photo-box {
        position: relative;
        width: 100%;
        aspect-ratio: 2.25 / 1;
        max-height: 21vh;
        background: #2b2238;
        border: 1.5px solid #161224;
        overflow: hidden;
    }

    .s3-ig-photo-media {
        position: relative;
        width: 100%;
        height: 100%;
        filter: blur(7px);
        transform: scale(1.06);
    }

    .s3-ig-photo-media img,
    .s3-ig-photo-media svg.s3-post-svg {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .s3-ig-photo-media img { z-index: 2; }
    .s3-ig-photo-media svg.s3-post-svg { z-index: 1; }

    .s3-photo-lock-badge {
        position: absolute;
        left: 50%;
        top: 50%;
        transform: translate(-50%, -50%);
        z-index: 4;
        background: rgba(18, 15, 24, 0.92);
        color: #f6eed8;
        border: 2px solid #000;
        padding: 5px 14px;
        font-size: 12.5px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        white-space: nowrap;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);
        pointer-events: none;
    }

    .s3-ig-likes {
        font-size: 12px;
        font-weight: 700;
        color: #9e1c36;
    }

    /* Baris petunjuk & Pin bernomor */
    .s3-clue-row {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 4px 6px;
        border-top: 1px dashed rgba(40, 32, 60, 0.25);
        transition: background-color 0.16s ease, outline-color 0.16s ease;
    }

    .s3-clue-row.is-interactive {
        cursor: pointer;
        border-radius: 4px;
    }

    .s3-clue-row.is-interactive:hover,
    .s3-clue-row.is-drop-hover {
        background: rgba(255, 214, 102, 0.28);
        outline: 2px dashed #c0405a;
    }

    .s3-clue-row.is-correct-eval {
        background: rgba(143, 191, 174, 0.22);
    }

    .s3-clue-row.is-wrong-eval {
        background: rgba(255, 112, 136, 0.18);
    }

    .s3-clue-text {
        flex: 1;
        min-width: 0;
        font-size: 12.5px;
        line-height: 1.3;
        color: #161224;
    }

    .s3-clue-text strong {
        color: #463b5e;
        font-size: 11.5px;
    }

    .s3-clue-right {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        flex: none;
    }

    .s3-clue-cap {
        display: inline-block;
        padding: 1px 7px;
        border: 2px solid currentColor;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.08em;
        transform: rotate(-7deg);
        background: rgba(255, 250, 240, 0.92);
        animation: s3StampSlam 0.18s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .s3-clue-cap.is-safe { color: #196b45; }
    .s3-clue-cap.is-leak { color: #a81c36; }

    @keyframes s3StampSlam {
        from { opacity: 0; transform: scale(1.6) rotate(-14deg); }
        to   { opacity: 1; transform: scale(1) rotate(-7deg); }
    }

    .s3-pin-badge {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: radial-gradient(circle at 35% 30%, #ff7a8f 0%, #c03048 70%, #7d1526 100%);
        color: #fff;
        border: 1.5px solid #000;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.45);
        display: inline-grid;
        place-items: center;
        font-size: 11.5px;
        font-weight: 700;
        flex: none;
    }

    .s3-pin-badge.is-stamped {
        outline: 2px solid #161224;
    }

    /* Tombol aksi bawah (Konfirmasi, Balik halaman, Ulangi, Lanjut) */
    .s3-action-pill {
        width: auto;
        min-width: 150px;
        height: 44px;
        padding: 0 18px;
        font-size: 13.5px;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        gap: 8px;
    }

    /* Pop-up Modal Koreksi jika ada salah */
    .s3-wrong-card {
        width: min(540px, 95vw);
        max-height: 84vh;
        overflow: auto;
        background: #f4ede0;
        color: #161224;
        border: 3px solid #000;
        --sketch-border: #9e1c36;
        box-shadow: 0 18px 44px rgba(0, 0, 0, 0.94);
        padding: 18px 20px;
        display: flex;
        flex-direction: column;
        gap: 11px;
        text-align: left;
        animation: cardIn 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .s3-wrong-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        border-bottom: 2px solid #9e1c36;
        padding-bottom: 7px;
    }

    .s3-wrong-head h2 { color: #5b1121; font-size: 19px; }

    .s3-wrong-stamp {
        padding: 2px 8px;
        border: 2px solid #9e1c36;
        color: #9e1c36;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.08em;
        transform: rotate(-4deg);
    }

    .s3-wrong-item {
        background: #fffaf2;
        border: 2px solid #161224;
        border-left: 5px solid #9e1c36;
        padding: 8px 10px;
        display: flex;
        flex-direction: column;
        gap: 4px;
        font-size: 13px;
        line-height: 1.38;
    }

    .s3-wrong-yours { color: #9e1c36; font-weight: 700; font-size: 12.5px; }
    .s3-wrong-right { color: #1d6b4b; font-weight: 700; font-size: 12.5px; }

    @media (max-width: 900px) {
        .s3-right-stack {
            grid-column: 2;
            grid-row: 1;
        }
        .s3-evidence-area {
            height: 120px;
        }
        .s3-evidence-threads {
            display: none;
        }
        .s3-dossier-folder {
            max-height: none;
        }
        .s3-ig-wrap {
            transform: none;
        }
    }
</style>
@endsection

@section('custom_stage')
    <div class="omori-dark-vignette" aria-hidden="true"></div>
    <div class="s3-warm-lamp" aria-hidden="true"></div>
    <div class="omori-danger-tint" id="dangerTint" aria-hidden="true"></div>

    <div class="s3-fireflies" aria-hidden="true">
        <span class="s3-firefly" style="left:14%;top:28%;--dx:18px;--dy:-22px;--dur:6.5s;--delay:0s"></span>
        <span class="s3-firefly" style="left:22%;top:72%;--dx:-14px;--dy:-18px;--dur:8s;--delay:1.1s"></span>
        <span class="s3-firefly" style="left:41%;top:14%;--dx:12px;--dy:16px;--dur:7.2s;--delay:0.6s"></span>
        <span class="s3-firefly" style="left:69%;top:18%;--dx:-16px;--dy:18px;--dur:6.8s;--delay:2s"></span>
        <span class="s3-firefly" style="left:82%;top:62%;--dx:-12px;--dy:-20px;--dur:7.5s;--delay:0.4s"></span>
        <span class="s3-firefly" style="left:90%;top:36%;--dx:10px;--dy:-14px;--dur:6.2s;--delay:1.7s"></span>
    </div>

    <svg id="bgArsiranLayer" class="bg-arsiran-layer" viewBox="0 0 1200 720" preserveAspectRatio="none" aria-hidden="true"></svg>

    <audio id="stage3Bgm" src="{{ asset('assets/audio/stage1-bgm.mp3') }}" loop preload="auto"></audio>

    <div class="stage-curtains" id="stageCurtains" aria-hidden="true">
        <div class="curtain-panel curtain-left"></div>
        <div class="curtain-panel curtain-right"></div>
    </div>

    <div class="omori-topbar">
        <div></div>

        <div class="stage-progress-wrap">
            <div class="stage-progress-meta">
                <span id="stageProgressStep">BUKTI 1 / 3</span>
                <span>ALUR STAGE 3</span>
            </div>
            <div class="stage-progress-bar sketch-frame" role="progressbar" aria-valuemin="1" aria-valuemax="100" aria-valuenow="1" id="stageProgressBar">
                <div class="stage-progress-inner">
                    <div class="stage-progress-fill" id="stageProgressFill" style="width:1%"></div>
                    <span class="stage-progress-pct" id="stageProgressPct">1%</span>
                </div>
            </div>
        </div>

        <div class="row">
            <button type="button" id="openGuideBtn" class="icon-btn" title="Cara kerja Stage 3" aria-label="Cara kerja Stage 3">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M11 18h2v-2h-2v2zm1-16C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm0-14a4 4 0 0 0-4 4h2a2 2 0 1 1 2.83 1.83c-.9.41-1.83 1.15-1.83 2.67v.5h2v-.5c0-.72.42-1.15 1.17-1.5A4 4 0 0 0 12 6z"/></svg>
            </button>
            <button type="button" id="sfxBtn" class="icon-btn" data-icon-only="1" title="Suara: ON" aria-label="Matikan suara">
                <svg class="icon-on" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3A4.5 4.5 0 0 0 14 7.97v8.05c1.48-.73 2.5-2.25 2.5-4.02zM14 3.23v2.06a7 7 0 0 1 0 13.42v2.06A9 9 0 0 0 14 3.23z"/></svg>
                <svg class="icon-off" viewBox="0 0 24 24" aria-hidden="true"><path d="M16.5 12c0-1.77-1.02-3.29-2.5-4.03v2.21l2.45 2.45c.03-.2.05-.41.05-.63zm2.5 0c0 .94-.2 1.82-.54 2.64l1.51 1.51A8.8 8.8 0 0 0 21 12c0-4.28-2.99-7.86-7-8.77v2.06c2.89.86 5 3.54 5 6.71zM4.27 3L3 4.27 7.73 9H3v6h4l5 5v-6.73l4.25 4.25c-.67.52-1.42.93-2.25 1.18v2.06a8.99 8.99 0 0 0 3.69-1.81L19.73 21 21 19.73l-9-9L4.27 3zM12 4L9.91 6.09 12 8.18V4z"/></svg>
            </button>
            <button type="button" id="pauseBtn" class="icon-btn" title="Jeda permainan" aria-label="Jeda permainan">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 5h4v14H6V5zm8 0h4v14h-4V5z"/></svg>
            </button>
        </div>
    </div>

    <div class="omori-arena">
        <div class="omori-mon-wrap">
            <img id="mon"
                 class="omori-center-mon"
                 src="{{ asset('assets/monster/3_mata_pengintai_v2.png') }}"
                 alt="Monster Mata Pengintai"
                 title="Klik untuk mendengar bisikan Mata Pengintai">
        </div>

        {{-- Kolom Kiri: Kartu Naya (persis Stage 1) + 2 foto bukti kecil & benang merah --}}
        <div class="left-col-stack">
            <aside class="omori-card naya-card sticky-note" id="nayaCard" title="Klik untuk menyemangati Naya">
                <div class="sticky-tape" aria-hidden="true"></div>
                <div class="emotion-tag mood-bimbang" id="nayaEmotion">NEUTRAL</div>
                <div class="card-portrait mood-bimbang" id="nayaPortraitWrap">
                    <img id="face" src="{{ asset('assets/potret/naya_stage_neutral.png') }}" alt="Naya">
                </div>
                <div class="omori-card-name">NAYA</div>
                <div class="omori-stat-strip">
                    <div class="stat-row">
                        <span class="stat-icon hp" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path fill="currentColor" stroke="#000" stroke-width="1.8" d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                        </span>
                        <div class="stat-track">
                            <div class="stat-fill hp" id="privasiBar" style="width:100%"></div>
                            <span class="stat-val" id="privasiVal">100/100</span>
                        </div>
                    </div>
                    <div class="stat-row">
                        <span class="stat-icon ink" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path fill="currentColor" stroke="#000" stroke-width="1.8" d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/></svg>
                        </span>
                        <div class="stat-track">
                            <div class="stat-fill ink" id="coretBar" style="width:0%"></div>
                            <span class="stat-val" id="coretVal">0/6</span>
                        </div>
                    </div>
                </div>
            </aside>

            <div class="s3-evidence-area" aria-hidden="true">
                <svg class="s3-evidence-threads" viewBox="0 0 320 170" preserveAspectRatio="none">
                    <path d="M64,18 L175,68 M185,68 L292,24 M64,18 L145,105"/>
                </svg>
                <div class="s3-mini-polaroid is-where">
                    <span class="s3-mini-pin"></span>
                    <div class="s3-mini-frame">???</div>
                    <div class="s3-mini-caption">Di mana?</div>
                </div>
                <div class="s3-mini-polaroid is-when">
                    <span class="s3-mini-pin"></span>
                    <div class="s3-mini-frame">???</div>
                    <div class="s3-mini-caption">Jam berapa?</div>
                </div>
            </div>
        </div>

        {{-- Kolom Tengah: Map Berkas Cokelat & Postingan IG --}}
        <section class="omori-center-col s3-center-col">
            <div class="s3-dossier-folder" id="dossierFolder">
                <div class="s3-dossier-paper">
                    <div class="s3-dossier-top">
                        <span class="s3-dossier-case" id="dossierCaseLabel">KASUS #03 • BUKTI 1/3</span>
                        <span class="s3-secret-stamp">RAHASIA</span>
                    </div>

                    <div class="s3-ig-wrap">
                        <div class="s3-ig-tape" aria-hidden="true"></div>
                        <div id="postCardContainer"></div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Kolom Kanan: Kartu Mata Pengintai (persis Stage 1) + 2 Stempel AMAN & BOCOR --}}
        <div class="s3-right-stack">
            <aside class="omori-card monster-card sticky-note" id="monsterCard" title="Klik untuk mendengar bisikan Mata Pengintai">
                <div class="sticky-tape" aria-hidden="true"></div>
                <div class="emotion-tag mood-monster" id="monEmotion">MENGINTAI</div>
                <div class="card-portrait">
                    <img src="{{ asset('assets/monster/3_mata_pengintai_v2.png') }}" alt="Mata Pengintai">
                </div>
                <div class="omori-card-name">MATA PENGINTAI</div>
                <div class="omori-stat-strip">
                    <div class="stat-row">
                        <span class="stat-icon hp" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path fill="currentColor" stroke="#000" stroke-width="1.8" d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                        </span>
                        <div class="stat-track">
                            <div class="stat-fill hp" id="monHpBar" style="width:100%"></div>
                            <span class="stat-val" id="monHpVal">100/100</span>
                        </div>
                    </div>
                    <div class="card-meter-row">
                        <span>Luka lama</span>
                        <span class="meter" id="luka"></span>
                    </div>
                </div>
            </aside>

            <div class="s3-stamps-panel">
                <div class="s3-stamps-hint">Cap tiap petunjuk!</div>
                <div class="s3-stamps-row">
                    <button type="button" class="s3-stamp-tool is-safe" id="stampSafeBtn" data-stamp="safe" title="Seret atau klik lalu klik petunjuk untuk cap AMAN">
                        <span class="s3-stamp-knob" aria-hidden="true"></span>
                        <span class="s3-stamp-neck" aria-hidden="true"></span>
                        <span class="s3-stamp-pad">AMAN</span>
                    </button>
                    <button type="button" class="s3-stamp-tool is-leak" id="stampLeakBtn" data-stamp="leak" title="Seret atau klik lalu klik petunjuk untuk cap BOCOR">
                        <span class="s3-stamp-knob" aria-hidden="true"></span>
                        <span class="s3-stamp-neck" aria-hidden="true"></span>
                        <span class="s3-stamp-pad">BOCOR</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="omori-actions">
        <button type="button" class="omori-icon-action action-sword s3-action-pill" id="confirmBtn" disabled title="Konfirmasi semua cap pada postingan ini" aria-label="Konfirmasi temuan">
            <svg viewBox="0 0 24 24" aria-hidden="true" style="width:18px;height:18px"><path d="M19.5 3.5l-1.4 4.2-7.4 7.4 1.6 1.6-1.4 1.4-2.1-2.1-3.2 3.2-1.4-1.4 3.2-3.2-2.1-2.1 1.4-1.4 1.6 1.6 7.4-7.4 4.2-1.4z"/></svg>
            <span>Konfirmasi</span>
        </button>
        <button type="button" class="omori-icon-action action-sword is-next s3-action-pill" id="nextPostBtn" hidden title="Lanjut ke bukti berikutnya" aria-label="Postingan berikutnya">
            <span>Bukti berikutnya</span>
            <svg viewBox="0 0 24 24" aria-hidden="true" style="width:18px;height:18px"><path d="M5 12h12.17l-4.58-4.59L14 6l7 7-7 7-1.41-1.41L17.17 13H5v-1z"/></svg>
        </button>
        <button type="button" class="omori-icon-action action-recycle s3-action-pill" id="retryBtn" hidden title="Ulangi stage" aria-label="Ulangi stage">
            <svg viewBox="0 0 24 24" aria-hidden="true" style="width:18px;height:18px"><path d="M12 4V1L8 5l4 4V6c3.31 0 6 2.69 6 6 0 1.01-.25 1.97-.7 2.8l1.46 1.46A7.93 7.93 0 0 0 20 12c0-4.42-3.58-8-8-8zm0 14c-3.31 0-6-2.69-6-6 0-1.01.25-1.97.7-2.8L5.24 7.74A7.93 7.93 0 0 0 4 12c0 4.42 3.58 8 8 8v3l4-4-4-4v3z"/></svg>
            <span>Ulangi</span>
        </button>
        <a class="btn omori-icon-action action-sword is-next s3-action-pill" id="nextStageBtn" href="{{ route('stage.show', 4) }}" hidden title="Lanjut ke Stage 4" aria-label="Lanjut ke Stage 4">
            <span>Lanjut Stage 4</span>
            <svg viewBox="0 0 24 24" aria-hidden="true" style="width:18px;height:18px"><path d="M5 12h12.17l-4.58-4.59L14 6l7 7-7 7-1.41-1.41L17.17 13H5v-1z"/></svg>
        </a>
    </div>

    <div class="omori-chat-wrap">
        <div class="omori-nameplate sketch-frame" id="chatSpeaker">NAYA</div>
        <div class="omori-chatbox sketch-frame" id="dialog" aria-live="polite" title="Klik untuk ganti teks / selesaikan animasi">
            <p class="omori-say" id="say"></p>
            <span class="omori-cursor-hand" id="chatCursor" hidden>
                <svg viewBox="0 0 28 22" width="28" height="22" aria-hidden="true">
                    <path d="M2 9 H15 V4 L26 11 L15 18 V13 H2 Z"
                          fill="#ffffff"
                          stroke="#c0405a"
                          stroke-width="2.4"
                          stroke-linejoin="miter"/>
                </svg>
            </span>
        </div>
    </div>
@endsection

@section('modals')
    <div id="stage3GuideModal" class="modal-backdrop" hidden>
        <div class="guide-chat-wrap" role="dialog" aria-modal="true" aria-labelledby="guideSpeaker">
            <div class="omori-nameplate sketch-frame" id="guideSpeaker">NAYA</div>
            <div class="omori-chatbox sketch-frame" id="guideChatBox" tabindex="0" title="Klik untuk melanjutkan tutorial">
                <p class="omori-say" id="guideSay"></p>
                <span class="omori-cursor-hand" id="guideCursor" hidden>
                    <svg viewBox="0 0 28 22" width="28" height="22" aria-hidden="true">
                        <path d="M2 9 H15 V4 L26 11 L15 18 V13 H2 Z"
                              fill="#ffffff"
                              stroke="#c0405a"
                              stroke-width="2.4"
                              stroke-linejoin="miter"/>
                    </svg>
                </span>
            </div>
            <div class="guide-actions-bar">
                <span class="guide-step-meta" id="guideStepMeta">Briefing 1 / 3 — Klik kotak dialog untuk lanjut</span>
                <button type="button" class="guide-skip-btn" id="skipGuideBtn">Lewati</button>
            </div>
        </div>
    </div>

    <div id="wrongModal" class="modal-backdrop" hidden>
        <div class="s3-wrong-card sketch-frame" role="dialog" aria-modal="true" aria-labelledby="wrongModalTitle">
            <div class="s3-wrong-head">
                <h2 id="wrongModalTitle">Temuan Belum Tepat</h2>
                <span class="s3-wrong-stamp">CELAH PRIVASI</span>
            </div>
            <p style="font-size:13px;color:#3c3654">
                Ada petunjuk yang masih memberi celah kepada Mata Pengintai:
            </p>
            <div id="wrongModalList" style="display:flex;flex-direction:column;gap:8px"></div>
            <div class="row" style="justify-content:flex-end;margin-top:4px">
                <button type="button" class="main" id="closeWrongModalBtn">Mengerti</button>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    /* ============================================================
       DATA POSTINGAN & LOGIKA PENILAIAN (TIDAK DIUBAH)
       ============================================================ */
    const initialPosts = () => ([
        {
            id: 1,
            scenarioTitle: 'Skenario 1: Postingan Liburan',
            foto: {
                locked: true,
                title: 'Foto Pantai & Matahari',
                previewText: 'Pemandangan pantai saat sore hari (Aman)',
                state: 'keep',
                expected: 'keep',
                reason: 'Foto pemandangan aman dan terkunci.'
            },
            caption: {
                locked: true,
                text: '"Akhir pekan yang seru banget bareng keluarga! Rasanya seger bisa lihat laut lagi."',
                state: 'keep',
                expected: 'keep',
                reason: 'Caption hanya bercerita secara umum (aman & terkunci).'
            },
            additionalInfo: {
                locked: false,
                label: 'Additional Info (Tag Lokasi)',
                originalText: 'Live Location: Rumah Kosong s/d Minggu — Jl. Cendana No. 12',
                safeText: 'Sedang Berlibur (Lokasi disembunyikan)',
                state: 'keep',
                expected: 'modify',
                allowDelete: true,
                reason: 'Membocorkan alamat rumah dan info rumah kosong sangat berbahaya!'
            },
            metadata: {
                locked: false,
                label: 'Metadata Foto (EXIF)',
                originalText: 'GPS: -6.9175, 107.6191 (Koordinat Akurat Rumah)',
                safeText: 'Metadata GPS Dihapus',
                state: 'keep',
                expected: 'delete',
                allowDelete: true,
                reason: 'Koordinat GPS akurat dapat dipakai melacak alamat rumah.'
            }
        },
        {
            id: 2,
            scenarioTitle: 'Skenario 2: Unboxing Paket Baru',
            foto: {
                locked: false,
                title: 'Foto Paket dengan Resi',
                previewText: 'Resi Terlihat: Jl. Mawar No. 5 / 0812-3344-5566',
                safePreviewText: 'Label Resi Disensor (Blur Aman)',
                state: 'keep',
                expected: 'modify',
                reason: 'Label resi pada foto memuat alamat & nomor telepon yang harus disensor/blur!'
            },
            caption: {
                locked: false,
                originalText: '"Paket sudah sampai di rumahku Jl. Mawar No. 5! Makasih kurir 0812-3344-5566."',
                safeText: '"Akhirnya paket yang ditunggu-tunggu datang juga dengan selamat!"',
                state: 'keep',
                expected: 'modify',
                allowDelete: true,
                reason: 'Caption mencantumkan alamat rumah dan nomor HP secara terang-terangan.'
            },
            additionalInfo: {
                locked: true,
                label: 'Additional Info (Kategori)',
                originalText: 'Kategori: Unboxing Barang Hobi',
                state: 'keep',
                expected: 'keep',
                reason: 'Info kategori aman dan terkunci.'
            },
            metadata: {
                locked: true,
                label: 'Metadata Waktu',
                originalText: 'Diunggah hari ini (Tanpa data lokasi GPS)',
                state: 'keep',
                expected: 'keep',
                reason: 'Metadata tanpa GPS sudah aman dan terkunci.'
            }
        },
        {
            id: 3,
            scenarioTitle: 'Skenario 3: Belajar Sore di Kafe',
            foto: {
                locked: true,
                title: 'Foto Kopi & Buku Catatan',
                previewText: 'Secangkir kopi di meja kayu (Aman)',
                state: 'keep',
                expected: 'keep',
                reason: 'Foto tidak menampilkan data sensitif apa pun (terkunci).'
            },
            caption: {
                locked: true,
                text: '"Nugas sore ditemani kopi hangat biar makin fokus."',
                state: 'keep',
                expected: 'keep',
                reason: 'Caption aman dan terkunci.'
            },
            additionalInfo: {
                locked: false,
                label: 'Additional Info (Mood)',
                originalText: 'Mood: Produktif & Semangat',
                safeText: '(Dihapus)',
                state: 'keep',
                expected: 'keep',
                allowDelete: true,
                reason: 'Info mood tidak membahayakan privasi, jadi aman untuk dipertahankan!'
            },
            metadata: {
                locked: false,
                label: 'Metadata Tambahan',
                originalText: 'EXIF: Lokasi Kafe + Jadwal Pulang Sendirian Jam 22.00',
                safeText: 'Metadata Jadwal & Lokasi Dihapus',
                state: 'keep',
                expected: 'delete',
                allowDelete: true,
                reason: 'Mengungkap lokasi saat ini dan jadwal pulang malam sendirian berbahaya bagi keamanan diri.'
            }
        }
    ]);

    function isFieldCorrect(field) {
        if (field.locked) return true;
        if (field.expected === 'modify' && field.allowDelete) {
            return field.state === 'modify' || field.state === 'delete';
        }
        return field.state === field.expected;
    }

    /* ============================================================
       KONSTANTA, AUDIO, EMOSI, & STATE MEJA DETEKTIF
       ============================================================ */
    const FIELD_KEYS = ['foto', 'caption', 'additionalInfo', 'metadata'];
    const MONSTER_LURK_LEVELS = [
        { scale: 0.78, opacity: 0.42, brightness: 0.45, y: 18,  label: 'MENGINTAI',   danger: 0 },
        { scale: 0.88, opacity: 0.56, brightness: 0.62, y: 12,  label: 'MENDEKAT',    danger: 0.14 },
        { scale: 1.00, opacity: 0.68, brightness: 0.75, y: 6,   label: 'MENATAP',     danger: 0.28 },
        { scale: 1.14, opacity: 0.80, brightness: 0.88, y: 0,   label: 'MENGANCAM',   danger: 0.44 },
        { scale: 1.28, opacity: 0.90, brightness: 0.98, y: -6,  label: 'MENERKAM',    danger: 0.62 },
        { scale: 1.42, opacity: 0.96, brightness: 1.05, y: -12, label: 'DI DEPANMU!', danger: 0.80 }
    ];
    const AMBIENT_SOUNDS = ['ambientWhisper', 'ambientCreak', 'ambientDrip'];
    const EMOTION_META = {
        '06_pegang_ponsel':        { label: 'NEUTRAL', cls: 'mood-bimbang', mood: 'normal', img: '/assets/potret/naya_stage_neutral.png' },
        '11_lega':                 { label: 'LEGA',    cls: 'mood-lega',    mood: 'happy',  img: '/assets/potret/naya_stage_lega.png' },
        '12_melawan':              { label: 'MELAWAN', cls: 'mood-melawan', mood: 'tense',  img: '/assets/potret/naya_stage_melawan.png' },
        '07_curiga':               { label: 'CURIGA',  cls: 'mood-curiga',  mood: 'tense',  img: '/assets/potret/naya_stage_curiga.png' },
        '04_cemas':                { label: 'CEMAS',   cls: 'mood-curiga',  mood: 'afraid', img: '/assets/potret/naya_stage_cemas.png' },
        '02_menangis_kilas_balik': { label: 'TERLUKA', cls: 'mood-terluka', mood: 'afraid', img: '/assets/potret/naya_stage_terluka.png' }
    };

    const guideSlides = [
        { speaker: 'NAYA', mood: 'tense',  text: 'Ada 3 bukti postingan di map Kasus #03. Mata Pengintai mengincar jejak lokasi, jam, dan data pribadi!' },
        { speaker: 'NAYA', mood: 'normal', text: 'Periksa petunjuk bertanda pin merah bernomor (1, 2). Seret stempel AMAN atau BOCOR ke petunjuk—atau klik stempel lalu klik petunjuknya.' },
        { speaker: 'NAYA', mood: 'happy',  text: 'Setelah semua pin berstempel, tekan Konfirmasi. Cap yang benar menaikkan bar air dan menurunkan HP Mata Pengintai!' }
    ];

    const idleDialogLines = [
        { text: 'Hmm... jam dan tempatnya kelihatan. Kalau dia baca ini, dia tahu di mana kita berada!', portrait: '07_curiga', mood: 'tense' },
        { text: 'Seret stempel AMAN atau BOCOR ke petunjuk ber-pin merah, atau klik stempel lalu klik petunjuknya.', portrait: '06_pegang_ponsel', mood: 'normal' },
        { text: 'Jangan asal cap BOCOR semua—bagian yang aman seperti mood tetap diberi stempel AMAN.', portrait: '11_lega', mood: 'happy' }
    ];

    let posts = initialPosts();
    let currentIndex = 0;
    let totalPostScores = [];
    let postEvaluated = false;
    let stampedChoices = [];   // per post: { [fieldKey]: 'safe' | 'leak' | null }
    let activeStamp = null;    // 'safe' | 'leak' | null
    let dragState = null;

    let privasiHp = 100;
    let monHp = 100;
    let waterCount = 0;
    let wrongHits = 0;

    let stageEntered = false;
    let isPaused = false;
    let guideShownOnce = false;
    let guideSlideIdx = 0;
    let dialogIndex = 0;
    let peekTimer = null;
    let hideMonTimer = null;
    let ambientTimer = null;
    let lastAmbientIdx = -1;

    function initStampState() {
        stampedChoices = posts.map(() => ({}));
    }

    function totalEditableAllPosts() {
        return posts.reduce((sum, p) => sum + FIELD_KEYS.filter((k) => !p[k].locked).length, 0);
    }

    function fieldDisplayName(p, key) {
        if (key === 'foto') return 'Foto';
        if (key === 'caption') return 'Caption';
        return p[key].label;
    }

    function buildBgArsiran() {
        const svg = document.getElementById('bgArsiranLayer');
        if (!svg) return;
        const NS = 'http://www.w3.org/2000/svg';
        svg.innerHTML = '';

        let seed = 1337;
        const rand = () => {
            seed = (seed * 16807) % 2147483647;
            return (seed - 1) / 2147483646;
        };

        const levelPatches = {
            1: [{ x: 95, y: 95, w: 220, h: 160, n: 12 }, { x: 1105, y: 95, w: 220, h: 160, n: 12 }, { x: 105, y: 635, w: 220, h: 150, n: 11 }, { x: 1095, y: 635, w: 220, h: 150, n: 11 }],
            2: [{ x: 110, y: 340, w: 240, h: 210, n: 13 }, { x: 1090, y: 340, w: 240, h: 210, n: 13 }, { x: 260, y: 185, w: 210, h: 140, n: 10 }, { x: 940, y: 185, w: 210, h: 140, n: 10 }],
            3: [{ x: 420, y: 85, w: 260, h: 145, n: 13 }, { x: 780, y: 85, w: 260, h: 145, n: 13 }, { x: 350, y: 610, w: 260, h: 160, n: 12 }, { x: 850, y: 610, w: 260, h: 160, n: 12 }],
            4: [{ x: 340, y: 310, w: 260, h: 220, n: 14 }, { x: 860, y: 310, w: 260, h: 220, n: 14 }, { x: 600, y: 145, w: 280, h: 160, n: 13 }],
            5: [{ x: 600, y: 270, w: 540, h: 320, n: 22 }, { x: 600, y: 470, w: 480, h: 240, n: 18 }, { x: 240, y: 470, w: 260, h: 220, n: 12 }, { x: 960, y: 470, w: 260, h: 220, n: 12 }]
        };

        Object.entries(levelPatches).forEach(([lvl, patches]) => {
            const g = document.createElementNS(NS, 'g');
            g.setAttribute('class', 'bg-hatch-group');
            g.dataset.level = lvl;

            patches.forEach((p) => {
                const baseAngle = (rand() - 0.5) * 1.1;
                for (let i = 0; i < p.n; i++) {
                    const t = (i / Math.max(1, p.n - 1)) - 0.5;
                    const cx = p.x + t * p.w * 0.72 + (rand() - 0.5) * 26;
                    const cy = p.y + t * p.h * 0.45 + (rand() - 0.5) * 26;
                    const len = 75 + rand() * 140;
                    const ang = baseAngle + (i % 3 === 0 ? 1.18 : 0) + (rand() - 0.5) * 0.24;
                    const x1 = cx - Math.cos(ang) * len * 0.5;
                    const y1 = cy - Math.sin(ang) * len * 0.5;
                    const x2 = cx + Math.cos(ang) * len * 0.5;
                    const y2 = cy + Math.sin(ang) * len * 0.5;
                    const mx = (x1 + x2) / 2 + (rand() - 0.5) * 14;
                    const my = (y1 + y2) / 2 + (rand() - 0.5) * 14;

                    const path = document.createElementNS(NS, 'path');
                    path.setAttribute('pathLength', '100');
                    path.setAttribute('d', `M${x1.toFixed(1)},${y1.toFixed(1)} Q${mx.toFixed(1)},${my.toFixed(1)} ${x2.toFixed(1)},${y2.toFixed(1)}`);
                    const cls = i % 4 === 0 ? 'bg-stroke-red-dense' : (i % 2 === 0 ? 'bg-stroke-heavy' : 'bg-stroke-mid');
                    path.setAttribute('class', cls);
                    path.style.setProperty('--d', `${(i * 0.018).toFixed(3)}s`);
                    g.appendChild(path);
                }
            });
            svg.appendChild(g);
        });
    }

    function syncBgm(muted, paused) {
        const bgm = document.getElementById('stage3Bgm');
        const finished = postEvaluated && currentIndex >= posts.length - 1;
        if (!bgm || !stageEntered || finished) return;
        if (muted) {
            bgm.pause();
            return;
        }
        bgm.volume = paused ? 0.14 : 0.36;
        bgm.play().catch(() => {});
    }

    function clearMonsterTimers() {
        if (peekTimer) { clearTimeout(peekTimer); peekTimer = null; }
        if (hideMonTimer) { clearTimeout(hideMonTimer); hideMonTimer = null; }
    }

    function hideMonsterNow() {
        const monEl = document.getElementById('mon');
        const finished = postEvaluated && currentIndex >= posts.length - 1;
        if (monEl && !finished) {
            monEl.classList.remove('is-peeking');
            monEl.style.opacity = '0';
        }
    }

    function flashMonsterGlimpse(level, holdMs) {
        const finished = postEvaluated && currentIndex >= posts.length - 1;
        if (finished) return;
        const clamped = Math.max(0, Math.min(MONSTER_LURK_LEVELS.length - 1, level));
        const cfg = MONSTER_LURK_LEVELS[clamped];
        const monEl = document.getElementById('mon');
        const monEmotion = document.getElementById('monEmotion');

        if (hideMonTimer) { clearTimeout(hideMonTimer); hideMonTimer = null; }
        if (monEmotion) monEmotion.textContent = cfg.label;
        if (monEl) {
            monEl.classList.add('is-peeking');
            monEl.style.opacity = String(cfg.opacity);
            monEl.style.transform = `translateY(${cfg.y}px) scale(${cfg.scale})`;
            monEl.style.filter = `brightness(${cfg.brightness}) contrast(1.12) drop-shadow(0 8px 24px rgba(0, 0, 0, .92))`;
        }
        hideMonTimer = setTimeout(() => { hideMonsterNow(); }, holdMs || 1350);
    }

    function scheduleNextPeek() {
        if (peekTimer) { clearTimeout(peekTimer); peekTimer = null; }
        const finished = postEvaluated && currentIndex >= posts.length - 1;
        if (!stageEntered || isPaused || !guideShownOnce || finished) return;
        const delay = 5200 + Math.floor(Math.random() * 2200);
        peekTimer = setTimeout(() => {
            if (!stageEntered || isPaused) return;
            flashMonsterGlimpse(Math.min(5, wrongHits), 1350);
            scheduleNextPeek();
        }, delay);
    }

    function clearAmbientTimer() {
        if (ambientTimer) { clearTimeout(ambientTimer); ambientTimer = null; }
    }

    function scheduleNextAmbient() {
        clearAmbientTimer();
        const finished = postEvaluated && currentIndex >= posts.length - 1;
        if (!stageEntered || isPaused || !guideShownOnce || finished) return;
        const modal = document.getElementById('stage3GuideModal');
        if (modal && !modal.hidden) return;
        const delay = 7500 + Math.floor(Math.random() * 6000);
        ambientTimer = setTimeout(() => {
            if (!stageEntered || isPaused) return;
            const gm = document.getElementById('stage3GuideModal');
            if (gm && !gm.hidden) return;
            let idx = Math.floor(Math.random() * AMBIENT_SOUNDS.length);
            if (AMBIENT_SOUNDS.length > 1 && idx === lastAmbientIdx) idx = (idx + 1) % AMBIENT_SOUNDS.length;
            lastAmbientIdx = idx;
            window.Sfx.play(AMBIENT_SOUNDS[idx]);
            scheduleNextAmbient();
        }, delay);
    }

    window.onSfxStateChange = (muted) => syncBgm(muted, isPaused);
    window.onPauseStateChange = (paused) => {
        isPaused = paused;
        syncBgm(window.Sfx.isMuted(), isPaused);
        if (isPaused) {
            clearMonsterTimers();
            clearAmbientTimer();
            hideMonsterNow();
        } else {
            scheduleNextPeek();
            scheduleNextAmbient();
        }
    };

    function setNayaEmotion(portraitKey) {
        const faceEl = document.getElementById('face');
        const wrapEl = document.getElementById('nayaPortraitWrap');
        const tagEl = document.getElementById('nayaEmotion');
        const meta = EMOTION_META[portraitKey] || EMOTION_META['06_pegang_ponsel'];

        if (faceEl) {
            if (meta.img && !faceEl.src.endsWith(meta.img)) faceEl.src = meta.img;
            faceEl.classList.remove('face-pop');
            void faceEl.offsetWidth;
            faceEl.classList.add('face-pop');
        }
        if (wrapEl) wrapEl.className = 'card-portrait ' + meta.cls;
        if (tagEl) {
            tagEl.textContent = meta.label;
            tagEl.className = 'emotion-tag ' + meta.cls;
        }
    }

    function sayInChat(speaker, text, portraitKey, moodOverride) {
        if (portraitKey) setNayaEmotion(portraitKey);
        const meta = EMOTION_META[portraitKey] || EMOTION_META['06_pegang_ponsel'];
        const isMonster = speaker !== 'NAYA';
        window.OmoriChat.speak(
            document.getElementById('say'),
            document.getElementById('chatSpeaker'),
            document.getElementById('chatCursor'),
            speaker,
            text,
            { voice: isMonster ? 'talkMonster' : 'talk', mood: moodOverride || meta.mood, speed: isMonster ? 26 : 20 }
        );
    }

    window.onCustomFace = function (portraitKey, sayText) {
        sayInChat('NAYA', sayText || '', portraitKey);
    };

    function renderGuideSlide(idx) {
        const slide = guideSlides[idx] || guideSlides[0];
        const metaEl = document.getElementById('guideStepMeta');
        if (metaEl) {
            const actionHint = idx >= guideSlides.length - 1 ? 'Klik kotak dialog untuk mulai!' : 'Klik kotak dialog untuk lanjut';
            metaEl.textContent = `Briefing ${idx + 1} / ${guideSlides.length} — ${actionHint}`;
        }
        window.OmoriChat.speak(
            document.getElementById('guideSay'),
            document.getElementById('guideSpeaker'),
            document.getElementById('guideCursor'),
            slide.speaker,
            slide.text,
            { voice: 'talk', mood: slide.mood, speed: 19 }
        );
    }

    function openGuideModal() {
        clearMonsterTimers();
        clearAmbientTimer();
        guideSlideIdx = 0;
        const modal = document.getElementById('stage3GuideModal');
        if (modal) {
            modal.hidden = false;
            const chatBox = document.getElementById('guideChatBox');
            if (chatBox) chatBox.focus();
            renderGuideSlide(0);
        }
    }

    function closeGuideModal() {
        if (window.OmoriChat.isTyping()) window.OmoriChat.complete();
        const modal = document.getElementById('stage3GuideModal');
        if (modal) modal.hidden = true;
        window.Sfx.play('click');
        if (!guideShownOnce) {
            guideShownOnce = true;
            window.StageUI.setFace('07_curiga', 'Hmm... jam dan tempatnya kelihatan. Kalau dia baca ini, dia tahu di mana kita berada!');
        }
        scheduleNextPeek();
        scheduleNextAmbient();
    }

    function advanceGuideSlide() {
        if (window.OmoriChat.isTyping()) {
            window.OmoriChat.complete();
            return;
        }
        window.Sfx.play('click');
        if (guideSlideIdx < guideSlides.length - 1) {
            guideSlideIdx++;
            renderGuideSlide(guideSlideIdx);
        } else {
            closeGuideModal();
        }
    }

    /* ============================================================
       POSTINGAN IG, PIN BERNOMOR, & STEMPEL AMAN / BOCOR
       ============================================================ */
    function postFallbackSvg(postId) {
        if (postId === 1) {
            return `<svg class="s3-post-svg" viewBox="0 0 400 180" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
                <defs>
                    <linearGradient id="s3Sky" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#3a295c"/>
                        <stop offset="55%" stop-color="#c4625a"/>
                        <stop offset="100%" stop-color="#f2b866"/>
                    </linearGradient>
                    <linearGradient id="s3Sea" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#6b446e"/>
                        <stop offset="100%" stop-color="#22354f"/>
                    </linearGradient>
                </defs>
                <rect width="400" height="112" fill="url(#s3Sky)"/>
                <circle cx="290" cy="88" r="26" fill="#ffe18c"/>
                <rect y="108" width="400" height="44" fill="url(#s3Sea)"/>
                <path d="M0 146 Q140 138 400 150 L400 180 L0 180 Z" fill="#c79f6b"/>
                <path d="M35 180 L52 72 M52 72 Q24 62 8 78 M52 72 Q44 48 24 46 M52 72 Q74 54 90 70" stroke="#1e1429" stroke-width="5" stroke-linecap="round" fill="none"/>
            </svg>`;
        }
        if (postId === 2) {
            return `<svg class="s3-post-svg" viewBox="0 0 400 180" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
                <rect width="400" height="180" fill="#2e2736"/>
                <rect y="128" width="400" height="52" fill="#5e4632"/>
                <polygon points="105,46 255,28 315,60 165,78" fill="#d9b07e" stroke="#1d140e" stroke-width="3"/>
                <polygon points="105,46 165,78 165,156 105,124" fill="#b4834e" stroke="#1d140e" stroke-width="3"/>
                <polygon points="165,78 315,60 315,138 165,156" fill="#c9975e" stroke="#1d140e" stroke-width="3"/>
                <polygon points="196,86 292,74 292,120 196,132" fill="#f7f4ec" stroke="#2e251e" stroke-width="2"/>
            </svg>`;
        }
        return `<svg class="s3-post-svg" viewBox="0 0 400 180" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
            <rect width="400" height="180" fill="#2b211c"/>
            <rect y="58" width="400" height="122" fill="#6b482e"/>
            <rect x="200" y="54" width="138" height="104" rx="4" transform="rotate(-6 269 106)" fill="#f3ead6" stroke="#1d140e" stroke-width="3"/>
            <ellipse cx="118" cy="132" rx="48" ry="15" fill="#e6dfd1" stroke="#1d140e" stroke-width="2.5"/>
            <rect x="86" y="82" width="64" height="48" rx="10" fill="#f7f2e8" stroke="#1d140e" stroke-width="3"/>
            <ellipse cx="118" cy="86" rx="27" ry="7" fill="#4f2c19"/>
        </svg>`;
    }

    function applyStampToField(key, stampKind) {
        if (postEvaluated) return;
        const p = posts[currentIndex];
        const field = p[key];
        if (!field || field.locked) return;

        stampedChoices[currentIndex][key] = stampKind;
        if (stampKind === 'safe') {
            field.state = 'keep';
        } else {
            field.state = (key === 'metadata') ? 'delete' : 'modify';
        }

        window.Sfx.play(stampKind === 'safe' ? 'scribble' : 'click');
        setNayaEmotion(stampKind === 'safe' ? '11_lega' : '07_curiga');
        renderPostCard();
        syncActionButtons();
    }

    function renderPostCard() {
        const p = posts[currentIndex];
        document.getElementById('dossierCaseLabel').textContent = `KASUS #03 • BUKTI ${currentIndex + 1}/${posts.length}`;

        const fotoText = (p.foto.state === 'modify' && p.foto.safePreviewText) ? p.foto.safePreviewText : p.foto.previewText;
        const captionText = p.caption.locked
            ? p.caption.text
            : (p.caption.state === 'modify' ? p.caption.safeText : (p.caption.state === 'delete' ? '<em>(Caption dihapus)</em>' : p.caption.originalText));
        const addText = p.additionalInfo.locked
            ? p.additionalInfo.originalText
            : (p.additionalInfo.state === 'modify' ? p.additionalInfo.safeText : (p.additionalInfo.state === 'delete' ? '<em>(Info tambahan dihapus)</em>' : p.additionalInfo.originalText));
        const metaText = p.metadata.locked
            ? p.metadata.originalText
            : (p.metadata.state === 'delete' ? '<em>(Metadata sensitif dihapus)</em>' : p.metadata.originalText);

        let pinNum = 0;
        const stampMap = stampedChoices[currentIndex] || {};

        const pinHtmlFor = (key) => {
            const field = p[key];
            if (field.locked) return '';
            pinNum++;
            const st = stampMap[key];
            const capHtml = st
                ? `<span class="s3-clue-cap ${st === 'safe' ? 'is-safe' : 'is-leak'}">${st === 'safe' ? 'AMAN' : 'BOCOR'}</span>`
                : '';
            return `<span class="s3-clue-right">${capHtml}<span class="s3-pin-badge ${st ? 'is-stamped' : ''}">${pinNum}</span></span>`;
        };

        const evalCls = (key) => {
            if (!postEvaluated || p[key].locked) return '';
            return isFieldCorrect(p[key]) ? 'is-correct-eval' : 'is-wrong-eval';
        };

        const fotoInteract = !p.foto.locked && !postEvaluated ? 'is-interactive' : '';

        document.getElementById('postCardContainer').innerHTML = `
            <article class="s3-ig-card">
                <div class="s3-ig-head">
                    <div class="s3-ig-user">
                        <img class="s3-ig-avatar" src="{{ asset('assets/potret/naya_stage_neutral.png') }}" alt="Avatar naya.contoh">
                        <div>
                            <div class="s3-ig-username">naya.contoh</div>
                            <div class="s3-ig-scenario">${p.scenarioTitle}</div>
                        </div>
                    </div>
                </div>

                <div class="s3-ig-photo-box">
                    <div class="s3-ig-photo-media">
                        ${postFallbackSvg(p.id)}
                        <img src="/assets/posts/post${p.id}.jpg"
                             alt="${p.foto.title}"
                             onerror="if(!this.dataset.triedPng){this.dataset.triedPng='1';this.src='/assets/posts/post${p.id}.png';}else{this.remove();}">
                    </div>
                    <div class="s3-photo-lock-badge">FOTO TERKUNCI</div>
                </div>

                ${!p.foto.locked ? `
                <div class="s3-clue-row ${fotoInteract} ${evalCls('foto')}" data-clue-key="foto">
                    <div class="s3-clue-text"><strong>${p.foto.title}:</strong> ${fotoText}</div>
                    ${pinHtmlFor('foto')}
                </div>` : ''}

                <div class="s3-ig-likes">&hearts; 128 suka</div>

                <div class="s3-clue-row ${!p.caption.locked && !postEvaluated ? 'is-interactive' : ''} ${evalCls('caption')}" data-clue-key="caption">
                    <div class="s3-clue-text">${captionText}</div>
                    ${pinHtmlFor('caption')}
                </div>

                <div class="s3-clue-row ${!p.additionalInfo.locked && !postEvaluated ? 'is-interactive' : ''} ${evalCls('additionalInfo')}" data-clue-key="additionalInfo">
                    <div class="s3-clue-text"><strong>${p.additionalInfo.label}:</strong> ${addText}</div>
                    ${pinHtmlFor('additionalInfo')}
                </div>

                <div class="s3-clue-row ${!p.metadata.locked && !postEvaluated ? 'is-interactive' : ''} ${evalCls('metadata')}" data-clue-key="metadata">
                    <div class="s3-clue-text"><strong>${p.metadata.label}:</strong> ${metaText}</div>
                    ${pinHtmlFor('metadata')}
                </div>
            </article>
        `;

        document.querySelectorAll('.s3-clue-row.is-interactive').forEach((row) => {
            row.onclick = () => {
                if (postEvaluated || !activeStamp) return;
                applyStampToField(row.dataset.clueKey, activeStamp);
            };
        });
    }

    function updateStampToolSelection() {
        document.querySelectorAll('.s3-stamp-tool').forEach((btn) => {
            btn.disabled = postEvaluated;
            btn.classList.toggle('is-selected', !postEvaluated && activeStamp === btn.dataset.stamp);
        });
    }

    function syncActionButtons() {
        const p = posts[currentIndex];
        const editable = FIELD_KEYS.filter((k) => !p[k].locked);
        const stampMap = stampedChoices[currentIndex] || {};
        const allStamped = editable.every((k) => Boolean(stampMap[k]));

        const confirmBtn = document.getElementById('confirmBtn');
        const nextBtn = document.getElementById('nextPostBtn');
        const retryBtn = document.getElementById('retryBtn');
        const nextStageBtn = document.getElementById('nextStageBtn');

        confirmBtn.hidden = postEvaluated;
        confirmBtn.disabled = !allStamped;

        const isLast = currentIndex >= posts.length - 1;
        nextBtn.hidden = !(postEvaluated && !isLast);
        retryBtn.hidden = !(postEvaluated && isLast);
        nextStageBtn.hidden = !(postEvaluated && isLast);
        updateStampToolSelection();
    }

    function updateBattleBars() {
        const totalAll = Math.max(1, totalEditableAllPosts());
        const waterPct = Math.min(100, Math.round((waterCount / totalAll) * 100));

        document.getElementById('privasiBar').style.width = `${privasiHp}%`;
        document.getElementById('privasiVal').textContent = `${privasiHp}/100`;

        document.getElementById('coretBar').style.width = `${waterPct}%`;
        document.getElementById('coretVal').textContent = `${waterCount}/${totalAll}`;

        document.getElementById('monHpBar').style.width = `${monHp}%`;
        document.getElementById('monHpVal').textContent = `${monHp}/100`;

        const doneCount = totalPostScores.filter((v) => v !== undefined).length;
        const pct = doneCount >= posts.length ? 100 : Math.max(1, Math.round((doneCount / posts.length) * 100));
        document.getElementById('stageProgressFill').style.width = `${pct}%`;
        document.getElementById('stageProgressPct').textContent = `${pct}%`;
        document.getElementById('stageProgressBar').setAttribute('aria-valuenow', String(pct));
        document.getElementById('stageProgressStep').textContent = `BUKTI ${currentIndex + 1} / ${posts.length}`;
    }

    function applyResult(correct, total) {
        const totalAll = Math.max(1, totalEditableAllPosts());
        const step = Math.round(100 / totalAll);
        const wrong = Math.max(0, total - correct);

        if (correct > 0) {
            waterCount = Math.min(totalAll, waterCount + correct);
            monHp = Math.max(0, monHp - correct * step);
        }
        if (wrong > 0) {
            privasiHp = Math.max(0, privasiHp - wrong * step);
            wrongHits = Math.min(5, wrongHits + wrong);
            const dangerTint = document.getElementById('dangerTint');
            if (dangerTint) dangerTint.style.setProperty('--danger', String(Math.min(0.85, wrongHits * 0.17)));
            document.querySelectorAll('#bgArsiranLayer .bg-hatch-group').forEach((grp) => {
                grp.classList.toggle('is-active', Number(grp.dataset.level || 0) <= wrongHits);
            });
            flashMonsterGlimpse(Math.min(5, wrongHits), 1550);
        }

        updateBattleBars();
    }

    function openWrongModal(wrongItems) {
        const modal = document.getElementById('wrongModal');
        const list = document.getElementById('wrongModalList');
        if (!modal || !list) return;
        list.innerHTML = wrongItems.map((item) => `
            <div class="s3-wrong-item">
                <strong>${item.name}</strong>
                <div class="s3-wrong-yours">Cap kamu: ${item.yours}</div>
                <div class="s3-wrong-right">Seharusnya: ${item.expected}</div>
                <div>${item.reason}</div>
            </div>
        `).join('');
        modal.hidden = false;
    }

    function confirmCurrentPost() {
        if (postEvaluated) return;
        const p = posts[currentIndex];
        const editable = FIELD_KEYS.filter((k) => !p[k].locked);
        const stampMap = stampedChoices[currentIndex] || {};
        if (!editable.every((k) => Boolean(stampMap[k]))) return;

        postEvaluated = true;
        activeStamp = null;

        let correctCount = 0;
        const wrongItems = [];
        editable.forEach((key) => {
            const field = p[key];
            if (isFieldCorrect(field)) {
                correctCount++;
            } else {
                const yoursLabel = stampMap[key] === 'safe' ? 'AMAN' : 'BOCOR';
                const expLabel = field.expected === 'keep' ? 'AMAN' : 'BOCOR';
                wrongItems.push({
                    name: fieldDisplayName(p, key),
                    yours: yoursLabel,
                    expected: expLabel,
                    reason: field.reason
                });
            }
        });

        const postScore = Math.round((correctCount / editable.length) * 100);
        totalPostScores[currentIndex] = postScore;
        const avgStageScore = Math.round(totalPostScores.reduce((a, b) => a + b, 0) / posts.length);
        window.MiniGame.saveStageScore(3, avgStageScore);

        applyResult(correctCount, editable.length);
        renderPostCard();
        syncActionButtons();

        window.StageUI.pulse(wrongItems.length === 0 ? 'good' : 'bad');

        if (currentIndex === posts.length - 1) {
            clearMonsterTimers();
            clearAmbientTimer();
            const bgm = document.getElementById('stage3Bgm');
            if (bgm) bgm.pause();
            window.StageUI.reactMonster(avgStageScore / 100);
            const monEmo = document.getElementById('monEmotion');
            if (monEmo) {
                monEmo.textContent = avgStageScore >= 100 ? 'LENYAP' : (avgStageScore >= 60 ? 'MELEMAH' : 'MERAJALELA');
            }
        } else if (correctCount === editable.length) {
            window.StageUI.setFace('11_lega', 'Semua petunjuk di bukti ini tepat! Klik "Bukti berikutnya" untuk memeriksa berkas selanjutnya.');
        } else {
            window.StageUI.setFace('04_cemas', 'Ada petunjuk yang terlewat di bukti ini... Aku harus lebih teliti.');
        }

        if (wrongItems.length > 0) {
            openWrongModal(wrongItems);
        }
    }

    function goToNextPost() {
        if (currentIndex >= posts.length - 1) return;
        const folder = document.getElementById('dossierFolder');
        window.Sfx.play('curtain');
        if (folder) {
            folder.classList.remove('is-flipping');
            void folder.offsetWidth;
            folder.classList.add('is-flipping');
        }
        currentIndex++;
        postEvaluated = false;
        activeStamp = null;
        renderPostCard();
        syncActionButtons();
        updateBattleBars();
        window.StageUI.setFace('07_curiga', `Bukti ${currentIndex + 1}/3 dibuka. Periksa tiap petunjuk ber-pin merah dengan stempel AMAN atau BOCOR.`);
    }

    function initStampDragAndClick() {
        const clearHover = () => {
            document.querySelectorAll('.s3-clue-row.is-drop-hover').forEach((el) => el.classList.remove('is-drop-hover'));
        };

        const findTargetRowAt = (x, y) => {
            const el = document.elementFromPoint(x, y);
            return el ? el.closest('.s3-clue-row.is-interactive') : null;
        };

        document.querySelectorAll('.s3-stamp-tool').forEach((btn) => {
            btn.addEventListener('pointerdown', (e) => {
                if (postEvaluated) return;
                const kind = btn.dataset.stamp;
                dragState = {
                    kind,
                    startX: e.clientX,
                    startY: e.clientY,
                    moved: false,
                    ghost: null
                };
            });
            btn.addEventListener('click', (e) => {
                if (postEvaluated || e.detail !== 0) return;
                const kind = btn.dataset.stamp;
                activeStamp = (activeStamp === kind) ? null : kind;
                window.Sfx.play('click');
                updateStampToolSelection();
            });
        });

        window.addEventListener('pointermove', (e) => {
            if (!dragState) return;
            const dist = Math.hypot(e.clientX - dragState.startX, e.clientY - dragState.startY);
            if (!dragState.moved && dist > 8) {
                dragState.moved = true;
                const ghost = document.createElement('div');
                ghost.className = `s3-drag-ghost ${dragState.kind === 'safe' ? 'is-safe' : 'is-leak'}`;
                ghost.textContent = dragState.kind === 'safe' ? 'AMAN' : 'BOCOR';
                document.body.appendChild(ghost);
                dragState.ghost = ghost;
            }
            if (dragState.moved && dragState.ghost) {
                dragState.ghost.style.left = `${e.clientX}px`;
                dragState.ghost.style.top = `${e.clientY}px`;
                clearHover();
                const target = findTargetRowAt(e.clientX, e.clientY);
                if (target) target.classList.add('is-drop-hover');
            }
        });

        const endDrag = (e) => {
            if (!dragState) return;
            const current = dragState;
            dragState = null;
            clearHover();
            if (current.ghost) current.ghost.remove();

            if (current.moved) {
                const target = findTargetRowAt(e.clientX, e.clientY);
                if (target && !postEvaluated) {
                    applyStampToField(target.dataset.clueKey, current.kind);
                }
            } else if (!postEvaluated) {
                activeStamp = (activeStamp === current.kind) ? null : current.kind;
                window.Sfx.play('click');
                updateStampToolSelection();
            }
        };

        window.addEventListener('pointerup', endDrag);
        window.addEventListener('pointercancel', endDrag);
    }

    function resetStage3(silent) {
        posts = initialPosts();
        initStampState();
        currentIndex = 0;
        totalPostScores = [];
        postEvaluated = false;
        activeStamp = null;
        privasiHp = 100;
        monHp = 100;
        waterCount = 0;
        wrongHits = 0;
        dialogIndex = 0;

        clearMonsterTimers();
        clearAmbientTimer();
        const dangerTint = document.getElementById('dangerTint');
        if (dangerTint) dangerTint.style.setProperty('--danger', '0');
        document.querySelectorAll('#bgArsiranLayer .bg-hatch-group').forEach((grp) => grp.classList.remove('is-active'));

        const wrongModal = document.getElementById('wrongModal');
        if (wrongModal) wrongModal.hidden = true;

        window.StageUI.resetMonster();
        hideMonsterNow();
        document.getElementById('monEmotion').textContent = 'MENGINTAI';
        renderPostCard();
        syncActionButtons();
        updateBattleBars();
        syncBgm(window.Sfx.isMuted(), isPaused);

        if (!silent) {
            window.StageUI.setFace('07_curiga', 'Hmm... jam dan tempatnya kelihatan. Kalau dia baca ini, dia tahu di mana kita berada!');
            scheduleNextPeek();
            scheduleNextAmbient();
        } else {
            setNayaEmotion('06_pegang_ponsel');
        }
    }

    window.onStageReset = () => resetStage3(false);

    window.onStageEnter = () => {
        stageEntered = true;
        syncBgm(window.Sfx.isMuted(), isPaused);
        const curtains = document.getElementById('stageCurtains');
        if (curtains) {
            curtains.hidden = false;
            curtains.classList.remove('is-open');
            window.Sfx.play('curtain');
            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    curtains.classList.add('is-open');
                });
            });
            setTimeout(() => {
                curtains.hidden = true;
                if (!guideShownOnce) {
                    openGuideModal();
                } else {
                    scheduleNextPeek();
                    scheduleNextAmbient();
                }
            }, 1080);
        } else if (!guideShownOnce) {
            openGuideModal();
        }
    };

    document.addEventListener('DOMContentLoaded', () => {
        buildBgArsiran();
        resetStage3(true);
        initStampDragAndClick();

        document.getElementById('confirmBtn').onclick = confirmCurrentPost;
        document.getElementById('nextPostBtn').onclick = goToNextPost;
        document.getElementById('retryBtn').onclick = () => {
            window.Sfx.play('click');
            resetStage3(false);
        };
        document.getElementById('closeWrongModalBtn').onclick = () => {
            window.Sfx.play('click');
            document.getElementById('wrongModal').hidden = true;
        };
        document.getElementById('wrongModal').onclick = (e) => {
            if (e.target.id === 'wrongModal') document.getElementById('wrongModal').hidden = true;
        };

        document.getElementById('openGuideBtn').onclick = () => {
            window.Sfx.play('click');
            openGuideModal();
        };
        document.getElementById('guideChatBox').onclick = advanceGuideSlide;
        document.getElementById('guideChatBox').onkeydown = (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                advanceGuideSlide();
            }
        };
        document.getElementById('skipGuideBtn').onclick = closeGuideModal;
        document.getElementById('stage3GuideModal').onclick = (e) => {
            if (e.target.id === 'stage3GuideModal') closeGuideModal();
        };

        document.getElementById('dialog').onclick = () => {
            if (window.OmoriChat.isTyping()) {
                window.OmoriChat.complete();
                return;
            }
            window.Sfx.play('click');
            dialogIndex = (dialogIndex + 1) % idleDialogLines.length;
            const line = idleDialogLines[dialogIndex];
            sayInChat('NAYA', line.text, line.portrait, line.mood);
        };

        const monsterLine = () => {
            flashMonsterGlimpse(Math.min(5, wrongHits), 1550);
            window.StageUI.pulse('bad');
            sayInChat('MATA PENGINTAI', 'Foto, tag lokasi, dan metadata EXIF-mu selalu meninggalkan jejak yang bisa kubaca...', '04_cemas', 'tense');
        };
        document.getElementById('mon').onclick = monsterLine;
        document.getElementById('monsterCard').onclick = monsterLine;

        document.getElementById('nayaCard').onclick = () => {
            window.StageUI.pulse('good');
            sayInChat('NAYA', 'Tarik napas dulu. Cap tiap petunjuk ber-pin merah dengan AMAN atau BOCOR.', '12_melawan', 'normal');
        };
    });
</script>
@endsection
