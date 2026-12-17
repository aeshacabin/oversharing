@extends('layouts.game')

@section('title', 'Stage 3: Berkas Penyelidikan — Mata Pengintai')

@section('styles')
<style>
    /* =========================================================
       STAGE 3: BUKU DETEKTIF (3 Kolom, muat 1366x768 tanpa scroll)
       ========================================================= */
    #play.omori-stage {
        padding: 8px 14px 10px;
        gap: 8px;
        grid-template-rows: auto minmax(0, 1fr);
        grid-template-areas:
            "topbar"
            "arena";
    }

    #play.omori-stage .omori-topbar {
        padding: 2px 4px;
    }

    .s3-detective-arena {
        grid-area: arena;
        position: relative;
        z-index: 3;
        display: grid;
        grid-template-columns: 268px minmax(420px, 580px) 268px;
        justify-content: center;
        align-items: stretch;
        gap: 14px;
        min-height: 0;
        height: 100%;
    }

    .s3-left-col,
    .s3-right-col {
        display: flex;
        flex-direction: column;
        gap: 8px;
        min-height: 0;
    }

    .s3-center-col {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        min-height: 0;
        perspective: 1400px;
    }

    /* Penyesuaian kartu Stage 1 agar pas di 1366x768 */
    #play.omori-stage .omori-card.sticky-note {
        width: 100%;
        margin-top: 10px;
        padding: 18px 8px 7px;
        gap: 5px;
    }

    #play.omori-stage .naya-card.sticky-note,
    #play.omori-stage .monster-card.sticky-note {
        animation: none;
    }

    #play.omori-stage .omori-card.sticky-note .emotion-tag {
        top: -13px;
        font-size: 13px;
        padding: 2px 6px;
        width: 80%;
    }

    #play.omori-stage .omori-card.sticky-note .card-portrait {
        aspect-ratio: auto;
        height: 98px;
    }

    #play.omori-stage .omori-card-name {
        font-size: 12px;
        padding-top: 0;
    }

    #play.omori-stage .stat-track {
        height: 18px;
    }

    #play.omori-stage .stat-val {
        font-size: 12px;
        padding: 0 7px;
    }

    /* Dua slot alat detektif di bawah kartu Naya */
    .s3-tools-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        flex: none;
    }

    .s3-tool-slot {
        background: #0b0814;
        color: #f6eed8;
        border: 0;
        --sketch-border: #8b7db0;
        border-radius: 10px 8px 11px 9px;
        padding: 7px 8px;
        text-align: left;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 4px;
        min-height: 58px;
        box-shadow: 0 6px 14px rgba(0, 0, 0, 0.78);
        cursor: pointer;
        transition: transform 0.14s ease, box-shadow 0.2s ease, opacity 0.2s ease;
    }

    .s3-tool-slot:hover:not(:disabled) {
        transform: translateY(-2px);
    }

    .s3-tool-slot:disabled {
        opacity: 0.65;
        cursor: not-allowed;
        filter: saturate(0.45);
    }

    .s3-tool-head {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .s3-tool-icon {
        width: 22px;
        height: 22px;
        flex: none;
        display: inline-grid;
        place-items: center;
        border-radius: 6px;
        background: rgba(174, 180, 204, 0.14);
        border: 1.5px solid rgba(174, 180, 204, 0.45);
        color: #d6d2e0;
    }

    .s3-tool-slot.is-lens .s3-tool-icon {
        color: #8fbfae;
        border-color: rgba(143, 191, 174, 0.55);
        background: rgba(143, 191, 174, 0.14);
    }

    .s3-tool-title {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.04em;
        line-height: 1.15;
        color: #fff;
    }

    .s3-tool-sub {
        font-size: 10.5px;
        color: #c9c0d8;
        line-height: 1.15;
    }

    .s3-tool-slot.is-ready {
        --sketch-border: #f6c453;
        background: radial-gradient(circle at 18% 20%, #2e2209 0%, #0d0914 78%);
        animation: lanternReadyGlow 1.8s ease-in-out infinite;
    }

    .s3-tool-slot.is-ready .s3-tool-icon {
        color: #f6c453;
        border-color: rgba(246, 196, 83, 0.65);
        background: rgba(246, 196, 83, 0.16);
    }

    .s3-tool-slot.is-ready .s3-tool-sub {
        color: #ffd978;
        font-weight: 700;
    }

    .s3-tool-slot .lantern-charge-bar {
        gap: 4px;
    }

    .s3-tool-slot .charge-pip {
        height: 7px;
    }

    /* Kolom kiri bawah: Catatan Detektif */
    .s3-notes-paper {
        flex: 1;
        min-height: 0;
        position: relative;
        background:
            radial-gradient(circle at 86% 14%, rgba(166, 124, 82, 0.16) 0%, transparent 32%),
            radial-gradient(circle at 12% 88%, rgba(130, 92, 54, 0.13) 0%, transparent 28%),
            repeating-linear-gradient(to bottom, transparent 0 24px, rgba(90, 110, 150, 0.18) 24px 25px),
            #f3ead6;
        color: #1c1624;
        border: 3px solid #000;
        box-shadow: 0 0 0 2px #d8ceb8, 0 8px 20px rgba(0, 0, 0, 0.85);
        padding: 10px 10px 9px;
        display: flex;
        flex-direction: column;
        gap: 7px;
        overflow: auto;
    }

    .s3-notes-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        border-bottom: 2px solid #9e1c36;
        padding-bottom: 4px;
    }

    .s3-notes-head strong {
        font-size: 12.5px;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #5b1121;
    }

    .s3-notes-badge {
        font-size: 10.5px;
        font-weight: 700;
        padding: 1px 6px;
        border: 1.5px solid #5b1121;
        color: #5b1121;
        background: rgba(192, 64, 90, 0.08);
    }

    .s3-notes-list {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 7px;
        min-height: 0;
        overflow: auto;
    }

    .s3-note-row {
        background: rgba(255, 255, 255, 0.72);
        border: 1.5px solid #2b2336;
        padding: 6px 7px;
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .s3-note-row.is-ok {
        border-color: #1d6b4b;
        background: rgba(143, 191, 174, 0.28);
    }

    .s3-note-row.is-bad {
        border-color: #9e1c36;
        background: rgba(255, 112, 136, 0.18);
    }

    .s3-note-row.is-lantern-target {
        outline: 2.5px solid #e09a2b;
        background: rgba(255, 224, 130, 0.35);
    }

    .s3-note-top {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .s3-note-check {
        width: 18px;
        height: 18px;
        flex: none;
        display: inline-grid;
        place-items: center;
        border: 2px solid #1c1624;
        background: #fff;
        font-size: 12px;
        font-weight: 700;
        line-height: 1;
    }

    .s3-note-check.is-picked {
        background: #231b38;
        color: #fff;
    }

    .s3-note-check.is-ok {
        background: #1d6b4b;
        border-color: #0e3d29;
        color: #fff;
    }

    .s3-note-check.is-bad {
        background: #9e1c36;
        border-color: #5b1121;
        color: #fff;
    }

    .s3-note-title {
        font-size: 11.5px;
        font-weight: 700;
        color: #1c1624;
        line-height: 1.2;
    }

    .s3-note-btns,
    .s3-note-subbtns {
        display: flex;
        gap: 5px;
        flex-wrap: wrap;
    }

    .s3-note-btn {
        flex: 1;
        font-size: 11.5px;
        padding: 3px 6px;
        background: #e6dfd0;
        color: #1c1624;
        border: 1.5px solid #4a4468;
        box-shadow: 0 2px 0 #1c1624;
    }

    .s3-note-btn:hover:not(:disabled) {
        background: #d5cbb8;
        color: #000;
        border-color: #000;
    }

    .s3-note-btn.is-safe-on {
        background: #17382e;
        border-color: #1d6b4b;
        color: #fff;
    }

    .s3-note-btn.is-warn-on {
        background: #5b1121;
        border-color: #c0405a;
        color: #fff;
    }

    .s3-note-subbtns {
        padding-left: 10px;
        border-left: 2px solid #9e1c36;
    }

    .s3-note-subbtns .s3-note-btn {
        font-size: 11px;
        padding: 2px 6px;
        background: #fff8ee;
    }

    .s3-note-subbtns .s3-note-btn.is-sub-on {
        background: #4a1626;
        border-color: #9e1c36;
        color: #fff;
    }

    .s3-notes-empty {
        font-size: 12.5px;
        color: #5a5068;
        line-height: 1.4;
        padding: 8px 4px;
    }

    .s3-notes-actions {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-top: auto;
        padding-top: 4px;
    }

    .s3-notes-actions button,
    .s3-notes-actions .btn {
        padding: 6px 10px;
        font-size: 13px;
    }

    /* Pop-up Modal Kesalahan */
    .s3-wrong-card {
        width: min(560px, 95vw);
        max-height: 86vh;
        overflow: auto;
        background: #f4ede0;
        color: #161224;
        border: 3px solid #000;
        --sketch-border: #9e1c36;
        box-shadow: 0 18px 44px rgba(0, 0, 0, 0.94);
        padding: 18px 20px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        text-align: left;
        animation: cardIn 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .s3-wrong-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        border-bottom: 2px solid #9e1c36;
        padding-bottom: 8px;
    }

    .s3-wrong-head h2 {
        color: #5b1121;
        font-size: 19px;
    }

    .s3-wrong-stamp {
        padding: 2px 8px;
        border: 2px solid #9e1c36;
        color: #9e1c36;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.08em;
        transform: rotate(-4deg);
    }

    .s3-wrong-list {
        display: flex;
        flex-direction: column;
        gap: 9px;
    }

    .s3-wrong-item {
        background: #fffaf2;
        border: 2px solid #161224;
        border-left: 5px solid #9e1c36;
        padding: 9px 11px;
        display: flex;
        flex-direction: column;
        gap: 4px;
        font-size: 13.5px;
        line-height: 1.4;
    }

    .s3-wrong-item strong {
        color: #161224;
    }

    .s3-wrong-meta {
        display: grid;
        gap: 2px;
        font-size: 12.5px;
    }

    .s3-wrong-yours { color: #9e1c36; font-weight: 700; }
    .s3-wrong-right { color: #1d6b4b; font-weight: 700; }

    /* Kolom tengah: Buku Detektif */
    .s3-book-stage {
        position: relative;
        width: 100%;
        height: 100%;
        max-height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 0;
        perspective: 1400px;
    }

    /* Sampul merah tua tertutup */
    .s3-book-cover {
        position: relative;
        width: min(460px, 96%);
        height: min(560px, 96%);
        background:
            radial-gradient(circle at 24% 20%, rgba(255, 210, 170, 0.08) 0%, transparent 45%),
            linear-gradient(155deg, #641728 0%, #430d19 58%, #29070f 100%);
        border: 3px solid #120408;
        border-radius: 8px 16px 16px 8px;
        box-shadow:
            inset 14px 0 0 rgba(0, 0, 0, 0.34),
            inset 0 0 0 2px rgba(235, 198, 152, 0.25),
            0 20px 44px rgba(0, 0, 0, 0.92);
        color: #f6ead4;
        padding: 28px 28px 24px 38px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: space-between;
        text-align: center;
        cursor: pointer;
        transform-origin: left center;
        transition: transform 0.65s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.45s ease, box-shadow 0.2s ease;
    }

    .s3-book-cover:hover {
        transform: rotateY(-6deg) translateY(-3px);
        box-shadow:
            inset 14px 0 0 rgba(0, 0, 0, 0.34),
            inset 0 0 0 2px rgba(255, 224, 178, 0.45),
            0 24px 50px rgba(0, 0, 0, 0.96);
    }

    .s3-book-cover.is-opening {
        transform: perspective(1200px) rotateY(-108deg);
        opacity: 0;
        pointer-events: none;
    }

    .s3-cover-frame {
        width: 100%;
        height: 100%;
        border: 2px dashed rgba(240, 210, 162, 0.45);
        padding: 20px 16px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: space-between;
    }

    .s3-cover-stamp {
        display: inline-block;
        padding: 4px 12px;
        border: 2.5px solid #ff9eb1;
        color: #ff9eb1;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        transform: rotate(-5deg);
    }

    .s3-cover-title {
        font-size: clamp(24px, 3vw, 32px);
        line-height: 1.15;
        color: #fff3dc;
        text-shadow: 2px 3px 0 #1b0409;
        letter-spacing: 0.04em;
    }

    .s3-cover-sub {
        font-size: 13.5px;
        color: #e6cbb8;
        line-height: 1.45;
        max-width: 300px;
    }

    .s3-cover-cta {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        background: #1a060c;
        border: 2px solid #f0d2a2;
        color: #fff3dc;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.06em;
    }

    .s3-book-shell {
        position: relative;
        width: 100%;
        height: 100%;
        background: #231932;
        border: 2px solid #0b0812;
        border-radius: 10px 14px 12px 8px;
        --sketch-border: #8b7db0;
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.92);
        padding: 9px 11px 9px 18px;
        display: flex;
        flex-direction: column;
        min-height: 0;
        transform-origin: left center;
    }

    .s3-book-shell.book-entering {
        animation: s3BookOpen3D 0.62s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .s3-book-shell.page-turning .s3-book-paper {
        animation: s3PageFlip3D 0.48s cubic-bezier(0.22, 1, 0.36, 1);
    }

    @keyframes s3BookOpen3D {
        0%   { opacity: 0; transform: perspective(1200px) rotateY(42deg) scale(0.94); }
        100% { opacity: 1; transform: perspective(1200px) rotateY(0deg) scale(1); }
    }

    @keyframes s3PageFlip3D {
        0%   { transform: perspective(1100px) rotateY(0deg) scale(1); }
        45%  { transform: perspective(1100px) rotateY(-22deg) scale(0.97); filter: brightness(0.92); }
        100% { transform: perspective(1100px) rotateY(0deg) scale(1); }
    }

    .s3-book-paper {
        position: relative;
        flex: 1;
        min-height: 0;
        background:
            radial-gradient(circle at 90% 10%, rgba(168, 126, 78, 0.14) 0%, transparent 26%),
            radial-gradient(circle at 8% 84%, rgba(140, 100, 62, 0.12) 0%, transparent 22%),
            linear-gradient(90deg, transparent 20px, rgba(192, 64, 90, 0.28) 20px, rgba(192, 64, 90, 0.28) 21px, transparent 21px),
            #f4ede0;
        color: #161224;
        border: 2px solid #161224;
        box-shadow: 4px 4px 0 #cfc4b0, 6px 6px 0 #120d1c;
        padding: 8px 12px 9px 26px;
        display: flex;
        flex-direction: column;
        gap: 6px;
        overflow: hidden;
        transform-origin: left center;
    }

    /* Viewport dua lapis untuk Blur & Kaca Pembesar */
    .s3-page-viewport {
        position: relative;
        flex: 1;
        min-height: 0;
        overflow: hidden;
        touch-action: none;
        cursor: crosshair;
    }

    .s3-page-viewport.is-unlocked {
        touch-action: auto;
        cursor: default;
    }

    .s3-page-layer {
        position: relative;
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 6px;
    }

    .s3-page-layer.is-sharp {
        position: absolute;
        inset: 0;
        z-index: 4;
        pointer-events: none;
        background:
            radial-gradient(circle at 90% 10%, rgba(168, 126, 78, 0.14) 0%, transparent 26%),
            radial-gradient(circle at 8% 84%, rgba(140, 100, 62, 0.12) 0%, transparent 22%),
            #f4ede0;
        clip-path: circle(0px at -200px -200px);
        opacity: 0;
        transition: opacity 0.12s ease;
    }

    .s3-page-viewport.lens-active .s3-page-layer.is-sharp {
        opacity: 1;
        clip-path: circle(var(--lens-r, 72px) at var(--lens-x, -200px) var(--lens-y, -200px));
    }

    /* Cincin dan gagang Kaca Pembesar */
    .s3-magnifier-ring {
        position: absolute;
        left: 0;
        top: 0;
        width: calc(var(--lens-r, 72px) * 2);
        height: calc(var(--lens-r, 72px) * 2);
        border-radius: 50%;
        border: 4px solid #2b2118;
        box-shadow:
            0 0 0 2px #c89d54,
            inset 0 0 14px rgba(255, 255, 255, 0.35),
            0 8px 20px rgba(0, 0, 0, 0.55);
        background: radial-gradient(circle at 32% 28%, rgba(255, 255, 255, 0.22) 0%, transparent 56%);
        transform: translate(calc(var(--lens-x, -200px) - var(--lens-r, 72px)), calc(var(--lens-y, -200px) - var(--lens-r, 72px)));
        pointer-events: none;
        z-index: 8;
        opacity: 0;
        transition: opacity 0.12s ease;
    }

    .s3-magnifier-ring::after {
        content: '';
        position: absolute;
        width: 14px;
        height: 48px;
        background: linear-gradient(90deg, #4b2d1b 0%, #7d4e2d 55%, #3b2214 100%);
        border: 2px solid #120b07;
        border-radius: 4px;
        right: -12px;
        bottom: -32px;
        transform: rotate(-42deg);
        transform-origin: top center;
        box-shadow: 2px 4px 8px rgba(0, 0, 0, 0.65);
    }

    .s3-page-viewport.lens-active .s3-magnifier-ring {
        opacity: 1;
    }

    /* Postingan ala Instagram */
    .s3-ig-card {
        background: #ffffff;
        color: #181424;
        border: 2px solid #161224;
        box-shadow: 3px 3px 0 rgba(22, 18, 36, 0.18);
        display: flex;
        flex-direction: column;
        height: 100%;
        min-height: 0;
        overflow: hidden;
    }

    .s3-ig-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 6px 10px;
        border-bottom: 1.5px solid #e2dccf;
        background: #faf7f0;
    }

    .s3-ig-user {
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 0;
    }

    .s3-ig-avatar {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        border: 2px solid #161224;
        object-fit: cover;
        background: #e6dfd2;
        flex: none;
    }

    .s3-ig-username {
        font-size: 13px;
        font-weight: 700;
        color: #161224;
        line-height: 1.15;
    }

    .s3-ig-scenario {
        font-size: 11px;
        color: #5c5372;
        line-height: 1.15;
    }

    .s3-ig-photo-box {
        position: relative;
        height: clamp(148px, 24vh, 205px);
        background: #1b1726;
        border-bottom: 1.5px solid #e2dccf;
        overflow: hidden;
        flex: none;
    }

    .s3-ig-photo-media {
        position: relative;
        width: 100%;
        height: 100%;
        transition: filter 0.22s ease;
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

    .s3-ig-photo-media img {
        z-index: 2;
    }

    .s3-ig-photo-media svg.s3-post-svg {
        z-index: 1;
    }

    .s3-photo-overlay-strip {
        position: absolute;
        left: 8px;
        right: 8px;
        bottom: 8px;
        z-index: 3;
        background: rgba(14, 11, 22, 0.86);
        color: #fff;
        border: 1.5px solid rgba(255, 255, 255, 0.45);
        padding: 4px 8px;
        font-size: 11.5px;
        line-height: 1.25;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
    }

    .s3-photo-overlay-strip.is-censored {
        background: rgba(23, 56, 46, 0.92);
        border-color: #8fbfae;
        color: #d6f5ea;
    }

    .s3-ig-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 5px 10px 3px;
        font-size: 12.5px;
        font-weight: 700;
        color: #161224;
    }

    .s3-ig-likes {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: #9e1c36;
    }

    .s3-ig-body {
        padding: 2px 10px 8px;
        display: flex;
        flex-direction: column;
        gap: 5px;
        flex: 1;
        min-height: 0;
        justify-content: space-evenly;
    }

    .s3-field-row {
        position: relative;
        padding: 5px 7px;
        border: 1.5px dashed rgba(74, 68, 104, 0.35);
        background: #faf7f2;
        font-size: 12.5px;
        line-height: 1.32;
        transition: background-color 0.2s ease, border-color 0.2s ease;
    }

    .s3-field-row.is-modified {
        border-color: #227a56;
        background: rgba(143, 191, 174, 0.2);
    }

    .s3-field-row.is-deleted {
        border-color: #9e1c36;
        background: rgba(192, 64, 90, 0.1);
        color: #5b1121;
    }

    .s3-field-row.is-lantern-target,
    .s3-ig-photo-box.is-lantern-target {
        outline: 3px solid #e09a2b;
        outline-offset: -3px;
        box-shadow: 0 0 12px rgba(246, 196, 83, 0.72);
    }

    .s3-field-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        margin-bottom: 1px;
    }

    .s3-field-label {
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #50466b;
    }

    .s3-lock-tag {
        display: inline-block;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 1px 5px;
        background: #2e2a44;
        color: #f4ede0;
        border: 1px solid #000;
    }

    .s3-blur-target {
        filter: blur(5.5px);
        user-select: none;
    }

    .s3-stamp-red {
        position: absolute;
        right: 14px;
        top: 12px;
        z-index: 6;
        padding: 3px 10px;
        border: 3px solid #9e1c36;
        color: #9e1c36;
        background: rgba(244, 237, 224, 0.9);
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        transform: rotate(-7deg);
        pointer-events: none;
    }

    .s3-stamp-red.is-clean {
        border-color: #1d6b4b;
        color: #1d6b4b;
    }

    /* Kolom kanan bawah: kotak dialog Naya */
    .s3-right-col .omori-chat-wrap {
        width: 100%;
        margin: 0;
        flex: 1;
        min-height: 0;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
    }

    .s3-right-col .omori-nameplate {
        align-self: flex-start;
        font-size: 13px;
        padding: 3px 12px;
        margin-bottom: 6px;
    }

    .s3-right-col .omori-chatbox {
        min-height: 120px;
        flex: 1;
        max-height: 230px;
        padding: 12px 34px 26px 14px;
        overflow: auto;
    }

    .s3-right-col .omori-say {
        font-size: 14.5px;
        line-height: 1.45;
    }

    @media (max-width: 1120px) {
        .s3-detective-arena {
            grid-template-columns: 235px minmax(360px, 1fr) 235px;
            gap: 10px;
        }
    }

    @media (max-width: 960px) {
        body {
            overflow: auto;
        }
        #play.omori-stage {
            position: relative;
            min-height: 100vh;
            height: auto;
            grid-template-rows: auto auto;
        }
        .s3-detective-arena {
            grid-template-columns: minmax(0, 1fr);
            height: auto;
        }
        .s3-center-col {
            order: 1;
        }
        .s3-left-col {
            order: 2;
        }
        .s3-right-col {
            order: 3;
        }
    }
</style>
@endsection

@section('custom_stage')
    <div class="omori-dark-vignette" aria-hidden="true"></div>
    <div class="omori-danger-tint" id="dangerTint" aria-hidden="true"></div>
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
                <span>BERKAS PENYELIDIKAN</span>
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

    <div class="s3-detective-arena">
        {{-- KOLOM KIRI: Kartu Naya, 2 Slot Alat, Catatan Detektif --}}
        <div class="s3-left-col">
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
                            <div class="stat-fill ink" id="waterBar" style="width:0%"></div>
                            <span class="stat-val" id="waterVal">0/6</span>
                        </div>
                    </div>
                </div>
            </aside>

            <div class="s3-tools-row">
                <button type="button" id="lensSizeBtn" class="s3-tool-slot is-lens sketch-frame" title="Klik untuk ganti ukuran Kaca Pembesar">
                    <div class="s3-tool-head">
                        <span class="s3-tool-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" width="14" height="14"><path fill="currentColor" d="M15.5 14h-.79l-.28-.27A6.47 6.47 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
                        </span>
                        <span class="s3-tool-title">KACA PEMBESAR</span>
                    </div>
                    <span class="s3-tool-sub" id="lensSizeLabel">Lensa: Sedang</span>
                </button>

                <button type="button" id="lanternSkillBtn" class="s3-tool-slot sketch-frame" disabled title="Jawab 3 bagian dengan benar untuk mengisi Lentera Pikiran">
                    <div class="s3-tool-head">
                        <span class="s3-tool-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" width="14" height="14"><path fill="currentColor" d="M9 2h6v2h-1v2.1c2.28.46 4 2.48 4 4.9v5a3 3 0 0 1-3 3h-1v2h-4v-2H9a3 3 0 0 1-3-3v-5c0-2.42 1.72-4.44 4-4.9V4H9V2zm3 6a3 3 0 0 0-3 3v5a1 1 0 0 0 1 1h4a1 1 0 0 0 1-1v-5a3 3 0 0 0-3-3z"/></svg>
                        </span>
                        <span class="s3-tool-title">LENTERA PIKIRAN</span>
                    </div>
                    <span class="s3-tool-sub" id="lanternStatus">Isi 0/3 benar</span>
                    <div class="lantern-charge-bar" aria-hidden="true">
                        <span class="charge-pip" data-pip="1"></span>
                        <span class="charge-pip" data-pip="2"></span>
                        <span class="charge-pip" data-pip="3"></span>
                    </div>
                </button>
            </div>

            <section class="s3-notes-paper" id="detectiveNotes" aria-label="Catatan Detektif">
                <div class="s3-notes-head">
                    <strong>Catatan Detektif</strong>
                    <span class="s3-notes-badge" id="notesStatusBadge">TERTUTUP</span>
                </div>
                <div class="s3-notes-list" id="notesChecklist">
                    <div class="s3-notes-empty">Buka Berkas Penyelidikan di tengah untuk mulai memeriksa bukti.</div>
                </div>
                <div class="s3-notes-actions">
                    <button type="button" class="main" id="confirmBtn" disabled>Konfirmasi temuan</button>
                    <button type="button" class="main" id="nextPostBtn" hidden>Balik halaman</button>
                    <div class="row" id="endStageActions" hidden>
                        <button type="button" id="retryBtn" style="flex:1">Ulangi stage</button>
                        <a class="btn main" id="nextStageBtn" href="{{ route('stage.show', 4) }}" style="flex:1">Lanjut ke stage 4</a>
                    </div>
                </div>
            </section>
        </div>

        {{-- KOLOM TENGAH: Buku Detektif --}}
        <section class="s3-center-col">
            <div class="s3-book-stage" id="bookStage">
                {{-- Sampul Tertutup --}}
                <button type="button" class="s3-book-cover" id="bookCover" aria-label="Buka Berkas Penyelidikan">
                    <div class="s3-cover-frame">
                        <span class="s3-cover-stamp">RAHASIA • KASUS #03</span>
                        <div>
                            <h2 class="s3-cover-title">Berkas Penyelidikan</h2>
                            <p class="s3-cover-sub" style="margin-top:10px">
                                3 bukti postingan menunggu diperiksa sebelum jatuh ke tangan Mata Pengintai.
                            </p>
                        </div>
                        <span class="s3-cover-cta">Klik untuk membuka berkas &rarr;</span>
                    </div>
                </button>

                {{-- Buku Terbuka --}}
                <div class="s3-book-shell sketch-frame" id="bookShell" hidden>
                    <div class="book-ribbon" aria-hidden="true"></div>
                    <div class="book-spine" aria-hidden="true">
                        <span class="book-ring"></span>
                        <span class="book-ring"></span>
                        <span class="book-ring"></span>
                        <span class="book-ring"></span>
                        <span class="book-ring"></span>
                    </div>
                    <div class="s3-book-paper" id="bookPaper">
                        <div class="book-header">
                            <span><strong id="bookHeaderTitle">BUKTI PENYELIDIKAN</strong></span>
                            <span id="postStepText">Bukti 1/3</span>
                        </div>
                        <div class="s3-page-viewport" id="pageViewport">
                            <div class="s3-page-layer" id="pageLayerBlur"></div>
                            <div class="s3-page-layer is-sharp" id="pageLayerSharp" aria-hidden="true"></div>
                            <div class="s3-magnifier-ring" id="magnifierRing" aria-hidden="true"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- KOLOM KANAN: Kartu Mata Pengintai + Kotak Dialog Naya --}}
        <div class="s3-right-col">
            <aside class="omori-card monster-card sticky-note" id="monsterCard" title="Klik untuk mendengar bisikan Mata Pengintai">
                <div class="sticky-tape" aria-hidden="true"></div>
                <div class="emotion-tag mood-monster" id="monEmotion">MENGINTAI</div>
                <div class="card-portrait">
                    <img id="mon" src="{{ asset('assets/monster/3_mata_pengintai_v2.png') }}" alt="Mata Pengintai">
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

            <div class="omori-chat-wrap">
                <div class="omori-nameplate sketch-frame" id="chatSpeaker">NAYA</div>
                <div class="omori-chatbox sketch-frame" id="dialog" aria-live="polite" title="Klik untuk selesaikan animasi teks">
                    <p class="omori-say" id="say">...</p>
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
                <span class="guide-step-meta" id="guideStepMeta">Briefing 1 / 4 — Klik kotak dialog untuk lanjut</span>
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
            <p style="font-size:13.5px;color:#3c3654">
                Ada bagian yang masih membuka celah bagi Mata Pengintai. Pelajari catatan koreksi di bawah:
            </p>
            <div class="s3-wrong-list" id="wrongModalList"></div>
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
       ILUSTRASI CADANGAN SVG & TAMPILAN BUKU + LENSA
       ============================================================ */
    const LENS_SIZES = [
        { name: 'Kecil',  radius: 46 },
        { name: 'Sedang', radius: 72 },
        { name: 'Besar',  radius: 100 }
    ];

    const FIELD_KEYS = ['foto', 'caption', 'additionalInfo', 'metadata'];
    const MAX_SKILL_CHARGE = 3;

    let posts = initialPosts();
    let currentIndex = 0;
    let totalPostScores = [];
    let postEvaluated = false;
    let bookOpened = false;
    let lensSizeIdx = 1;
    let lanternHighlightField = null;

    // Status UI catatan detektif per postingan & field (tidak mengubah isi initialPosts)
    let notesUi = [];
    let privasiHp = 100;
    let monHp = 100;
    let waterCount = 0;
    let skillCharge = 0;
    let wrongHits = 0;

    function initNotesUi() {
        notesUi = posts.map((p) => {
            const entry = {};
            FIELD_KEYS.forEach((k) => {
                entry[k] = { mode: null, picked: false };
            });
            return entry;
        });
    }

    function totalEditableAllPosts() {
        return posts.reduce((sum, p) => {
            return sum + FIELD_KEYS.filter((k) => !p[k].locked).length;
        }, 0);
    }

    function fieldDisplayName(p, key) {
        if (key === 'foto') return 'Foto';
        if (key === 'caption') return 'Caption';
        return p[key].label;
    }

    function replacementOptionsFor(key, field) {
        if (key === 'foto') {
            return [{ state: 'modify', label: 'Blur Resi' }];
        }
        if (key === 'caption') {
            return [
                { state: 'modify', label: 'Ubah Aman' },
                { state: 'delete', label: 'Hapus' }
            ];
        }
        if (key === 'additionalInfo') {
            const opts = [];
            if (field.safeText && field.safeText !== '(Dihapus)') {
                opts.push({ state: 'modify', label: 'Ubah Aman' });
            }
            opts.push({ state: 'delete', label: 'Hapus' });
            return opts;
        }
        return [{ state: 'delete', label: 'Hapus' }];
    }

    function describeChosenState(key, field) {
        if (field.state === 'keep') return 'Aman (Pertahankan)';
        if (field.state === 'modify') {
            return key === 'foto' ? 'Oversharing – Blur Resi' : 'Oversharing – Ubah Aman';
        }
        if (field.state === 'delete') return 'Oversharing – Hapus';
        return '-';
    }

    function describeExpectedAnswer(key, field) {
        if (field.expected === 'keep') return 'Aman';
        if (field.expected === 'delete') return 'Oversharing – Hapus';
        if (key === 'foto') return 'Oversharing – Blur Resi';
        if (field.expected === 'modify' && field.allowDelete) {
            return 'Oversharing – Ubah Aman atau Hapus';
        }
        return 'Oversharing – Ubah Aman';
    }

    function updateBattleBars() {
        const totalAll = Math.max(1, totalEditableAllPosts());
        const waterPct = Math.min(100, Math.round((waterCount / totalAll) * 100));

        document.getElementById('privasiBar').style.width = `${privasiHp}%`;
        document.getElementById('privasiVal').textContent = `${privasiHp}/100`;

        document.getElementById('waterBar').style.width = `${waterPct}%`;
        document.getElementById('waterVal').textContent = `${waterCount}/${totalAll}`;

        document.getElementById('monHpBar').style.width = `${monHp}%`;
        document.getElementById('monHpVal').textContent = `${monHp}/100`;

        const doneCount = totalPostScores.filter((v) => v !== undefined).length;
        const pct = doneCount >= posts.length ? 100 : Math.max(1, Math.round((doneCount / posts.length) * 100));
        document.getElementById('stageProgressFill').style.width = `${pct}%`;
        document.getElementById('stageProgressPct').textContent = `${pct}%`;
        document.getElementById('stageProgressBar').setAttribute('aria-valuenow', String(pct));
        document.getElementById('stageProgressStep').textContent = `BUKTI ${currentIndex + 1} / ${posts.length}`;

        updateLanternUI();
    }

    function updateLanternUI() {
        const btn = document.getElementById('lanternSkillBtn');
        const statusEl = document.getElementById('lanternStatus');
        if (!btn) return;
        const ready = bookOpened && !postEvaluated && skillCharge >= MAX_SKILL_CHARGE;
        btn.disabled = !ready;
        btn.classList.toggle('is-ready', ready);
        if (statusEl) {
            statusEl.textContent = ready ? 'SIAP! Sorot bukti' : `Isi ${skillCharge}/${MAX_SKILL_CHARGE} benar`;
        }
        btn.querySelectorAll('.charge-pip').forEach((pip) => {
            const idx = Number(pip.dataset.pip || 0);
            pip.classList.toggle('filled', idx <= skillCharge);
        });
    }

    function applyResult(correct, total) {
        const totalAll = Math.max(1, totalEditableAllPosts());
        const step = Math.round(100 / totalAll);
        const wrong = Math.max(0, total - correct);

        if (correct > 0) {
            waterCount = Math.min(totalAll, waterCount + correct);
            monHp = Math.max(0, monHp - correct * step);
            skillCharge = Math.min(MAX_SKILL_CHARGE, skillCharge + correct);
        }
        if (wrong > 0) {
            privasiHp = Math.max(0, privasiHp - wrong * step);
            wrongHits = Math.min(5, wrongHits + wrong);
            const dangerTint = document.getElementById('dangerTint');
            if (dangerTint) dangerTint.style.setProperty('--danger', String(Math.min(0.85, wrongHits * 0.17)));
            document.querySelectorAll('#bgArsiranLayer .bg-hatch-group').forEach((grp) => {
                grp.classList.toggle('is-active', Number(grp.dataset.level || 0) <= wrongHits);
            });
        }

        updateBattleBars();
    }

    function renderDetectiveNotes() {
        const listEl = document.getElementById('notesChecklist');
        const badgeEl = document.getElementById('notesStatusBadge');
        const confirmBtn = document.getElementById('confirmBtn');
        const nextBtn = document.getElementById('nextPostBtn');
        const endWrap = document.getElementById('endStageActions');

        if (!bookOpened) {
            badgeEl.textContent = 'TERTUTUP';
            listEl.innerHTML = '<div class="s3-notes-empty">Buka Berkas Penyelidikan di tengah untuk mulai memeriksa bukti.</div>';
            confirmBtn.hidden = false;
            confirmBtn.disabled = true;
            nextBtn.hidden = true;
            endWrap.hidden = true;
            return;
        }

        const p = posts[currentIndex];
        const editable = FIELD_KEYS.filter((k) => !p[k].locked);
        const uiMap = notesUi[currentIndex];

        badgeEl.textContent = postEvaluated ? 'TERVERIFIKASI' : `BUKTI ${currentIndex + 1}/${posts.length}`;

        listEl.innerHTML = editable.map((key) => {
            const field = p[key];
            const ui = uiMap[key];
            const ok = postEvaluated ? isFieldCorrect(field) : null;
            const rowCls = postEvaluated ? (ok ? 'is-ok' : 'is-bad') : '';
            const lanternCls = lanternHighlightField === key ? 'is-lantern-target' : '';
            const checkCls = postEvaluated ? (ok ? 'is-ok' : 'is-bad') : (ui.picked ? 'is-picked' : '');
            const checkGlyph = postEvaluated ? (ok ? '&#10003;' : '&#10005;') : (ui.picked ? '&#8226;' : '');
            const replacements = replacementOptionsFor(key, field);
            const dis = postEvaluated ? 'disabled' : '';

            const subHtml = ui.mode === 'oversharing'
                ? `<div class="s3-note-subbtns">
                    ${replacements.map((opt) => `
                        <button type="button" ${dis}
                                class="s3-note-btn ${ui.picked && field.state === opt.state ? 'is-sub-on' : ''}"
                                data-act="sub" data-key="${key}" data-state="${opt.state}">${opt.label}</button>
                    `).join('')}
                   </div>`
                : '';

            return `
                <div class="s3-note-row ${rowCls} ${lanternCls}">
                    <div class="s3-note-top">
                        <span class="s3-note-check ${checkCls}">${checkGlyph}</span>
                        <span class="s3-note-title">${fieldDisplayName(p, key)}</span>
                    </div>
                    <div class="s3-note-btns">
                        <button type="button" ${dis}
                                class="s3-note-btn ${ui.mode === 'safe' ? 'is-safe-on' : ''}"
                                data-act="safe" data-key="${key}">Aman</button>
                        <button type="button" ${dis}
                                class="s3-note-btn ${ui.mode === 'oversharing' ? 'is-warn-on' : ''}"
                                data-act="oversharing" data-key="${key}">Oversharing</button>
                    </div>
                    ${subHtml}
                </div>
            `;
        }).join('');

        listEl.querySelectorAll('button[data-act]').forEach((btn) => {
            btn.onclick = () => {
                if (postEvaluated) return;
                const key = btn.dataset.key;
                const act = btn.dataset.act;
                const field = posts[currentIndex][key];
                const ui = notesUi[currentIndex][key];

                if (window.Sfx) window.Sfx.play('click');

                if (act === 'safe') {
                    ui.mode = 'safe';
                    ui.picked = true;
                    field.state = 'keep';
                } else if (act === 'oversharing') {
                    ui.mode = 'oversharing';
                    const reps = replacementOptionsFor(key, field);
                    if (reps.length === 1) {
                        field.state = reps[0].state;
                        ui.picked = true;
                    } else {
                        const validSub = reps.some((r) => r.state === field.state);
                        if (!validSub) {
                            field.state = 'keep';
                            ui.picked = false;
                        }
                    }
                } else if (act === 'sub') {
                    ui.mode = 'oversharing';
                    field.state = btn.dataset.state;
                    ui.picked = true;
                }

                renderBookPage();
                renderDetectiveNotes();
            };
        });

        const allPicked = editable.every((k) => uiMap[k].picked);
        confirmBtn.hidden = postEvaluated;
        confirmBtn.disabled = !allPicked;

        const isLastPost = currentIndex >= posts.length - 1;
        nextBtn.hidden = !(postEvaluated && !isLastPost);
        endWrap.hidden = !(postEvaluated && isLastPost);
        updateLanternUI();
    }

    function openWrongModal(wrongItems) {
        const modal = document.getElementById('wrongModal');
        const list = document.getElementById('wrongModalList');
        if (!modal || !list) return;
        list.innerHTML = wrongItems.map((item) => `
            <div class="s3-wrong-item">
                <strong>${item.name}</strong>
                <div class="s3-wrong-meta">
                    <span class="s3-wrong-yours">Pilihanmu: ${item.yours}</span>
                    <span class="s3-wrong-right">Jawaban yang benar: ${item.expected}</span>
                </div>
                <div>${item.reason}</div>
            </div>
        `).join('');
        modal.hidden = false;
    }

    function confirmCurrentFindings() {
        if (!bookOpened || postEvaluated) return;
        const p = posts[currentIndex];
        const editable = FIELD_KEYS.filter((k) => !p[k].locked);
        if (!editable.every((k) => notesUi[currentIndex][k].picked)) return;

        postEvaluated = true;
        lanternHighlightField = null;

        let correctCount = 0;
        const wrongItems = [];
        editable.forEach((key) => {
            const field = p[key];
            if (isFieldCorrect(field)) {
                correctCount++;
            } else {
                wrongItems.push({
                    name: fieldDisplayName(p, key),
                    yours: describeChosenState(key, field),
                    expected: describeExpectedAnswer(key, field),
                    reason: field.reason
                });
            }
        });

        const postScore = Math.round((correctCount / editable.length) * 100);
        totalPostScores[currentIndex] = postScore;
        const avgStageScore = Math.round(totalPostScores.reduce((a, b) => a + b, 0) / posts.length);
        window.MiniGame.saveStageScore(3, avgStageScore);

        applyResult(correctCount, editable.length);
        renderBookPage();
        renderDetectiveNotes();

        if (wrongItems.length === 0) {
            window.StageUI.pulse('good');
        } else {
            window.StageUI.pulse('bad');
        }

        if (currentIndex === posts.length - 1) {
            clearAmbientTimer();
            const bgm = document.getElementById('stage3Bgm');
            if (bgm) bgm.pause();
            window.StageUI.reactMonster(avgStageScore / 100);
            const monEmo = document.getElementById('monEmotion');
            if (monEmo) {
                monEmo.textContent = avgStageScore >= 100 ? 'LENYAP' : (avgStageScore >= 60 ? 'MELEMAH' : 'MERAJALELA');
            }
        } else if (correctCount === editable.length) {
            window.StageUI.setFace('11_lega', 'Bukti halaman ini aman! Tekan "Balik halaman" untuk memeriksa bukti berikutnya.');
        } else {
            window.StageUI.setFace('04_cemas', 'Ada celah yang terlewat di bukti ini... Aku harus lebih teliti.');
        }

        if (wrongItems.length > 0) {
            openWrongModal(wrongItems);
        }
    }

    function flipToNextPage() {
        if (currentIndex >= posts.length - 1) return;
        const shell = document.getElementById('bookShell');
        if (window.Sfx) window.Sfx.play('curtain');
        if (shell) {
            shell.classList.remove('page-turning');
            void shell.offsetWidth;
            shell.classList.add('page-turning');
        }
        setTimeout(() => {
            currentIndex++;
            postEvaluated = false;
            lanternHighlightField = null;
            renderBookPage();
            renderDetectiveNotes();
            updateBattleBars();
            window.StageUI.setFace('07_curiga', `Bukti ${currentIndex + 1}/3 terbuka. Gunakan kaca pembesar untuk memeriksa bagian yang buram.`);
        }, 220);
    }

    function resetStage3(silent) {
        posts = initialPosts();
        initNotesUi();
        currentIndex = 0;
        totalPostScores = [];
        postEvaluated = false;
        bookOpened = false;
        lanternHighlightField = null;
        privasiHp = 100;
        monHp = 100;
        waterCount = 0;
        skillCharge = 0;
        wrongHits = 0;

        const dangerTint = document.getElementById('dangerTint');
        if (dangerTint) dangerTint.style.setProperty('--danger', '0');
        document.querySelectorAll('#bgArsiranLayer .bg-hatch-group').forEach((grp) => grp.classList.remove('is-active'));

        const cover = document.getElementById('bookCover');
        const shell = document.getElementById('bookShell');
        if (cover) {
            cover.hidden = false;
            cover.classList.remove('is-opening');
        }
        if (shell) {
            shell.hidden = true;
            shell.classList.remove('book-entering', 'page-turning');
        }
        const wrongModal = document.getElementById('wrongModal');
        if (wrongModal) wrongModal.hidden = true;

        clearAmbientTimer();
        window.StageUI.resetMonster();
        document.getElementById('monEmotion').textContent = 'MENGINTAI';
        updateBattleBars();
        renderDetectiveNotes();
        syncBgm(window.Sfx.isMuted(), isPaused);

        if (!silent) {
            window.StageUI.setFace('07_curiga', 'Berkas Penyelidikan tertutup lagi. Klik sampul untuk mulai memeriksa.');
            scheduleNextAmbient();
        } else {
            setNayaEmotion('06_pegang_ponsel');
        }
    }

    let stageEntered = false;
    let isPaused = false;
    let guideShownOnce = false;
    let guideSlideIdx = 0;
    let dialogIndex = 0;
    let ambientTimer = null;
    let lastAmbientIdx = -1;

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
        { speaker: 'NAYA', mood: 'tense',  text: 'Ada 3 Berkas Penyelidikan postingan Instagram yang harus diperiksa sebelum jatuh ke tangan Mata Pengintai.' },
        { speaker: 'NAYA', mood: 'normal', text: 'Klik sampul merah untuk membuka berkas! Bagian yang belum diperiksa tampil buram—arahkan Kaca Pembesar (atau ubah ukurannya) untuk membacanya tajam.' },
        { speaker: 'NAYA', mood: 'afraid', text: 'Centang tiap baris di Catatan Detektif (Aman / Oversharing), lalu tekan Konfirmasi temuan. Jawaban benar mengisi bar air & Lentera Pikiran!' },
        { speaker: 'NAYA', mood: 'happy',  text: 'Hati-hati, kesalahan menurunkan hati Naya dan menajamkan arsiran gelap Mata Pengintai!' }
    ];

    const idleDialogLines = [
        { text: 'Arahkan Kaca Pembesar ke bagian buram untuk melihat isi aslinya dengan jelas.', portrait: '07_curiga', mood: 'tense' },
        { text: 'Bagian bertanda terkunci sudah aman, jadi fokus ke baris di Catatan Detektif saja.', portrait: '11_lega', mood: 'normal' },
        { text: 'Kumpulkan 3 jawaban benar untuk menyalakan Lentera Pikiran!', portrait: '12_melawan', mood: 'happy' }
    ];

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
            1: [
                { x: 95,   y: 95,  w: 220, h: 160, n: 12 },
                { x: 1105, y: 95,  w: 220, h: 160, n: 12 },
                { x: 105,  y: 635, w: 220, h: 150, n: 11 },
                { x: 1095, y: 635, w: 220, h: 150, n: 11 }
            ],
            2: [
                { x: 110,  y: 340, w: 240, h: 210, n: 13 },
                { x: 1090, y: 340, w: 240, h: 210, n: 13 },
                { x: 260,  y: 185, w: 210, h: 140, n: 10 },
                { x: 940,  y: 185, w: 210, h: 140, n: 10 }
            ],
            3: [
                { x: 420,  y: 85,  w: 260, h: 145, n: 13 },
                { x: 780,  y: 85,  w: 260, h: 145, n: 13 },
                { x: 350,  y: 610, w: 260, h: 160, n: 12 },
                { x: 850,  y: 610, w: 260, h: 160, n: 12 }
            ],
            4: [
                { x: 340,  y: 310, w: 260, h: 220, n: 14 },
                { x: 860,  y: 310, w: 260, h: 220, n: 14 },
                { x: 600,  y: 145, w: 280, h: 160, n: 13 }
            ],
            5: [
                { x: 600,  y: 270, w: 540, h: 320, n: 22 },
                { x: 600,  y: 470, w: 480, h: 240, n: 18 },
                { x: 240,  y: 470, w: 260, h: 220, n: 12 },
                { x: 960,  y: 470, w: 260, h: 220, n: 12 }
            ]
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

    function clearAmbientTimer() {
        if (ambientTimer) {
            clearTimeout(ambientTimer);
            ambientTimer = null;
        }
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
            if (AMBIENT_SOUNDS.length > 1 && idx === lastAmbientIdx) {
                idx = (idx + 1) % AMBIENT_SOUNDS.length;
            }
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
            clearAmbientTimer();
        } else {
            scheduleNextAmbient();
        }
    };

    function setNayaEmotion(portraitKey) {
        const faceEl = document.getElementById('face');
        const wrapEl = document.getElementById('nayaPortraitWrap');
        const tagEl = document.getElementById('nayaEmotion');
        const meta = EMOTION_META[portraitKey] || EMOTION_META['06_pegang_ponsel'];

        if (faceEl) {
            if (meta.img && !faceEl.src.endsWith(meta.img)) {
                faceEl.src = meta.img;
            }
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
            {
                voice: isMonster ? 'talkMonster' : 'talk',
                mood: moodOverride || meta.mood,
                speed: isMonster ? 26 : 20
            }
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
        if (window.OmoriChat.isTyping()) {
            window.OmoriChat.complete();
        }
        const modal = document.getElementById('stage3GuideModal');
        if (modal) modal.hidden = true;
        window.Sfx.play('click');
        if (!guideShownOnce) {
            guideShownOnce = true;
            window.StageUI.setFace('07_curiga', 'Berkas Penyelidikan tertutup di depan kita. Klik sampul merah tua untuk membukanya!');
        }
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

    window.onStageReset = () => resetStage3(false);

    function postFallbackSvg(postId) {
        if (postId === 1) {
            return `<svg class="s3-post-svg" viewBox="0 0 400 220" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
                <defs>
                    <linearGradient id="s3Sky1" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#3a295c"/>
                        <stop offset="52%" stop-color="#c4625a"/>
                        <stop offset="100%" stop-color="#f2b866"/>
                    </linearGradient>
                    <linearGradient id="s3Sea1" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#6b446e"/>
                        <stop offset="100%" stop-color="#22354f"/>
                    </linearGradient>
                </defs>
                <rect width="400" height="142" fill="url(#s3Sky1)"/>
                <circle cx="290" cy="108" r="32" fill="#ffe18c" opacity="0.92"/>
                <rect y="136" width="400" height="46" fill="url(#s3Sea1)"/>
                <ellipse cx="290" cy="152" rx="44" ry="5" fill="#ffd98a" opacity="0.55"/>
                <path d="M0 156 Q80 148 160 156 T320 154 T400 158" fill="none" stroke="#f7d7a8" stroke-width="2" opacity="0.55"/>
                <path d="M0 176 Q140 168 400 180 L400 220 L0 220 Z" fill="#c79f6b"/>
                <path d="M35 220 L52 96 M52 96 Q24 84 8 102 M52 96 Q44 68 24 66 M52 96 Q74 74 90 92" stroke="#1e1429" stroke-width="5" stroke-linecap="round" fill="none"/>
            </svg>`;
        }
        if (postId === 2) {
            return `<svg class="s3-post-svg" viewBox="0 0 400 220" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
                <rect width="400" height="220" fill="#2e2736"/>
                <rect y="156" width="400" height="64" fill="#5e4632"/>
                <polygon points="105,64 255,44 315,78 165,98" fill="#d9b07e" stroke="#1d140e" stroke-width="3"/>
                <polygon points="105,64 165,98 165,186 105,152" fill="#b4834e" stroke="#1d140e" stroke-width="3"/>
                <polygon points="165,98 315,78 315,166 165,186" fill="#c9975e" stroke="#1d140e" stroke-width="3"/>
                <polygon points="182,54 218,49 278,83 242,88" fill="#e8d8b0" opacity="0.72"/>
                <polygon points="196,108 292,96 292,148 196,160" fill="#f7f4ec" stroke="#2e251e" stroke-width="2"/>
                <line x1="208" y1="122" x2="278" y2="113" stroke="#7d746d" stroke-width="4"/>
                <line x1="208" y1="134" x2="262" y2="127" stroke="#7d746d" stroke-width="3"/>
                <path d="M210 144 h4 v6 h-4 z M218 143 h2 v6 h-2 z M224 142 h5 v6 h-5 z M233 141 h3 v6 h-3 z M240 140 h4 v6 h-4 z" fill="#241e1c"/>
            </svg>`;
        }
        return `<svg class="s3-post-svg" viewBox="0 0 400 220" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
            <rect width="400" height="220" fill="#2b211c"/>
            <rect y="74" width="400" height="146" fill="#6b482e"/>
            <line x1="0" y1="112" x2="400" y2="112" stroke="#4f331e" stroke-width="2"/>
            <line x1="0" y1="158" x2="400" y2="158" stroke="#4f331e" stroke-width="2"/>
            <rect x="196" y="70" width="142" height="122" rx="4" transform="rotate(-6 267 131)" fill="#f3ead6" stroke="#1d140e" stroke-width="3"/>
            <line x1="212" y1="96" x2="314" y2="85" stroke="#9b8ea8" stroke-width="2"/>
            <line x1="214" y1="116" x2="316" y2="105" stroke="#9b8ea8" stroke-width="2"/>
            <line x1="216" y1="136" x2="300" y2="127" stroke="#9b8ea8" stroke-width="2"/>
            <rect x="314" y="88" width="10" height="92" rx="3" transform="rotate(14 319 134)" fill="#2d3c59" stroke="#100c14" stroke-width="2"/>
            <ellipse cx="118" cy="156" rx="54" ry="18" fill="#e6dfd1" stroke="#1d140e" stroke-width="2.5"/>
            <rect x="82" y="102" width="72" height="52" rx="10" fill="#f7f2e8" stroke="#1d140e" stroke-width="3"/>
            <path d="M154 114 C172 114 172 142 154 142" fill="none" stroke="#f7f2e8" stroke-width="6"/>
            <ellipse cx="118" cy="106" rx="31" ry="8" fill="#4f2c19"/>
            <path d="M106 88 Q100 72 112 60 M126 86 Q134 70 124 56" fill="none" stroke="#efe6d5" stroke-width="2.5" stroke-linecap="round" opacity="0.65"/>
        </svg>`;
    }

    function buildIgPageMarkup(p) {
        const fotoText = (p.foto.state === 'modify' && p.foto.safePreviewText) ? p.foto.safePreviewText : p.foto.previewText;
        const captionDisplay = p.caption.locked
            ? p.caption.text
            : (p.caption.state === 'modify' ? p.caption.safeText : (p.caption.state === 'delete' ? '<em>(Caption dihapus)</em>' : p.caption.originalText));
        const addDisplay = p.additionalInfo.locked
            ? p.additionalInfo.originalText
            : (p.additionalInfo.state === 'modify' ? p.additionalInfo.safeText : (p.additionalInfo.state === 'delete' ? '<em>(Info tambahan dihapus)</em>' : p.additionalInfo.originalText));
        const metaDisplay = p.metadata.locked
            ? p.metadata.originalText
            : (p.metadata.state === 'delete' ? '<em>(Metadata sensitif dihapus)</em>' : p.metadata.originalText);

        const blurCls = (field) => (!field.locked && !postEvaluated) ? 's3-blur-target' : '';
        const stateCls = (field) => {
            if (field.locked) return '';
            if (field.state === 'modify') return 'is-modified';
            if (field.state === 'delete') return 'is-deleted';
            return '';
        };
        const lanternCls = (key) => lanternHighlightField === key ? 'is-lantern-target' : '';

        const allOk = postEvaluated && ['foto', 'caption', 'additionalInfo', 'metadata'].every((k) => isFieldCorrect(p[k]));
        const stampHtml = postEvaluated
            ? `<div class="s3-stamp-red ${allOk ? 'is-clean' : ''}">${allOk ? 'BUKTI AMAN' : 'ADA CELAH'}</div>`
            : '';

        return `
            <article class="s3-ig-card">
                ${stampHtml}
                <div class="s3-ig-head">
                    <div class="s3-ig-user">
                        <img class="s3-ig-avatar" src="{{ asset('assets/potret/naya_stage_neutral.png') }}" alt="Avatar naya.contoh">
                        <div>
                            <div class="s3-ig-username">naya.contoh</div>
                            <div class="s3-ig-scenario">${p.scenarioTitle}</div>
                        </div>
                    </div>
                    ${p.foto.locked ? '<span class="s3-lock-tag">Foto terkunci</span>' : '<span class="s3-lock-tag" style="background:#5b1121">Periksa foto</span>'}
                </div>

                <div class="s3-ig-photo-box ${lanternCls('foto')}">
                    <div class="s3-ig-photo-media ${blurCls(p.foto)}">
                        ${postFallbackSvg(p.id)}
                        <img src="/assets/posts/post${p.id}.jpg"
                             alt="${p.foto.title}"
                             onerror="if(!this.dataset.triedPng){this.dataset.triedPng='1';this.src='/assets/posts/post${p.id}.png';}else{this.remove();}">
                        <div class="s3-photo-overlay-strip ${p.foto.state === 'modify' ? 'is-censored' : ''}">
                            <span><strong>${p.foto.title}:</strong> ${fotoText}</span>
                            ${p.foto.locked ? '<span class="s3-lock-tag">terkunci</span>' : ''}
                        </div>
                    </div>
                </div>

                <div class="s3-ig-actions">
                    <span class="s3-ig-likes">&hearts; 128 suka</span>
                    <span style="font-size:11px;color:#5c5372">Arsip Instagram</span>
                </div>

                <div class="s3-ig-body">
                    <div class="s3-field-row ${stateCls(p.caption)} ${lanternCls('caption')}">
                        <div class="s3-field-meta">
                            <span class="s3-field-label">Caption • naya.contoh</span>
                            ${p.caption.locked ? '<span class="s3-lock-tag">terkunci</span>' : ''}
                        </div>
                        <div class="${blurCls(p.caption)}">${captionDisplay}</div>
                    </div>

                    <div class="s3-field-row ${stateCls(p.additionalInfo)} ${lanternCls('additionalInfo')}">
                        <div class="s3-field-meta">
                            <span class="s3-field-label">${p.additionalInfo.label}</span>
                            ${p.additionalInfo.locked ? '<span class="s3-lock-tag">terkunci</span>' : ''}
                        </div>
                        <div class="${blurCls(p.additionalInfo)}">${addDisplay}</div>
                    </div>

                    <div class="s3-field-row ${stateCls(p.metadata)} ${lanternCls('metadata')}">
                        <div class="s3-field-meta">
                            <span class="s3-field-label">${p.metadata.label}</span>
                            ${p.metadata.locked ? '<span class="s3-lock-tag">terkunci</span>' : ''}
                        </div>
                        <div class="${blurCls(p.metadata)}">${metaDisplay}</div>
                    </div>
                </div>
            </article>
        `;
    }

    function renderBookPage() {
        const p = posts[currentIndex];
        const html = buildIgPageMarkup(p);
        document.getElementById('postStepText').textContent = `Bukti ${currentIndex + 1}/${posts.length}`;
        document.getElementById('pageLayerBlur').innerHTML = html;
        document.getElementById('pageLayerSharp').innerHTML = html;

        const vp = document.getElementById('pageViewport');
        if (vp) {
            vp.classList.toggle('is-unlocked', postEvaluated);
            if (postEvaluated) vp.classList.remove('lens-active');
        }
    }

    function updateLensSizeUI() {
        const cfg = LENS_SIZES[lensSizeIdx] || LENS_SIZES[1];
        const vp = document.getElementById('pageViewport');
        const label = document.getElementById('lensSizeLabel');
        if (vp) vp.style.setProperty('--lens-r', `${cfg.radius}px`);
        if (label) label.textContent = `Lensa: ${cfg.name}`;
    }

    function initMagnifierPointer() {
        const vp = document.getElementById('pageViewport');
        if (!vp) return;

        const moveLens = (e) => {
            if (!bookOpened || postEvaluated) return;
            const rect = vp.getBoundingClientRect();
            const x = Math.max(0, Math.min(rect.width, e.clientX - rect.left));
            const y = Math.max(0, Math.min(rect.height, e.clientY - rect.top));
            vp.style.setProperty('--lens-x', `${x.toFixed(1)}px`);
            vp.style.setProperty('--lens-y', `${y.toFixed(1)}px`);
            vp.classList.add('lens-active');
        };

        vp.addEventListener('pointerenter', moveLens);
        vp.addEventListener('pointerdown', moveLens);
        vp.addEventListener('pointermove', moveLens);
        vp.addEventListener('pointerleave', () => {
            vp.classList.remove('lens-active');
        });
    }

    function openDossierBook() {
        if (bookOpened) return;
        const cover = document.getElementById('bookCover');
        const shell = document.getElementById('bookShell');
        if (window.Sfx) window.Sfx.play('curtain');
        if (cover) cover.classList.add('is-opening');

        setTimeout(() => {
            bookOpened = true;
            if (cover) cover.hidden = true;
            if (shell) {
                shell.hidden = false;
                shell.classList.remove('book-entering');
                void shell.offsetWidth;
                shell.classList.add('book-entering');
            }
            renderBookPage();
            renderDetectiveNotes();
            updateBattleBars();
            window.StageUI.setFace('07_curiga', 'Berkas Penyelidikan sudah terbuka! Pakai Kaca Pembesar untuk memeriksa bagian yang buram.');
        }, 380);
    }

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
        updateLensSizeUI();
        initMagnifierPointer();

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
            window.StageUI.pulse('bad');
            sayInChat('MATA PENGINTAI', 'Foto, tag lokasi, dan metadata EXIF-mu selalu meninggalkan jejak yang bisa kubaca...', '04_cemas', 'tense');
        };
        document.getElementById('mon').onclick = monsterLine;
        document.getElementById('monsterCard').onclick = monsterLine;

        document.getElementById('nayaCard').onclick = () => {
            window.StageUI.pulse('good');
            sayInChat('NAYA', 'Tarik napas dulu. Gunakan kaca pembesar dan periksa tiap bukti dengan teliti.', '12_melawan', 'normal');
        };

        document.getElementById('bookCover').onclick = openDossierBook;
        document.getElementById('confirmBtn').onclick = confirmCurrentFindings;
        document.getElementById('nextPostBtn').onclick = flipToNextPage;
        document.getElementById('retryBtn').onclick = () => {
            if (window.Sfx) window.Sfx.play('click');
            resetStage3(false);
        };
        document.getElementById('closeWrongModalBtn').onclick = () => {
            if (window.Sfx) window.Sfx.play('click');
            document.getElementById('wrongModal').hidden = true;
        };
        document.getElementById('wrongModal').onclick = (e) => {
            if (e.target.id === 'wrongModal') {
                document.getElementById('wrongModal').hidden = true;
            }
        };
        document.getElementById('lensSizeBtn').onclick = () => {
            if (window.Sfx) window.Sfx.play('click');
            lensSizeIdx = (lensSizeIdx + 1) % LENS_SIZES.length;
            updateLensSizeUI();
        };
        document.getElementById('lanternSkillBtn').onclick = () => {
            if (!bookOpened || postEvaluated || skillCharge < MAX_SKILL_CHARGE) return;
            const p = posts[currentIndex];
            const editable = FIELD_KEYS.filter((k) => !p[k].locked);
            const target = editable.find((k) => p[k].expected !== 'keep' && !isFieldCorrect(p[k]))
                || editable.find((k) => !isFieldCorrect(p[k]))
                || editable[0];
            if (!target) return;

            lanternHighlightField = target;
            skillCharge = 0;
            renderBookPage();
            renderDetectiveNotes();
            updateBattleBars();
            if (window.Sfx) window.Sfx.play('lantern');
            window.StageUI.pulse('good');
            window.StageUI.setFace('12_melawan', `Lentera Pikiran menyorot "${fieldDisplayName(p, target)}"—periksa baik-baik bagian itu!`);
        };
    });
</script>
@endsection
