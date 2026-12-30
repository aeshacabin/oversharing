@extends('layouts.game')

@section('title', 'Stage 4: Suaramu Ceritamu — Pikir Sebelum Posting')

@section('styles')
<style>
    /* 1. Latar Belakang Goa Pixel Art Fullscreen (paling belakang) */
    #caveBgCanvas {
        position: fixed;
        inset: 0;
        width: 100vw;
        height: 100vh;
        z-index: 0;
        display: block;
        pointer-events: none;
        image-rendering: pixelated;
        image-rendering: crisp-edges;
    }

    /* Lentera Kuning Gantung di Kanan Atas Goa (di bawah status pill kanan atas) */
    .s4-cave-lantern {
        position: fixed;
        top: 66px;
        right: 17%;
        width: 72px;
        height: 118px;
        z-index: 1;
        pointer-events: none;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .s4-lantern-glow {
        position: absolute;
        top: 58px;
        left: 50%;
        width: 240px;
        height: 240px;
        transform: translate(-50%, -50%);
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255, 224, 112, 0.58) 0%, rgba(242, 168, 42, 0.26) 40%, rgba(242, 168, 42, 0) 72%);
        animation: flicker 2.6s ease-in-out infinite;
        pointer-events: none;
    }

    .s4-lantern-svg {
        position: relative;
        z-index: 2;
        width: 52px;
        height: 104px;
        image-rendering: pixelated;
        filter: drop-shadow(0 0 10px rgba(255, 211, 89, 0.72));
        animation: s4LanternSway 4.2s ease-in-out infinite;
        transform-origin: top center;
    }

    @keyframes flicker {
        0%, 100% { opacity: 0.76; transform: translate(-50%, -50%) scale(1); }
        16%      { opacity: 0.98; transform: translate(-50%, -50%) scale(1.05); }
        34%      { opacity: 0.64; transform: translate(-50%, -50%) scale(0.96); }
        52%      { opacity: 1.00; transform: translate(-50%, -50%) scale(1.06); }
        71%      { opacity: 0.70; transform: translate(-50%, -50%) scale(0.98); }
        88%      { opacity: 0.93; transform: translate(-50%, -50%) scale(1.03); }
    }

    @keyframes s4LanternSway {
        0%, 100% { transform: rotate(-1.5deg); }
        50%      { transform: rotate(1.5deg); }
    }

    .omori-dark-vignette,
    .omori-danger-tint,
    .bg-arsiran-layer {
        z-index: 1;
    }

    /* Layer UI Utama di Paling Depan */
    .omori-topbar,
    .omori-actions,
    .omori-chat-wrap {
        position: relative;
        z-index: 8;
    }

    /* 2. Arena Fokus Tengah: Monster TV Gema besar di belakang bar audio */
    .s4-arena-full {
        grid-area: arena;
        position: relative;
        min-height: 0;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        align-items: center;
        overflow: visible;
        z-index: 5;
    }

    .s4-lantern-float {
        position: absolute;
        left: 0;
        top: 6px;
        width: 212px;
        z-index: 9;
    }

    .s4-status-pill {
        position: absolute;
        top: 6px;
        right: 0;
        z-index: 9;
        padding: 4px 10px;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        background: rgba(12, 8, 20, 0.90);
        border: 2px solid var(--line);
        color: #d6d2e0;
        box-shadow: 0 0 0 2px #000;
        pointer-events: none;
    }

    .s4-status-pill.is-danger {
        border-color: #ff4466;
        background: #3d0d1a;
        color: #ffd4de;
    }

    .s4-status-pill.is-safe {
        border-color: #8fbfae;
        background: #102a20;
        color: #c7f7e6;
    }

    .s4-tv-stage {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        pointer-events: none;
        z-index: 2;
    }

    /* Bar Audio 30% di belakang Monster Gema & Bar Kontrol */
    .s4-bg-audio-bars {
        position: absolute;
        inset: 38% 12% 16px;
        z-index: 1;
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 6px;
        opacity: 0.30;
        pointer-events: none;
    }

    .s4-bg-audio-bars i {
        flex: 1;
        display: block;
        height: calc(14% + var(--base, 12%) * 0.28);
        min-height: 10px;
        max-height: 92%;
        background: linear-gradient(180deg, #ff8ea2 0%, #c0405a 55%, #471222 100%);
        border: 1px solid rgba(255, 215, 225, 0.35);
        box-shadow: 0 0 8px rgba(192, 64, 90, 0.45);
        transition: height .14s steps(4), opacity .2s ease, background .25s ease;
    }

    .s4-bg-audio-bars.is-playing i {
        animation: s4BgEq var(--spd, 0.5s) steps(4) var(--del, 0s) infinite alternate;
    }

    .s4-bg-audio-bars.is-muted i {
        height: 6% !important;
        animation: none !important;
        background: #58507a;
        box-shadow: none;
    }

    @keyframes s4BgEq {
        0%   { height: calc(15% * var(--vol, 0.8)); }
        50%  { height: calc(var(--peak, 78%) * var(--vol, 0.8)); }
        100% { height: calc(var(--mid, 45%) * var(--vol, 0.8)); }
    }

    #gemaTvCanvas {
        position: relative;
        z-index: 2;
        width: 100%;
        height: 100%;
        display: block;
        image-rendering: pixelated;
        image-rendering: crisp-edges;
    }

    /* 3. Layer 2 Tangan Monster Raksasa (Merayap terus dari tepi menuju mulut Naya di TV) */
    .s4-hands-layer {
        position: fixed;
        inset: 0;
        z-index: 6;
        pointer-events: none;
        overflow: hidden;
    }

    /* Saat kalah / menutup mulut Naya, naik di atas layar TV & bar audio namun tetap di bawah overlay KAMU TELAT */
    .s4-hands-layer.is-covering-mouth {
        z-index: 14;
    }

    .s4-hand-wrap {
        position: fixed;
        left: 0;
        top: 0;
        width: clamp(270px, 34vw, 500px);
        height: clamp(165px, 21vw, 305px);
        transform-origin: 0 0;
        will-change: transform;
    }

    /* Ekstensi lengan kabel gelap agar tangan tetap tersambung ke tepi layar saat merayap ke tengah TV */
    .s4-hand-wrap::before {
        content: "";
        position: absolute;
        top: 35%;
        height: 31%;
        width: 520px;
        background:
            repeating-linear-gradient(
                90deg,
                #1c1724 0 18px,
                #292130 18px 28px,
                #15111c 28px 40px
            );
        border-top: 4px solid #09070e;
        border-bottom: 4px solid #09070e;
        box-shadow: inset 0 6px 0 #3b3045, inset 0 -5px 0 #541e33;
        pointer-events: none;
    }

    #handLeftWrap::before {
        right: calc(100% - 6px);
    }

    #handRightWrap::before {
        left: calc(100% - 6px);
    }

    .s4-hand-idle {
        width: 100%;
        height: 100%;
    }

    .s4-hand-canvas {
        width: 100%;
        height: 100%;
        display: block;
        image-rendering: pixelated;
        image-rendering: crisp-edges;
        filter: drop-shadow(0 8px 18px rgba(0, 0, 0, 0.92));
    }

    /* Overlay End Game "KAMU TELAT." — Transisi blackout penuh lalu teks & tombol fade-in bertahap */
    .s4-gameover-overlay {
        position: fixed;
        inset: 0;
        z-index: 30;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 28px 20px;
        background: #000000;
        opacity: 0;
        pointer-events: none;
        transition: opacity 1.7s ease-in-out;
    }

    .s4-gameover-overlay[hidden] {
        display: none !important;
    }

    .s4-gameover-overlay.is-blackout {
        opacity: 1;
        pointer-events: auto;
    }

    .s4-gameover-stage {
        position: relative;
        z-index: 2;
        width: min(560px, 92vw);
        padding: 12px 16px;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 16px;
    }

    /* Elemen visual besar samar Gema berdiri penuh di belakang Naya membekap mulutnya (75-90vh, sisi kiri) */
    .s4-gameover-ghost {
        position: fixed;
        left: clamp(6px, 2vw, 34px);
        bottom: 0;
        top: auto;
        transform: none;
        height: clamp(440px, 84vh, 90vh);
        width: min(31vw, calc(84vh * 180 / 260));
        aspect-ratio: 180 / 260;
        z-index: 1;
        pointer-events: none;
        opacity: 0;
        transition: opacity 1.1s ease-out;
    }

    .s4-gameover-overlay.is-title-visible .s4-gameover-ghost {
        opacity: 1;
    }

    .s4-gameover-ghost-inner {
        width: 100%;
        height: 100%;
        opacity: 0.44;
        filter: drop-shadow(0 0 22px rgba(255, 36, 76, 0.24));
    }

    .s4-gameover-overlay.is-title-visible .s4-gameover-ghost-inner {
        animation: s4GhostTvFlicker 3.6s steps(2, end) infinite;
    }

    .s4-gameover-ghost-inner canvas {
        width: 100%;
        height: 100%;
        display: block;
        object-fit: contain;
        object-position: bottom left;
        image-rendering: pixelated;
        image-rendering: crisp-edges;
    }

    @keyframes s4GhostTvFlicker {
        0%   { opacity: 0.41; transform: translate(0, 0); }
        11%  { opacity: 0.48; transform: translate(0, 0); }
        14%  { opacity: 0.20; transform: translate(-2px, 1px); }
        18%  { opacity: 0.46; transform: translate(1px, 0); }
        34%  { opacity: 0.39; transform: translate(0, 0); }
        49%  { opacity: 0.50; transform: translate(0, -1px); }
        52%  { opacity: 0.22; transform: translate(2px, 0); }
        56%  { opacity: 0.43; transform: translate(-1px, 0); }
        76%  { opacity: 0.38; transform: translate(0, 0); }
        83%  { opacity: 0.18; transform: translate(1px, 1px); }
        87%  { opacity: 0.47; transform: translate(0, 0); }
        100% { opacity: 0.41; transform: translate(0, 0); }
    }

    @media (max-width: 820px) {
        .s4-gameover-ghost {
            bottom: 0;
            left: 0;
            height: 54vh;
            width: calc(54vh * 180 / 260);
        }
        .s4-gameover-overlay.is-title-visible .s4-gameover-ghost {
            opacity: 0.46;
        }
    }

    .s4-gameover-title {
        margin: 0;
        font-size: clamp(34px, 5.5vw, 56px);
        font-weight: 700;
        letter-spacing: 0.14em;
        color: #ff3b5c;
        text-shadow: 0 0 18px rgba(255, 48, 86, 0.88), 0 0 42px rgba(255, 24, 64, 0.52), 4px 4px 0 #1a0208;
        opacity: 0;
        transform: translateY(8px);
        transition: opacity 1.2s ease-out, transform 1.2s ease-out;
    }

    .s4-gameover-overlay.is-title-visible .s4-gameover-title {
        opacity: 1;
        transform: translateY(0);
        animation: turbBoilHeavy .36s steps(1) infinite;
    }

    .s4-gameover-sub {
        margin: 0;
        font-size: 15px;
        color: #dfd3d9;
        line-height: 1.55;
        max-width: 48ch;
        opacity: 0;
        transform: translateY(8px);
        transition: opacity 0.8s ease-out, transform 0.8s ease-out;
    }

    .s4-gameover-sub .s4-selamanya {
        color: #ff4769;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-shadow: 0 0 12px rgba(255, 59, 92, 0.78), 2px 2px 0 #1a0208;
    }

    .s4-gameover-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        margin-top: 8px;
        opacity: 0;
        transform: translateY(8px);
        pointer-events: none;
        transition: opacity 0.8s ease-out, transform 0.8s ease-out;
    }

    .s4-gameover-overlay.is-cta-visible .s4-gameover-sub,
    .s4-gameover-overlay.is-cta-visible .s4-gameover-actions {
        opacity: 1;
        transform: translateY(0);
        pointer-events: auto;
    }

    #gameOverScoreBtn {
        min-width: 196px;
        padding: 12px 22px;
        background: #2b0812;
        border: 2px solid #ff4769;
        color: #fff0f4;
        box-shadow: 0 0 18px rgba(255, 59, 92, 0.35), 0 0 0 2px #000;
        font-weight: 700;
        letter-spacing: 0.05em;
    }

    #gameOverScoreBtn:hover {
        background: #470e1d;
        border-color: #ff7a93;
        box-shadow: 0 0 24px rgba(255, 71, 105, 0.6), 0 0 0 2px #000;
    }

    /* 4. Bar Audio Kontrol Ringkas di Bagian Bawah (di depan Gema & sejajar rapi di atas tombol aksi) */
    .s4-audio-bar {
        position: relative;
        width: min(560px, 100%);
        margin: 0 auto 4px;
        padding: 10px 16px 12px;
        background: rgba(10, 8, 18, 0.94);
        border: 2px solid #0b0812;
        border-radius: 10px 14px 12px 8px;
        --sketch-border: #9a8cc2;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.92);
        display: flex;
        flex-direction: column;
        gap: 8px;
        z-index: 8;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .s4-audio-bar.is-playing {
        --sketch-border: #ffd166;
    }

    .s4-audio-bar.is-muted {
        --sketch-border: #e85574;
    }

    .s4-audio-bar.is-hint {
        --sketch-border: #f6c453;
        box-shadow: 0 0 18px rgba(246, 196, 83, 0.42), 0 12px 30px rgba(0, 0, 0, 0.92);
    }

    .s4-bar-head {
        display: flex;
        align-items: center;
        justify-content: center;
        border-bottom: 1px dashed rgba(174, 180, 204, 0.25);
        padding-bottom: 6px;
    }

    .s4-bar-title {
        font-size: 14px;
        font-weight: 700;
        color: #fff;
        letter-spacing: 0.04em;
        text-align: center;
    }

    .s4-vol-controls {
        display: grid;
        grid-template-columns: auto auto minmax(0, 1fr) auto 52px;
        align-items: center;
        gap: 9px;
    }

    .s4-step-btn {
        width: 30px;
        height: 30px;
        padding: 0;
        font-size: 16px;
        font-weight: 700;
        line-height: 1;
        border-radius: 7px;
    }

    .s4-vol-slider {
        width: 100%;
        height: 10px;
        accent-color: #e85574;
        cursor: pointer;
    }

    .s4-vol-val {
        font-size: 13px;
        font-weight: 700;
        text-align: right;
        color: #fff;
    }

    /* Tombol Play/Stop Audio sejajar horizontal bersama Pedang & Ulang */
    .s4-play-action-btn {
        height: 54px;
        padding: 0 18px;
        font-size: 14px;
        font-weight: 700;
        letter-spacing: 0.03em;
        border: 3px solid #d99a2b;
        border-radius: 12px 9px 13px 10px;
        background: #241809;
        color: #ffe8a3;
        box-shadow: 0 0 0 3px #000, 0 6px 18px rgba(0, 0, 0, .85);
        white-space: nowrap;
        animation: turbBoilHeavy .36s steps(1) infinite, actionJitter .48s steps(2) infinite;
    }

    .s4-play-action-btn:hover:not(:disabled) {
        background: #38250e;
        border-color: #fff;
        color: #fff;
        transform: scale(1.05);
    }

    .s4-play-action-btn.is-playing {
        border-color: #e85574;
        background: #3b101e;
        color: #ffd4de;
    }

    .s4-play-action-btn.is-playing:hover:not(:disabled) {
        background: #54162a;
        border-color: #fff;
        color: #fff;
    }

    .s4-play-action-btn.is-gema-attacking {
        border-color: #ff5c7c;
        background: #611528;
        color: #fff;
        box-shadow: 0 0 16px rgba(255, 92, 124, 0.85), 0 0 0 3px #000;
    }

    .omori-icon-action.action-review {
        background: #130f22;
        border-color: #f6c453;
        color: #ffe699;
    }

    .omori-icon-action.action-review:hover:not(:disabled) {
        background: #29200b;
        border-color: #fff;
        color: #fff;
        transform: scale(1.08);
    }

    /* State Animasi Gelombang Gema & Parry */
    .s4-bg-audio-bars.is-gema-attacking {
        opacity: 0.72;
        transition: opacity .12s ease;
    }

    .s4-bg-audio-bars.is-gema-attacking i {
        background: linear-gradient(180deg, #ffffff 0%, #ff2e55 38%, #7a091f 100%) !important;
        border-color: #ffd4de !important;
        box-shadow: 0 0 14px rgba(255, 46, 85, 0.95) !important;
        animation: s4GemaAttackSpike 0.22s steps(3) infinite alternate !important;
    }

    @keyframes s4GemaAttackSpike {
        0%   { height: 35%; filter: brightness(1); }
        100% { height: 96%; filter: brightness(1.45); }
    }

    .s4-audio-bar.is-gema-attacking {
        --sketch-border: #ff2e55;
        box-shadow: 0 0 24px rgba(255, 46, 85, 0.65), 0 12px 30px rgba(0, 0, 0, 0.92);
    }

    .s4-audio-bar.is-parry-success {
        --sketch-border: #8fbfae;
        box-shadow: 0 0 24px rgba(143, 191, 174, 0.65), 0 12px 30px rgba(0, 0, 0, 0.92);
    }

    /* Pop-up Modal Ringan Antar Ronde & Review */
    .s4-modal-backdrop-soft {
        background: rgba(3, 2, 8, 0.56);
    }

    .s4-modal-card {
        width: min(560px, 94vw);
        background: #0c0916;
        border: 2px solid #7d7594;
        box-shadow: 0 0 0 3px #000, 0 14px 36px rgba(0, 0, 0, 0.92);
        padding: 18px 20px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        animation: cardIn .18s ease-out;
    }

    .s4-modal-card.is-wide {
        width: min(720px, 95vw);
    }

    .s4-modal-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding-bottom: 8px;
        border-bottom: 1px dashed rgba(174, 180, 204, 0.25);
    }

    .s4-modal-scroll {
        max-height: 48vh;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 8px;
        padding-right: 4px;
    }

    .s4-fb-item {
        padding: 9px 11px;
        background: #141022;
        border: 1px solid #3f385c;
        font-size: 13px;
        line-height: 1.45;
    }

    .s4-fb-item .quote {
        color: #9e97b8;
        font-size: 12px;
        margin: 4px 0;
    }

    .s4-pill-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 3px 10px;
        font-size: 12.5px;
        background: #141022;
        border: 2px solid var(--line);
        box-shadow: 0 0 0 2px #000;
    }

    @media (max-width: 900px) {
        .s4-cave-lantern {
            top: 96px;
            right: 16px;
            width: 48px;
            height: 84px;
        }
        .s4-lantern-svg {
            width: 36px;
            height: 74px;
        }
        .s4-arena-full {
            min-height: 300px;
            padding-top: 72px;
        }
        .s4-lantern-float {
            width: 176px;
            top: 2px;
        }
        .s4-status-pill {
            top: 2px;
            font-size: 10.5px;
        }
        .s4-hand-wrap {
            width: 210px;
            height: 130px;
        }
        .s4-vol-controls {
            grid-template-columns: auto auto minmax(0, 1fr) auto 48px;
            gap: 6px;
        }
        .s4-play-action-btn {
            height: 46px;
            padding: 0 14px;
            font-size: 13px;
        }
    }

    /* Nuansa kabut & pendaran merah tipis untuk potret Gema TV di modal intro */
    .s4-intro-gema-mist {
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at 50% 44%, rgba(255, 42, 82, 0.28) 0%, rgba(128, 14, 38, 0.16) 46%, rgba(9, 7, 16, 0) 78%);
        animation: s4IntroMistPulse 2.8s ease-in-out infinite;
        pointer-events: none;
    }

    .s4-intro-gema-canvas {
        position: relative;
        z-index: 1;
        width: 100%;
        height: 100%;
        display: block;
        image-rendering: pixelated;
        image-rendering: crisp-edges;
    }

    @keyframes s4IntroMistPulse {
        0%, 100% { opacity: 0.65; }
        50%      { opacity: 1; }
    }
</style>
@endsection

@section('intro_monster')
    <div class="s4-intro-gema-mist" aria-hidden="true"></div>
    <canvas id="introGemaTvCanvas" class="s4-intro-gema-canvas" width="96" height="96" aria-label="Monster TV Statis Gema"></canvas>
@endsection

@section('custom_stage')
    <!-- Layer 0: Latar Belakang Goa Pixel Art Fullscreen -->
    <canvas id="caveBgCanvas" aria-hidden="true"></canvas>

    <!-- Layer 1: Lentera Kuning Gantung Kanan Atas + Vignette + Arsiran -->
    <div class="s4-cave-lantern" aria-hidden="true">
        <div class="s4-lantern-glow"></div>
        <svg class="s4-lantern-svg" viewBox="0 0 22 44" shape-rendering="crispEdges">
            <!-- Rantai gantung dari stalaktit -->
            <rect x="10" y="0" width="2" height="14" fill="#322942"/>
            <rect x="9" y="3" width="4" height="2" fill="#52456b"/>
            <rect x="9" y="8" width="4" height="2" fill="#52456b"/>
            <rect x="9" y="13" width="4" height="2" fill="#52456b"/>
            <!-- Atap besi lentera -->
            <rect x="6" y="15" width="10" height="2" fill="#231c30"/>
            <rect x="4" y="17" width="14" height="2" fill="#3b3052"/>
            <rect x="3" y="19" width="16" height="2" fill="#231c30"/>
            <!-- Kaca & api kuning hangat -->
            <rect x="5" y="21" width="12" height="14" fill="#231c30"/>
            <rect x="6" y="22" width="10" height="12" fill="#f5b83d"/>
            <rect x="7" y="23" width="8" height="10" fill="#ffe169"/>
            <rect x="9" y="24" width="4" height="7" fill="#fff7b8"/>
            <rect x="10" y="25" width="2" height="4" fill="#ffffff"/>
            <!-- Jeruji vertikal lentera -->
            <rect x="10" y="21" width="1" height="14" fill="rgba(35, 28, 48, 0.35)"/>
            <!-- Alas bawah lentera -->
            <rect x="4" y="35" width="14" height="2" fill="#3b3052"/>
            <rect x="6" y="37" width="10" height="2" fill="#231c30"/>
            <rect x="9" y="39" width="4" height="2" fill="#171221"/>
        </svg>
    </div>

    <div class="omori-dark-vignette" aria-hidden="true"></div>
    <div class="omori-danger-tint" id="dangerTint" aria-hidden="true"></div>
    <svg id="bgArsiranLayer" class="bg-arsiran-layer" viewBox="0 0 1200 720" preserveAspectRatio="none" aria-hidden="true"></svg>

    <audio id="stage4Bgm" src="{{ asset('assets/audio/stage1-bgm.mp3') }}" loop preload="auto"></audio>
    <audio id="stage4AudioPlayer" preload="auto"></audio>

    <div class="stage-curtains" id="stageCurtains" aria-hidden="true">
        <div class="curtain-panel curtain-left"></div>
        <div class="curtain-panel curtain-right"></div>
    </div>

    <!-- Layer 6 (dan naik ke 14 saat menutup mulut): 2 Tangan Monster Raksasa -->
    <div class="s4-hands-layer" id="s4HandsLayer" aria-hidden="true">
        <div class="s4-hand-wrap left" id="handLeftWrap">
            <div class="s4-hand-idle">
                <canvas class="s4-hand-canvas" id="handLeftCanvas" width="150" height="92"></canvas>
            </div>
        </div>
        <div class="s4-hand-wrap right" id="handRightWrap">
            <div class="s4-hand-idle">
                <canvas class="s4-hand-canvas" id="handRightCanvas" width="150" height="92"></canvas>
            </div>
        </div>
    </div>

    <!-- Topbar (Progress bar merah + tombol simbol) -->
    <div class="omori-topbar">
        <div></div>

        <div class="stage-progress-wrap">
            <div class="stage-progress-meta">
                <span id="stageProgressStep">AUDIO 1 / 3</span>
                <span>ALUR STAGE 4</span>
            </div>
            <div class="stage-progress-bar sketch-frame" role="progressbar" aria-valuemin="1" aria-valuemax="100" aria-valuenow="1" id="stageProgressBar">
                <div class="stage-progress-inner">
                    <div class="stage-progress-fill" id="stageProgressFill" style="width:1%"></div>
                    <span class="stage-progress-pct" id="stageProgressPct">1%</span>
                </div>
            </div>
        </div>

        <div class="row">
            <button type="button" id="openGuideBtn" class="icon-btn" title="Cara kerja Stage 4" aria-label="Cara kerja Stage 4">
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

    <!-- Arena Fokus Penuh Tengah: Monster TV Statis Gema di Belakang Bar Audio -->
    <div class="s4-arena-full">
        <button type="button" id="lanternSkillBtn" class="skill-lantern-btn sketch-frame s4-lantern-float" disabled aria-label="Skill Lentera Suara" title="Jawab 1 audio dengan benar untuk mengisi Lentera Suara">
            <div class="skill-lantern-head">
                <span class="lantern-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="18" height="18"><path fill="currentColor" d="M9 2h6v2h-1v2.1c2.28.46 4 2.48 4 4.9v5a3 3 0 0 1-3 3h-1v2h-4v-2H9a3 3 0 0 1-3-3v-5c0-2.42 1.72-4.44 4-4.9V4H9V2zm3 6a3 3 0 0 0-3 3v5a1 1 0 0 0 1 1h4a1 1 0 0 0 1-1v-5a3 3 0 0 0-3-3z"/></svg>
                </span>
                <div>
                    <div class="lantern-title">LENTERA SUARA</div>
                    <div class="lantern-status" id="lanternStatus">Isi 0/1 aksi tepat</div>
                </div>
            </div>
            <div class="lantern-charge-bar" aria-hidden="true">
                <span class="charge-pip" data-pip="1"></span>
            </div>
        </button>

        <span class="s4-status-pill" id="statusBadge">SINYAL STATIS &bull; SALAH 0/3</span>

        <!-- Monster Gema Berukuran Besar di Tengah Belakang Bar Audio -->
        <div class="s4-tv-stage" id="tvStage">
            <div class="s4-bg-audio-bars" id="bgAudioBars" aria-hidden="true"></div>
            <canvas id="gemaTvCanvas" aria-label="Monster TV Statis Gema"></canvas>
        </div>

        <!-- Kotak Audio Player Ringkas di Bagian Bawah (di depan Gema) -->
        <div class="s4-audio-bar sketch-frame" id="audioControlBar">
            <div class="s4-bar-head">
                <span class="s4-bar-title" id="audioBarTitle">AUDIO 1 / 3 — Voice Note Kampus</span>
            </div>
            <div class="s4-vol-controls">
                <span style="font-size:12px;color:var(--pale)">Vol</span>
                <button type="button" class="s4-step-btn" id="volDownBtn" title="Turunkan volume" aria-label="Turunkan volume">-</button>
                <input type="range" class="s4-vol-slider" id="volSlider" min="0" max="100" value="80" aria-label="Volume audio">
                <button type="button" class="s4-step-btn" id="volUpBtn" title="Naikkan volume" aria-label="Naikkan volume">+</button>
                <span class="s4-vol-val" id="volValueLabel">80%</span>
            </div>
        </div>
    </div>

    <!-- Bar Tombol Aksi Sejajar di Tengah: [Putar/Stop Audio] [Pedang] [Ulang] -->
    <div class="omori-actions">
        <button type="button" class="s4-play-action-btn" id="playAudioBtn">&#9654; Putar Audio</button>
        <button type="button" class="omori-icon-action action-sword" id="confirmBtn" title="Konfirmasi keputusan audio ini" aria-label="Konfirmasi keputusan audio">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19.5 3.5l-1.4 4.2-7.4 7.4 1.6 1.6-1.4 1.4-2.1-2.1-3.2 3.2-1.4-1.4 3.2-3.2-2.1-2.1 1.4-1.4 1.6 1.6 7.4-7.4 4.2-1.4z"/></svg>
        </button>
        <button type="button" class="omori-icon-action action-sword is-next" id="nextRoundBtn" hidden title="Lanjut ke Audio Berikutnya" aria-label="Lanjut ke audio berikutnya">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19.5 3.5l-1.4 4.2-7.4 7.4 1.6 1.6-1.4 1.4-2.1-2.1-3.2 3.2-1.4-1.4 3.2-3.2-2.1-2.1 1.4-1.4 1.6 1.6 7.4-7.4 4.2-1.4z"/></svg>
        </button>
        <button type="button" class="omori-icon-action action-review" id="openReviewBtn" hidden title="Review Jawaban" aria-label="Review jawaban">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg>
        </button>
        <a class="btn omori-icon-action action-sword is-next" id="nextStageBtn" href="{{ route('game.result') }}" hidden title="Lihat Akhir Cerita" aria-label="Lihat akhir cerita">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19.5 3.5l-1.4 4.2-7.4 7.4 1.6 1.6-1.4 1.4-2.1-2.1-3.2 3.2-1.4-1.4 3.2-3.2-2.1-2.1 1.4-1.4 1.6 1.6 7.4-7.4 4.2-1.4z"/></svg>
        </a>
        <button type="button" class="omori-icon-action action-recycle" id="resetBtn" title="Reset volume audio ini" aria-label="Reset volume audio">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4V1L8 5l4 4V6c3.31 0 6 2.69 6 6 0 1.01-.25 1.97-.7 2.8l1.46 1.46A7.93 7.93 0 0 0 20 12c0-4.42-3.58-8-8-8zm0 14c-3.31 0-6-2.69-6-6 0-1.01.25-1.97.7-2.8L5.24 7.74A7.93 7.93 0 0 0 4 12c0 4.42 3.58 8 8 8v3l4-4-4-4v3z"/></svg>
        </button>
        <button type="button" class="omori-icon-action action-recycle" id="retryBtn" hidden title="Ulangi Stage 4" aria-label="Ulangi Stage 4">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4V1L8 5l4 4V6c3.31 0 6 2.69 6 6 0 1.01-.25 1.97-.7 2.8l1.46 1.46A7.93 7.93 0 0 0 20 12c0-4.42-3.58-8-8-8zm0 14c-3.31 0-6-2.69-6-6 0-1.01.25-1.97.7-2.8L5.24 7.74A7.93 7.93 0 0 0 4 12c0 4.42 3.58 8 8 8v3l4-4-4-4v3z"/></svg>
        </button>
    </div>

    <!-- Chatbox Naya di Bawah identik dengan Stage lainnya -->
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
    <!-- Modal Briefing OMORI seperti Stage 1 -->
    <div id="stage4GuideModal" class="modal-backdrop" hidden>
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

    <!-- Pop-up Feedback Ringan Antar Audio -->
    <div id="roundPopupModal" class="modal-backdrop s4-modal-backdrop-soft" hidden>
        <div class="s4-modal-card" role="dialog" aria-modal="true" aria-labelledby="roundPopupTitle">
            <div class="s4-modal-head">
                <h2 id="roundPopupTitle">Hasil Audio</h2>
                <span class="s4-pill-badge" id="roundPopupMistakes">Kesalahan: 0/3</span>
            </div>
            <p id="roundPopupSummary" style="font-size:14px;line-height:1.5"></p>
            <div class="s4-modal-scroll" id="roundPopupItems"></div>
            <div class="row" style="justify-content:flex-end">
                <button type="button" class="main" id="popupNextBtn">Lanjut ke Audio Berikutnya &rarr;</button>
            </div>
        </div>
    </div>

    <!-- Pop-up Review Seluruh Jawaban -->
    <div id="reviewModal" class="modal-backdrop" hidden>
        <div class="s4-modal-card is-wide" role="dialog" aria-modal="true" aria-labelledby="reviewModalTitle">
            <div class="s4-modal-head">
                <h2 id="reviewModalTitle">Review Jawaban Stage 4</h2>
                <span class="s4-pill-badge" id="reviewScoreBadge">Skor: 0/100</span>
            </div>
            <p id="reviewOutcomeText" style="font-size:13.5px;color:#cfc8e6;line-height:1.5"></p>
            <div class="s4-modal-scroll" id="reviewModalBody"></div>
            <div class="row" style="justify-content:space-between;flex-wrap:wrap">
                <button type="button" id="closeReviewBtn">Tutup</button>
                <button type="button" class="main" id="modalRetryBtn">Ulangi Stage 4</button>
            </div>
        </div>
    </div>

    <!-- Overlay End Game "KAMU TELAT." (z-index 30, layar hitam penuh + siluet glitch Gema membekap Naya di sisi kiri) -->
    <div id="gameOverOverlay" class="s4-gameover-overlay" hidden>
        <div class="s4-gameover-ghost" aria-hidden="true">
            <div class="s4-gameover-ghost-inner">
                <canvas id="gameOverGemaSceneCanvas" width="180" height="260"></canvas>
            </div>
        </div>
        <div class="s4-gameover-stage" role="dialog" aria-modal="true" aria-labelledby="gameOverTitle">
            <h2 class="s4-gameover-title" id="gameOverTitle">KAMU TELAT.</h2>
            <p class="s4-gameover-sub" id="gameOverSub">
                tangan gema berhasil menutup mulut naya... <span class="s4-selamanya">SELAMANYA</span>
            </p>
            <div class="s4-gameover-actions">
                <a class="btn main" id="gameOverScoreBtn" href="{{ route('game.result') }}">Lanjut ke Skor</a>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    /* =========================================================================
     * 1. KONFIGURASI STAGE 4 (MUDAH DIUBAH)
     * ========================================================================= */
    const attackTimestamps = [4.5, 9.2, 14.0]; // Detik kemunculan Gelombang Gema
    const ATTACK_WINDOW_SECONDS = 1.8;          // Durasi jendela parry (1.5 - 2.0 detik)
    const DEFAULT_AUDIO_DURATION = 16.5;        // Durasi simulasi jika file audio belum dihubungkan
    const MAX_HAND_MISTAKES = 3;                // 3x salah -> tangan capai maks lalu auto reset

    const AUDIO_ROUNDS = [
        {
            id: 'a1',
            title: 'AUDIO 1 / 3 — Voice Note Kampus',
            audioSrc: null,
            duration: DEFAULT_AUDIO_DURATION,
            attackTimestamps: [...attackTimestamps],
            transcript: 'Halo teman-teman! Hari ini aku lagi belajar edit video buat tugas kampus, seru banget ternyata belajar efek transisi.',
            oversharing: false,
            hint: 'Rekaman ini hanya bercerita tentang hobi dan tugas kuliah tanpa menyebut lokasi, kontak, atau sandi.',
            reason: 'Aman — hanya bercerita soal hobi dan tugas kuliah tanpa menyentuh informasi pribadi.'
        },
        {
            id: 'a2',
            title: 'AUDIO 2 / 3 — Akun & PIN',
            audioSrc: null,
            duration: DEFAULT_AUDIO_DURATION,
            attackTimestamps: [...attackTimestamps],
            transcript: 'Eh guys, kalau mau masuk akun pakai password tanggal lahirku tujuh belas Agustus dua ribu tiga, PIN ATM aku juga sama.',
            oversharing: true,
            hint: 'Waspada! Rekaman ini menyebut kredensial rahasia (password, tanggal lahir, dan PIN ATM).',
            reason: 'Oversharing! Menyebutkan password, tanggal lahir, dan PIN ATM dalam rekaman sangat berbahaya.'
        },
        {
            id: 'a3',
            title: 'AUDIO 3 / 3 — Kondisi Rumah',
            audioSrc: null,
            duration: DEFAULT_AUDIO_DURATION,
            attackTimestamps: [...attackTimestamps],
            transcript: 'Nanti malam orang rumah pada keluar kota semua, jadi aku sendirian di rumah Blok A nomor lima belas sampai besok.',
            oversharing: true,
            hint: 'Waspada! Rekaman ini membocorkan kondisi rumah kosong beserta alamat lengkap.',
            reason: 'Oversharing! Memberitahu rumah kosong dan alamat lengkap Blok A No. 15 mengancam keselamatan.'
        }
    ];

    const nayaDialogLines = [
        { text: 'Sosok TV statis Gema bersembunyi di balik suara... Tekan "▶ Putar Audio" untuk memulai Alur Stage 4.', mood: 'tense' },
        { text: 'Saat layar TV memerah atau gelombang Gema muncul, tekan "■ Stop Audio" untuk menghentikan & menangkisnya!', mood: 'afraid' },
        { text: 'Hati-hati! Jika salah 3 kali, tangan raksasa Gema akan mencengkeram dari tepi layar!', mood: 'afraid' },
        { text: 'Atur bar volume di depan Gema (0% untuk membungkam audio oversharing), lalu tekan Pedang untuk konfirmasi.', mood: 'normal' }
    ];

    const guideSlides = [
        {
            speaker: 'NAYA',
            mood: 'tense',
            text: 'Di tengah goa ada monster TV statis Gema di belakang panel audio. Tekan "▶ Putar Audio" di baris bawah untuk mendengarkan rekaman dan mengisi Alur Stage 4.'
        },
        {
            speaker: 'NAYA',
            mood: 'afraid',
            text: 'Jika salah menebak atau terlambat menahan gelombang Gema, kedua tangan monster di tepi layar akan cepat mencengkeram maju (1/3 -> 2/3 -> 3/3) dan layar TV memerah menampilkan wajah panikku!'
        },
        {
            speaker: 'NAYA',
            mood: 'normal',
            text: 'Tekan "■ Stop Audio" atau jawab dengan benar agar tangan monster langsung mundur ke tepi standby dan layar TV kembali normal!'
        }
    ];

    /* =========================================================================
     * 2. STATE UTAMA PERMAINAN
     * ========================================================================= */
    const MAX_SKILL_CHARGE = 1;

    const gameState = {
        currentIdx: 0,
        nayaHp: 100,
        gemaHp: 100,
        mistakeStreak: 0,          // 0 (standby) -> 1 -> 2 -> 3 (otomatis reset ke 0)
        totalMistakes: 0,
        skillCharge: 0,
        currentVolume: 80,
        isMuted: false,
        isPlaying: false,
        isLocked: false,
        isPaused: false,
        stageEntered: false,
        guideShownOnce: false,
        guideSlideIdx: 0,
        dialogIndex: 0,
        roundResults: [],
        finalOutcome: null,

        // State TV Analog Horror & Anti-Overshoot Session
        playbackSessionId: 0,
        tvPanicActive: false,
        isGemaAttacking: false,
        isGameOver: false,
        creepProgress: 0,
        creepFloor: 0,
        activeAttackIndex: -1,
        attackExpiresAt: 0,
        triggeredAttacks: new Set(),

        // State Audio & Progres
        audioTime: 0,
        audioDuration: DEFAULT_AUDIO_DURATION,
        roundProgress: 0,
        parryHits: 0,
        parryMisses: 0
    };

    let roundPopupTimer = null;
    let parryFlashTimer = null;
    let mistakeResetTimer = null;
    let gameOverTimers = [];

    /* =========================================================================
     * 3. HELPER RISK & REWARD (VOLUME SLIDER)
     * ========================================================================= */
    function getVolumeRiskProfile(volume) {
        if (volume <= 40) {
            return { tier: 'low', speedMultiplier: 0.65, hpDamage: 10 };
        }
        if (volume >= 70) {
            return { tier: 'high', speedMultiplier: 1.45, hpDamage: 30 };
        }
        return { tier: 'mid', speedMultiplier: 1.0, hpDamage: 20 };
    }

    /* =========================================================================
     * 4. CONTROLLER TANGAN MONSTER & ANCAMAN GELOMBANG GEMA
     * ========================================================================= */
    const HandsController = {
        visualCreep: 0,
        lastFrameMs: 0,
        fastLerpUntil: 0,
        gameOverStartMs: 0,
        gameOverStartCreep: 0,
        gameOverDurationMs: 1550,

        triggerFastSurge() {
            this.fastLerpUntil = performance.now() + 320;
        },

        startGameOverClose(nowMs = performance.now(), durationMs = 1550) {
            this.gameOverStartMs = nowMs;
            this.gameOverStartCreep = this.visualCreep;
            this.gameOverDurationMs = durationMs;
        },

        instantRetract() {
            gameState.creepProgress = 0;
            gameState.creepFloor = 0;
            this.visualCreep = 0;
            this.fastLerpUntil = 0;
            this.gameOverStartMs = 0;
            this.gameOverStartCreep = 0;
            const layer = document.getElementById('s4HandsLayer');
            if (layer) layer.classList.remove('is-covering-mouth');
            this.applyTransforms(performance.now());
        },

        updateFrame(nowMs) {
            const dt = this.lastFrameMs ? Math.min(0.08, Math.max(0.001, (nowMs - this.lastFrameMs) / 1000)) : 0.016;
            this.lastFrameMs = nowMs;

            if (gameState.finalOutcome === 'freed') {
                this.visualCreep = 0;
                this.applyTransforms(nowMs);
                return;
            }

            if (gameState.isGameOver) {
                // Tutup perlahan & berat seperti gorden (ease-in-out ~1.55 detik) menuju mulut Naya
                const elapsed = Math.max(0, nowMs - (this.gameOverStartMs || nowMs));
                const p = Math.min(1, elapsed / (this.gameOverDurationMs || 1550));
                const eased = p < 0.5
                    ? 4 * p * p * p
                    : 1 - Math.pow(-2 * p + 2, 3) / 2;
                this.visualCreep = this.gameOverStartCreep + (1 - this.gameOverStartCreep) * eased;
                this.applyTransforms(nowMs);
                return;
            }

            if (!gameState.isPaused && !gameState.isLocked) {
                if (gameState.isPlaying) {
                    const effectiveVol = gameState.isMuted ? 0 : (gameState.currentVolume / 100);
                    const volFactor = effectiveVol <= 0 ? 0.14 : (0.28 + effectiveVol * 1.15);
                    const attackBoost = gameState.isGemaAttacking ? 0.055 : 0;
                    const mistakeMult = 1 + gameState.mistakeStreak * 0.38;
                    const creepRate = (0.015 * volFactor + attackBoost) * mistakeMult;
                    gameState.creepProgress = Math.min(1, gameState.creepProgress + dt * creepRate);

                    if (gameState.creepProgress >= 1 && !gameState.isGameOver) {
                        StageFlowController.triggerGameOverLost('Terlambat menghentikan Gema! Tangannya menutup mulut Naya...');
                        return;
                    }
                }
            }

            const targetCreep = Math.min(1, Math.max(gameState.creepFloor, gameState.creepProgress));
            const isFast = nowMs < this.fastLerpUntil;
            const lerpRate = isFast ? 14 : 5.5;
            this.visualCreep += (targetCreep - this.visualCreep) * Math.min(1, dt * lerpRate);
            if (Math.abs(targetCreep - this.visualCreep) < 0.001) {
                this.visualCreep = targetCreep;
            }

            this.applyTransforms(nowMs);
        },

        applyTransforms(nowMs) {
            const left = document.getElementById('handLeftWrap');
            const right = document.getElementById('handRightWrap');
            if (!left || !right) return;

            const vw = window.innerWidth || 1280;
            const vh = window.innerHeight || 720;
            const handW = left.offsetWidth || 300;
            const handH = left.offsetHeight || 184;

            const t = nowMs / 1000;
            const effectiveVol = (gameState.isMuted || !gameState.isPlaying) ? 0.12 : (gameState.currentVolume / 100);
            const intensity = Math.min(
                1.6,
                0.20 + this.visualCreep * 0.65 + effectiveVol * 0.45 + (gameState.isGemaAttacking ? 0.55 : 0) + gameState.mistakeStreak * 0.22
            );

            // Standby tetap merayap/bernapas halus agar tidak diam kaku dari awal
            const livingCreep = gameState.isGameOver
                ? 0
                : (Math.sin(t * (1.8 + intensity * 1.4)) * 0.022 + 0.022) * (1 - this.visualCreep * 0.85);
            const c = Math.max(0, Math.min(1, this.visualCreep + livingCreep));

            const standbyScale = 0.86;
            const coverScale = Math.max(1.12, Math.min(1.46, ((tvState.scrDisplayW || 220) * 1.62) / handW));
            const scale = standbyScale + (coverScale - standbyScale) * c + (gameState.isGemaAttacking && !gameState.isGameOver ? 0.05 : 0);

            const mouthX = tvState.mouthX || (vw * 0.50);
            const mouthY = tvState.mouthY || (vh * 0.34);

            const standbyLeftX = -handW * standbyScale * 0.14;
            const standbyRightX = vw - handW * standbyScale * 0.86;
            const standbyY = vh * 0.46 - (handH * standbyScale) * 0.5;

            const coverLeftX = (mouthX + 12) - 0.76 * handW * scale;
            const coverRightX = (mouthX - 12) - 0.24 * handW * scale;
            const coverY = (mouthY + 2) - 0.52 * handH * scale;

            // Kurva percepatan merayap menuju mulut Naya di dalam TV
            const ease = c * c * (3 - 2 * c);
            const jitterAmp = gameState.isGameOver ? 1.5 : (1.5 + intensity * 4.2);
            const jitLX = Math.sin(t * 21.3) * jitterAmp * (gameState.isGemaAttacking || gameState.mistakeStreak > 0 ? 1 : 0.35);
            const jitRX = Math.cos(t * 22.7) * jitterAmp * (gameState.isGemaAttacking || gameState.mistakeStreak > 0 ? 1 : 0.35);
            const swayY = Math.sin(t * 2.5) * (gameState.isGameOver ? 1.5 : 7 * (1 - ease * 0.65));

            const leftX = standbyLeftX + (coverLeftX - standbyLeftX) * ease + jitLX;
            const rightX = standbyRightX + (coverRightX - standbyRightX) * ease + jitRX;
            const leftY = standbyY + (coverY - standbyY) * ease + swayY;
            const rightY = standbyY + (coverY - standbyY) * ease - swayY * 0.75;

            const tilt = Math.sin(t * 3.1) * (gameState.isGameOver ? 0.6 : 1.8 * (1 - ease * 0.5));
            left.style.transform = `translate3d(${leftX.toFixed(1)}px, ${leftY.toFixed(1)}px, 0) scale(${scale.toFixed(3)}) rotate(${tilt.toFixed(2)}deg)`;
            right.style.transform = `translate3d(${rightX.toFixed(1)}px, ${rightY.toFixed(1)}px, 0) scale(${scale.toFixed(3)}) rotate(${(-tilt).toFixed(2)}deg)`;
        }
    };

    const GemaThreatController = {
        resetVisualState(instantHands = true) {
            if (mistakeResetTimer) {
                clearTimeout(mistakeResetTimer);
                mistakeResetTimer = null;
            }
            gameState.isGemaAttacking = false;
            gameState.activeAttackIndex = -1;
            gameState.attackExpiresAt = 0;
            gameState.tvPanicActive = false;
            gameState.mistakeStreak = 0;

            if (instantHands) {
                HandsController.instantRetract();
            } else {
                gameState.creepProgress = 0;
                gameState.creepFloor = 0;
                const layer = document.getElementById('s4HandsLayer');
                if (layer) layer.classList.remove('is-covering-mouth');
            }
            Stage4UI.setAttackVisual(false);
            Stage4UI.updateStatusBadge();
            Stage4UI.updateBackgroundArsiran(0);
        },

        resetRoundTriggers() {
            gameState.triggeredAttacks.clear();
            gameState.isGemaAttacking = false;
            gameState.activeAttackIndex = -1;
            gameState.attackExpiresAt = 0;
            Stage4UI.setAttackVisual(false);
        },

        update(currentTime, sessionId) {
            if (sessionId !== gameState.playbackSessionId) return;
            if (!gameState.isPlaying || gameState.isLocked || gameState.isPaused) return;
            const track = AUDIO_ROUNDS[gameState.currentIdx];
            if (!track) return;

            const schedule = Array.isArray(track.attackTimestamps) && track.attackTimestamps.length
                ? track.attackTimestamps
                : attackTimestamps;

            if (!gameState.isGemaAttacking) {
                for (let i = 0; i < schedule.length; i++) {
                    if (!gameState.triggeredAttacks.has(i) && currentTime >= schedule[i]) {
                        this.triggerAttack(i, currentTime);
                        break;
                    }
                }
            } else if (currentTime >= gameState.attackExpiresAt) {
                this.handleMissedAttack();
            }
        },

        triggerAttack(index, currentTime) {
            if (!gameState.isPlaying) return;
            gameState.triggeredAttacks.add(index);
            gameState.isGemaAttacking = true;
            gameState.activeAttackIndex = index;
            gameState.attackExpiresAt = currentTime + ATTACK_WINDOW_SECONDS;

            Stage4UI.setAttackVisual(true);
            window.Sfx.play('bad');
            Stage4UI.sayInChat(
                'NAYA',
                'Gelombang Gema melonjak! Cepat tekan "■ Stop Audio" untuk menghentikan dan menangkisnya!',
                'afraid'
            );
        },

        handleParryOrStopReset(wasAttacking) {
            // Seketika tarik tangan ke standby (instant) & reset layar TV
            this.resetVisualState(true);

            if (wasAttacking) {
                gameState.parryHits++;
                gameState.gemaHp = Math.max(0, gameState.gemaHp - 20);
                gameState.skillCharge = Math.min(MAX_SKILL_CHARGE, gameState.skillCharge + 1);
                Stage4UI.flashParrySuccess();
                Stage4UI.updateLanternUI();
                window.Sfx.play('good');
                window.spawnFxBurst('#8fbfae', 18, 0.5, 0.42);
                Stage4UI.sayInChat('NAYA', 'Tangkis berhasil! Gema terpukul mundur dan layar TV kembali normal!', 'happy');
            } else {
                window.Sfx.play('click');
                Stage4UI.sayInChat('NAYA', 'Audio dihentikan. Tangan monster langsung mundur ke tepi dan layar TV kembali normal.', 'normal');
            }
        },

        registerMistake(sourceLabel) {
            gameState.totalMistakes++;
            gameState.mistakeStreak = Math.min(MAX_HAND_MISTAKES, gameState.mistakeStreak + 1);
            const step = gameState.mistakeStreak;

            const profile = getVolumeRiskProfile(gameState.currentVolume);
            gameState.nayaHp = Math.max(0, gameState.nayaHp - profile.hpDamage);

            // Layar TV merah + wajah panik Naya + tangan merayap cepat (0.3s) menuju layar TV
            gameState.tvPanicActive = true;
            tvState.glitchFrames = 24;
            if (step === 1) {
                gameState.creepFloor = Math.max(gameState.creepFloor, 0.36);
            } else if (step === 2) {
                gameState.creepFloor = Math.max(gameState.creepFloor, 0.68);
            }
            HandsController.triggerFastSurge();

            Stage4UI.triggerScreenShake();
            Stage4UI.updateBackgroundArsiran(step + 1);
            Stage4UI.updateStatusBadge();
            window.Sfx.play('bad');
            window.spawnFxBurst('#ff7088', 18, 0.5, 0.42);

            if (step === 1) {
                Stage4UI.sayInChat(
                    'NAYA',
                    `${sourceLabel} (Salah 1/3) — Kedua tangan monster merayap makin dekat dari tepi layar!`,
                    'afraid'
                );
            } else if (step === 2) {
                Stage4UI.sayInChat(
                    'NAYA',
                    `${sourceLabel} (Salah 2/3) — Tangan makin membesar mendekati layar TV & wajah panik Naya muncul!`,
                    'afraid'
                );
            } else if (step >= MAX_HAND_MISTAKES) {
                StageFlowController.triggerGameOverLost(`${sourceLabel} (Salah 3/3) — Tangan Gema berhasil menutup mulut Naya!`);
            }
        },

        handleMissedAttack() {
            if (!gameState.isPlaying) return;
            gameState.isGemaAttacking = false;
            gameState.activeAttackIndex = -1;
            gameState.parryMisses++;
            Stage4UI.setAttackVisual(false);
            this.registerMistake('Terlambat menghentikan Gelombang Gema!');
        }
    };

    /* =========================================================================
     * 5. ENGINE PEMUTARAN AUDIO (SPEECH TTS + WEB AUDIO ANALOG TV SYNTH)
     * ========================================================================= */
    const RadioAudioSynth = {
        ctx: null,
        masterGain: null,
        noiseSource: null,
        humOsc: null,
        lfoOsc: null,
        active: false,

        ensureCtx() {
            const AC = window.AudioContext || window.webkitAudioContext;
            if (!AC) return null;
            if (!this.ctx) {
                this.ctx = new AC();
            }
            if (this.ctx.state === 'suspended') {
                this.ctx.resume().catch(() => {});
            }
            return this.ctx;
        },

        start(volumeRatio) {
            this.stop();
            const ctx = this.ensureCtx();
            if (!ctx) return;

            try {
                const master = ctx.createGain();
                master.gain.setValueAtTime(Math.max(0, volumeRatio) * 0.14, ctx.currentTime);
                master.connect(ctx.destination);

                const bufferSize = ctx.sampleRate * 2;
                const noiseBuf = ctx.createBuffer(1, bufferSize, ctx.sampleRate);
                const data = noiseBuf.getChannelData(0);
                for (let i = 0; i < bufferSize; i++) {
                    data[i] = (Math.random() * 2 - 1) * 0.35;
                }
                const noise = ctx.createBufferSource();
                noise.buffer = noiseBuf;
                noise.loop = true;

                const filter = ctx.createBiquadFilter();
                filter.type = 'bandpass';
                filter.frequency.setValueAtTime(950, ctx.currentTime);
                filter.Q.setValueAtTime(1.1, ctx.currentTime);

                const noiseGain = ctx.createGain();
                noiseGain.gain.setValueAtTime(0.45, ctx.currentTime);
                noise.connect(filter);
                filter.connect(noiseGain);
                noiseGain.connect(master);

                const hum = ctx.createOscillator();
                hum.type = 'sawtooth';
                hum.frequency.setValueAtTime(62, ctx.currentTime);

                const humGain = ctx.createGain();
                humGain.gain.setValueAtTime(0.22, ctx.currentTime);
                hum.connect(humGain);
                humGain.connect(master);

                const lfo = ctx.createOscillator();
                lfo.type = 'sine';
                lfo.frequency.setValueAtTime(2.6, ctx.currentTime);
                const lfoGain = ctx.createGain();
                lfoGain.gain.setValueAtTime(0.08, ctx.currentTime);
                lfo.connect(lfoGain);
                lfoGain.connect(humGain.gain);

                noise.start();
                hum.start();
                lfo.start();

                this.masterGain = master;
                this.noiseSource = noise;
                this.humOsc = hum;
                this.lfoOsc = lfo;
                this.active = true;
            } catch (e) {}
        },

        updateLive(volumeRatio, isAttacking) {
            if (!this.active || !this.ctx || !this.masterGain) return;
            try {
                const targetGain = Math.max(0, volumeRatio) * (isAttacking ? 0.28 : 0.14);
                this.masterGain.gain.setTargetAtTime(targetGain, this.ctx.currentTime, 0.04);
                if (this.humOsc) {
                    this.humOsc.frequency.setTargetAtTime(isAttacking ? 118 : 62, this.ctx.currentTime, 0.04);
                }
            } catch (e) {}
        },

        stop() {
            this.active = false;
            try { if (this.noiseSource) this.noiseSource.stop(); } catch (e) {}
            try { if (this.humOsc) this.humOsc.stop(); } catch (e) {}
            try { if (this.lfoOsc) this.lfoOsc.stop(); } catch (e) {}
            this.noiseSource = null;
            this.humOsc = null;
            this.lfoOsc = null;
            this.masterGain = null;
        }
    };

    const AudioPlaybackController = {
        simInterval: null,
        speakTimer: null,
        activeUtterance: null,
        lastTickMs: 0,
        usingRealAudio: false,

        getElement() {
            return document.getElementById('stage4AudioPlayer');
        },

        start() {
            if (gameState.isPaused || gameState.isLocked) return;
            const track = AUDIO_ROUNDS[gameState.currentIdx];
            if (!track) return;

            if (gameState.roundProgress >= 1) {
                gameState.audioTime = 0;
                gameState.roundProgress = 0;
                GemaThreatController.resetRoundTriggers();
            }

            const sessionId = ++gameState.playbackSessionId;
            gameState.isPlaying = true;
            gameState.audioDuration = track.duration || DEFAULT_AUDIO_DURATION;

            Stage4UI.syncAudioControlUI();
            Stage4UI.syncBgAudioBars();
            Stage4UI.syncBgm();
            window.Sfx.play('click');

            this.tryStartRealOrSimulatedAudio(track, sessionId);
        },

        tryStartRealOrSimulatedAudio(track, sessionId) {
            const audioEl = this.getElement();
            const profile = getVolumeRiskProfile(gameState.currentVolume);
            const effectiveVol = gameState.isMuted ? 0 : (gameState.currentVolume / 100);

            this.usingRealAudio = false;

            if (audioEl && track.audioSrc) {
                try {
                    if (audioEl.getAttribute('data-track-id') !== track.id) {
                        audioEl.src = track.audioSrc;
                        audioEl.setAttribute('data-track-id', track.id);
                    }
                    audioEl.currentTime = gameState.audioTime;
                    audioEl.volume = effectiveVol;
                    audioEl.playbackRate = profile.speedMultiplier;

                    const playPromise = audioEl.play();
                    if (playPromise && typeof playPromise.then === 'function') {
                        playPromise.then(() => {
                            if (!gameState.isPlaying || sessionId !== gameState.playbackSessionId) {
                                audioEl.pause();
                                return;
                            }
                            this.usingRealAudio = true;
                            if (Number.isFinite(audioEl.duration) && audioEl.duration > 0) {
                                gameState.audioDuration = audioEl.duration;
                            }
                        }).catch(() => {
                            this.usingRealAudio = false;
                        });
                    }
                } catch (e) {
                    this.usingRealAudio = false;
                }
            }

            if (!window.Sfx.isMuted()) {
                RadioAudioSynth.start(effectiveVol);
            }
            this.speakTranscriptFallback(track, effectiveVol, profile.speedMultiplier, sessionId);
            this.startTicker(sessionId);
        },

        speakTranscriptFallback(track, effectiveVol, speedRate = 1, sessionId = gameState.playbackSessionId) {
            if (this.speakTimer) {
                clearTimeout(this.speakTimer);
                this.speakTimer = null;
            }
            this.activeUtterance = null;
            if (!('speechSynthesis' in window) || effectiveVol <= 0 || window.Sfx.isMuted()) return;

            const launchSpeak = () => {
                if (sessionId !== gameState.playbackSessionId || !gameState.isPlaying || gameState.isPaused || gameState.isLocked) {
                    return;
                }
                try {
                    const ratio = Math.min(0.75, gameState.audioTime / Math.max(1, gameState.audioDuration));
                    const words = track.transcript.split(/\s+/);
                    const startIdx = ratio > 0.12 ? Math.floor(words.length * ratio) : 0;
                    const spokenText = words.slice(Math.min(startIdx, Math.max(0, words.length - 4))).join(' ');

                    const u = new SpeechSynthesisUtterance(spokenText);
                    const voices = window.speechSynthesis.getVoices ? window.speechSynthesis.getVoices() : [];
                    const idVoice = voices.find((v) => v.lang && v.lang.toLowerCase().startsWith('id'));
                    if (idVoice) u.voice = idVoice;

                    u.lang = 'id-ID';
                    u.volume = effectiveVol;
                    u.rate = Math.max(0.75, Math.min(1.4, speedRate));
                    this.activeUtterance = u;
                    u.onend = () => {
                        if (this.activeUtterance === u) this.activeUtterance = null;
                    };
                    window.speechSynthesis.speak(u);
                } catch (e) {}
            };

            try {
                if (window.speechSynthesis.speaking || window.speechSynthesis.pending) {
                    window.speechSynthesis.cancel();
                    this.speakTimer = setTimeout(launchSpeak, 70);
                } else {
                    launchSpeak();
                }
            } catch (e) {}
        },

        startTicker(sessionId) {
            this.clearTicker();
            this.lastTickMs = performance.now();
            this.simInterval = setInterval(() => this.onTick(sessionId), 50);
        },

        clearTicker() {
            if (this.simInterval) {
                clearInterval(this.simInterval);
                this.simInterval = null;
            }
        },

        onTick(sessionId) {
            if (sessionId !== gameState.playbackSessionId || !gameState.isPlaying || gameState.isPaused || gameState.isLocked) {
                this.lastTickMs = performance.now();
                return;
            }

            const now = performance.now();
            const dt = Math.min(0.2, Math.max(0.01, (now - this.lastTickMs) / 1000));
            this.lastTickMs = now;

            const audioEl = this.getElement();
            const profile = getVolumeRiskProfile(gameState.currentVolume);

            if (this.usingRealAudio && audioEl && !audioEl.paused) {
                if (Number.isFinite(audioEl.duration) && audioEl.duration > 0) {
                    gameState.audioDuration = audioEl.duration;
                }
                audioEl.volume = gameState.isMuted ? 0 : (gameState.currentVolume / 100);
                audioEl.playbackRate = profile.speedMultiplier;
                gameState.audioTime = audioEl.currentTime;
                gameState.roundProgress = Math.min(1, gameState.audioTime / Math.max(1, gameState.audioDuration));
            } else {
                gameState.audioTime = Math.min(
                    gameState.audioDuration,
                    gameState.audioTime + dt * profile.speedMultiplier
                );
                gameState.roundProgress = Math.min(1, gameState.audioTime / Math.max(1, gameState.audioDuration));
            }

            const effectiveVol = (gameState.isMuted || window.Sfx.isMuted()) ? 0 : (gameState.currentVolume / 100);
            RadioAudioSynth.updateLive(effectiveVol, gameState.isGemaAttacking);

            Stage4UI.updateStageProgress();
            GemaThreatController.update(gameState.audioTime, sessionId);

            if (sessionId === gameState.playbackSessionId && gameState.isPlaying && (gameState.roundProgress >= 1 || (this.usingRealAudio && audioEl && audioEl.ended))) {
                this.finishCycle();
            }
        },

        finishCycle() {
            if (gameState.isGemaAttacking) {
                GemaThreatController.handleMissedAttack();
            }
            if (gameState.isGameOver) return;
            this.stop(false);
            Stage4UI.updateStageProgress();
            Stage4UI.sayInChat(
                'NAYA',
                'Rekaman selesai diputar! Atur volume ke 0% jika oversharing atau biarkan aktif jika aman, lalu klik Pedang untuk konfirmasi.',
                'normal'
            );
        },

        pause() {
            this.stop(false);
        },

        stop(resetClock = true) {
            // Invalide session & matikan flag dulu agar nol overshoot/tick susulan!
            gameState.playbackSessionId++;
            gameState.isPlaying = false;

            this.clearTicker();
            if (this.speakTimer) {
                clearTimeout(this.speakTimer);
                this.speakTimer = null;
            }
            this.activeUtterance = null;
            RadioAudioSynth.stop();
            window.StageUI.hush();

            const audioEl = this.getElement();
            if (audioEl) {
                try {
                    audioEl.pause();
                    if (resetClock) audioEl.currentTime = 0;
                } catch (e) {}
            }
            this.usingRealAudio = false;
            if (resetClock) {
                gameState.audioTime = 0;
                gameState.roundProgress = 0;
                GemaThreatController.resetRoundTriggers();
            }
            Stage4UI.syncAudioControlUI();
            Stage4UI.syncBgAudioBars();
            Stage4UI.syncBgm();
        },

        syncLiveVolume() {
            const effectiveVol = (gameState.isMuted || window.Sfx.isMuted()) ? 0 : (gameState.currentVolume / 100);
            const profile = getVolumeRiskProfile(gameState.currentVolume);
            const audioEl = this.getElement();
            if (audioEl && this.usingRealAudio) {
                audioEl.volume = effectiveVol;
                audioEl.playbackRate = profile.speedMultiplier;
            }
            RadioAudioSynth.updateLive(effectiveVol, gameState.isGemaAttacking);
            if (effectiveVol === 0) {
                window.StageUI.hush();
            } else if (gameState.isPlaying && !this.activeUtterance && !this.speakTimer && !this.usingRealAudio) {
                const track = AUDIO_ROUNDS[gameState.currentIdx];
                if (track) this.speakTranscriptFallback(track, effectiveVol, profile.speedMultiplier, gameState.playbackSessionId);
            }
        }
    };

    /* =========================================================================
     * 6. MODUL UI, PROGRESS BAR, EQUALIZER, & DIALOG
     * ========================================================================= */
    const Stage4UI = {
        buildBgArsiran() {
            const svg = document.getElementById('bgArsiranLayer');
            if (!svg) return;
            const NS = 'http://www.w3.org/2000/svg';
            svg.innerHTML = '';

            let seed = 4049;
            const rand = () => {
                seed = (seed * 16807) % 2147483647;
                return (seed - 1) / 2147483646;
            };

            const levelPatches = {
                1: [{ x: 95, y: 95, w: 220, h: 160, n: 12 }, { x: 1105, y: 95, w: 220, h: 160, n: 12 }],
                2: [{ x: 110, y: 340, w: 240, h: 210, n: 13 }, { x: 1090, y: 340, w: 240, h: 210, n: 13 }],
                3: [{ x: 420, y: 85, w: 260, h: 145, n: 13 }, { x: 780, y: 85, w: 260, h: 145, n: 13 }],
                4: [{ x: 340, y: 310, w: 260, h: 220, n: 14 }, { x: 860, y: 310, w: 260, h: 220, n: 14 }]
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
        },

        updateBackgroundArsiran(level) {
            document.querySelectorAll('#bgArsiranLayer .bg-hatch-group').forEach((g) => {
                const gLvl = Number(g.dataset.level || 0);
                g.classList.toggle('is-active', gLvl <= level && level > 0);
            });
            const tint = document.getElementById('dangerTint');
            if (tint) {
                const danger = Math.min(0.75, Math.max(0, level * 0.18));
                tint.style.setProperty('--danger', String(danger));
            }
        },

        buildBgAudioBars() {
            const wrap = document.getElementById('bgAudioBars');
            if (!wrap) return;
            wrap.innerHTML = '';
            for (let i = 0; i < 24; i++) {
                const bar = document.createElement('i');
                bar.style.setProperty('--base', `${18 + (i % 4) * 8}%`);
                bar.style.setProperty('--peak', `${45 + ((i * 19) % 48)}%`);
                bar.style.setProperty('--mid', `${22 + ((i * 11) % 30)}%`);
                bar.style.setProperty('--spd', `${(0.36 + (i % 5) * 0.09).toFixed(2)}s`);
                bar.style.setProperty('--del', `${((i % 6) * 0.06).toFixed(2)}s`);
                bar.style.setProperty('--vol', '0.8');
                wrap.appendChild(bar);
            }
        },

        syncBgAudioBars() {
            const wrap = document.getElementById('bgAudioBars');
            if (!wrap) return;
            const activePlaying = gameState.isPlaying && (!gameState.isMuted && gameState.currentVolume > 0 || gameState.isGemaAttacking);
            wrap.classList.toggle('is-playing', activePlaying);
            wrap.classList.toggle('is-muted', !gameState.isGemaAttacking && (gameState.isMuted || gameState.currentVolume === 0));
            const volFactor = Math.max(0.15, gameState.currentVolume / 100);
            wrap.querySelectorAll('i').forEach((bar) => {
                bar.style.setProperty('--vol', volFactor.toFixed(2));
            });
        },

        setAttackVisual(attacking) {
            ['bgAudioBars', 'audioControlBar', 'playAudioBtn'].forEach((id) => {
                const el = document.getElementById(id);
                if (el) el.classList.toggle('is-gema-attacking', attacking);
            });
            this.updateStatusBadge();
            this.syncBgAudioBars();
        },

        flashParrySuccess() {
            if (parryFlashTimer) clearTimeout(parryFlashTimer);
            const bar = document.getElementById('audioControlBar');
            if (bar) bar.classList.add('is-parry-success');
            parryFlashTimer = setTimeout(() => {
                if (bar) bar.classList.remove('is-parry-success');
            }, 520);
        },

        triggerScreenShake() {
            const gameEl = document.getElementById('game');
            if (!gameEl) return;
            gameEl.classList.remove('shake-screen');
            void gameEl.offsetWidth;
            gameEl.classList.add('shake-screen');
        },

        syncBgm() {
            const bgm = document.getElementById('stage4Bgm');
            if (!bgm) return;
            if (!gameState.stageEntered || window.Sfx.isMuted() || gameState.isPaused || gameState.isPlaying || gameState.isGameOver) {
                bgm.pause();
                return;
            }
            bgm.volume = 0.22;
            bgm.play().catch(() => {});
        },

        sayInChat(speaker, text, mood = 'normal') {
            const isMonster = speaker !== 'NAYA';
            window.OmoriChat.speak(
                document.getElementById('say'),
                document.getElementById('chatSpeaker'),
                document.getElementById('chatCursor'),
                speaker,
                text,
                {
                    voice: isMonster ? 'talkMonster' : 'talk',
                    mood,
                    speed: isMonster ? 26 : 20
                }
            );
        },

        syncAudioControlUI() {
            const track = AUDIO_ROUNDS[gameState.currentIdx];
            const bar = document.getElementById('audioControlBar');
            const title = document.getElementById('audioBarTitle');
            const playBtn = document.getElementById('playAudioBtn');
            const slider = document.getElementById('volSlider');
            const valEl = document.getElementById('volValueLabel');
            const downBtn = document.getElementById('volDownBtn');
            const upBtn = document.getElementById('volUpBtn');

            if (title && track) title.textContent = track.title;

            const effectiveMuted = gameState.isMuted || gameState.currentVolume === 0;
            if (bar) {
                bar.classList.toggle('is-playing', gameState.isPlaying && !effectiveMuted);
                bar.classList.toggle('is-muted', effectiveMuted);
            }
            if (playBtn) {
                playBtn.disabled = gameState.isLocked;
                playBtn.classList.toggle('is-playing', gameState.isPlaying);
                playBtn.innerHTML = gameState.isPlaying ? '&#9632; Stop Audio' : '&#9654; Putar Audio';
            }
            if (slider) {
                slider.value = String(gameState.currentVolume);
                slider.disabled = gameState.isLocked;
            }
            if (valEl) {
                valEl.textContent = `${gameState.currentVolume}%`;
            }
            if (downBtn) downBtn.disabled = gameState.isLocked;
            if (upBtn) upBtn.disabled = gameState.isLocked;
        },

        updateStageProgress() {
            const completed = gameState.roundResults.filter(Boolean).length;
            const totalRounds = AUDIO_ROUNDS.length;
            let pct;
            if (completed >= totalRounds) {
                pct = 100;
            } else {
                pct = Math.max(1, Math.min(99, Math.round(((completed + gameState.roundProgress) / totalRounds) * 100)));
            }

            document.getElementById('stageProgressFill').style.width = pct + '%';
            document.getElementById('stageProgressPct').textContent = pct + '%';
            document.getElementById('stageProgressBar').setAttribute('aria-valuenow', String(pct));
            document.getElementById('stageProgressStep').textContent = `AUDIO ${gameState.currentIdx + 1} / ${totalRounds}`;
        },

        updateStatusBadge() {
            const badge = document.getElementById('statusBadge');
            if (!badge) return;
            if (gameState.finalOutcome === 'freed') {
                badge.textContent = 'GEMA PADAM • SELESAI';
                badge.className = 's4-status-pill is-safe';
                return;
            }
            if (gameState.isGemaAttacking) {
                badge.textContent = `GELOMBANG GEMA! • SALAH ${gameState.mistakeStreak}/${MAX_HAND_MISTAKES}`;
                badge.className = 's4-status-pill is-danger';
                return;
            }
            if (gameState.tvPanicActive || gameState.mistakeStreak > 0) {
                badge.textContent = `GEMA MENGGANAS • SALAH ${gameState.mistakeStreak}/${MAX_HAND_MISTAKES}`;
                badge.className = 's4-status-pill is-danger';
                return;
            }
            badge.textContent = `SINYAL STATIS • SALAH ${gameState.mistakeStreak}/${MAX_HAND_MISTAKES}`;
            badge.className = 's4-status-pill';
        },

        updateLanternUI() {
            const btn = document.getElementById('lanternSkillBtn');
            const statusEl = document.getElementById('lanternStatus');
            if (!btn) return;
            const ready = !gameState.isLocked && gameState.skillCharge >= MAX_SKILL_CHARGE;
            btn.disabled = !ready;
            btn.classList.toggle('is-ready', ready);
            if (statusEl) {
                statusEl.textContent = ready
                    ? 'SIAP DIPAKAI! Cek petunjuk audio'
                    : `Isi ${gameState.skillCharge}/${MAX_SKILL_CHARGE} aksi tepat`;
            }
            btn.querySelectorAll('.charge-pip').forEach((pip) => {
                const idx = Number(pip.dataset.pip || 0);
                pip.classList.toggle('filled', idx <= gameState.skillCharge);
            });
        }
    };

    window.onCustomFace = function (portraitKey, sayText) {
        const mood = portraitKey && portraitKey.includes('02') ? 'afraid' : 'normal';
        Stage4UI.sayInChat('NAYA', sayText || '', mood);
    };

    /* ================= BRIEFING GUIDE MODAL ================= */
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
            { voice: 'talk', mood: slide.mood, speed: 20 }
        );
    }

    function openGuideModal() {
        const modal = document.getElementById('stage4GuideModal');
        if (!modal) return;
        gameState.guideSlideIdx = 0;
        modal.hidden = false;
        const chatBox = document.getElementById('guideChatBox');
        if (chatBox) chatBox.focus();
        renderGuideSlide(0);
    }

    function closeGuideModal() {
        if (window.OmoriChat.isTyping()) window.OmoriChat.complete();
        const modal = document.getElementById('stage4GuideModal');
        if (modal) modal.hidden = true;
        window.Sfx.play('click');
        if (!gameState.guideShownOnce) {
            gameState.guideShownOnce = true;
            gameState.dialogIndex = 0;
            const first = nayaDialogLines[0];
            Stage4UI.sayInChat('NAYA', first.text, first.mood);
        }
    }

    function advanceGuideSlide() {
        if (window.OmoriChat.isTyping()) {
            window.OmoriChat.complete();
            return;
        }
        window.Sfx.play('click');
        if (gameState.guideSlideIdx < guideSlides.length - 1) {
            gameState.guideSlideIdx++;
            renderGuideSlide(gameState.guideSlideIdx);
        } else {
            closeGuideModal();
        }
    }

    /* =========================================================================
     * 7. ALUR RONDE, KONFIRMASI, REVIEW, & AKHIR STAGE
     * ========================================================================= */
    function clearTimers() {
        if (roundPopupTimer) {
            clearTimeout(roundPopupTimer);
            roundPopupTimer = null;
        }
        if (parryFlashTimer) {
            clearTimeout(parryFlashTimer);
            parryFlashTimer = null;
        }
        if (mistakeResetTimer) {
            clearTimeout(mistakeResetTimer);
            mistakeResetTimer = null;
        }
        if (gameOverTimers.length) {
            gameOverTimers.forEach((id) => clearTimeout(id));
            gameOverTimers = [];
        }
    }

    function setVolumeLevel(nextVal) {
        if (gameState.isLocked) return;
        const clamped = Math.max(0, Math.min(100, Math.round(Number(nextVal))));
        const wasMuted = gameState.isMuted;
        gameState.currentVolume = clamped;
        gameState.isMuted = clamped === 0;

        if (gameState.isMuted && !wasMuted) {
            window.Sfx.play('click');
        }
        AudioPlaybackController.syncLiveVolume();
        Stage4UI.syncAudioControlUI();
        Stage4UI.syncBgAudioBars();
    }

    function handlePlayStopToggle() {
        if (gameState.isPaused || gameState.isLocked) return;

        if (gameState.isPlaying) {
            const wasAttacking = gameState.isGemaAttacking;
            // Hentikan audio terlebih dahulu agar tidak ada tick/serangan susulan, lalu reset instan tangan & TV
            AudioPlaybackController.pause();
            GemaThreatController.handleParryOrStopReset(wasAttacking);
            return;
        }

        AudioPlaybackController.start();
    }

    const StageFlowController = {
        confirmCurrentAudio() {
            if (gameState.isLocked) return;
            // Hentikan semua audio & timer serangan terlebih dulu sebelum evaluasi
            AudioPlaybackController.stop(true);
            gameState.isLocked = true;
            gameState.roundProgress = 1;
            Stage4UI.syncAudioControlUI();
            Stage4UI.updateLanternUI();

            const track = AUDIO_ROUNDS[gameState.currentIdx];
            const effectiveMuted = gameState.isMuted || gameState.currentVolume === 0;
            const ok = (track.oversharing && effectiveMuted) || (!track.oversharing && !effectiveMuted);

            gameState.roundResults[gameState.currentIdx] = {
                roundNumber: gameState.currentIdx + 1,
                title: track.title,
                transcript: track.transcript,
                oversharing: track.oversharing,
                isMuted: effectiveMuted,
                ok,
                reason: track.reason
            };

            if (ok) {
                gameState.gemaHp = Math.max(0, gameState.gemaHp - 25);
                gameState.skillCharge = Math.min(MAX_SKILL_CHARGE, gameState.skillCharge + 1);
                // Jawaban benar -> langsung mundur instan ke standby & TV kembali normal
                GemaThreatController.resetVisualState(true);
                Stage4UI.flashParrySuccess();
                window.Sfx.play('good');
                window.spawnFxBurst('#8fbfae', 16, 0.5, 0.42);
                Stage4UI.sayInChat('NAYA', `Tepat! Layar TV kembali normal dan tangan monster langsung mundur. ${track.reason}`, 'happy');
            } else {
                GemaThreatController.registerMistake('Pilihan kurang tepat!');
                if (gameState.isGameOver) return;
            }

            Stage4UI.updateStageProgress();
            Stage4UI.updateLanternUI();

            document.getElementById('confirmBtn').hidden = true;
            document.getElementById('resetBtn').hidden = true;

            const isLast = gameState.currentIdx >= AUDIO_ROUNDS.length - 1;
            if (!isLast) {
                document.getElementById('nextRoundBtn').hidden = false;
                roundPopupTimer = setTimeout(() => {
                    this.showBetweenRoundPopup(gameState.roundResults[gameState.currentIdx]);
                }, 900);
                return;
            }

            this.finalizeStage4();
        },

        triggerGameOverLost(reasonText = 'Tangan Gema menutup mulut Naya di dalam layar TV!') {
            if (gameState.isGameOver) return;
            clearTimers();
            gameState.isGameOver = true;
            gameState.isLocked = true;
            gameState.finalOutcome = 'trapped';
            AudioPlaybackController.stop(false);
            RadioAudioSynth.stop();
            window.StageUI.hush();

            const bgm = document.getElementById('stage4Bgm');
            if (bgm) bgm.pause();

            gameState.isGemaAttacking = false;
            gameState.tvPanicActive = true;
            gameState.creepProgress = 1;
            gameState.creepFloor = 1;
            tvState.glitchFrames = 36;

            const handsLayer = document.getElementById('s4HandsLayer');
            if (handsLayer) handsLayer.classList.add('is-covering-mouth');
            HandsController.startGameOverClose(performance.now(), 1550);

            // Simpan skor & ringkasan Stage 4 agar layar Skor (/result) menampilkan progres terakhir
            const total = AUDIO_ROUNDS.length;
            const completedItems = gameState.roundResults.filter(Boolean);
            const totalCorrect = completedItems.filter((r) => r.ok).length;
            const score = Math.round((totalCorrect / total) * 100);
            window.MiniGame.saveStageScore(4, score);
            window.MiniGame.saveStageReview(4, {
                stageTitle: 'Stage 4: Suaramu Ceritamu',
                score,
                summary: `Terhenti oleh Gema (KAMU TELAT.): ${totalCorrect} dari ${total} audio tersaring tepat.`,
                items: completedItems.map((it) => ({
                    ok: it.ok,
                    title: `${it.title} — ${it.oversharing ? 'Oversharing' : 'Aman'}`,
                    detail: `Pilihan: ${it.isMuted ? 'Dibungkam' : 'Aktif'}. ${it.reason}`
                }))
            });

            // Matikan seluruh tombol interaksi gameplay selama End Game
            ['playAudioBtn', 'confirmBtn', 'resetBtn', 'volSlider', 'volDownBtn', 'volUpBtn', 'lanternSkillBtn', 'openGuideBtn'].forEach((id) => {
                const el = document.getElementById(id);
                if (el) el.disabled = true;
            });

            Stage4UI.setAttackVisual(false);
            Stage4UI.syncAudioControlUI();
            Stage4UI.syncBgAudioBars();
            Stage4UI.updateBackgroundArsiran(4);
            Stage4UI.updateStatusBadge();
            Stage4UI.triggerScreenShake();
            window.Sfx.play('lose');
            Stage4UI.sayInChat('NAYA', reasonText, 'afraid');

            const overEl = document.getElementById('gameOverOverlay');
            const titleEl = document.getElementById('gameOverTitle');
            const subEl = document.getElementById('gameOverSub');
            if (titleEl) titleEl.textContent = 'KAMU TELAT.';
            if (subEl) {
                subEl.innerHTML = 'tangan gema berhasil menutup mulut naya... <span class="s4-selamanya">SELAMANYA</span>';
            }
            drawGameOverGhostScene(tvState.tick);
            if (overEl) {
                overEl.classList.remove('is-blackout', 'is-title-visible', 'is-cta-visible');
                overEl.hidden = false;
                void overEl.offsetWidth;

                // Timeline dramatis:
                // 1) Tangan menutup pelan seperti gorden (0s -> 1.55s), diam rapat 0.3s
                // 2) Layar fade-in hitam penuh (1.85s -> 3.55s)
                // 3) Teks "KAMU TELAT." fade-in merah menyala (3.25s -> 4.45s)
                // 4) Jeda ~0.5s lalu subteks & tombol [Lanjut ke Skor] fade-in (4.95s -> 5.75s)
                gameOverTimers.push(setTimeout(() => {
                    if (gameState.isGameOver) overEl.classList.add('is-blackout');
                }, 1850));
                gameOverTimers.push(setTimeout(() => {
                    if (gameState.isGameOver) overEl.classList.add('is-title-visible');
                }, 3250));
                gameOverTimers.push(setTimeout(() => {
                    if (gameState.isGameOver) overEl.classList.add('is-cta-visible');
                }, 4950));
            }
        },

        showBetweenRoundPopup(res) {
            const modal = document.getElementById('roundPopupModal');
            document.getElementById('roundPopupTitle').textContent = `${res.title} — Selesai`;
            document.getElementById('roundPopupMistakes').textContent = `Kesalahan: ${gameState.mistakeStreak}/${MAX_HAND_MISTAKES}`;

            const sumEl = document.getElementById('roundPopupSummary');
            if (res.ok) {
                sumEl.innerHTML = `<strong class="ok">Pilihan tepat!</strong> Layar TV kembali normal dan tangan monster mundur ke posisi standby.`;
            } else {
                sumEl.innerHTML = `<strong class="bad">Pilihan kurang tepat!</strong> Layar TV memerah menampilkan kepanikan Naya dan tangan monster mencengkeram maju (${gameState.mistakeStreak}/${MAX_HAND_MISTAKES}).`;
            }

            document.getElementById('roundPopupItems').innerHTML = `
                <div class="s4-fb-item">
                    <strong class="${res.ok ? 'ok' : 'bad'}">
                        ${res.oversharing ? 'Oversharing' : 'Aman'} (Pilihanmu: ${res.isMuted ? 'Dibungkam (0%)' : 'Aktif'})
                    </strong>
                    <div class="quote">"${res.transcript}"</div>
                    <div>${res.reason}</div>
                </div>
            `;

            document.getElementById('popupNextBtn').textContent = `Lanjut ke Audio ${gameState.currentIdx + 2} →`;
            if (modal) modal.hidden = false;
        },

        goToNextRound() {
            clearTimers();
            document.getElementById('roundPopupModal').hidden = true;
            if (gameState.currentIdx >= AUDIO_ROUNDS.length - 1) return;

            gameState.currentIdx++;
            gameState.isLocked = false;
            gameState.currentVolume = 80;
            gameState.isMuted = false;
            gameState.audioTime = 0;
            gameState.roundProgress = 0;
            GemaThreatController.resetRoundTriggers();

            document.getElementById('audioControlBar').classList.remove('is-hint');
            document.getElementById('playAudioBtn').hidden = false;
            document.getElementById('confirmBtn').hidden = false;
            document.getElementById('nextRoundBtn').hidden = true;
            document.getElementById('resetBtn').hidden = false;

            Stage4UI.syncAudioControlUI();
            Stage4UI.syncBgAudioBars();
            Stage4UI.updateStageProgress();
            Stage4UI.updateStatusBadge();
            Stage4UI.updateLanternUI();

            Stage4UI.sayInChat('NAYA', `Audio ${gameState.currentIdx + 1} siap diputar. Dengarkan baik-baik dan waspadai layar TV Gema!`, 'normal');
        },

        finalizeStage4() {
            const total = AUDIO_ROUNDS.length;
            const completedItems = gameState.roundResults.filter(Boolean);
            const totalCorrect = completedItems.filter((r) => r.ok).length;
            const score = Math.round((totalCorrect / total) * 100);

            window.MiniGame.saveStageScore(4, score);
            window.MiniGame.saveStageReview(4, {
                stageTitle: 'Stage 4: Suaramu Ceritamu',
                score,
                summary: `${totalCorrect} dari ${total} audio tersaring tepat menghadapi Gema (Parry: ${gameState.parryHits} berhasil, ${gameState.parryMisses} terlewat).`,
                items: completedItems.map((it) => ({
                    ok: it.ok,
                    title: `${it.title} — ${it.oversharing ? 'Oversharing' : 'Aman'}`,
                    detail: `Pilihan: ${it.isMuted ? 'Dibungkam' : 'Aktif'}. ${it.reason}`
                }))
            });

            this.populateReviewModal(score, totalCorrect, total);

            document.getElementById('playAudioBtn').hidden = true;
            document.getElementById('openReviewBtn').hidden = false;
            document.getElementById('retryBtn').hidden = false;
            document.getElementById('nextStageBtn').hidden = false;

            const won = totalCorrect >= 2 && gameState.nayaHp > 0;
            if (won) {
                gameState.finalOutcome = 'freed';
                GemaThreatController.resetVisualState(true);
                window.Sfx.play('win');
                Stage4UI.sayInChat('NAYA', 'Siaran statis Gema padam! Klik dokumen untuk Review Jawaban, Recycle untuk Ulangi, atau Pedang hijau ke Akhir Cerita.', 'happy');
            } else {
                gameState.finalOutcome = 'trapped';
                window.Sfx.play('lose');
                Stage4UI.sayInChat('NAYA', 'Siaran statis Gema masih menguasai layar... Buka Review Jawaban atau tekan Recycle untuk mengulang!', 'afraid');
            }
        },

        populateReviewModal(score, totalCorrect, total) {
            const completedItems = gameState.roundResults.filter(Boolean);
            document.getElementById('reviewScoreBadge').textContent = `Skor: ${score}/100`;
            document.getElementById('reviewOutcomeText').textContent =
                `${totalCorrect} dari ${total} audio tersaring tepat (Parry berhasil: ${gameState.parryHits}, gagal: ${gameState.parryMisses}). ` +
                (gameState.finalOutcome === 'freed'
                    ? 'Kamu berhasil memadamkan sinyal Gema!'
                    : 'Gema masih memutar statisnya. Tinjau alasan tiap audio lalu coba lagi.');

            document.getElementById('reviewModalBody').innerHTML = completedItems.map((item) => `
                <div class="s4-fb-item">
                    <strong class="${item.ok ? 'ok' : 'bad'}">
                        ${item.title} — ${item.oversharing ? 'Oversharing' : 'Aman'} (Pilihanmu: ${item.isMuted ? 'Dibungkam (0%)' : 'Aktif'})
                    </strong>
                    <div class="quote">"${item.transcript}"</div>
                    <div>${item.reason}</div>
                </div>
            `).join('');
        },

        resetStage4(silentIntro = false) {
            AudioPlaybackController.stop(true);
            clearTimers();

            gameState.currentIdx = 0;
            gameState.nayaHp = 100;
            gameState.gemaHp = 100;
            gameState.mistakeStreak = 0;
            gameState.totalMistakes = 0;
            gameState.skillCharge = 0;
            gameState.currentVolume = 80;
            gameState.isMuted = false;
            gameState.isLocked = false;
            gameState.roundResults = [];
            gameState.finalOutcome = null;
            gameState.audioTime = 0;
            gameState.audioDuration = AUDIO_ROUNDS[0].duration || DEFAULT_AUDIO_DURATION;
            gameState.roundProgress = 0;
            gameState.parryHits = 0;
            gameState.parryMisses = 0;
            gameState.tvPanicActive = false;
            gameState.isGameOver = false;
            gameState.creepProgress = 0;
            gameState.creepFloor = 0;
            tvState.glitchFrames = 0;

            document.getElementById('audioControlBar').classList.remove('is-hint', 'is-gema-attacking', 'is-parry-success');
            document.getElementById('roundPopupModal').hidden = true;
            document.getElementById('reviewModal').hidden = true;
            const overEl = document.getElementById('gameOverOverlay');
            if (overEl) {
                overEl.classList.remove('is-blackout', 'is-title-visible', 'is-cta-visible');
                overEl.hidden = true;
            }

            document.getElementById('playAudioBtn').hidden = false;
            document.getElementById('confirmBtn').hidden = false;
            document.getElementById('nextRoundBtn').hidden = true;
            document.getElementById('openReviewBtn').hidden = true;
            document.getElementById('retryBtn').hidden = true;
            document.getElementById('nextStageBtn').hidden = true;
            document.getElementById('resetBtn').hidden = false;

            ['playAudioBtn', 'confirmBtn', 'resetBtn', 'volSlider', 'volDownBtn', 'volUpBtn', 'openGuideBtn'].forEach((id) => {
                const el = document.getElementById(id);
                if (el) el.disabled = false;
            });

            GemaThreatController.resetVisualState(true);
            Stage4UI.syncAudioControlUI();
            Stage4UI.syncBgAudioBars();
            Stage4UI.updateStageProgress();
            Stage4UI.updateStatusBadge();
            Stage4UI.updateLanternUI();
            Stage4UI.syncBgm();

            if (!silentIntro) {
                const first = nayaDialogLines[0];
                Stage4UI.sayInChat('NAYA', first.text, first.mood);
            }
        }
    };

    /* =========================================================================
     * 8. RENDERER GOA PIXEL ART, MONSTER TV GEMA, & TANGAN RAKSASA PIXEL ART
     * ========================================================================= */
    const panicFaceImg = new Image();
    panicFaceImg.src = @json(asset('assets/potret/03_takut_panik_v3.png'));

    const cemasFaceImg = new Image();
    cemasFaceImg.src = @json(asset('assets/potret/04_cemas_v3.png'));
    let nayaHeadSpriteCache = null;

    function getNayaOfficialHeadSprite() {
        if (nayaHeadSpriteCache) return nayaHeadSpriteCache;
        if (!cemasFaceImg.complete || cemasFaceImg.naturalWidth <= 0) return null;

        // Downsample 1024x1024 -> 64x64 pixel-art tajam lalu hapus background navy seragam dari tepi
        const S = 64;
        const headRows = 42;
        const off = document.createElement('canvas');
        off.width = S;
        off.height = headRows;
        const octx = off.getContext('2d');
        octx.imageSmoothingEnabled = false;
        octx.drawImage(cemasFaceImg, 0, 0, cemasFaceImg.naturalWidth, Math.round(cemasFaceImg.naturalHeight * (headRows / S)), 0, 0, S, headRows);

        const imgData = octx.getImageData(0, 0, S, headRows);
        const d = imgData.data;
        const bgR = d[0];
        const bgG = d[1];
        const bgB = d[2];

        const visited = new Uint8Array(S * headRows);
        const queue = [];
        const enqueue = (x, y) => {
            if (x < 0 || x >= S || y < 0 || y >= headRows) return;
            const idx = y * S + x;
            if (visited[idx]) return;
            const off4 = idx * 4;
            if (Math.abs(d[off4] - bgR) <= 9 && Math.abs(d[off4 + 1] - bgG) <= 9 && Math.abs(d[off4 + 2] - bgB) <= 11) {
                visited[idx] = 1;
                queue.push(idx);
            }
        };

        for (let x = 0; x < S; x++) {
            enqueue(x, 0);
            enqueue(x, headRows - 1);
        }
        for (let y = 0; y < headRows; y++) {
            enqueue(0, y);
            enqueue(S - 1, y);
        }

        let qHead = 0;
        while (qHead < queue.length) {
            const idx = queue[qHead++];
            d[idx * 4 + 3] = 0;
            const x = idx % S;
            const y = (idx - x) / S;
            enqueue(x + 1, y);
            enqueue(x - 1, y);
            enqueue(x, y + 1);
            enqueue(x, y - 1);
        }

        octx.putImageData(imgData, 0, 0);
        nayaHeadSpriteCache = off;
        return off;
    }

    cemasFaceImg.onload = () => {
        nayaHeadSpriteCache = null;
        if (gameState.isGameOver) {
            drawGameOverGhostScene(tvState.tick);
        }
    };

    const tvState = {
        tick: 0,
        lastRender: 0,
        startTimeMs: performance.now(),
        glitchFrames: 0,
        caveDrawnW: 0,
        caveDrawnH: 0,
        mouthX: 0,
        mouthY: 0,
        scrDisplayW: 0
    };

    function syncPixelCanvasSize(id, scaleDivisor) {
        const canvas = document.getElementById(id);
        if (!canvas) return null;
        const rect = canvas.getBoundingClientRect();
        if (rect.width < 10 || rect.height < 10) return null;
        const targetW = Math.max(180, Math.round(rect.width / scaleDivisor));
        const targetH = Math.max(100, Math.round(rect.height / scaleDivisor));
        if (canvas.width !== targetW || canvas.height !== targetH) {
            canvas.width = targetW;
            canvas.height = targetH;
        }
        return canvas;
    }

    function drawFullscreenPixelCave() {
        const canvas = syncPixelCanvasSize('caveBgCanvas', 4);
        if (!canvas) return;
        if (tvState.caveDrawnW === canvas.width && tvState.caveDrawnH === canvas.height) return;
        tvState.caveDrawnW = canvas.width;
        tvState.caveDrawnH = canvas.height;

        const ctx = canvas.getContext('2d');
        ctx.imageSmoothingEnabled = false;
        const W = canvas.width;
        const H = canvas.height;
        const floorY = Math.round(H * 0.80);

        // Kedalaman goa gelap & berkabut
        const bgGrad = ctx.createLinearGradient(0, 0, 0, H);
        bgGrad.addColorStop(0, '#05040a');
        bgGrad.addColorStop(0.55, '#100e1c');
        bgGrad.addColorStop(1, '#090710');
        ctx.fillStyle = bgGrad;
        ctx.fillRect(0, 0, W, H);

        // Kabut kedalaman goa di tengah belakang
        const mistGrad = ctx.createRadialGradient(W * 0.5, H * 0.42, 8, W * 0.5, H * 0.42, W * 0.46);
        mistGrad.addColorStop(0, 'rgba(34, 30, 56, 0.55)');
        mistGrad.addColorStop(1, 'rgba(8, 6, 14, 0)');
        ctx.fillStyle = mistGrad;
        ctx.fillRect(0, 0, W, H);

        // Dinding batu terjal berlapis di sisi kiri & kanan goa
        for (let row = 0; row < 5; row++) {
            const inset = Math.round(W * (0.04 + row * 0.032));
            const shade = ['#221c2c', '#1a1524', '#14101c', '#0f0c16', '#0a0810'][row];
            ctx.fillStyle = shade;
            ctx.fillRect(0, Math.round(H * 0.08), inset, floorY);
            ctx.fillRect(W - inset, Math.round(H * 0.08), inset, floorY);
        }

        // Cahaya lentera hangat memantul di dinding batu kanan goa
        const lanternBounce = ctx.createRadialGradient(W * 0.80, H * 0.24, 4, W * 0.80, H * 0.24, W * 0.24);
        lanternBounce.addColorStop(0, 'rgba(255, 204, 92, 0.24)');
        lanternBounce.addColorStop(1, 'rgba(255, 178, 56, 0)');
        ctx.fillStyle = lanternBounce;
        ctx.fillRect(Math.round(W * 0.52), 0, Math.round(W * 0.48), H);

        // Stalaktit bergerigi di sepanjang langit-langit goa
        for (let sx = 6; sx < W; sx += 14) {
            const sh = 14 + ((sx * 11) % 28);
            const sw = 10 + ((sx * 3) % 6);
            ctx.fillStyle = '#1b1524';
            ctx.fillRect(sx - sw / 2, 0, sw, sh - 6);
            ctx.fillRect(sx - 3, sh - 6, 6, 4);
            ctx.fillRect(sx - 1, sh - 2, 2, 3);
            // Highlight batu hangat di sisi kanan dekat lentera
            ctx.fillStyle = sx > W * 0.65 ? '#5c432b' : '#2d243b';
            ctx.fillRect(sx - sw / 2, 0, 2, Math.max(3, sh - 8));
        }

        // Lantai batu goa + stalagmit di sudut kiri & kanan bawah
        ctx.fillStyle = '#120f1c';
        ctx.fillRect(0, floorY, W, H - floorY);
        ctx.fillStyle = '#262038';
        ctx.fillRect(0, floorY, W, 2);

        const stalagmites = [
            { x: Math.round(W * 0.08), h: 26 },
            { x: Math.round(W * 0.14), h: 18 },
            { x: Math.round(W * 0.86), h: 20 },
            { x: Math.round(W * 0.92), h: 28 }
        ];
        stalagmites.forEach((st) => {
            ctx.fillStyle = '#241c2e';
            ctx.fillRect(st.x - 5, floorY - st.h + 6, 10, st.h - 6);
            ctx.fillRect(st.x - 2, floorY - st.h, 4, 6);
            ctx.fillStyle = '#3a2e47';
            ctx.fillRect(st.x - 4, floorY - st.h + 7, 2, st.h - 9);
        });
    }

    function drawGiantPixelMonsterHand(canvasId) {
        // Menggambar tangan monster raksasa pixel-art cakar/kabel tebal (menghadap ke kanan untuk kiri, lalu di-flip untuk kanan)
        const canvas = document.getElementById(canvasId);
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        ctx.imageSmoothingEnabled = false;
        const W = canvas.width;
        const H = canvas.height;
        ctx.clearRect(0, 0, W, H);

        const isRight = canvasId === 'handRightCanvas';
        ctx.save();
        if (isRight) {
            ctx.translate(W, 0);
            ctx.scale(-1, 1);
        }

        const p = (x, y, w, h, c) => {
            ctx.fillStyle = c;
            ctx.fillRect(Math.round(x), Math.round(y), Math.round(w), Math.round(h));
        };

        // 1. Lengan Kabel Tebal Berlilit (dari tepi x=0 ke telapak x=66)
        p(0, 34, 66, 26, '#09070e');
        p(0, 36, 65, 22, '#1c1724');
        // Lapisan otot/kabel berpilin
        for (let kx = 2; kx < 60; kx += 12) {
            p(kx, 37, 9, 5, '#3b3045');
            p(kx + 2, 43, 8, 4, '#292130');
            p(kx, 48, 10, 5, '#4c3f57');
            p(kx + 3, 54, 7, 3, '#541e33');
        }
        // Kabel-kabel kecil menjuntai di bawah lengan
        p(4, 58, 30, 3, '#0b0812');
        p(8, 60, 22, 2, '#3a2b42');
        p(14, 62, 26, 3, '#1a1421');
        p(22, 65, 18, 2, '#4a2033');
        p(6, 30, 34, 3, '#15111c');
        p(14, 28, 22, 2, '#382e42');

        // 2. Pergelangan & Telapak Cakar Besar
        p(56, 27, 36, 38, '#08060d');
        p(58, 29, 32, 34, '#2e2636');
        p(62, 32, 25, 26, '#4a3f54');
        p(66, 35, 16, 18, '#5f526b');
        // Sendi logam/kabel di pergelangan
        p(56, 34, 5, 24, '#6b5e75');
        p(57, 36, 2, 20, '#9687a1');

        // 3. 4 Jari Atas Melengkung + Cakar Tajam (panjang mengancam)
        const claws = [
            { bx: 82, by: 27, seg1: [18, -8], seg2: [16, 4],  tip: [10, 8] },
            { bx: 88, by: 36, seg1: [22, -4], seg2: [18, 4],  tip: [11, 9] },
            { bx: 88, by: 46, seg1: [20, 1],  seg2: [17, 6],  tip: [10, 9] },
            { bx: 82, by: 56, seg1: [15, 6],  seg2: [13, 8],  tip: [8, 8] }
        ];

        claws.forEach((c) => {
            const j1x = c.bx + c.seg1[0];
            const j1y = c.by + c.seg1[1];
            const j2x = j1x + c.seg2[0];
            const j2y = j1y + c.seg2[1];
            const tx = j2x + c.tip[0];
            const ty = j2y + c.tip[1];

            // Ruas pangkal tebal
            ctx.lineCap = 'square';
            ctx.strokeStyle = '#08060d';
            ctx.lineWidth = 8;
            ctx.beginPath();
            ctx.moveTo(c.bx, c.by);
            ctx.lineTo(j1x, j1y);
            ctx.lineTo(j2x, j2y);
            ctx.stroke();

            ctx.strokeStyle = '#4f4459';
            ctx.lineWidth = 5;
            ctx.beginPath();
            ctx.moveTo(c.bx, c.by);
            ctx.lineTo(j1x, j1y);
            ctx.lineTo(j2x, j2y);
            ctx.stroke();

            ctx.strokeStyle = '#7c6e87';
            ctx.lineWidth = 2;
            ctx.beginPath();
            ctx.moveTo(c.bx, c.by - 1);
            ctx.lineTo(j1x, j1y - 1);
            ctx.stroke();

            // Sendi buku jari
            p(j1x - 2, j1y - 3, 5, 5, '#8f809c');
            p(j2x - 2, j2y - 2, 4, 4, '#6e607a');

            // Ujung cakar tajam (ivory pucat + pinggiran gelap)
            ctx.strokeStyle = '#08060d';
            ctx.lineWidth = 5;
            ctx.beginPath();
            ctx.moveTo(j2x, j2y);
            ctx.lineTo(tx, ty);
            ctx.stroke();

            ctx.strokeStyle = '#c9bec9';
            ctx.lineWidth = 3;
            ctx.beginPath();
            ctx.moveTo(j2x, j2y);
            ctx.lineTo(tx, ty);
            ctx.stroke();

            p(tx - 1, ty - 1, 2, 2, '#ffffff');
        });

        // 4. Ibu Jari Bawah Mencengkeram
        p(66, 58, 12, 13, '#08060d');
        p(68, 59, 9, 10, '#4a3f54');
        p(76, 65, 11, 8, '#08060d');
        p(77, 66, 9, 6, '#6e607a');
        p(85, 68, 8, 5, '#c9bec9');

        ctx.restore();
    }

    function computeGemaIdleOpacity(nowMs) {
        if (gameState.finalOutcome === 'freed') return 0;
        if (gameState.tvPanicActive || gameState.isGemaAttacking || gameState.mistakeStreak > 0) {
            return 0.96;
        }
        // Denyut opasitas pelan 0% - 30% setiap 2 detik
        const elapsed = (nowMs - tvState.startTimeMs) / 1000;
        const phase = (elapsed % 2.0) / 2.0; // 0..1 setiap 2 detik
        return Math.sin(phase * Math.PI) * 0.30;
    }

    function drawGemaCrtMonster(ctx, W, H, tick, opacity) {
        const cx = Math.round(W * 0.50);
        const tvW = Math.max(84, Math.round(Math.min(W * 0.38, H * 0.65)));
        const tvH = Math.round(tvW * 0.78);
        const tvX = Math.round(cx - tvW / 2);
        const bobY = Math.round(Math.sin(tick * 0.14) * 2);
        const tvY = Math.round(H * 0.08) + bobY;
        const panelW = Math.max(11, Math.round(tvW * 0.18));
        const scrX = tvX + 6;
        const scrY = tvY + 6;
        const scrW = tvW - panelW - 14;
        const scrH = tvH - 12;

        // Selalu catat koordinat viewport area mulut Naya di dalam layar CRT (walau opacity TV sedang 0)
        const tvCanvasEl = document.getElementById('gemaTvCanvas');
        if (tvCanvasEl) {
            const rect = tvCanvasEl.getBoundingClientRect();
            if (rect.width > 10 && rect.height > 10) {
                const sx = rect.width / W;
                const sy = rect.height / H;
                tvState.mouthX = rect.left + (scrX + scrW * 0.50) * sx;
                tvState.mouthY = rect.top + (scrY + scrH * 0.61) * sy;
                tvState.scrDisplayW = scrW * sx;
            }
        }

        if (opacity <= 0.01) return;

        ctx.save();
        ctx.globalAlpha = opacity;

        // 1. Tubuh Jubah & Kabel Gelap Menghadap Lurus ke Depan (tepat di belakang bar audio)
        const cloakTopY = tvY + tvH - 3;
        const cloakBottomY = H + 2;
        const cloakTopW = Math.round(tvW * 1.15);
        const cloakBotW = Math.round(tvW * 2.1);

        ctx.fillStyle = '#08060e';
        ctx.beginPath();
        ctx.moveTo(cx - cloakTopW / 2, cloakTopY);
        ctx.lineTo(cx + cloakTopW / 2, cloakTopY);
        ctx.lineTo(cx + cloakBotW / 2, cloakBottomY);
        ctx.lineTo(cx - cloakBotW / 2, cloakBottomY);
        ctx.closePath();
        ctx.fill();

        // Kerah & lipatan jubah tua
        ctx.fillStyle = '#241c2c';
        ctx.fillRect(Math.round(cx - cloakTopW * 0.44), cloakTopY + 2, Math.round(cloakTopW * 0.88), cloakBottomY - cloakTopY);
        ctx.fillStyle = '#15101d';
        ctx.fillRect(Math.round(cx - cloakTopW * 0.24), cloakTopY + 4, Math.round(cloakTopW * 0.48), cloakBottomY - cloakTopY);
        ctx.fillStyle = '#362a40';
        ctx.fillRect(Math.round(cx - cloakTopW * 0.38), cloakTopY + 2, 5, 16);
        ctx.fillRect(Math.round(cx + cloakTopW * 0.33), cloakTopY + 2, 5, 16);

        // Kabel-kabel gelap di dada & sisi jubah
        for (let k = -3; k <= 3; k++) {
            const kx = Math.round(cx + k * (tvW * 0.13));
            const sway = Math.round(Math.sin(tick * 0.16 + k) * 2);
            ctx.fillStyle = '#09070f';
            ctx.fillRect(kx, cloakTopY + 2, 3, H - cloakTopY);
            ctx.fillStyle = k % 2 === 0 ? '#4d2036' : '#322945';
            ctx.fillRect(kx + sway, cloakTopY + 10, 2, Math.round((H - cloakTopY) * 0.7));
        }

        // 2. Antena TV CRT Tua
        ctx.fillStyle = '#3c3452';
        ctx.fillRect(cx - 12, tvY - 12, 2, 12);
        ctx.fillRect(cx + 10, tvY - 14, 2, 14);
        ctx.fillStyle = '#7b7099';
        ctx.fillRect(cx - 14, tvY - 14, 4, 2);
        ctx.fillRect(cx + 10, tvY - 16, 4, 2);
        ctx.fillStyle = '#1c172b';
        ctx.fillRect(cx - 14, tvY - 4, 28, 4);

        // 3. Casing TV CRT Tua
        ctx.fillStyle = '#0d0914';
        ctx.fillRect(tvX - 2, tvY - 2, tvW + 4, tvH + 4);
        ctx.fillStyle = '#2e273d';
        ctx.fillRect(tvX, tvY, tvW, tvH);
        ctx.fillStyle = '#4a4061';
        ctx.fillRect(tvX + 2, tvY + 2, tvW - 4, 3);
        ctx.fillRect(tvX + 2, tvY + 2, 3, tvH - 4);

        const panelX = tvX + tvW - panelW - 4;
        ctx.fillStyle = '#1a1526';
        ctx.fillRect(panelX, tvY + 6, panelW, tvH - 12);
        ctx.fillStyle = '#685d85';
        ctx.fillRect(panelX + 2, tvY + 9, panelW - 4, 5);
        ctx.fillRect(panelX + 2, tvY + 17, panelW - 4, 5);
        // Kisi-kisi speaker TV
        for (let gy = tvY + 26; gy < tvY + tvH - 16; gy += 3) {
            ctx.fillStyle = '#0e0b14';
            ctx.fillRect(panelX + 2, gy, panelW - 4, 1);
        }
        ctx.fillStyle = (gameState.tvPanicActive || gameState.isGemaAttacking) ? '#ff2e55' : '#b82542';
        ctx.fillRect(panelX + 3, tvY + tvH - 11, 3, 3);

        // 4. Layar Kaca CRT

        ctx.fillStyle = '#08070d';
        ctx.fillRect(scrX, scrY, scrW, scrH);

        const isPanicScreen = gameState.tvPanicActive || gameState.isGemaAttacking;
        const glitchActive = isPanicScreen || tvState.glitchFrames > 0;

        if (gameState.tvPanicActive && panicFaceImg.complete && panicFaceImg.naturalWidth > 0) {
            // Layar TV merah + glitch wajah pixel art Naya panik
            ctx.save();
            ctx.beginPath();
            ctx.rect(scrX, scrY, scrW, scrH);
            ctx.clip();

            const gx = glitchActive ? Math.round((Math.random() - 0.5) * 4) : 0;
            const gy = glitchActive ? Math.round((Math.random() - 0.5) * 2) : 0;
            const faceScale = Math.max(scrW, scrH) * 1.1;
            const fx = Math.round(scrX + scrW / 2 - faceScale / 2 + gx);
            const fy = Math.round(scrY + scrH / 2 - faceScale / 2 + gy);
            ctx.drawImage(panicFaceImg, fx, fy, faceScale, faceScale);

            ctx.fillStyle = 'rgba(225, 20, 56, 0.52)';
            ctx.fillRect(scrX, scrY, scrW, scrH);
            ctx.restore();
        } else {
            // Statis TV + distorsi senyum/mata samar ala Analog Horror
            const noiseCount = Math.round((scrW * scrH) / 12);
            for (let n = 0; n < noiseCount; n++) {
                const nx = scrX + Math.floor(Math.random() * scrW);
                const ny = scrY + Math.floor(Math.random() * scrH);
                const bright = Math.random();
                if (isPanicScreen) {
                    ctx.fillStyle = bright > 0.6 ? '#ff6b88' : '#7a1026';
                } else {
                    ctx.fillStyle = bright > 0.72 ? '#e6e1f2' : (bright > 0.36 ? '#76708c' : '#231f30');
                }
                ctx.fillRect(nx, ny, 2, 1);
            }

            // Siluet mata + senyum statis di dalam TV CRT
            ctx.fillStyle = isPanicScreen ? 'rgba(255, 60, 95, 0.85)' : 'rgba(235, 232, 248, 0.34)';
            ctx.fillRect(Math.round(scrX + scrW * 0.27), Math.round(scrY + scrH * 0.32), 6, 5);
            ctx.fillRect(Math.round(scrX + scrW * 0.62), Math.round(scrY + scrH * 0.32), 6, 5);
            // Lengkungan senyum statis
            for (let sx = -9; sx <= 9; sx += 2) {
                const curveY = Math.round((1 - (sx * sx) / 90) * 6);
                ctx.fillRect(Math.round(scrX + scrW * 0.50 + sx), Math.round(scrY + scrH * 0.58 + curveY), 2, 2);
            }
        }

        if (glitchActive) {
            const sliceY = scrY + Math.floor(Math.random() * Math.max(4, scrH - 4));
            ctx.fillStyle = isPanicScreen ? 'rgba(255, 80, 110, 0.6)' : 'rgba(255, 255, 255, 0.4)';
            ctx.fillRect(scrX, sliceY, scrW, 2);
        }
        ctx.fillStyle = 'rgba(0, 0, 0, 0.35)';
        for (let sy = scrY; sy < scrY + scrH; sy += 2) {
            ctx.fillRect(scrX, sy, scrW, 1);
        }

        ctx.restore();
    }

    function drawIntroGemaPortrait(tick) {
        const canvas = document.getElementById('introGemaTvCanvas');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        ctx.imageSmoothingEnabled = false;
        const W = canvas.width;
        const H = canvas.height;
        ctx.clearRect(0, 0, W, H);

        const p = (x, y, w, h, c) => {
            ctx.fillStyle = c;
            ctx.fillRect(Math.round(x), Math.round(y), Math.round(w), Math.round(h));
        };

        // 1. Nuansa kabut/aura merah tipis di belakang monster
        const mistGrad = ctx.createRadialGradient(48, 42, 6, 48, 42, 46);
        mistGrad.addColorStop(0, 'rgba(220, 32, 68, 0.34)');
        mistGrad.addColorStop(0.55, 'rgba(110, 14, 34, 0.14)');
        mistGrad.addColorStop(1, 'rgba(8, 6, 14, 0)');
        ctx.fillStyle = mistGrad;
        ctx.fillRect(0, 0, W, H);

        // Partikel statis/kabut merah halus di latar belakang
        for (let i = 0; i < 8; i++) {
            const px = (11 + i * 11 + Math.round(Math.sin(tick * 0.25 + i) * 2)) % 88 + 4;
            const py = (8 + i * 9 + ((tick + i * 3) % 14)) % 82 + 4;
            p(px, py, 1, 1, i % 2 === 0 ? 'rgba(255, 82, 114, 0.45)' : 'rgba(174, 152, 210, 0.3)');
        }

        // 2. Tubuh jubah & kabel gelap di bawah kepala TV
        const cloakTopY = 58;
        ctx.fillStyle = '#08060e';
        ctx.beginPath();
        ctx.moveTo(21, cloakTopY);
        ctx.lineTo(75, cloakTopY);
        ctx.lineTo(92, H);
        ctx.lineTo(4, H);
        ctx.closePath();
        ctx.fill();

        p(25, cloakTopY + 1, 46, H - cloakTopY, '#241c2c');
        p(35, cloakTopY + 3, 26, H - cloakTopY, '#15101d');
        p(27, cloakTopY + 1, 4, 12, '#362a40');
        p(65, cloakTopY + 1, 4, 12, '#362a40');

        for (let k = -2; k <= 2; k++) {
            const kx = 48 + k * 8;
            const sway = Math.round(Math.sin(tick * 0.2 + k) * 1);
            p(kx, cloakTopY + 1, 2, H - cloakTopY, '#09070f');
            p(kx + sway, cloakTopY + 7, 1, H - cloakTopY - 8, k % 2 === 0 ? '#5c1e36' : '#322945');
        }

        // 3. Antena TV CRT tua
        p(39, 8, 2, 9, '#3c3452');
        p(55, 6, 2, 11, '#3c3452');
        p(37, 6, 4, 2, '#7b7099');
        p(55, 4, 4, 2, '#7b7099');
        p(37, 14, 22, 3, '#1c172b');

        // 4. Kepala TV/Monitor retro pixel-art ungu-abu gelap
        const bobY = Math.round(Math.sin(tick * 0.22) * 1);
        const tvX = 21;
        const tvY = 17 + bobY;
        const tvW = 54;
        const tvH = 42;

        p(tvX - 2, tvY - 2, tvW + 4, tvH + 4, '#0d0914');
        p(tvX, tvY, tvW, tvH, '#2e273d');
        p(tvX + 1, tvY + 1, tvW - 2, 2, '#4a4061');
        p(tvX + 1, tvY + 1, 2, tvH - 2, '#4a4061');

        // Panel tombol & speaker kanan TV
        const panelX = tvX + tvW - 12;
        p(panelX, tvY + 4, 9, tvH - 8, '#1a1526');
        p(panelX + 2, tvY + 6, 5, 4, '#685d85');
        p(panelX + 2, tvY + 12, 5, 4, '#685d85');
        for (let gy = tvY + 19; gy < tvY + tvH - 10; gy += 3) {
            p(panelX + 2, gy, 5, 1, '#0e0b14');
        }
        p(panelX + 3, tvY + tvH - 8, 3, 3, '#ff2e55');

        // 5. Layar kaca CRT dengan statis merah & wajah tersenyum menyeramkan
        const scrX = tvX + 4;
        const scrY = tvY + 4;
        const scrW = 35;
        const scrH = 34;
        p(scrX, scrY, scrW, scrH, '#08070d');

        for (let n = 0; n < 78; n++) {
            const nx = scrX + ((n * 17 + tick * 7) % scrW);
            const ny = scrY + ((n * 13 + tick * 5) % scrH);
            const seed = (n + tick) % 7;
            const c = seed === 0 ? '#ff5c7c' : (seed <= 2 ? '#b82542' : (seed <= 5 ? '#5e1124' : '#3a334d'));
            p(nx, ny, seed === 1 ? 2 : 1, 1, c);
        }

        // Efek glitch baris horizontal sesekali
        if (tick % 9 < 2) {
            const gy = scrY + ((tick * 11) % (scrH - 3));
            p(scrX, gy, scrW, 1, 'rgba(255, 86, 118, 0.72)');
        }

        // Wajah pixel-art merah menyala (mata & senyum lebar menyeramkan)
        const gx = tick % 13 === 0 ? 1 : 0;
        // Mata kiri & kanan
        p(scrX + 7 + gx, scrY + 9, 5, 4, '#ff2e55');
        p(scrX + 8 + gx, scrY + 10, 2, 2, '#ff9eb1');
        p(scrX + 23 + gx, scrY + 9, 5, 4, '#ff2e55');
        p(scrX + 24 + gx, scrY + 10, 2, 2, '#ff9eb1');

        // Senyum pixel-art merah menyala
        const smilePts = [
            [8, 20], [9, 21], [10, 22], [11, 23], [12, 23], [13, 24],
            [14, 24], [15, 25], [16, 25], [17, 25], [18, 25], [19, 25],
            [20, 24], [21, 24], [22, 23], [23, 23], [24, 22], [25, 21], [26, 20]
        ];
        smilePts.forEach(([ox, oy], idx) => {
            p(scrX + ox + gx, scrY + oy, 2, 2, '#ff2e55');
            if (idx % 3 === 1) {
                p(scrX + ox + gx, scrY + oy, 1, 1, '#ff8fa3');
            }
        });

        // Garis scanline CRT
        ctx.fillStyle = 'rgba(0, 0, 0, 0.34)';
        for (let sy = scrY; sy < scrY + scrH; sy += 2) {
            ctx.fillRect(scrX, sy, scrW, 1);
        }

        // 6. Tangan robot/mekanik gelap mengintai di sisi kiri & kanan bawah
        const drawIntroClaw = (isRight) => {
            ctx.save();
            if (isRight) {
                ctx.translate(W, 0);
                ctx.scale(-1, 1);
            }
            const tremor = tick % 6 === 0 ? 1 : 0;
            // Lengan mekanik dari sisi bawah
            p(0, 74 + tremor, 14, 14, '#08060d');
            p(1, 76 + tremor, 12, 10, '#2a2234');
            p(4, 78 + tremor, 6, 4, '#5c1e36');
            // Telapak & ruas sendi robot
            p(10, 62 + tremor, 11, 14, '#08060d');
            p(11, 63 + tremor, 9, 12, '#433852');
            p(13, 65 + tremor, 4, 6, '#655678');
            // Tiga cakar tajam naik ke samping TV
            p(9, 53 + tremor, 4, 10, '#08060d');
            p(10, 54 + tremor, 2, 8, '#6e607a');
            p(10, 50 + tremor, 2, 4, '#c9bec9');

            p(15, 49 + tremor, 4, 14, '#08060d');
            p(16, 50 + tremor, 2, 12, '#7d6e8a');
            p(16, 46 + tremor, 2, 4, '#e6dce6');

            p(21, 56 + tremor, 4, 11, '#08060d');
            p(22, 57 + tremor, 2, 9, '#6e607a');
            p(22, 53 + tremor, 2, 4, '#c9bec9');
            ctx.restore();
        };
        drawIntroClaw(false);
        drawIntroClaw(true);
    }

    function drawGameOverGhostScene(tick) {
        const canvas = document.getElementById('gameOverGemaSceneCanvas');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        ctx.imageSmoothingEnabled = false;
        const W = canvas.width;   // 180
        const H = canvas.height;  // 260
        ctx.clearRect(0, 0, W, H);

        const p = (x, y, w, h, c) => {
            ctx.fillStyle = c;
            ctx.fillRect(Math.round(x), Math.round(y), Math.round(w), Math.round(h));
        };

        const gx = (tick % 13 === 0 || tick % 19 === 0) ? (tick % 2 === 0 ? 1 : -1) : 0;
        const cx = 90;

        // 1. Aura merah gelap di belakang Gema & Naya
        const glow = ctx.createRadialGradient(cx, 72, 10, cx, 110, 112);
        glow.addColorStop(0, 'rgba(218, 26, 62, 0.34)');
        glow.addColorStop(0.55, 'rgba(98, 10, 28, 0.14)');
        glow.addColorStop(1, 'rgba(0, 0, 0, 0)');
        ctx.fillStyle = glow;
        ctx.fillRect(0, 0, W, H);

        // 2. Siluet jubah & kabel raksasa Gema menjulang tinggi di belakang Naya sampai bawah layar
        ctx.fillStyle = '#08060e';
        ctx.beginPath();
        ctx.moveTo(32, 82);
        ctx.lineTo(148, 82);
        ctx.lineTo(172, H);
        ctx.lineTo(8, H);
        ctx.closePath();
        ctx.fill();

        p(38, 84, 104, H - 84, '#181222');
        p(54, 88, 72, H - 88, '#100c18');
        // Kabel-kabel gelap di sisi jubah Gema
        [-3, -2, 2, 3].forEach((k) => {
            const kx = cx + k * 17;
            const sway = Math.round(Math.sin(tick * 0.15 + k) * 1);
            p(kx, 86, 4, H - 86, '#09070f');
            p(kx + sway, 94, 2, H - 96, k % 2 === 0 ? '#521b33' : '#2d243f');
        });

        // 3. Antena & Kepala TV CRT Gema menjulang di belakang kepala Naya
        p(72, 5, 3, 12, '#3c3452');
        p(105, 4, 3, 13, '#3c3452');
        p(70, 3, 6, 3, '#7b7099');
        p(104, 2, 6, 3, '#7b7099');
        p(66, 14, 48, 4, '#1c172b');

        const tvX = 44 + gx;
        const tvY = 17;
        const tvW = 92;
        const tvH = 66;
        p(tvX - 3, tvY - 3, tvW + 6, tvH + 6, '#0b0812');
        p(tvX, tvY, tvW, tvH, '#2e273d');
        p(tvX + 2, tvY + 2, tvW - 4, 3, '#4c4166');
        p(tvX + 2, tvY + 2, 3, tvH - 4, '#4c4166');

        // Panel kanan TV + LED merah
        const panelX = tvX + tvW - 18;
        p(panelX, tvY + 6, 14, tvH - 12, '#171221');
        p(panelX + 3, tvY + 10, 8, 5, '#685d85');
        p(panelX + 3, tvY + 19, 8, 5, '#685d85');
        for (let sy = tvY + 29; sy < tvY + tvH - 14; sy += 4) {
            p(panelX + 3, sy, 8, 2, '#0d0a13');
        }
        p(panelX + 5, tvY + tvH - 11, 4, 4, '#ff2e55');

        // Layar statis merah + senyum menyeramkan Gema
        const scrX = tvX + 6;
        const scrY = tvY + 6;
        const scrW = 62;
        const scrH = 54;
        p(scrX, scrY, scrW, scrH, '#07060b');
        for (let n = 0; n < 150; n++) {
            const nx = scrX + ((n * 23 + tick * 7) % scrW);
            const ny = scrY + ((n * 13 + tick * 5) % scrH);
            const s = (n + tick) % 7;
            p(nx, ny, s === 1 ? 2 : 1, 1, s === 0 ? '#ff6482' : (s <= 2 ? '#b0203e' : '#4a1020'));
        }
        // Mata & senyum lebar merah menyala
        p(scrX + 14, scrY + 14, 8, 7, '#ff2e55');
        p(scrX + 16, scrY + 16, 3, 3, '#ff9eb1');
        p(scrX + 40, scrY + 14, 8, 7, '#ff2e55');
        p(scrX + 42, scrY + 16, 3, 3, '#ff9eb1');

        const smile = [
            [14, 33], [17, 36], [20, 38], [24, 39], [28, 40], [31, 40],
            [34, 40], [38, 39], [42, 38], [45, 36], [48, 33]
        ];
        smile.forEach(([ox, oy]) => {
            p(scrX + ox, scrY + oy, 4, 3, '#ff2e55');
            p(scrX + ox + 1, scrY + oy, 2, 1, '#ff9eb1');
        });

        ctx.fillStyle = 'rgba(0, 0, 0, 0.36)';
        for (let sy = scrY; sy < scrY + scrH; sy += 2) {
            ctx.fillRect(scrX, sy, scrW, 1);
        }

        // 4. KARAKTER FULL-BODY NAYA (kepala/wajah resmi tetap sama; tubuh dirapikan proporsi & shading pixel-art anime)
        // Helper outline + shading tubuh ramping agar menyatu dengan detail wajah 64x64
        // Leher ramping & bayangan dagu
        p(85, 134, 10, 3, '#9a8c99');
        p(85, 136, 10, 4, '#bfb2be');
        p(84, 135, 1, 5, '#120d17');
        p(95, 135, 1, 5, '#120d17');

        // Bahu melandai natural & torso blazer gelap dengan pinggang ramping (y=137..190)
        const torsoRows = [
            // [y, leftX, rightX] — bahu turun melandai halus, menyempit di pinggang, sedikit mekar di pinggul
            [137, 79, 101], [138, 74, 106], [139, 71, 109], [140, 68, 112],
            [141, 67, 113], [142, 66, 114], [144, 66, 114], [147, 67, 113],
            [152, 68, 112], [158, 69, 111], [164, 70, 110], [170, 71, 109],
            [176, 70, 110], [182, 69, 111], [186, 68, 112], [189, 69, 111]
        ];
        for (let i = 0; i < torsoRows.length; i++) {
            const [ry, lx, rx] = torsoRows[i];
            const nextY = (i + 1 < torsoRows.length) ? torsoRows[i + 1][0] : 191;
            const rh = Math.max(1, nextY - ry);
            p(lx - 1, ry, (rx - lx) + 2, rh, '#0b0811'); // outline 1px halus
            p(lx, ry, rx - lx, rh, '#251f2b');           // warna dasar blazer
            // Shading bahu & sisi blazer
            p(lx, ry, 3, rh, '#383040');                 // highlight kiri halus
            p(rx - 3, ry, 3, rh, '#191420');             // bayangan kanan
            if (ry <= 141) {
                p(lx + 3, ry, (rx - lx) - 6, 1, '#342c3b'); // highlight bahu atas
            }
        }
        // Belahan bawah blazer rapi
        p(89, 187, 2, 4, '#0b0811');

        // Kemeja V-neck & lipatan kerah blazer V yang rapi (y=138..166)
        for (let y = 138; y <= 162; y++) {
            const shrink = Math.floor((y - 138) * 0.36);
            const vxL = 81 + shrink;
            const vxR = 99 - shrink;
            if (vxR > vxL) {
                // Garis lipatan kerah blazer di kiri & kanan V
                p(vxL - 3, y, 3, 1, '#352d3d');
                p(vxL - 1, y, 1, 1, '#120e17');
                p(vxR, y, 3, 1, '#1d1824');
                p(vxR, y, 1, 1, '#120e17');
                // Kemeja abu-abu pucat di dalam V
                p(vxL, y, vxR - vxL, 1, '#cbc5cc');
                if (vxR - vxL > 4) {
                    p(vxL + 2, y, vxR - vxL - 4, 1, '#dcd6de');
                }
            }
        }
        // Kerah kemeja terlipat di kiri/kanan leher
        p(81, 138, 5, 4, '#e4dee6');
        p(82, 142, 4, 2, '#a89eab');
        p(94, 138, 5, 4, '#e4dee6');
        p(94, 142, 4, 2, '#a89eab');

        // Dasi merah rapi meruncing dengan simpul & bayangan
        p(88, 141, 4, 4, '#c4243e');
        p(89, 141, 2, 2, '#ea4b66');
        p(88, 145, 4, 15, '#cf2944');
        p(88, 145, 1, 15, '#e84863');
        p(91, 145, 1, 15, '#9e1930');
        p(89, 160, 2, 4, '#cf2944');
        p(89, 164, 1, 2, '#9e1930');

        // Garis lipatan kancing & saku blazer halus
        p(89, 168, 2, 2, '#130f19');
        p(89, 176, 2, 2, '#130f19');
        p(74, 177, 7, 1, '#15111c');
        p(99, 177, 7, 1, '#15111c');

        // Rok lipit A-line melebar halus & bershading (y=189..221)
        for (let y = 189; y <= 221; y++) {
            const prog = (y - 189) / 32;
            const flare = Math.round(prog * 8);
            const lx = 68 - flare;
            const rx = 112 + flare;
            p(lx - 1, y, (rx - lx) + 2, 1, '#0a0710'); // outline 1px
            p(lx, y, rx - lx, 1, '#1b1624');
            // Bayangan tipis di bawah lipatan pinggang rok
            if (y <= 192) {
                p(lx, y, rx - lx, 1, '#100c18');
            }
            // 6 lipatan kipas halus mengikuti kemiringan rok
            [-2.5, -1.5, -0.5, 0.5, 1.5, 2.5].forEach((slot) => {
                const foldX = Math.round(90 + slot * (6.2 + prog * 1.8));
                p(foldX, y, 1, 1, '#0d0914');
                p(foldX + 1, y, 2, 1, '#2b2336');
                if (y >= 216 && y <= 219) {
                    p(foldX + 1, y, 2, 1, '#362d42');
                }
            });
            // Highlight halus di tepi kiri rok
            p(lx, y, 2, 1, '#322a3d');
        }

        // Kaki ramping proporsional (paha -> lutut -> betis -> pergelangan -> sepatu boot) hingga y=260
        const drawLegAndBoot = (centerX, isLeft) => {
            // [y, halfW] — kurva kaki anime natural: paha ramping, lutut sedikit masuk, betis melengkung, ankle kecil
            const legProfile = [
                [222, 4.5], [225, 4.5], [228, 4.0], [231, 4.0],
                [234, 4.5], [237, 4.0], [240, 3.5], [243, 3.5]
            ];
            for (let i = 0; i < legProfile.length; i++) {
                const [ly, hw] = legProfile[i];
                const nextY = (i + 1 < legProfile.length) ? legProfile[i + 1][0] : 244;
                const lh = Math.max(1, nextY - ly);
                const lx = Math.round(centerX - hw);
                const lw = Math.round(hw * 2);
                p(lx - 1, ly, lw + 2, lh, '#09070f');
                p(lx, ly, lw, lh, '#564963'); // stocking ungu-abu
                if (ly <= 224) {
                    p(lx, ly, lw, lh, '#3b3146'); // bayangan di bawah rok
                } else {
                    p(lx + (isLeft ? 1 : 2), ly, 2, lh, '#6c5d7c'); // highlight tulang kering/lutut
                    p(lx + (isLeft ? lw - 2 : 0), ly, 2, lh, '#40364c'); // bayangan sisi dalam
                }
            }
            // Lipatan atas kaus kaki / manset boot (y=243..246)
            p(centerX - 5, 243, 10, 3, '#09070f');
            p(centerX - 4, 244, 8, 2, '#342c40');

            // Sepatu boot pixel-art meruncing halus ke ujung kaki menyentuh y=260
            for (let y = 246; y < 260; y++) {
                const toeOut = y >= 254 ? (isLeft ? 2 : 0) : 0;
                const toeOutR = y >= 254 ? (isLeft ? 0 : 2) : 0;
                const bx = (centerX - 4) - toeOut;
                const br = (centerX + 4) + toeOutR;
                p(bx - 1, y, (br - bx) + 2, 1, '#07050c');
                p(bx, y, br - bx, 1, '#181322');
                if (y < 257) {
                    p(bx + (isLeft ? 1 : 2), y, 2, 1, '#2f273d'); // kilau kulit boot
                }
                if (y === 249 || y === 252) {
                    p(centerX - 1, y, 2, 1, '#3e344f'); // detail tali boot
                }
                if (y >= 258) {
                    p(bx, y, br - bx, 1, '#261f33'); // sol bawah menapak y=260
                }
            }
        };
        drawLegAndBoot(77, true);
        drawLegAndBoot(103, false);

        // Gambar kepala & rambut bob resmi Naya tepat di atas kerah, dengan area wajah atas/mata di atas tangan Gema
        const nayaHead = getNayaOfficialHeadSprite();
        if (nayaHead) {
            ctx.save();
            ctx.imageSmoothingEnabled = false;
            ctx.drawImage(nayaHead, 46, 78, 88, 58);
            ctx.restore();
        } else {
            // Fallback pixel-art bob Naya saat gambar belum selesai dimuat
            p(64, 92, 52, 46, '#1c1420');
            p(72, 100, 36, 34, '#c7bbc2');
            p(74, 108, 10, 7, '#f8f4fc');
            p(78, 110, 3, 3, '#1e162a');
            p(96, 108, 10, 7, '#f8f4fc');
            p(98, 110, 3, 3, '#1e162a');
        }

        // 5. DUA TANGAN MEKANIK GELAP GEMA MEMELUK DARI BELAKANG & MEMBEKAP MULUT NAYA
        const drawGemaClawWrap = (isRight) => {
            ctx.save();
            if (isRight) {
                ctx.translate(W, 0);
                ctx.scale(-1, 1);
            }
            // Lengan mekanik Gema memeluk dari belakang bahu masuk ke depan wajah Naya
            p(28, 118, 38, 20, '#07050c');
            p(30, 120, 35, 16, '#282133');
            for (let kx = 32; kx < 62; kx += 9) {
                p(kx, 121, 6, 5, '#423652');
                p(kx + 1, 128, 6, 4, '#5e2038');
            }
            // Telapak & jari cakar mencengkeram menutup mulut & dagu Naya (x=64..92, y=119..136)
            p(62, 118, 16, 21, '#07050c');
            p(64, 120, 12, 17, '#41354f');

            p(75, 120, 15, 4, '#07050c');
            p(76, 121, 10, 2, '#70627d');
            p(85, 121, 5, 2, '#d9cedc');

            p(76, 125, 17, 4, '#07050c');
            p(77, 126, 12, 2, '#7e6f8c');
            p(88, 126, 5, 2, '#ebe2ee');

            p(74, 130, 16, 4, '#07050c');
            p(75, 131, 11, 2, '#70627d');
            p(85, 131, 5, 2, '#d9cedc');
            ctx.restore();
        };
        drawGemaClawWrap(false);
        drawGemaClawWrap(true);

        // 6. KEDUA LENGAN & TANGAN NAYA RAMPING TERANGKAT PANIK BERUSAHA MELEPASKAN BEKAPAN
        const drawNayaPanicArm = (isRight) => {
            ctx.save();
            if (isRight) {
                ctx.translate(W, 0);
                ctx.scale(-1, 1);
            }
            // Lengan atas ramping melandai keluar dari bahu (y=140 -> siku y=155)
            const upperSegs = [
                [63, 140, 8, 5],
                [60, 144, 8, 6],
                [57, 149, 8, 7]
            ];
            upperSegs.forEach(([ax, ay, aw, ah]) => {
                p(ax - 1, ay - 1, aw + 2, ah + 2, '#0b0811');
                p(ax, ay, aw, ah, '#251f2b');
                if (!isRight) p(ax, ay, 2, ah, '#383040');
            });

            // Lengan bawah ramping menekuk naik menuju pergelangan tangan Gema (y=154 -> y=132)
            const foreSegs = [
                [57, 144, 7, 11],
                [58, 133, 7, 12]
            ];
            foreSegs.forEach(([fx, fy, fw, fh]) => {
                p(fx - 1, fy - 1, fw + 2, fh + 2, '#0b0811');
                p(fx, fy, fw, fh, '#292230');
                if (!isRight) p(fx, fy, 2, fh, '#3d3447');
            });

            // Manset kemeja tipis + pergelangan ramping
            p(58, 131, 7, 2, '#cbc5cc');
            p(59, 128, 5, 3, '#bfb2be');

            // Tangan pucat Naya ramping dengan jari mencengkeram tangan Gema
            p(56, 121, 9, 8, '#0b0811');
            p(57, 122, 7, 6, '#c7bbc2');
            p(58, 125, 5, 2, '#9e909e'); // bayangan telapak
            // 3 jari ramping mencengkeram ke atas
            p(57, 119, 2, 4, '#dad0d6');
            p(60, 118, 2, 5, '#dad0d6');
            p(63, 120, 2, 3, '#c7bbc2');
            ctx.restore();
        };
        drawNayaPanicArm(false);
        drawNayaPanicArm(true);

        // Garis glitch tipis sesekali di atas seluruh ilustrasi
        if (tick % 8 < 2) {
            const sliceY = (tick * 29) % (H - 12);
            p(18, sliceY, W - 36, 2, 'rgba(255, 64, 96, 0.36)');
        }
    }

    function renderStage4Canvas(nowMs) {
        requestAnimationFrame(renderStage4Canvas);
        HandsController.updateFrame(nowMs);

        if (nowMs - tvState.lastRender < 75) return;
        tvState.lastRender = nowMs;
        tvState.tick++;

        if (tvState.glitchFrames > 0) tvState.glitchFrames--;

        if (!gameState.stageEntered) {
            drawIntroGemaPortrait(tvState.tick);
        }

        if (gameState.isGameOver) {
            drawGameOverGhostScene(tvState.tick);
        }

        drawFullscreenPixelCave();

        const tvCanvas = syncPixelCanvasSize('gemaTvCanvas', 3);
        if (tvCanvas) {
            const ctx = tvCanvas.getContext('2d');
            ctx.imageSmoothingEnabled = false;
            ctx.clearRect(0, 0, tvCanvas.width, tvCanvas.height);

            const opacity = computeGemaIdleOpacity(nowMs);
            drawGemaCrtMonster(ctx, tvCanvas.width, tvCanvas.height, tvState.tick, opacity);
        }
    }

    /* =========================================================================
     * 9. LIFECYCLE & EVENT LISTENERS
     * ========================================================================= */
    window.onSfxStateChange = (muted) => {
        if (muted) {
            RadioAudioSynth.stop();
            AudioPlaybackController.syncLiveVolume();
        } else if (gameState.isPlaying) {
            const effectiveVol = gameState.isMuted ? 0 : (gameState.currentVolume / 100);
            RadioAudioSynth.start(effectiveVol);
            AudioPlaybackController.syncLiveVolume();
        }
        Stage4UI.syncBgm();
    };

    window.onPauseStateChange = (paused) => {
        gameState.isPaused = paused;
        if (paused && gameState.isPlaying) {
            AudioPlaybackController.pause();
        }
        Stage4UI.syncBgm();
    };

    window.onStageEnter = () => {
        gameState.stageEntered = true;
        Stage4UI.syncBgm();
        tvState.caveDrawnW = 0;
        drawFullscreenPixelCave();
        syncPixelCanvasSize('gemaTvCanvas', 3);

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
                if (!gameState.guideShownOnce) openGuideModal();
            }, 1080);
        } else if (!gameState.guideShownOnce) {
            openGuideModal();
        }
    };

    window.onStageReset = () => StageFlowController.resetStage4(false);

    document.addEventListener('DOMContentLoaded', () => {
        Stage4UI.buildBgArsiran();
        Stage4UI.buildBgAudioBars();
        drawFullscreenPixelCave();
        drawIntroGemaPortrait(0);
        drawGiantPixelMonsterHand('handLeftCanvas');
        drawGiantPixelMonsterHand('handRightCanvas');
        syncPixelCanvasSize('gemaTvCanvas', 3);
        StageFlowController.resetStage4(true);

        document.getElementById('openGuideBtn').onclick = () => {
            if (gameState.isGameOver) return;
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
        document.getElementById('stage4GuideModal').onclick = (e) => {
            if (e.target.id === 'stage4GuideModal') closeGuideModal();
        };

        document.getElementById('playAudioBtn').onclick = handlePlayStopToggle;
        document.getElementById('volSlider').oninput = (e) => setVolumeLevel(e.target.value);
        document.getElementById('volDownBtn').onclick = () => {
            window.Sfx.play('click');
            setVolumeLevel(gameState.currentVolume - 20);
        };
        document.getElementById('volUpBtn').onclick = () => {
            window.Sfx.play('click');
            setVolumeLevel(gameState.currentVolume + 20);
        };

        document.getElementById('lanternSkillBtn').onclick = () => {
            if (gameState.isLocked || gameState.skillCharge < MAX_SKILL_CHARGE) return;
            const track = AUDIO_ROUNDS[gameState.currentIdx];
            gameState.skillCharge = 0;
            Stage4UI.updateLanternUI();
            document.getElementById('audioControlBar').classList.add('is-hint');
            window.Sfx.play('lantern');
            window.StageUI.pulse('good');
            Stage4UI.sayInChat('NAYA', `Lentera Suara menyala! ${track.hint}`, 'happy');
        };

        document.getElementById('confirmBtn').onclick = () => StageFlowController.confirmCurrentAudio();
        document.getElementById('nextRoundBtn').onclick = () => StageFlowController.goToNextRound();
        document.getElementById('popupNextBtn').onclick = () => StageFlowController.goToNextRound();
        document.getElementById('resetBtn').onclick = () => {
            if (gameState.isLocked) return;
            window.Sfx.play('erase');
            setVolumeLevel(80);
        };
        document.getElementById('retryBtn').onclick = () => StageFlowController.resetStage4(false);
        document.getElementById('modalRetryBtn').onclick = () => StageFlowController.resetStage4(false);

        let isFinalSubmitting = false;
        const handleFinishStage4 = async (e) => {
            e.preventDefault();
            if (isFinalSubmitting) return;
            isFinalSubmitting = true;
            const targetHref = e.currentTarget.getAttribute('href') || @json(route('game.result'));
            try {
                if (window.MiniGame && typeof window.MiniGame.syncToServer === 'function') {
                    await window.MiniGame.syncToServer(true);
                }
            } catch (err) {}
            window.location.href = targetHref;
        };

        const nextStageBtn = document.getElementById('nextStageBtn');
        if (nextStageBtn) nextStageBtn.onclick = handleFinishStage4;

        const gameOverScoreBtn = document.getElementById('gameOverScoreBtn');
        if (gameOverScoreBtn) gameOverScoreBtn.onclick = handleFinishStage4;

        document.getElementById('openReviewBtn').onclick = () => {
            document.getElementById('reviewModal').hidden = false;
        };
        document.getElementById('closeReviewBtn').onclick = () => {
            document.getElementById('reviewModal').hidden = true;
        };

        document.getElementById('dialog').onclick = () => {
            if (gameState.isGameOver) return;
            if (window.OmoriChat.isTyping()) {
                window.OmoriChat.complete();
                return;
            }
            window.Sfx.play('click');
            gameState.dialogIndex = (gameState.dialogIndex + 1) % nayaDialogLines.length;
            const nextLine = nayaDialogLines[gameState.dialogIndex];
            Stage4UI.sayInChat('NAYA', nextLine.text, nextLine.mood);
        };

        window.addEventListener('resize', () => {
            tvState.caveDrawnW = 0;
            drawFullscreenPixelCave();
            syncPixelCanvasSize('gemaTvCanvas', 3);
        });
        requestAnimationFrame(renderStage4Canvas);
    });
</script>
@endsection
