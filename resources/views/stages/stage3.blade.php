@extends('layouts.game')

@section('title', 'Stage 3: Meja Detektif — Mata Pengintai')

@section('styles')
<style>
    /* =========================================================
       STAGE 3 — TAHAP 2(A): RUANGAN INVESTIGASI DETEKTIF HORROR
       Mempertahankan #play.omori-stage, .omori-arena, dan kartu Stage 1
       ========================================================= */
    #play.omori-stage.s3-desk-stage {
        grid-template-rows: auto minmax(0, 1fr) auto;
        grid-template-areas:
            "topbar"
            "arena"
            "chat";
        gap: 6px;
        padding: 8px 16px 10px;
        background: transparent;
        overflow: hidden;
    }

    /* Ruangan investigasi detektif gelap (dinding papan kasus + meja kayu tua + lampu hangat) */
    .s3-room-backdrop {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        overflow: hidden;
        background: #0b0707;
    }

    .s3-room-wall {
        position: absolute;
        inset: 0 0 25% 0;
        background-color: #17100e;
        background-image:
            radial-gradient(ellipse 48% 66% at 50% 42%, rgba(186, 126, 68, 0.16) 0%, rgba(56, 33, 24, 0.34) 45%, rgba(10, 6, 8, 0.92) 92%),
            radial-gradient(circle at 34% 8%, rgba(255, 214, 134, 0.18) 0%, transparent 40%),
            repeating-linear-gradient(
                90deg,
                rgba(0, 0, 0, 0.18) 0px,
                rgba(0, 0, 0, 0.18) 2px,
                transparent 2px,
                transparent 84px
            ),
            linear-gradient(180deg, #130c0b 0%, #211512 62%, #130b09 100%);
    }

    /* Papan investigasi dinding (kiri & kanan belakang) */
    .s3-pinboard {
        position: absolute;
        top: clamp(22px, 4vh, 44px);
        width: clamp(240px, 28vw, 390px);
        height: clamp(220px, 46vh, 360px);
        background:
            radial-gradient(circle at 50% 45%, rgba(84, 57, 40, 0.34) 0%, rgba(34, 22, 17, 0.92) 78%),
            #261914;
        border: 6px solid #160d09;
        box-shadow:
            inset 0 0 26px rgba(0, 0, 0, 0.85),
            0 12px 26px rgba(0, 0, 0, 0.78);
        opacity: 0.86;
    }

    .s3-pinboard.is-left {
        left: clamp(24px, 6vw, 110px);
        transform: rotate(-0.8deg);
    }

    .s3-pinboard.is-right {
        right: clamp(24px, 6vw, 110px);
        transform: rotate(0.9deg);
    }

    .s3-board-threads {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        z-index: 3;
        pointer-events: none;
    }

    .s3-board-photo {
        position: absolute;
        background: #d8ccb8;
        border: 1.5px solid #17100c;
        padding: 4px 4px 11px;
        box-shadow: 0 5px 12px rgba(0, 0, 0, 0.75);
        z-index: 2;
    }

    .s3-board-photo::before {
        content: '';
        position: absolute;
        top: -4px;
        left: 50%;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: radial-gradient(circle at 35% 30%, #ff6374 0%, #a51629 68%, #47060f 100%);
        border: 1px solid #140205;
        transform: translateX(-50%);
        box-shadow: 0 2px 3px rgba(0, 0, 0, 0.75);
    }

    .s3-board-photo img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        filter: sepia(0.32) contrast(1.08) brightness(0.76);
    }

    .s3-board-note {
        position: absolute;
        background: #cfc2a4;
        border: 1px solid #2b2016;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.65);
        padding: 5px 6px;
        z-index: 2;
        color: #2c2015;
        font-size: 7.5px;
        line-height: 1.25;
        letter-spacing: 0.03em;
        opacity: 0.88;
    }

    .s3-board-note::before {
        content: '';
        position: absolute;
        top: -3px;
        left: 50%;
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #9e1532;
        border: 1px solid #140205;
        transform: translateX(-50%);
    }

    .s3-board-note-lines {
        display: block;
        height: 2px;
        margin-top: 3px;
        background: rgba(44, 32, 21, 0.45);
        box-shadow: 0 4px 0 rgba(44, 32, 21, 0.35), 0 8px 0 rgba(145, 22, 38, 0.42);
    }

    /* Lampu gantung atas dengan sorot cahaya kuning hangat */
    .s3-ceiling-lamp {
        position: absolute;
        top: 0;
        left: clamp(230px, 27vw, 370px);
        width: 150px;
        height: 170px;
        z-index: 2;
        pointer-events: none;
    }

    .s3-ceiling-lamp-cone {
        position: absolute;
        top: 24px;
        left: 50%;
        transform: translateX(-50%);
        width: 280px;
        height: 260px;
        background: radial-gradient(ellipse 52% 65% at 50% 8%, rgba(255, 216, 132, 0.28) 0%, rgba(242, 166, 74, 0.09) 45%, transparent 78%);
    }

    /* Meja kayu tua di bagian bawah ruangan */
    .s3-room-desk-surface {
        position: absolute;
        left: -2%;
        right: -2%;
        bottom: 0;
        height: clamp(190px, 27vh, 245px);
        background-color: #21120b;
        background-image:
            radial-gradient(ellipse 42% 95% at 50% 18%, rgba(255, 204, 122, 0.22) 0%, rgba(154, 92, 42, 0.12) 48%, rgba(12, 6, 4, 0.85) 95%),
            repeating-linear-gradient(
                180deg,
                rgba(255, 214, 170, 0.03) 0px,
                rgba(255, 214, 170, 0.03) 1px,
                transparent 1px,
                transparent 28px,
                rgba(0, 0, 0, 0.34) 28px,
                rgba(0, 0, 0, 0.34) 30px
            ),
            linear-gradient(180deg, #321b10 0%, #26140b 48%, #150a06 100%);
        border-top: 3px solid #492a1a;
        box-shadow:
            inset 0 12px 26px rgba(0, 0, 0, 0.72),
            0 -12px 32px rgba(0, 0, 0, 0.72);
    }

    .s3-desk-stage .omori-dark-vignette {
        background: radial-gradient(ellipse at 50% 45%, rgba(0, 0, 0, 0) 34%, rgba(10, 4, 5, 0.56) 76%, rgba(2, 1, 3, 0.92) 100%);
    }

    /* Kotak dialog memakai gaya & kelas Stage 1 dari game.css tanpa override custom */

    /* Bar atas tidak menimpa postingan */
    .s3-desk-stage .omori-topbar {
        z-index: 6;
    }

    /* Kolom tengah: alas meja hijau tua tepat di tengah layar & sejajar di bawah ALUR STAGE 3 */
    .s3-desk-stage .s3-center-col {
        grid-column: 2;
        justify-content: center;
        align-items: center;
        justify-self: center;
        align-self: center;
        width: 100%;
        padding-bottom: 0;
        min-height: 0;
        z-index: 10;
    }

    .s3-desk-mat {
        position: relative;
        width: min(528px, 100%);
        max-height: 100%;
        margin: 0 auto;
        background:
            radial-gradient(circle at 50% 35%, rgba(92, 148, 118, 0.16) 0%, rgba(25, 58, 44, 0.94) 68%, rgba(16, 40, 30, 0.98) 100%);
        border: 3px solid #142b20;
        border-radius: 10px;
        box-shadow:
            inset 0 0 0 2px rgba(178, 214, 192, 0.16),
            0 14px 32px rgba(0, 0, 0, 0.72);
        padding: 9px 16px 8px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 5px;
        min-height: 0;
        overflow: visible;
    }

    .s3-desk-mat::before {
        content: '';
        position: absolute;
        inset: 7px;
        border: 1.5px dashed rgba(190, 224, 204, 0.22);
        border-radius: 6px;
        pointer-events: none;
    }

    /* Kartu Postingan Instagram di atas alas hijau dengan ukuran konsisten */
    .s3-page-viewport {
        position: relative;
        width: min(404px, 100%);
        margin: 0 auto;
        min-height: 0;
        flex: 0 1 auto;
        max-height: 100%;
        overflow: visible;
        touch-action: none;
        cursor: crosshair;
    }

    .s3-page-clip {
        position: relative;
        width: 100%;
        overflow: hidden;
        box-shadow: 0 12px 26px rgba(0, 0, 0, 0.56);
    }

    .s3-page-viewport.is-unlocked {
        touch-action: auto;
        cursor: default;
    }

    .s3-page-layer {
        position: relative;
        width: 100%;
    }

    .s3-page-layer.is-sharp {
        position: absolute;
        inset: 0;
        z-index: 4;
        pointer-events: none;
        clip-path: circle(0px at -200px -200px);
        opacity: 0;
        transition: opacity 0.1s ease;
    }

    .s3-page-viewport.lens-active .s3-page-layer.is-sharp {
        opacity: 1;
        clip-path: circle(var(--lens-r, 84px) at var(--lens-x, -200px) var(--lens-y, -200px));
    }

    .s3-magnifier-ring {
        position: absolute;
        left: 0;
        top: 0;
        width: calc(var(--lens-r, 84px) * 2);
        height: calc(var(--lens-r, 84px) * 2);
        transform: translate(calc(var(--lens-x, -200px) - var(--lens-r, 84px)), calc(var(--lens-y, -200px) - var(--lens-r, 84px)));
        overflow: visible;
        pointer-events: none;
        z-index: 16;
        opacity: 0;
        transition: opacity 0.12s ease;
    }

    .s3-magnifier-svg {
        width: 100%;
        height: 100%;
        display: block;
        overflow: visible;
        filter: drop-shadow(0 12px 18px rgba(0, 0, 0, 0.68));
    }

    .s3-page-viewport.lens-active .s3-magnifier-ring {
        opacity: 1;
    }

    .s3-ig-card {
        background: #ffffff;
        color: #161224;
        border: 2px solid #110d1a;
        padding: 6px 9px;
        min-height: 312px;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
        gap: 4px;
        font-size: 11.5px;
        line-height: 1.24;
    }

    .s3-ig-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding-bottom: 4px;
        border-bottom: 1px solid #e4ded3;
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
        line-height: 1.1;
    }

    .s3-ig-scenario {
        font-size: 11px;
        color: #6b6182;
        line-height: 1.1;
    }

    .s3-ig-photo-box {
        position: relative;
        width: 100%;
        height: clamp(114px, 16.8vh, 140px);
        background: #2b2238;
        border: 1.5px solid #161224;
        overflow: hidden;
        flex: none;
        transition: border-color 0.14s ease, box-shadow 0.14s ease;
    }

    .s3-ig-photo-box.is-clickable {
        cursor: pointer;
    }

    .s3-ig-photo-box.is-clickable:hover {
        border-color: #9b2c3f;
        box-shadow: 0 0 0 2px rgba(155, 44, 63, 0.28);
    }

    .s3-ig-photo-box.is-clickable:focus-visible {
        outline: 2px solid #c92038;
        outline-offset: 2px;
    }

    .s3-ig-photo-box.is-marked-danger {
        border: 2.5px solid #c92038;
        box-shadow: 0 0 0 2px rgba(201, 32, 56, 0.35);
    }

    .s3-ig-photo-box.is-eval-correct {
        border: 2.5px solid #247a46;
        box-shadow: 0 0 0 2px rgba(36, 122, 70, 0.3);
    }

    .s3-ig-photo-box.is-eval-wrong {
        border: 2.5px solid #b52135;
        box-shadow: 0 0 0 2px rgba(181, 33, 53, 0.3);
    }

    .s3-ig-photo-box.is-eval-missed {
        border: 2.5px dashed #c26a13;
        box-shadow: 0 0 0 2px rgba(194, 106, 19, 0.3);
    }

    .s3-photo-status-slot {
        position: absolute;
        top: 6px;
        right: 6px;
        z-index: 6;
        pointer-events: none;
    }

    .s3-ig-photo-box .s3-mark-pill {
        display: none;
    }

    .s3-ig-photo-box.is-marked-danger .s3-mark-pill {
        display: inline-block;
    }

    .s3-ig-photo-box .s3-red-circle-svg {
        display: none;
        z-index: 5;
    }

    .s3-ig-photo-box.is-marked-danger .s3-red-circle-svg {
        display: block;
    }

    .s3-ig-photo-media {
        position: relative;
        width: 100%;
        height: 100%;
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

    .s3-photo-overlay-strip {
        position: absolute;
        left: 6px;
        right: 6px;
        bottom: 6px;
        z-index: 3;
        background: rgba(16, 13, 24, 0.86);
        color: #fff;
        border: 1px solid rgba(255, 255, 255, 0.35);
        padding: 3px 7px;
        font-size: 11px;
        line-height: 1.25;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
    }

    .s3-ig-likes {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 12px;
        font-weight: 700;
        color: #9e1c36;
    }

    .s3-field-row {
        position: relative;
        padding: 4px 7px;
        border: 1.5px dashed rgba(74, 68, 104, 0.34);
        background: #faf7f2;
        font-size: 11.5px;
        line-height: 1.24;
        border-radius: 6px;
        transition: background-color 0.14s ease, border-color 0.14s ease, box-shadow 0.14s ease;
    }

    .s3-field-row.is-clickable {
        cursor: pointer;
    }

    .s3-field-row.is-clickable:hover {
        background: #fff8ed;
        border-color: #9b2c3f;
    }

    .s3-field-row.is-clickable:focus-visible {
        outline: 2px solid #c92038;
        outline-offset: 2px;
    }

    /* Lingkaran merah tulisan tangan saat bagian postingan ditandai */
    .s3-field-row.is-marked-danger {
        border: 2.5px solid #c92038;
        border-radius: 16px 11px 18px 13px / 11px 15px 12px 16px;
        background: #ffe8eb;
        box-shadow:
            0 0 0 2px rgba(201, 32, 56, 0.2),
            inset 0 0 0 1px rgba(201, 32, 56, 0.35);
    }

    .s3-field-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        margin-bottom: 1px;
    }

    .s3-field-label {
        display: block;
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #50466b;
    }

    .s3-mark-pill {
        display: none;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 1px 6px;
        border-radius: 999px;
        background: #c92038;
        color: #fff;
        box-shadow: 0 1px 0 #5b0915;
    }

    .s3-field-row.is-marked-danger .s3-mark-pill {
        display: inline-block;
    }

    .s3-red-circle-svg {
        display: none;
        position: absolute;
        inset: -3px;
        width: calc(100% + 6px);
        height: calc(100% + 6px);
        pointer-events: none;
        overflow: visible;
        z-index: 3;
    }

    .s3-field-row.is-marked-danger .s3-red-circle-svg {
        display: block;
    }

    /* Status hasil evaluasi setelah "Tutup Kasus" */
    .s3-field-row.is-eval-correct {
        border: 2px solid #247a46;
        background: #eaf8ef;
    }

    .s3-field-row.is-eval-wrong {
        border: 2px solid #b52135;
        background: #fdecef;
    }

    .s3-field-row.is-eval-missed {
        border: 2px dashed #c26a13;
        background: #fff4e3;
    }

    .s3-eval-badge {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 1px 6px;
        border-radius: 999px;
        color: #fff;
    }

    .s3-eval-badge.is-ok { background: #247a46; }
    .s3-eval-badge.is-wrong { background: #b52135; }
    .s3-eval-badge.is-missed { background: #c26a13; }

    .s3-blur-target {
        filter: blur(5.5px);
        user-select: none;
    }

    .s3-mat-hint {
        font-size: 12.5px;
        color: #e4f2ea;
        text-shadow: 1px 1px 0 #0b1b14;
        letter-spacing: 0.03em;
        text-align: center;
        position: relative;
        z-index: 2;
    }

    /* Kolom kanan: kartu Mata Pengintai (persis Stage 1) + catatan kuning "Temuanku" di bawahnya */
    .s3-right-stack {
        display: flex;
        flex-direction: column;
        gap: 12px;
        align-self: start;
        position: relative;
        z-index: 16;
    }

    .s3-temuanku-card {
        position: relative;
        width: 100%;
        background:
            linear-gradient(180deg, rgba(255, 255, 255, 0.25) 0%, transparent 18%),
            repeating-linear-gradient(to bottom, transparent 0 23px, rgba(164, 134, 60, 0.2) 23px 24px),
            #f8e48c;
        color: #211a0c;
        border: 2.5px solid #2b2109;
        box-shadow: 0 0 0 2px #000, 5px 10px 22px rgba(0, 0, 0, 0.78);
        padding: 8px 10px 10px;
        transform: rotate(1.2deg);
        display: flex;
        flex-direction: column;
        gap: 7px;
        z-index: 14;
    }

    .s3-temuanku-card.is-floating {
        position: fixed;
        margin: 0;
        z-index: 30;
        transform: rotate(0.4deg);
    }

    .s3-temuanku-card.is-dragging {
        box-shadow: 0 0 0 2px #000, 8px 16px 30px rgba(0, 0, 0, 0.9);
        transform: rotate(0deg);
    }

    .s3-temuanku-card.is-minimized {
        width: auto !important;
        min-width: 168px;
        padding: 6px 9px;
        gap: 0;
        border-radius: 999px;
        transform: rotate(0deg);
    }

    .s3-temuanku-card.is-minimized .s3-temuanku-head {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .s3-temuanku-card.is-minimized .s3-temuanku-list,
    .s3-temuanku-card.is-minimized .s3-temuanku-btn {
        display: none;
    }

    .s3-temuanku-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        border-bottom: 2px solid rgba(112, 82, 18, 0.35);
        padding-bottom: 4px;
        cursor: grab;
        user-select: none;
        touch-action: none;
    }

    .s3-temuanku-card.is-dragging .s3-temuanku-head {
        cursor: grabbing;
    }

    .s3-temuanku-head strong {
        font-size: 13.5px;
        letter-spacing: 0.04em;
        color: #362709;
    }

    .s3-temuanku-min-btn {
        width: 22px;
        height: 22px;
        padding: 0;
        font-size: 15px;
        line-height: 1;
        background: #efe09a;
        color: #2b2109;
        border: 1.5px solid #2b2109;
        box-shadow: 0 1px 0 #000;
    }

    .s3-temuanku-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 4px;
        font-size: 12.5px;
        line-height: 1.35;
        color: #2b2109;
    }

    .s3-temuanku-list li {
        padding: 2px 5px;
        border-radius: 4px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
    }

    .s3-temuanku-list li.is-verdict-ok {
        background: rgba(36, 122, 70, 0.16);
        color: #145730;
        font-weight: 700;
    }

    .s3-temuanku-list li.is-verdict-wrong {
        background: rgba(181, 33, 53, 0.14);
        color: #8f1627;
        font-weight: 700;
    }

    .s3-temuanku-list li.is-verdict-missed {
        background: rgba(194, 106, 19, 0.16);
        color: #8b4706;
        font-weight: 700;
    }

    .s3-temuanku-btn:disabled {
        opacity: 0.55;
        cursor: not-allowed;
    }

    .s3-temuanku-btn {
        position: relative;
        z-index: 3;
        width: 100%;
        padding: 7px 10px;
        font-size: 13px;
        font-weight: 700;
        background: #8e1b2f;
        border-color: #3b0812;
        color: #fff;
        box-shadow: 0 3px 0 #000;
    }

    .s3-temuanku-btn:hover:not(:disabled) {
        background: #ad223b;
        border-color: #fff;
    }

    /* Hiasan Meja Detektif (tidak menutupi teks atau tombol) */
    .s3-desk-decor {
        position: absolute;
        inset: 0;
        pointer-events: none;
        z-index: 1;
        overflow: hidden;
    }

    /* Efek Jumpscare Mata Pengintai di tengah layar (~3 detik) saat jawaban salah */
    .s3-jumpscare-overlay {
        position: fixed;
        inset: 0;
        z-index: 48;
        pointer-events: none;
        display: grid;
        place-items: center;
        overflow: hidden;
        opacity: 0;
    }

    .s3-jumpscare-overlay[hidden] {
        display: none;
    }

    .s3-jumpscare-backdrop {
        position: absolute;
        inset: -24px;
        background:
            radial-gradient(ellipse 66% 54% at 50% 48%, rgba(56, 4, 12, 0.84) 0%, rgba(5, 1, 7, 0.96) 58%, #000000 100%),
            repeating-linear-gradient(
                0deg,
                rgba(198, 18, 42, 0.11) 0px,
                rgba(198, 18, 42, 0.11) 2px,
                transparent 2px,
                transparent 8px
            );
    }

    .s3-jumpscare-silhouette {
        position: absolute;
        width: clamp(380px, 58vw, 790px);
        max-width: 78vw;
        opacity: 0.38;
        filter: brightness(0.22) contrast(2.3) drop-shadow(0 0 34px rgba(215, 22, 46, 0.56));
        transform: translateY(14%) scale(1.18);
        pointer-events: none;
    }

    .s3-jumpscare-eyes {
        position: relative;
        width: clamp(340px, 64vw, 880px);
        max-width: 72vw;
        aspect-ratio: 16 / 6;
        z-index: 2;
        filter:
            url(#omori-turb-heavy-1)
            drop-shadow(0 0 28px rgba(242, 32, 58, 0.92))
            drop-shadow(0 0 70px rgba(155, 8, 28, 0.98));
        transform-origin: center center;
    }

    .s3-jumpscare-overlay.is-active {
        opacity: 1;
        animation: s3JumpscareOverlay 3s cubic-bezier(.16, 1, .3, 1) forwards;
    }

    .s3-jumpscare-overlay.is-active .s3-jumpscare-eyes {
        animation: s3JumpscareZoom 3s cubic-bezier(.16, 1, .3, 1) forwards;
    }

    .s3-jumpscare-overlay.is-active .s3-js-lid {
        transform-box: fill-box;
        transform-origin: center;
        animation: s3JumpscareBlink 3s ease-in-out forwards;
    }

    .s3-jumpscare-overlay.is-active .s3-jumpscare-backdrop {
        animation: s3JumpscareDistort 3s steps(2, end) forwards;
    }

    .s3-jumpscare-stage {
        position: relative;
        z-index: 2;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: clamp(12px, 2.2vh, 22px);
        width: 100%;
        pointer-events: none;
    }

    .s3-jumpscare-text {
        margin: 0;
        font-family: 'Pix', monospace;
        font-size: clamp(40px, 6.6vw, 84px);
        font-weight: 700;
        line-height: 1;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        text-align: center;
        color: #ff243b;
        text-shadow:
            0 0 8px rgba(255, 42, 66, 0.95),
            0 0 26px rgba(210, 12, 36, 0.95),
            4px 4px 0 #000,
            -3px -3px 0 #000;
        filter: url(#omori-turb-heavy-2);
    }

    .s3-jumpscare-overlay.is-active .s3-jumpscare-text {
        animation: s3JumpscareTextGlitch 3s steps(2, end) forwards;
    }

    @keyframes s3JumpscareTextGlitch {
        0%   { opacity: 0; transform: scale(1.26) translate(-4px, 0); }
        4%   { opacity: 1; transform: scale(1.04) translate(4px, -2px); }
        8%   { opacity: 0.72; transform: scale(1) translate(-3px, 2px); }
        12%  { opacity: 1; transform: scale(1) translate(0, 0); }
        28%  { opacity: 0.85; transform: translate(3px, -1px) skewX(-3deg); }
        31%  { opacity: 1; transform: translate(-2px, 1px) skewX(2deg); }
        35%  { opacity: 1; transform: translate(0, 0) skewX(0deg); }
        58%  { opacity: 0.75; transform: translate(-4px, 0) skewX(3deg); }
        62%  { opacity: 1; transform: translate(0, 0) skewX(0deg); }
        86%  { opacity: 1; transform: scale(1); }
        100% { opacity: 0; transform: scale(0.86); }
    }

    #game.s3-jumpscare-shake {
        animation: s3JumpscareShake 0.4s steps(2, end) 1;
    }

    @keyframes s3JumpscareShake {
        0%, 100% { transform: translate(0, 0); }
        16% { transform: translate(-4px, 2px); }
        34% { transform: translate(4px, -3px); }
        52% { transform: translate(-3px, -2px); }
        70% { transform: translate(3px, 2px); }
        86% { transform: translate(-2px, 1px); }
    }

    @media (prefers-reduced-motion: reduce) {
        #game.s3-jumpscare-shake {
            animation: none !important;
            transform: none !important;
        }
    }

    @keyframes s3JumpscareOverlay {
        0%   { opacity: 0; }
        4%   { opacity: 1; }
        86%  { opacity: 1; }
        100% { opacity: 0; }
    }

    @keyframes s3JumpscareZoom {
        0%   { opacity: 0; transform: scale(0.24) rotate(-2.4deg); }
        5%   { opacity: 1; transform: scale(1.14) rotate(1.4deg); }
        10%  { opacity: 1; transform: scale(1.01) rotate(-0.6deg); }
        26%  { opacity: 1; transform: scale(1.04) translate(-4px, 2px); }
        30%  { opacity: 1; transform: scale(1.02) translate(4px, -2px); }
        46%  { opacity: 1; transform: scale(1.05) translate(-2px, 0); }
        66%  { opacity: 1; transform: scale(1.03) translate(3px, -1px); }
        84%  { opacity: 1; transform: scale(1.01) rotate(0deg); }
        100% { opacity: 0; transform: scale(0.58); }
    }

    @keyframes s3JumpscareBlink {
        0%, 100% { transform: scaleY(1); }
        16%, 19% { transform: scaleY(0.05); }
        39%, 42% { transform: scaleY(0.06); }
        64%, 67% { transform: scaleY(0.07); }
    }

    @keyframes s3JumpscareDistort {
        0%, 100% { transform: translate(0, 0) skewX(0deg); }
        8%  { transform: translate(-5px, 2px) skewX(-1.6deg); }
        16% { transform: translate(5px, -2px) skewX(1.3deg); }
        30% { transform: translate(-4px, 1px) skewX(-1deg); }
        48% { transform: translate(4px, -2px) skewX(1.1deg); }
        66% { transform: translate(-3px, 1px) skewX(-0.9deg); }
    }

    /* Pilihan 3 ukuran Kaca Pembesar (Kecil, Sedang, Besar) di kiri bawah */
    .s3-lens-dock {
        position: absolute;
        left: clamp(14px, 1.8vw, 38px);
        bottom: clamp(14px, 2.2vh, 28px);
        z-index: 12;
        display: flex;
        align-items: stretch;
        gap: 8px;
    }

    .s3-lens-option {
        width: 82px;
        height: 84px;
        padding: 7px 6px 6px;
        border: 2.5px solid #2c1e12;
        border-radius: 8px;
        background: linear-gradient(180deg, #c7a26a 0%, #8f6a3b 58%, #6d4c26 100%);
        color: #1f140a;
        box-shadow:
            inset 0 1px 0 rgba(255, 240, 200, 0.55),
            inset 0 -2px 0 rgba(48, 28, 12, 0.45),
            0 0 0 2px #0c0805,
            0 8px 18px rgba(0, 0, 0, 0.85);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: space-between;
        gap: 3px;
        font: inherit;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: transform 0.12s ease, border-color 0.14s ease, box-shadow 0.14s ease, filter 0.14s ease;
    }

    .s3-lens-option:hover {
        transform: translateY(-2px);
        border-color: #ffe2a8;
    }

    .s3-lens-option.is-active {
        background: linear-gradient(180deg, #f5dba5 0%, #d4a45c 58%, #ab7c3c 100%);
        border-color: #fff4d4;
        box-shadow:
            inset 0 1px 0 rgba(255, 252, 235, 0.8),
            inset 0 -2px 0 rgba(92, 58, 20, 0.4),
            0 0 0 2px #000,
            0 0 18px rgba(255, 206, 118, 0.5),
            0 8px 18px rgba(0, 0, 0, 0.9);
    }

    .s3-lens-option:not(.is-active) {
        opacity: 0.8;
        filter: brightness(0.86);
    }

    .s3-lens-option svg {
        width: 44px;
        height: 44px;
        display: block;
        filter: drop-shadow(0 2px 3px rgba(0, 0, 0, 0.45));
    }

    /* Properti Ruangan Meja (Kiri: lampu meja, berkas KASUS OVERSHARE & tumpukan dokumen; Kanan: dokumen) */
    .s3-desk-lamp {
        position: absolute;
        left: clamp(232px, 19.5vw, 315px);
        bottom: clamp(190px, 27vh, 248px);
        width: 112px;
        height: 158px;
        pointer-events: none;
        z-index: 1;
        filter: drop-shadow(0 10px 18px rgba(0, 0, 0, 0.85));
    }

    .s3-desk-lamp-glow {
        position: absolute;
        left: clamp(250px, 21vw, 355px);
        bottom: clamp(135px, 19vh, 210px);
        width: 310px;
        height: 220px;
        border-radius: 50%;
        background: radial-gradient(ellipse at 32% 35%, rgba(255, 214, 128, 0.28) 0%, rgba(242, 166, 70, 0.1) 46%, transparent 74%);
        pointer-events: none;
        z-index: 1;
    }

    .s3-dossier-stack {
        position: absolute;
        left: clamp(22px, 2.8vw, 56px);
        bottom: clamp(124px, 17vh, 168px);
        width: 215px;
        height: 146px;
        pointer-events: none;
        z-index: 1;
    }

    .s3-doc-sheet {
        position: absolute;
        left: 16px;
        bottom: 18px;
        width: 180px;
        height: 112px;
        background: #d8ccb4;
        border: 2px solid #2b1d12;
        box-shadow: 0 6px 14px rgba(0, 0, 0, 0.72);
    }

    .s3-doc-sheet.is-back {
        transform: rotate(-11deg);
        background: #c5b699;
    }

    .s3-doc-sheet.is-mid {
        left: 24px;
        bottom: 24px;
        transform: rotate(-4deg);
    }

    .s3-dossier-folder {
        position: absolute;
        left: 6px;
        bottom: 10px;
        width: 184px;
        height: 116px;
        background: linear-gradient(155deg, #b88b5a 0%, #8f6539 62%, #6b4724 100%);
        border: 2.5px solid #1b1109;
        border-radius: 3px 8px 4px 4px;
        box-shadow: 0 10px 22px rgba(0, 0, 0, 0.85);
        transform: rotate(-6deg);
        padding: 12px 14px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .s3-dossier-folder::before {
        content: '';
        position: absolute;
        top: -9px;
        left: 10px;
        width: 68px;
        height: 10px;
        background: #a57949;
        border: 2px solid #1b1109;
        border-bottom: 0;
        border-radius: 4px 4px 0 0;
    }

    .s3-dossier-title {
        font-size: 13px;
        font-weight: 700;
        line-height: 1.15;
        letter-spacing: 0.08em;
        color: #1f130a;
        text-transform: uppercase;
        border-bottom: 1.5px solid rgba(31, 19, 10, 0.4);
        padding-bottom: 4px;
    }

    .s3-dossier-stamp {
        align-self: flex-end;
        padding: 2px 7px;
        border: 2px solid #8f1422;
        color: #8f1422;
        font-size: 9.5px;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        transform: rotate(-7deg);
        opacity: 0.88;
    }

    .s3-desk-pinned-clue {
        position: absolute;
        width: 48px;
        height: 54px;
        background: #dfd3bd;
        border: 1.5px solid #160e08;
        padding: 4px 4px 11px;
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.78);
    }

    .s3-desk-pinned-clue::before {
        content: '';
        position: absolute;
        top: -3px;
        left: 50%;
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #b0182a;
        border: 1px solid #120204;
        transform: translateX(-50%);
    }

    .s3-desk-pinned-clue img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        filter: sepia(0.25) contrast(1.06) brightness(0.8);
    }

    .s3-desk-pinned-clue.is-c1 {
        left: 112px;
        bottom: -6px;
        transform: rotate(-9deg);
    }

    .s3-desk-pinned-clue.is-c2 {
        left: 158px;
        bottom: -10px;
        transform: rotate(12deg);
    }

    .s3-right-desk-docs {
        position: absolute;
        right: clamp(18px, 3vw, 68px);
        bottom: clamp(16px, 3vh, 38px);
        width: 210px;
        height: 112px;
        pointer-events: none;
        z-index: 1;
    }

    .s3-right-doc-paper {
        position: absolute;
        right: 48px;
        bottom: 4px;
        width: 136px;
        height: 82px;
        background: #cfc2a9;
        border: 2px solid #1a110a;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.8);
        transform: rotate(5deg);
        padding: 8px 10px;
    }

    .s3-right-doc-paper::before {
        content: '';
        display: block;
        height: 2px;
        background: rgba(34, 22, 13, 0.45);
        box-shadow: 0 7px 0 rgba(34, 22, 13, 0.35), 0 14px 0 rgba(145, 22, 38, 0.45), 0 21px 0 rgba(34, 22, 13, 0.3);
    }

    .s3-right-doc-paper.is-under {
        right: 60px;
        bottom: 10px;
        background: #b7a78a;
        transform: rotate(-6deg);
    }

    /* Tombol aksi ditempatkan sejajar di bawah tulisan petunjuk dengan jarak proporsional */
    .s3-mat-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 14px;
        width: 100%;
        position: relative;
        z-index: 12;
        margin-top: 3px;
        flex: none;
    }

    .s3-mat-actions[hidden],
    .s3-desk-stage .s3-action-pill[hidden] {
        display: none !important;
    }

    .s3-desk-stage .s3-action-pill {
        display: inline-flex;
        flex-direction: row;
        align-items: center;
        justify-content: center;
        white-space: nowrap;
        flex: 0 0 auto;
        width: auto;
        min-width: 158px;
        height: 38px;
        padding: 0 18px;
        font-size: 12.5px;
        font-weight: 700;
        line-height: 1;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        gap: 8px;
        cursor: pointer;
        position: relative;
        z-index: 12;
        animation: none;
    }

    .s3-desk-stage .s3-action-pill > * {
        pointer-events: none;
    }

    @media (min-width: 1181px) {
        .s3-desk-stage .omori-chat-wrap {
            width: min(700px, calc(100vw - 600px));
        }
    }

    @media (min-width: 901px) and (max-width: 1180px) {
        .s3-lens-option {
            width: 66px;
            height: 70px;
            font-size: 11px;
        }
        .s3-lens-option svg {
            width: 34px;
            height: 34px;
        }
        .s3-lens-dock {
            gap: 6px;
            left: 12px;
        }
        .s3-desk-stage .omori-chat-wrap {
            width: min(600px, calc(100vw - 470px));
        }
    }

    @media (max-width: 1140px) {
        .s3-pinboard {
            opacity: 0.52;
        }
        .s3-desk-lamp,
        .s3-dossier-stack,
        .s3-right-desk-docs {
            opacity: 0.55;
            transform: scale(0.84);
            transform-origin: bottom left;
        }
    }

    @media (max-width: 900px) {
        #play.omori-stage.s3-desk-stage {
            overflow-y: auto;
            grid-template-rows: auto auto auto auto;
            grid-template-areas:
                "topbar"
                "arena"
                "lens"
                "chat";
        }
        .s3-desk-decor {
            display: none;
        }
        .s3-lens-dock {
            grid-area: lens;
            position: static;
            justify-content: center;
            margin: 2px auto;
        }
        .s3-right-stack {
            grid-column: 2;
            grid-row: 1;
        }
        .s3-desk-mat {
            padding: 10px;
        }
    }
</style>
@endsection

@section('custom_stage')
    {{-- Latar ruangan investigasi detektif (dinding papan kasus, foto bukti berpin, benang merah, lampu hangat, meja kayu tua) --}}
    <div class="s3-room-backdrop" aria-hidden="true">
        <div class="s3-room-wall"></div>

        <div class="s3-ceiling-lamp">
            <div class="s3-ceiling-lamp-cone"></div>
            <svg viewBox="0 0 120 74" width="120" height="74" aria-hidden="true">
                <line x1="60" y1="0" x2="60" y2="24" stroke="#181210" stroke-width="3"/>
                <path d="M36 24 H84 L96 46 H24 Z" fill="#211814" stroke="#0b0705" stroke-width="2.5"/>
                <ellipse cx="60" cy="46" rx="22" ry="6" fill="#ffcf78" opacity="0.9"/>
            </svg>
        </div>

        <div class="s3-pinboard is-left">
            <svg class="s3-board-threads" viewBox="0 0 360 320" preserveAspectRatio="none" aria-hidden="true">
                <line x1="92" y1="54" x2="215" y2="112" stroke="#a6192a" stroke-width="1.8" opacity="0.82"/>
                <line x1="215" y1="112" x2="128" y2="214" stroke="#a6192a" stroke-width="1.8" opacity="0.82"/>
                <line x1="215" y1="112" x2="292" y2="68" stroke="#a6192a" stroke-width="1.5" opacity="0.72"/>
                <line x1="128" y1="214" x2="255" y2="244" stroke="#a6192a" stroke-width="1.6" opacity="0.72"/>
            </svg>
            <div class="s3-board-photo" style="left:54px;top:42px;width:74px;height:82px;transform:rotate(-7deg);">
                <img src="{{ asset('assets/story/story_02_rahasia.png') }}" alt="">
            </div>
            <div class="s3-board-photo" style="left:176px;top:98px;width:78px;height:84px;transform:rotate(5deg);">
                <img src="{{ asset('assets/story/story_04_menyendiri.png') }}" alt="">
            </div>
            <div class="s3-board-photo" style="left:92px;top:198px;width:72px;height:78px;transform:rotate(-4deg);">
                <img src="{{ asset('assets/story/bg_abyss.png') }}" alt="">
            </div>
            <div class="s3-board-note" style="left:256px;top:54px;width:70px;height:56px;transform:rotate(6deg);">
                Jejak Lokasi?
                <span class="s3-board-note-lines"></span>
            </div>
            <div class="s3-board-note" style="left:220px;top:228px;width:78px;height:52px;transform:rotate(-5deg);">
                Pola Unggahan
                <span class="s3-board-note-lines"></span>
            </div>
        </div>

        <div class="s3-pinboard is-right">
            <svg class="s3-board-threads" viewBox="0 0 360 320" preserveAspectRatio="none" aria-hidden="true">
                <line x1="78" y1="74" x2="196" y2="128" stroke="#a6192a" stroke-width="1.8" opacity="0.82"/>
                <line x1="196" y1="128" x2="278" y2="66" stroke="#a6192a" stroke-width="1.6" opacity="0.76"/>
                <line x1="196" y1="128" x2="112" y2="232" stroke="#a6192a" stroke-width="1.7" opacity="0.78"/>
            </svg>
            <div class="s3-board-photo" style="left:42px;top:62px;width:72px;height:80px;transform:rotate(6deg);">
                <img src="{{ asset('assets/story/story_03_fitnah.png') }}" alt="">
            </div>
            <div class="s3-board-photo" style="left:156px;top:114px;width:78px;height:86px;transform:rotate(-6deg);">
                <img src="{{ asset('assets/monster/3_mata_pengintai_v2.png') }}" alt="">
            </div>
            <div class="s3-board-note" style="left:242px;top:52px;width:72px;height:58px;transform:rotate(-4deg);">
                Jam Rawan!
                <span class="s3-board-note-lines"></span>
            </div>
            <div class="s3-board-note" style="left:76px;top:216px;width:78px;height:54px;transform:rotate(4deg);">
                Resi &amp; GPS
                <span class="s3-board-note-lines"></span>
            </div>
        </div>

        <div class="s3-room-desk-surface"></div>
    </div>
    <div class="omori-dark-vignette" aria-hidden="true"></div>
    <div class="omori-danger-tint" id="dangerTint" aria-hidden="true"></div>

    {{-- Efek jumpscare sepasang mata merah Mata Pengintai & tulisan KAMU SALAH. di tengah layar (~3 detik) --}}
    <div class="s3-jumpscare-overlay" id="watcherJumpscare" aria-hidden="true" hidden>
        <div class="s3-jumpscare-backdrop"></div>
        <img class="s3-jumpscare-silhouette" src="{{ asset('assets/monster/3_mata_pengintai_v2.png') }}" alt="">
        <div class="s3-jumpscare-stage">
            <svg class="s3-jumpscare-eyes" viewBox="0 0 640 240" aria-hidden="true">
                <defs>
                    <radialGradient id="s3EyeScleraGlow" cx="50%" cy="50%" r="55%">
                        <stop offset="0%" stop-color="#ff495c"/>
                        <stop offset="48%" stop-color="#c4162c"/>
                        <stop offset="84%" stop-color="#52040e"/>
                        <stop offset="100%" stop-color="#140105"/>
                    </radialGradient>
                    <linearGradient id="s3EyeSlitGlow" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#2b0107"/>
                        <stop offset="50%" stop-color="#090002"/>
                        <stop offset="100%" stop-color="#2b0107"/>
                    </linearGradient>
                </defs>
                {{-- Mata Kiri (gaya arsiran tinta Mata Pengintai) --}}
                <g class="s3-js-lid">
                    <path d="M24 120 Q145 24 278 120 Q145 216 24 120 Z" fill="#060208" stroke="#000" stroke-width="10"/>
                    <path d="M40 120 Q145 42 262 120 Q145 198 40 120 Z" fill="url(#s3EyeScleraGlow)" stroke="#120206" stroke-width="5"/>
                    <path d="M58 96 L88 112 M72 148 L104 134 M236 94 L208 110 M228 148 L200 132 M112 66 L124 88 M188 68 L176 90" stroke="#1f0208" stroke-width="3.2" stroke-linecap="round" opacity="0.72"/>
                    <ellipse cx="151" cy="120" rx="22" ry="62" fill="#ff2e46" opacity="0.58"/>
                    <path d="M151 54 Q169 120 151 186 Q133 120 151 54 Z" fill="url(#s3EyeSlitGlow)" stroke="#ff6b7d" stroke-width="2"/>
                    <path d="M28 116 Q145 22 276 116 M34 126 Q145 210 268 126" fill="none" stroke="#08030a" stroke-width="6" stroke-linecap="round"/>
                </g>
                {{-- Mata Kanan (gaya arsiran tinta Mata Pengintai) --}}
                <g class="s3-js-lid">
                    <path d="M362 120 Q495 24 616 120 Q495 216 362 120 Z" fill="#060208" stroke="#000" stroke-width="10"/>
                    <path d="M378 120 Q495 42 600 120 Q495 198 378 120 Z" fill="url(#s3EyeScleraGlow)" stroke="#120206" stroke-width="5"/>
                    <path d="M398 96 L428 112 M412 148 L444 134 M576 94 L548 110 M568 148 L540 132 M452 66 L464 88 M528 68 L516 90" stroke="#1f0208" stroke-width="3.2" stroke-linecap="round" opacity="0.72"/>
                    <ellipse cx="489" cy="120" rx="22" ry="62" fill="#ff2e46" opacity="0.58"/>
                    <path d="M489 54 Q507 120 489 186 Q471 120 489 54 Z" fill="url(#s3EyeSlitGlow)" stroke="#ff6b7d" stroke-width="2"/>
                    <path d="M364 116 Q495 22 612 116 M372 126 Q495 210 606 126" fill="none" stroke="#08030a" stroke-width="6" stroke-linecap="round"/>
                </g>
            </svg>
            <div class="s3-jumpscare-text">KAMU SALAH.</div>
        </div>
    </div>

    {{-- Dekorasi Meja Investigasi (Lampu meja hangat, berkas KASUS OVERSHARE, dan tumpukan dokumen) --}}
    <div class="s3-desk-decor" aria-hidden="true">
        <div class="s3-desk-lamp-glow"></div>
        <svg class="s3-desk-lamp" viewBox="0 0 120 165" aria-hidden="true">
            <ellipse cx="42" cy="152" rx="30" ry="9" fill="#1b1411" stroke="#090605" stroke-width="2.5"/>
            <path d="M36 150 Q24 88 52 54 Q70 34 86 46" fill="none" stroke="#2c221d" stroke-width="7" stroke-linecap="round"/>
            <path d="M36 150 Q24 88 52 54 Q70 34 86 46" fill="none" stroke="#4f3e34" stroke-width="2.5" stroke-linecap="round"/>
            <path d="M68 42 L106 32 L114 72 L62 66 Z" fill="#231a15" stroke="#0a0706" stroke-width="2.5"/>
            <ellipse cx="89" cy="69" rx="22" ry="6" fill="#ffd47f" opacity="0.92"/>
        </svg>

        <div class="s3-dossier-stack">
            <div class="s3-doc-sheet is-back"></div>
            <div class="s3-doc-sheet is-mid"></div>
            <div class="s3-dossier-folder">
                <span class="s3-dossier-title">KASUS<br>OVERSHARE</span>
                <span class="s3-dossier-stamp">RAHASIA</span>
            </div>
            <div class="s3-desk-pinned-clue is-c1">
                <img src="{{ asset('assets/story/story_02_rahasia.png') }}" alt="">
            </div>
            <div class="s3-desk-pinned-clue is-c2">
                <img src="{{ asset('assets/story/story_04_menyendiri.png') }}" alt="">
            </div>
        </div>

        <div class="s3-right-desk-docs">
            <div class="s3-right-doc-paper is-under"></div>
            <div class="s3-right-doc-paper"></div>
        </div>
    </div>

    <audio id="stage3Bgm" src="{{ asset('assets/audio/stage1-bgm.mp3') }}" loop preload="auto"></audio>
    <audio id="stage3JumpscareSfx" src="{{ asset('assets/audio/jumpscare.mp3') }}" preload="auto"></audio>

    <div class="stage-curtains" id="stageCurtains" aria-hidden="true">
        <div class="curtain-panel curtain-left"></div>
        <div class="curtain-panel curtain-right"></div>
    </div>

    <div class="omori-topbar">
        <div></div>

        <div class="stage-progress-wrap">
            <div class="stage-progress-meta">
                <span id="stageProgressStep">POSTINGAN 1 / 3</span>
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
        <span id="mon" hidden aria-hidden="true"></span>

        {{-- Kiri atas: Kartu Naya (persis Stage 1) --}}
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
                            <span class="stat-val" id="coretVal">0/12</span>
                        </div>
                    </div>
                </div>
            </aside>
        </div>

        {{-- Tengah: Alas meja hijau tua + Postingan IG + Petunjuk + Tombol Aksi --}}
        <section class="omori-center-col s3-center-col">
            <div class="s3-desk-mat">
                <div class="s3-page-viewport" id="pageViewport" style="--lens-r: 84px;">
                    <div class="s3-page-clip">
                        <div class="s3-page-layer" id="pageLayerBlur"></div>
                        <div class="s3-page-layer is-sharp" id="pageLayerSharp" aria-hidden="true"></div>
                    </div>
                    <div class="s3-magnifier-ring" id="magnifierRing" aria-hidden="true">
                        <svg class="s3-magnifier-svg" viewBox="0 0 200 200" overflow="visible" aria-hidden="true">
                            <defs>
                                <linearGradient id="s3BrassOuter" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="#fff0bd"/>
                                    <stop offset="22%" stop-color="#d8a855"/>
                                    <stop offset="50%" stop-color="#8b5f24"/>
                                    <stop offset="76%" stop-color="#e8bf6f"/>
                                    <stop offset="100%" stop-color="#5c3b13"/>
                                </linearGradient>
                                <linearGradient id="s3BrassInner" x1="100%" y1="0%" x2="0%" y2="100%">
                                    <stop offset="0%" stop-color="#4e3210"/>
                                    <stop offset="45%" stop-color="#c99646"/>
                                    <stop offset="75%" stop-color="#f7e3a6"/>
                                    <stop offset="100%" stop-color="#6b461a"/>
                                </linearGradient>
                                <radialGradient id="s3GlassEdgeTint" cx="50%" cy="50%" r="50%">
                                    <stop offset="78%" stop-color="rgba(220, 245, 255, 0)"/>
                                    <stop offset="93%" stop-color="rgba(195, 232, 245, 0.14)"/>
                                    <stop offset="100%" stop-color="rgba(140, 200, 220, 0.34)"/>
                                </radialGradient>
                                <linearGradient id="s3GlassSheen" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="rgba(255,255,255,0.48)"/>
                                    <stop offset="55%" stop-color="rgba(255,255,255,0.12)"/>
                                    <stop offset="100%" stop-color="rgba(255,255,255,0)"/>
                                </linearGradient>
                                <linearGradient id="s3Ferrule" x1="0%" y1="0%" x2="100%" y2="0%">
                                    <stop offset="0%" stop-color="#5a3912"/>
                                    <stop offset="35%" stop-color="#f0cb7e"/>
                                    <stop offset="68%" stop-color="#a87630"/>
                                    <stop offset="100%" stop-color="#3f260b"/>
                                </linearGradient>
                                <linearGradient id="s3WoodHandle" x1="0%" y1="0%" x2="100%" y2="0%">
                                    <stop offset="0%" stop-color="#2b1409"/>
                                    <stop offset="28%" stop-color="#6e381c"/>
                                    <stop offset="50%" stop-color="#96512c"/>
                                    <stop offset="74%" stop-color="#522611"/>
                                    <stop offset="100%" stop-color="#210e06"/>
                                </linearGradient>
                            </defs>
                            {{-- Gagang kayu mahoni & ferrule kuningan (sudut 45 derajat) --}}
                            <g transform="translate(100 100) rotate(-45)">
                                <rect x="-12" y="109" width="24" height="22" rx="3" fill="url(#s3Ferrule)" stroke="#1d1106" stroke-width="2.4"/>
                                <line x1="-11" y1="115" x2="11" y2="115" stroke="#fff3c9" stroke-width="1.4" opacity="0.55"/>
                                <line x1="-11" y1="126" x2="11" y2="126" stroke="#362009" stroke-width="1.6" opacity="0.7"/>
                                <path d="M-11 131 L11 131 Q15 170 14 205 Q13 216 0 218 Q-13 216 -14 205 Q-15 170 -11 131 Z" fill="url(#s3WoodHandle)" stroke="#140904" stroke-width="2.6"/>
                                <path d="M-4 136 Q-5 170 -4 202" fill="none" stroke="#c88154" stroke-width="2.4" stroke-linecap="round" opacity="0.45"/>
                                <ellipse cx="0" cy="211" rx="12.5" ry="7.5" fill="url(#s3BrassOuter)" stroke="#1d1106" stroke-width="2.2"/>
                                <circle cx="0" cy="214" r="3" fill="#fff0bd" opacity="0.65"/>
                            </g>
                            {{-- Pantulan & tint kaca pembesar halus agar teks di bawah tetap tajam --}}
                            <circle cx="100" cy="100" r="99.5" fill="url(#s3GlassEdgeTint)"/>
                            <path d="M26 78 A78 78 0 0 1 82 24" fill="none" stroke="url(#s3GlassSheen)" stroke-width="10" stroke-linecap="round"/>
                            <path d="M40 58 A70 70 0 0 1 62 39" fill="none" stroke="rgba(255,255,255,0.62)" stroke-width="3.5" stroke-linecap="round"/>
                            <path d="M168 134 A76 76 0 0 1 134 168" fill="none" stroke="rgba(255,255,255,0.22)" stroke-width="4.5" stroke-linecap="round"/>
                            {{-- Bezel kuningan antik berlapis (bukaan dalam tepat r=100) --}}
                            <path fill-rule="evenodd" d="M100 -16 A116 116 0 1 0 100 216 A116 116 0 1 0 100 -16 Z M100 0 A100 100 0 1 1 100 200 A100 100 0 1 1 100 0 Z" fill="url(#s3BrassOuter)" stroke="#241507" stroke-width="3.2"/>
                            <circle cx="100" cy="100" r="105" fill="none" stroke="url(#s3BrassInner)" stroke-width="6.5"/>
                            <circle cx="100" cy="100" r="100" fill="none" stroke="#1d1106" stroke-width="2.6"/>
                            <circle cx="100" cy="100" r="111" fill="none" stroke="#fff2c4" stroke-width="1.2" opacity="0.55"/>
                            {{-- Paku keling dekoratif di bingkai kuningan --}}
                            <circle cx="100" cy="-9" r="2.6" fill="#fff0bd" stroke="#3c240c" stroke-width="1"/>
                            <circle cx="-9" cy="100" r="2.6" fill="#fff0bd" stroke="#3c240c" stroke-width="1"/>
                            <circle cx="209" cy="100" r="2.6" fill="#d8a855" stroke="#3c240c" stroke-width="1"/>
                            <circle cx="100" cy="209" r="2.6" fill="#d8a855" stroke="#3c240c" stroke-width="1"/>
                        </svg>
                    </div>
                </div>
                <p class="s3-mat-hint" id="matHint">Arahkan kaca pembesar, lalu klik bagian berbahaya (Foto / Caption / Info / Metadata)</p>
                <div class="s3-mat-actions" id="matActions" hidden>
                    <button type="button" class="omori-icon-action action-sword is-next s3-action-pill" id="nextPostBtn" hidden title="Lanjut ke postingan berikutnya" aria-label="Postingan berikutnya">
                        <span>Postingan berikutnya</span>
                        <svg viewBox="0 0 24 24" aria-hidden="true" style="width:16px;height:16px"><path d="M5 12h12.17l-4.58-4.59L14 6l7 7-7 7-1.41-1.41L17.17 13H5v-1z"/></svg>
                    </button>
                    <button type="button" class="omori-icon-action action-recycle s3-action-pill" id="retryBtn" hidden title="Ulangi stage" aria-label="Ulangi stage">
                        <svg viewBox="0 0 24 24" aria-hidden="true" style="width:16px;height:16px"><path d="M12 4V1L8 5l4 4V6c3.31 0 6 2.69 6 6 0 1.01-.25 1.97-.7 2.8l1.46 1.46A7.93 7.93 0 0 0 20 12c0-4.42-3.58-8-8-8zm0 14c-3.31 0-6-2.69-6-6 0-1.01.25-1.97.7-2.8L5.24 7.74A7.93 7.93 0 0 0 4 12c0 4.42 3.58 8 8 8v3l4-4-4-4v3z"/></svg>
                        <span>Ulangi</span>
                    </button>
                    <a class="btn omori-icon-action action-sword is-next s3-action-pill" id="nextStageBtn" href="{{ route('stage.show', 4) }}" hidden title="Lanjut ke Stage 4" aria-label="Lanjut ke Stage 4">
                        <span>Lanjut Stage 4</span>
                        <svg viewBox="0 0 24 24" aria-hidden="true" style="width:16px;height:16px"><path d="M5 12h12.17l-4.58-4.59L14 6l7 7-7 7-1.41-1.41L17.17 13H5v-1z"/></svg>
                    </a>
                </div>
            </div>
        </section>

        {{-- Kanan atas: Kartu Mata Pengintai (persis Stage 1) + Catatan kuning "Temuanku" di bawahnya --}}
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

            <section class="s3-temuanku-card" id="temuankuPanel" aria-label="Catatan Temuanku">
                <div class="s3-temuanku-head" id="temuankuHandle" title="Geser catatan">
                    <strong id="temuankuTitle">Temuanku</strong>
                    <button type="button" class="s3-temuanku-min-btn" id="temuankuMinBtn" title="Kecilkan catatan" aria-label="Kecilkan catatan">&ndash;</button>
                </div>
                <ol class="s3-temuanku-list" id="temuankuList">
                    <li>1. .....</li>
                    <li>2. .....</li>
                </ol>
                <button type="button" class="s3-temuanku-btn" id="closeCaseBtn">Postingan Berikutnya</button>
            </section>
        </div>
    </div>

    {{-- Kiri bawah: 3 pilihan ukuran kaca pembesar (Kecil, Sedang, Besar) --}}
    <div class="s3-lens-dock" role="group" aria-label="Ukuran Kaca Pembesar">
        <button type="button" class="s3-lens-option" id="lensBtnSmall" data-lens-size="small" aria-pressed="false" title="Kaca pembesar ukuran kecil">
            <svg viewBox="0 0 48 48" aria-hidden="true">
                <g transform="translate(21 19) rotate(-45)">
                    <rect x="-3" y="9" width="6" height="5" rx="1" fill="#d8a855" stroke="#241507" stroke-width="1.3"/>
                    <path d="M-2.8 14 L2.8 14 L3.6 25 Q0 27 -3.6 25 Z" fill="#6b3519" stroke="#180b04" stroke-width="1.4"/>
                    <circle cx="0" cy="0" r="8.5" fill="rgba(225,244,255,0.4)" stroke="#241507" stroke-width="3.6"/>
                    <circle cx="0" cy="0" r="8.5" fill="none" stroke="#e4b866" stroke-width="1.7"/>
                    <path d="M-5 -2.5 A5.8 5.8 0 0 1 -1 -5.8" fill="none" stroke="#fff" stroke-width="1.5" stroke-linecap="round" opacity="0.8"/>
                </g>
            </svg>
            <span>Kecil</span>
        </button>
        <button type="button" class="s3-lens-option is-active" id="lensBtnMedium" data-lens-size="medium" aria-pressed="true" title="Kaca pembesar ukuran sedang">
            <svg viewBox="0 0 48 48" aria-hidden="true">
                <g transform="translate(20 18) rotate(-45)">
                    <rect x="-3.4" y="12" width="6.8" height="5.5" rx="1" fill="#d8a855" stroke="#241507" stroke-width="1.3"/>
                    <path d="M-3.2 17.5 L3.2 17.5 L4 27 Q0 29 -4 27 Z" fill="#6b3519" stroke="#180b04" stroke-width="1.4"/>
                    <circle cx="0" cy="0" r="12" fill="rgba(225,244,255,0.42)" stroke="#241507" stroke-width="4"/>
                    <circle cx="0" cy="0" r="12" fill="none" stroke="#f0c874" stroke-width="1.9"/>
                    <path d="M-7.5 -3 A8.2 8.2 0 0 1 -1.5 -8" fill="none" stroke="#fff" stroke-width="1.7" stroke-linecap="round" opacity="0.82"/>
                </g>
            </svg>
            <span>Sedang</span>
        </button>
        <button type="button" class="s3-lens-option" id="lensBtnLarge" data-lens-size="large" aria-pressed="false" title="Kaca pembesar ukuran besar">
            <svg viewBox="0 0 48 48" aria-hidden="true">
                <g transform="translate(19 18) rotate(-45)">
                    <rect x="-3.8" y="15.2" width="7.6" height="5.2" rx="1" fill="#d8a855" stroke="#241507" stroke-width="1.3"/>
                    <path d="M-3.5 20.4 L3.5 20.4 L4.2 28.5 Q0 30.2 -4.2 28.5 Z" fill="#6b3519" stroke="#180b04" stroke-width="1.4"/>
                    <circle cx="0" cy="0" r="15.5" fill="rgba(225,244,255,0.45)" stroke="#241507" stroke-width="4.2"/>
                    <circle cx="0" cy="0" r="15.5" fill="none" stroke="#f5d282" stroke-width="2.1"/>
                    <path d="M-10 -3.8 A10.8 10.8 0 0 1 -2 -10.5" fill="none" stroke="#fff" stroke-width="1.9" stroke-linecap="round" opacity="0.85"/>
                </g>
            </svg>
            <span>Besar</span>
        </button>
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
       TAHAP 2(B)-(D): KACA PEMBESAR (KECIL/SEDANG), JUMPSCARE 3S + SFX
       ============================================================ */
    const LENS_RADII = {
        small: 56,
        medium: 84,
        large: 112
    };
    let currentLensKey = 'medium';
    const INSPECTABLE_KEYS = ['foto', 'caption', 'additionalInfo', 'metadata'];
    const PART_LABELS = {
        foto: 'Foto',
        caption: 'Caption',
        additionalInfo: 'Info Tambahan',
        metadata: 'Metadata'
    };
    const EMOTION_META = {
        '06_pegang_ponsel':        { label: 'NEUTRAL', cls: 'mood-bimbang', mood: 'normal', img: '/assets/potret/naya_stage_neutral.png' },
        '11_lega':                 { label: 'LEGA',    cls: 'mood-lega',    mood: 'happy',  img: '/assets/potret/naya_stage_lega.png' },
        '12_melawan':              { label: 'MELAWAN', cls: 'mood-melawan', mood: 'tense',  img: '/assets/potret/naya_stage_melawan.png' },
        '07_curiga':               { label: 'CURIGA',  cls: 'mood-curiga',  mood: 'tense',  img: '/assets/potret/naya_stage_curiga.png' },
        '04_cemas':                { label: 'CEMAS',   cls: 'mood-curiga',  mood: 'afraid', img: '/assets/potret/naya_stage_cemas.png' },
        '02_menangis_kilas_balik': { label: 'TERLUKA', cls: 'mood-terluka', mood: 'afraid', img: '/assets/potret/naya_stage_terluka.png' }
    };

    const guideSlides = [
        { speaker: 'NAYA', mood: 'tense',  text: 'Bantu aku periksa postingan di meja ini sebelum Mata Pengintai membaca celah privasiku!' },
        { speaker: 'NAYA', mood: 'normal', text: 'Gunakan kaca pembesar untuk memeriksa Foto, Caption, Info Tambahan, dan Metadata yang buram. Klik bagian yang berbahaya untuk menandainya!' },
        { speaker: 'NAYA', mood: 'happy',  text: 'Semua bagian yang kamu lingkari merah akan masuk ke catatan "Temuanku". Klik lagi bila ingin membatalkannya.' }
    ];

    /* Semua bagian postingan dibuka agar user bisa menilai Foto, Caption, Info Tambahan, dan Metadata tanpa ada yang terkunci */
    function prepareStage3Posts() {
        const list = initialPosts();
        list.forEach((p) => {
            p.foto.locked = false;
            p.caption.locked = false;
            p.additionalInfo.locked = false;
            p.metadata.locked = false;
        });
        return list;
    }

    let posts = prepareStage3Posts();
    let currentIndex = 0;
    let postEvaluated = false;
    let stageEntered = false;
    let isPaused = false;
    let guideShownOnce = false;
    let guideSlideIdx = 0;
    let markedPartsByPost = posts.map(() => []);
    let totalPostScores = [];
    let postReviewRecords = [];
    let privasiHp = 100;
    let monHp = 100;
    let waterCount = 0;
    let wrongHits = 0;
    let isTemuankuMinimized = false;
    let isTemuankuFloating = false;
    let temuankuPos = { left: 0, top: 0 };

    function totalEditableAllPosts() {
        return posts.reduce((sum, p) => sum + INSPECTABLE_KEYS.filter((k) => !p[k].locked).length, 0);
    }

    function updateHudBars() {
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
        document.getElementById('stageProgressStep').textContent = `POSTINGAN ${currentIndex + 1} / ${posts.length}`;
    }

    let watcherJumpscareTimer = null;
    let watcherShakeTimer = null;

    function stopJumpscareAudio() {
        const jsAudio = document.getElementById('stage3JumpscareSfx');
        if (jsAudio) {
            jsAudio.pause();
            try { jsAudio.currentTime = 0; } catch (e) {}
        }
    }

    function clearWatcherJumpscare() {
        if (watcherJumpscareTimer) {
            clearTimeout(watcherJumpscareTimer);
            watcherJumpscareTimer = null;
        }
        if (watcherShakeTimer) {
            clearTimeout(watcherShakeTimer);
            watcherShakeTimer = null;
        }
        stopJumpscareAudio();
        const gameEl = document.getElementById('game');
        if (gameEl) gameEl.classList.remove('s3-jumpscare-shake');
        const overlay = document.getElementById('watcherJumpscare');
        if (overlay) {
            overlay.classList.remove('is-active');
            overlay.hidden = true;
        }
    }

    function triggerWatcherJumpscare() {
        const overlay = document.getElementById('watcherJumpscare');
        if (!overlay) return;

        clearWatcherJumpscare();
        overlay.hidden = false;
        void overlay.offsetWidth;
        overlay.classList.add('is-active');

        const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const gameEl = document.getElementById('game');
        if (gameEl && !prefersReducedMotion) {
            void gameEl.offsetWidth;
            gameEl.classList.add('s3-jumpscare-shake');
            watcherShakeTimer = setTimeout(() => {
                gameEl.classList.remove('s3-jumpscare-shake');
            }, 410);
        }

        const jsAudio = document.getElementById('stage3JumpscareSfx');
        if (!(window.Sfx && window.Sfx.isMuted())) {
            if (jsAudio) {
                jsAudio.volume = 0.42;
                try { jsAudio.currentTime = 0; } catch (e) {}
                jsAudio.play().catch(() => {});
            } else if (window.Sfx && typeof window.Sfx.play === 'function') {
                window.Sfx.play('ambientWhisper');
            }
        }

        watcherJumpscareTimer = setTimeout(() => {
            clearWatcherJumpscare();
        }, 3020);
    }

    function applyResult(correct, total) {
        const totalAll = Math.max(1, totalEditableAllPosts());
        const step = Math.round(100 / totalAll);
        const wrong = Math.max(0, total - correct);

        if (correct > 0) {
            waterCount = Math.min(totalAll, waterCount + correct);
            monHp = waterCount >= totalAll ? 0 : Math.max(0, monHp - correct * step);
        }
        if (wrong > 0) {
            privasiHp = Math.max(0, privasiHp - wrong * step);
            wrongHits = Math.min(5, wrongHits + wrong);
            const dangerTint = document.getElementById('dangerTint');
            if (dangerTint) dangerTint.style.setProperty('--danger', String(Math.min(0.85, wrongHits * 0.17)));
            triggerWatcherJumpscare();
        }
        updateHudBars();
    }

    function syncBgm(muted, paused) {
        const bgm = document.getElementById('stage3Bgm');
        if (!bgm || !stageEntered) return;
        if (muted) {
            bgm.pause();
            return;
        }
        bgm.volume = paused ? 0.14 : 0.36;
        bgm.play().catch(() => {});
    }

    window.onSfxStateChange = (muted) => {
        syncBgm(muted, isPaused);
        if (muted) stopJumpscareAudio();
    };
    window.onPauseStateChange = (paused) => {
        isPaused = paused;
        syncBgm(window.Sfx.isMuted(), isPaused);
        if (paused) stopJumpscareAudio();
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

    let dialogPages = [''];
    let dialogPageIdx = 0;
    let activeDialogMeta = { speaker: 'NAYA', portraitKey: '06_pegang_ponsel', moodOverride: undefined };

    function paginateDialogText(text, sayEl) {
        const raw = String(text || '').trim();
        if (!raw) return [''];

        if (!sayEl || !sayEl.isConnected || sayEl.clientWidth <= 40 || typeof document === 'undefined') {
            const words = raw.split(/\s+/).filter(Boolean);
            const fallback = [];
            let cur = '';
            words.forEach((w) => {
                const cand = cur ? `${cur} ${w}` : w;
                if (cand.length <= 155) {
                    cur = cand;
                } else {
                    if (cur) fallback.push(cur);
                    cur = w;
                }
            });
            if (cur) fallback.push(cur);
            return fallback.length ? fallback : [raw];
        }

        const cs = window.getComputedStyle(sayEl);
        const probe = document.createElement('p');
        probe.className = 'omori-say';
        probe.style.position = 'fixed';
        probe.style.left = '-9999px';
        probe.style.top = '0';
        probe.style.visibility = 'hidden';
        probe.style.pointerEvents = 'none';
        probe.style.margin = '0';
        probe.style.padding = '0';
        probe.style.width = `${sayEl.clientWidth}px`;
        probe.style.fontSize = cs.fontSize;
        probe.style.fontFamily = cs.fontFamily;
        probe.style.lineHeight = cs.lineHeight;
        probe.style.letterSpacing = cs.letterSpacing;
        probe.style.animation = 'none';
        document.body.appendChild(probe);

        const countLines = (wordList) => {
            if (!wordList.length) return 0;
            probe.innerHTML = '';
            wordList.forEach((w) => {
                const s = document.createElement('span');
                s.className = 'omori-word';
                s.textContent = w;
                probe.appendChild(s);
            });
            let lines = 0;
            let lastTop = null;
            Array.from(probe.children).forEach((el) => {
                const top = el.offsetTop;
                if (lastTop === null || Math.abs(top - lastTop) > 4) {
                    lines++;
                    lastTop = top;
                }
            });
            return lines;
        };

        try {
            const allWords = raw.split(/\s+/).filter(Boolean);
            if (countLines(allWords) <= 3) return [raw];

            const sentences = (raw.match(/[^.!?]+[.!?]+(?:\s+|$)|[^.!?]+$/g) || [raw])
                .map((s) => s.trim())
                .filter(Boolean);

            const pages = [];
            let curWords = [];

            sentences.forEach((sent) => {
                const sWords = sent.split(/\s+/).filter(Boolean);
                const cand = curWords.concat(sWords);
                if (countLines(cand) <= 3) {
                    curWords = cand;
                    return;
                }
                if (curWords.length > 0) {
                    pages.push(curWords.join(' '));
                    curWords = [];
                }
                if (countLines(sWords) <= 3) {
                    curWords = sWords;
                } else {
                    sWords.forEach((w) => {
                        const wCand = curWords.concat([w]);
                        if (countLines(wCand) <= 3 || curWords.length === 0) {
                            curWords = wCand;
                        } else {
                            pages.push(curWords.join(' '));
                            curWords = [w];
                        }
                    });
                }
            });

            if (curWords.length > 0) {
                pages.push(curWords.join(' '));
            }
            return pages.length ? pages : [raw];
        } finally {
            probe.remove();
        }
    }

    function speakCurrentDialogPage() {
        const { speaker, portraitKey, moodOverride } = activeDialogMeta;
        const meta = EMOTION_META[portraitKey] || EMOTION_META['06_pegang_ponsel'];
        const isMonster = speaker !== 'NAYA';
        const pageText = dialogPages[dialogPageIdx] || '';
        window.OmoriChat.speak(
            document.getElementById('say'),
            document.getElementById('chatSpeaker'),
            document.getElementById('chatCursor'),
            speaker,
            pageText,
            { voice: isMonster ? 'talkMonster' : 'talk', mood: moodOverride || meta.mood, speed: isMonster ? 26 : 20 }
        );
    }

    function sayInChat(speaker, text, portraitKey, moodOverride) {
        if (portraitKey) setNayaEmotion(portraitKey);
        activeDialogMeta = { speaker: speaker || 'NAYA', portraitKey, moodOverride };
        dialogPages = paginateDialogText(text, document.getElementById('say'));
        dialogPageIdx = 0;
        speakCurrentDialogPage();
    }

    window.onCustomFace = function (portraitKey, sayText) {
        sayInChat('NAYA', sayText || '', portraitKey);
    };

    function postFallbackSvg(postId, suffix) {
        const sid = `s3_${postId}_${suffix}`;
        if (postId === 1) {
            return `<svg class="s3-post-svg" viewBox="0 0 400 200" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
                <defs>
                    <linearGradient id="${sid}_sky" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#4e3d73"/>
                        <stop offset="56%" stop-color="#cf6f61"/>
                        <stop offset="100%" stop-color="#f2b969"/>
                    </linearGradient>
                    <linearGradient id="${sid}_sea" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#6b446e"/>
                        <stop offset="100%" stop-color="#22354f"/>
                    </linearGradient>
                </defs>
                <rect width="400" height="128" fill="url(#${sid}_sky)"/>
                <circle cx="290" cy="96" r="28" fill="#ffe18c" opacity="0.92"/>
                <rect y="122" width="400" height="44" fill="url(#${sid}_sea)"/>
                <path d="M0 160 Q140 152 400 164 L400 200 L0 200 Z" fill="#c79f6b"/>
                <path d="M35 200 L52 86 M52 86 Q24 74 8 92 M52 86 Q44 58 24 56 M52 86 Q74 64 90 82" stroke="#1e1429" stroke-width="5" stroke-linecap="round" fill="none"/>
            </svg>`;
        }
        if (postId === 2) {
            return `<svg class="s3-post-svg" viewBox="0 0 400 200" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
                <rect width="400" height="200" fill="#2e2736"/>
                <rect y="142" width="400" height="58" fill="#5e4632"/>
                <polygon points="105,54 255,34 315,68 165,88" fill="#d9b07e" stroke="#1d140e" stroke-width="3"/>
                <polygon points="105,54 165,88 165,172 105,138" fill="#b4834e" stroke="#1d140e" stroke-width="3"/>
                <polygon points="165,88 315,68 315,152 165,172" fill="#c9975e" stroke="#1d140e" stroke-width="3"/>
                <polygon points="196,96 292,84 292,134 196,146" fill="#f7f4ec" stroke="#2e251e" stroke-width="2"/>
            </svg>`;
        }
        return `<svg class="s3-post-svg" viewBox="0 0 400 200" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
            <rect width="400" height="200" fill="#2b211c"/>
            <rect y="64" width="400" height="136" fill="#6b482e"/>
            <rect x="196" y="60" width="142" height="114" rx="4" transform="rotate(-6 267 117)" fill="#f3ead6" stroke="#1d140e" stroke-width="3"/>
            <ellipse cx="118" cy="144" rx="52" ry="16" fill="#e6dfd1" stroke="#1d140e" stroke-width="2.5"/>
            <rect x="84" y="92" width="68" height="50" rx="10" fill="#f7f2e8" stroke="#1d140e" stroke-width="3"/>
            <ellipse cx="118" cy="96" rx="29" ry="7" fill="#4f2c19"/>
        </svg>`;
    }

    function redCircleSvgMarkup() {
        return `<svg class="s3-red-circle-svg" viewBox="0 0 240 64" preserveAspectRatio="none" aria-hidden="true">
            <path d="M12,10 C55,2 188,2 228,12 C239,20 238,47 224,55 C175,62 56,62 14,54 C2,45 3,18 16,9"
                  fill="none" stroke="#c92038" stroke-width="2.6" stroke-linecap="round"/>
        </svg>`;
    }

    const POST_PHOTO_THEMES = {
        1: 'Liburan Sore di Pantai',
        2: 'Unboxing Paket Baru',
        3: 'Belajar Sore di Kafe'
    };

    function buildIgPageMarkup(p, isSharp) {
        const fotoText = (p.id === 1 || p.id === 3)
            ? p.foto.previewText.replace(/\s*\(Aman\)/gi, '')
            : p.foto.previewText;
        const captionDisplay = p.caption.originalText || p.caption.text;
        const addDisplay = p.additionalInfo.originalText;
        const metaDisplay = p.metadata.originalText;
        const blurCls = (!isSharp && !postEvaluated) ? 's3-blur-target' : '';
        const marked = markedPartsByPost[currentIndex] || [];

        const getPartVisualState = (partKey) => {
            const field = p[partKey];
            const isMarked = marked.includes(partKey);
            const isCorrect = postEvaluated && isFieldCorrect(field);
            const isWrongMark = postEvaluated && !isCorrect && isMarked;
            const isMissedDanger = postEvaluated && !isCorrect && !isMarked;

            const markCls = (!postEvaluated && isMarked) ? 'is-marked-danger' : '';
            const evalCls = !postEvaluated
                ? ''
                : (isCorrect ? 'is-eval-correct' : (isWrongMark ? 'is-eval-wrong' : 'is-eval-missed'));
            const clickableCls = !postEvaluated ? 'is-clickable' : '';
            const interactiveAttrs = (isSharp || postEvaluated)
                ? ''
                : `role="button" tabindex="0" aria-pressed="${isMarked ? 'true' : 'false'}"`;

            let badgeHtml = `<span class="s3-mark-pill">Ditandai</span>`;
            if (postEvaluated) {
                if (isCorrect) {
                    badgeHtml = `<span class="s3-eval-badge is-ok">&#10003; Benar</span>`;
                } else if (isWrongMark) {
                    badgeHtml = `<span class="s3-eval-badge is-wrong">&#10005; Aman</span>`;
                } else if (isMissedDanger) {
                    badgeHtml = `<span class="s3-eval-badge is-missed">! Terlewat</span>`;
                }
            }
            return { markCls, evalCls, clickableCls, interactiveAttrs, badgeHtml };
        };

        const renderPartRow = (partKey, labelText, bodyText) => {
            const st = getPartVisualState(partKey);
            return `
                <div class="s3-field-row ${st.clickableCls} ${st.markCls} ${st.evalCls}" data-part-key="${partKey}" ${st.interactiveAttrs}>
                    ${redCircleSvgMarkup()}
                    <div class="s3-field-head">
                        <span class="s3-field-label">${labelText}</span>
                        ${st.badgeHtml}
                    </div>
                    <div class="${blurCls}">${bodyText}</div>
                </div>
            `;
        };

        const fotoState = getPartVisualState('foto');

        return `
            <article class="s3-ig-card">
                <div class="s3-ig-head">
                    <div class="s3-ig-user">
                        <img class="s3-ig-avatar" src="{{ asset('assets/potret/naya_stage_neutral.png') }}" alt="Avatar naya.imoet">
                        <div>
                            <div class="s3-ig-username">naya.imoet</div>
                            <div class="s3-ig-scenario">${POST_PHOTO_THEMES[p.id] || p.foto.title}</div>
                        </div>
                    </div>
                </div>

                <div class="s3-ig-photo-box ${fotoState.clickableCls} ${fotoState.markCls} ${fotoState.evalCls}" data-part-key="foto" ${fotoState.interactiveAttrs}>
                    ${redCircleSvgMarkup()}
                    <div class="s3-photo-status-slot">${fotoState.badgeHtml}</div>
                    <div class="s3-ig-photo-media ${blurCls}">
                        ${postFallbackSvg(p.id, isSharp ? 'sharp' : 'blur')}
                        <img src="/assets/posts/post${p.id}.png"
                             alt="${p.foto.title}"
                             onerror="this.remove();">
                        <div class="s3-photo-overlay-strip">
                            <span><strong>${p.foto.title}:</strong> ${fotoText}</span>
                        </div>
                    </div>
                </div>

                <div class="s3-ig-likes">
                    <span>&hearts; 128 suka</span>
                    <span style="font-size:11px;color:#5c5372">${currentIndex + 1} / ${posts.length}</span>
                </div>

                ${renderPartRow('caption', 'Caption', captionDisplay)}
                ${renderPartRow('additionalInfo', p.additionalInfo.label, addDisplay)}
                ${renderPartRow('metadata', p.metadata.label, metaDisplay)}
            </article>
        `;
    }

    function expectedDangerCount(post) {
        return INSPECTABLE_KEYS.filter((k) => !post[k].locked && post[k].expected !== 'keep').length;
    }

    function renderTemuanku() {
        const listEl = document.getElementById('temuankuList');
        const titleEl = document.getElementById('temuankuTitle');
        const closeBtn = document.getElementById('closeCaseBtn');
        if (!listEl) return;

        const p = posts[currentIndex];
        const marked = markedPartsByPost[currentIndex] || [];
        const dangerCount = expectedDangerCount(p);

        if (titleEl) {
            titleEl.textContent = isTemuankuMinimized
                ? `Temuanku (${marked.length}/${dangerCount})`
                : 'Temuanku';
        }

        const isLastPost = currentIndex >= posts.length - 1;
        if (closeBtn) {
            closeBtn.disabled = postEvaluated;
            closeBtn.textContent = isLastPost ? 'Selesai' : 'Postingan Berikutnya';
        }

        if (!postEvaluated) {
            const slotCount = Math.max(dangerCount, marked.length, 1);
            let html = '';
            for (let i = 0; i < slotCount; i++) {
                const key = marked[i];
                if (key) {
                    const label = PART_LABELS[key] || key;
                    html += `<li style="font-weight:700;color:#8e1b2f;"><span>${i + 1}. ${label}</span><span>&#9679;</span></li>`;
                } else {
                    html += `<li><span>${i + 1}. .....</span></li>`;
                }
            }
            listEl.innerHTML = html;
            return;
        }

        const rows = [];
        marked.forEach((key, idx) => {
            const field = p[key];
            const label = PART_LABELS[key] || key;
            if (isFieldCorrect(field)) {
                rows.push(`<li class="is-verdict-ok"><span>${idx + 1}. ${label}</span><span>&#10003;</span></li>`);
            } else {
                rows.push(`<li class="is-verdict-wrong"><span>${idx + 1}. ${label} (Aman)</span><span>&#10005;</span></li>`);
            }
        });

        INSPECTABLE_KEYS.forEach((key) => {
            const field = p[key];
            if (!field.locked && !marked.includes(key) && !isFieldCorrect(field)) {
                const label = PART_LABELS[key] || key;
                rows.push(`<li class="is-verdict-missed"><span>! ${label} (Terlewat)</span><span>!</span></li>`);
            }
        });

        if (rows.length === 0) {
            rows.push(`<li class="is-verdict-ok"><span>Tidak ada temuan (Aman)</span><span>&#10003;</span></li>`);
        }

        listEl.innerHTML = rows.join('');
    }

    function syncMarkedVisuals() {
        const marked = markedPartsByPost[currentIndex] || [];
        ['pageLayerBlur', 'pageLayerSharp'].forEach((layerId) => {
            const layer = document.getElementById(layerId);
            if (!layer) return;
            layer.querySelectorAll('[data-part-key]').forEach((row) => {
                const key = row.dataset.partKey;
                const isMarked = marked.includes(key);
                row.classList.toggle('is-marked-danger', isMarked);
                if (layerId === 'pageLayerBlur') {
                    row.setAttribute('aria-pressed', isMarked ? 'true' : 'false');
                }
            });
        });
        renderTemuanku();
    }

    function toggleMarkedPart(partKey) {
        if (postEvaluated || !INSPECTABLE_KEYS.includes(partKey)) return;
        const p = posts[currentIndex];
        const field = p[partKey];
        if (!field || field.locked) return;

        const marked = markedPartsByPost[currentIndex];
        const existingIdx = marked.indexOf(partKey);
        if (existingIdx >= 0) {
            marked.splice(existingIdx, 1);
            field.state = 'keep';
            window.Sfx.play('erase');
        } else {
            marked.push(partKey);
            field.state = field.expected !== 'keep' ? field.expected : 'delete';
            window.Sfx.play('scribble');
        }
        syncMarkedVisuals();
    }

    function syncActionButtons() {
        const actionsWrap = document.getElementById('matActions');
        const nextBtn = document.getElementById('nextPostBtn');
        const retryBtn = document.getElementById('retryBtn');
        const stage4Btn = document.getElementById('nextStageBtn');
        const isLast = currentIndex >= posts.length - 1;

        if (actionsWrap) {
            actionsWrap.hidden = !postEvaluated;
            actionsWrap.style.display = postEvaluated ? 'flex' : 'none';
        }
        if (nextBtn) {
            const showNext = postEvaluated && !isLast;
            nextBtn.hidden = !showNext;
            nextBtn.disabled = !showNext;
            nextBtn.style.display = showNext ? 'inline-flex' : 'none';
        }
        if (retryBtn) {
            const showEnd = postEvaluated && isLast;
            retryBtn.hidden = !showEnd;
            retryBtn.disabled = !showEnd;
            retryBtn.style.display = showEnd ? 'inline-flex' : 'none';
        }
        if (stage4Btn) {
            const showStage4 = postEvaluated && isLast;
            stage4Btn.hidden = !showStage4;
            stage4Btn.style.display = showStage4 ? 'inline-flex' : 'none';
        }
    }

    function goToNextPost(e) {
        if (e) {
            e.preventDefault();
            e.stopPropagation();
        }
        if (!postEvaluated || currentIndex >= posts.length - 1) return;
        window.Sfx.play('click');
        clearWatcherJumpscare();
        currentIndex++;
        postEvaluated = false;
        renderBookPage();
        updateHudBars();
        syncActionButtons();
        const themeTitle = POST_PHOTO_THEMES[posts[currentIndex].id] || posts[currentIndex].foto.title;
        window.StageUI.setFace('07_curiga', `Sekarang bantu aku periksa "${themeTitle}" dengan kaca pembesar, ya!`);
    }

    function buildConciseNayaFeedback(p, wrongItems, missedItems) {
        if (wrongItems.length === 0 && missedItems.length === 0) {
            return 'Tepat sekali, terima kasih sudah membantuku! Semua celah privasi di postingan ini berhasil ditemukan!';
        }
        const cleanReason = (txt) => String(txt || '')
            .replace(/\s*\((?:aman\s*&\s*)?terkunci\)/gi, '')
            .replace(/\s+dan terkunci/gi, '');
        const notes = [];
        missedItems.forEach((key) => {
            notes.push(`${PART_LABELS[key]} terlewat: ${cleanReason(p[key].reason)}`);
        });
        wrongItems.forEach((key) => {
            notes.push(`${PART_LABELS[key]} sebenarnya aman: ${cleanReason(p[key].reason)}`);
        });
        return notes.join(' ');
    }

    function evaluateCase() {
        if (postEvaluated) return;
        const p = posts[currentIndex];
        const marked = markedPartsByPost[currentIndex] || [];
        const editable = INSPECTABLE_KEYS.filter((k) => !p[k].locked);

        let correctCount = 0;
        const wrongItems = [];
        const missedItems = [];

        editable.forEach((key) => {
            if (isFieldCorrect(p[key])) {
                correctCount++;
            } else if (marked.includes(key)) {
                wrongItems.push(key);
            } else {
                missedItems.push(key);
            }
        });

        const postScore = Math.round((correctCount / Math.max(1, editable.length)) * 100);
        totalPostScores[currentIndex] = postScore;
        const avgStageScore = Math.round(totalPostScores.reduce((a, b) => a + b, 0) / posts.length);

        const curPostItems = editable.map((key) => {
            const field = p[key];
            const label = PART_LABELS[key] || key;
            const isMarked = marked.includes(key);
            const isDanger = field.expected !== 'keep';
            const ok = isFieldCorrect(field);
            let title;
            let detail;
            if (ok && isDanger) {
                title = `[Postingan ${currentIndex + 1}] Tepat Tandai: ${label}`;
                detail = `Pilihan: Ditandai berbahaya. ${field.reason}`;
            } else if (ok && !isDanger) {
                title = `[Postingan ${currentIndex + 1}] Tepat Biarkan Aman: ${label}`;
                detail = `Pilihan: Tidak ditandai (Aman). ${field.reason}`;
            } else if (!ok && !isDanger) {
                title = `[Postingan ${currentIndex + 1}] Salah Tandai: ${label}`;
                detail = `Pilihan: Ditandai berbahaya, padahal aman. ${field.reason}`;
            } else {
                title = `[Postingan ${currentIndex + 1}] Terlewat: ${label}`;
                detail = `Pilihan: Tidak ditandai. ${field.reason}`;
            }
            return { ok, title, detail };
        });
        postReviewRecords[currentIndex] = curPostItems;

        const allStage3Items = [];
        postReviewRecords.forEach((list) => {
            if (Array.isArray(list)) allStage3Items.push(...list);
        });
        const answeredPosts = totalPostScores.filter((v) => typeof v === 'number').length;
        window.MiniGame.saveStageReview(3, {
            stageTitle: 'Stage 3: Mata Pengintai (3 Postingan)',
            score: avgStageScore,
            summary: `Skor rata-rata Stage 3 dari ${answeredPosts}/${posts.length} postingan adalah ${avgStageScore}/100.`,
            items: allStage3Items
        });

        window.MiniGame.saveStageScore(3, avgStageScore);

        postEvaluated = true;
        applyResult(correctCount, editable.length);
        renderBookPage();
        syncActionButtons();

        const isPerfectPost = wrongItems.length === 0 && missedItems.length === 0;
        window.StageUI.pulse(isPerfectPost ? 'good' : 'bad');
        window.Sfx.play(isPerfectPost ? 'good' : 'bad');

        const feedbackText = buildConciseNayaFeedback(p, wrongItems, missedItems);
        const isLast = currentIndex >= posts.length - 1;

        if (isLast) {
            const bgm = document.getElementById('stage3Bgm');
            if (bgm) bgm.pause();
            window.StageUI.reactMonster(avgStageScore / 100);
            const monEmo = document.getElementById('monEmotion');
            if (monEmo) {
                monEmo.textContent = avgStageScore >= 100 ? 'LENYAP' : (avgStageScore >= 60 ? 'MELEMAH' : 'MERAJALELA');
            }
            const finalFace = avgStageScore >= 100 ? '11_lega' : (avgStageScore >= 60 ? '12_melawan' : '02_menangis_kilas_balik');
            const summaryPrefix = avgStageScore >= 100
                ? 'Kasus Stage 3 tuntas sempurna!'
                : `Skor Stage 3: ${avgStageScore}/100.`;
            window.StageUI.setFace(finalFace, `${feedbackText} ${summaryPrefix}`);
        } else {
            const faceKey = isPerfectPost ? '11_lega' : (wrongHits >= 2 ? '02_menangis_kilas_balik' : '04_cemas');
            window.StageUI.setFace(faceKey, feedbackText);
        }
    }

    function clampTemuankuPosition() {
        const panel = document.getElementById('temuankuPanel');
        if (!panel || !isTemuankuFloating) return;
        const rect = panel.getBoundingClientRect();
        const maxLeft = Math.max(8, window.innerWidth - rect.width - 8);
        const maxTop = Math.max(8, window.innerHeight - rect.height - 8);
        temuankuPos.left = Math.max(8, Math.min(maxLeft, temuankuPos.left));
        temuankuPos.top = Math.max(8, Math.min(maxTop, temuankuPos.top));
        panel.style.left = `${temuankuPos.left}px`;
        panel.style.top = `${temuankuPos.top}px`;
    }

    function resetTemuankuDock() {
        const panel = document.getElementById('temuankuPanel');
        const minBtn = document.getElementById('temuankuMinBtn');
        isTemuankuFloating = false;
        isTemuankuMinimized = false;
        if (panel) {
            panel.classList.remove('is-floating', 'is-dragging', 'is-minimized');
            panel.style.left = '';
            panel.style.top = '';
            panel.style.width = '';
        }
        if (minBtn) {
            minBtn.innerHTML = '&ndash;';
            minBtn.title = 'Kecilkan catatan';
            minBtn.setAttribute('aria-label', 'Kecilkan catatan');
        }
        renderTemuanku();
    }

    function initTemuankuControls() {
        const panel = document.getElementById('temuankuPanel');
        const handle = document.getElementById('temuankuHandle');
        const minBtn = document.getElementById('temuankuMinBtn');
        const closeBtn = document.getElementById('closeCaseBtn');
        if (!panel || !handle || !minBtn || !closeBtn) return;

        minBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            window.Sfx.play('click');
            isTemuankuMinimized = !isTemuankuMinimized;
            panel.classList.toggle('is-minimized', isTemuankuMinimized);
            minBtn.innerHTML = isTemuankuMinimized ? '+' : '&ndash;';
            minBtn.title = isTemuankuMinimized ? 'Buka catatan' : 'Kecilkan catatan';
            minBtn.setAttribute('aria-label', minBtn.title);
            renderTemuanku();
            clampTemuankuPosition();
        });

        let dragging = false;
        let offsetX = 0;
        let offsetY = 0;

        handle.addEventListener('pointerdown', (e) => {
            if (e.target.closest('button')) return;
            const rect = panel.getBoundingClientRect();
            if (!isTemuankuFloating) {
                isTemuankuFloating = true;
                temuankuPos.left = rect.left;
                temuankuPos.top = rect.top;
                panel.style.width = `${isTemuankuMinimized ? 236 : rect.width}px`;
                panel.classList.add('is-floating');
                clampTemuankuPosition();
            }
            dragging = true;
            offsetX = e.clientX - temuankuPos.left;
            offsetY = e.clientY - temuankuPos.top;
            panel.classList.add('is-dragging');
            handle.setPointerCapture(e.pointerId);
            e.preventDefault();
        });

        handle.addEventListener('pointermove', (e) => {
            if (!dragging) return;
            temuankuPos.left = e.clientX - offsetX;
            temuankuPos.top = e.clientY - offsetY;
            clampTemuankuPosition();
        });

        const endDrag = (e) => {
            if (!dragging) return;
            dragging = false;
            panel.classList.remove('is-dragging');
            if (e.pointerId !== undefined && handle.hasPointerCapture(e.pointerId)) {
                handle.releasePointerCapture(e.pointerId);
            }
        };

        handle.addEventListener('pointerup', endDrag);
        handle.addEventListener('pointercancel', endDrag);
        window.addEventListener('resize', clampTemuankuPosition);

        closeBtn.addEventListener('click', () => {
            window.Sfx.play('click');
            evaluateCase();
        });
    }

    function resetStage3() {
        posts = prepareStage3Posts();
        currentIndex = 0;
        postEvaluated = false;
        markedPartsByPost = posts.map(() => []);
        totalPostScores = [];
        postReviewRecords = [];
        privasiHp = 100;
        monHp = 100;
        waterCount = 0;
        wrongHits = 0;
        const dangerTint = document.getElementById('dangerTint');
        if (dangerTint) dangerTint.style.setProperty('--danger', '0');
        clearWatcherJumpscare();
        const monEmo = document.getElementById('monEmotion');
        if (monEmo) monEmo.textContent = 'MENGINTAI';
        window.StageUI.resetMonster();
        resetTemuankuDock();
        renderBookPage();
        updateHudBars();
        syncActionButtons();
        syncBgm(window.Sfx.isMuted(), isPaused);
        window.StageUI.setFace('07_curiga', 'Yuk, bantu aku periksa ulang semua postinganku!');
    }

    window.onStageReset = resetStage3;

    function applyLensSize(lensKey) {
        currentLensKey = Object.prototype.hasOwnProperty.call(LENS_RADII, lensKey) ? lensKey : 'small';
        const radius = LENS_RADII[currentLensKey];
        const vp = document.getElementById('pageViewport');
        if (vp) vp.style.setProperty('--lens-r', `${radius}px`);

        document.querySelectorAll('.s3-lens-option').forEach((btn) => {
            const active = btn.dataset.lensSize === currentLensKey;
            btn.classList.toggle('is-active', active);
            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
        });
    }

    function renderBookPage() {
        const p = posts[currentIndex];
        document.getElementById('stageProgressStep').textContent = `POSTINGAN ${currentIndex + 1} / ${posts.length}`;
        document.getElementById('pageLayerBlur').innerHTML = buildIgPageMarkup(p, false);
        document.getElementById('pageLayerSharp').innerHTML = buildIgPageMarkup(p, true);
        renderTemuanku();

        const vp = document.getElementById('pageViewport');
        if (vp) {
            vp.style.setProperty('--lens-r', `${LENS_RADII[currentLensKey]}px`);
            vp.classList.toggle('is-unlocked', postEvaluated);
            if (postEvaluated) vp.classList.remove('lens-active');
        }
    }

    let lastPointerDragDist = 0;

    function initMagnifierPointer() {
        const vp = document.getElementById('pageViewport');
        if (!vp) return;
        let downX = 0;
        let downY = 0;
        let isPointerDown = false;

        const moveLens = (e) => {
            if (postEvaluated) return;
            const rect = vp.getBoundingClientRect();
            const x = Math.max(0, Math.min(rect.width, e.clientX - rect.left));
            const y = Math.max(0, Math.min(rect.height, e.clientY - rect.top));
            vp.style.setProperty('--lens-x', `${x.toFixed(1)}px`);
            vp.style.setProperty('--lens-y', `${y.toFixed(1)}px`);
            vp.classList.add('lens-active');
        };

        vp.addEventListener('pointerenter', moveLens);
        vp.addEventListener('pointerdown', (e) => {
            isPointerDown = true;
            downX = e.clientX;
            downY = e.clientY;
            lastPointerDragDist = 0;
            moveLens(e);
        });
        vp.addEventListener('pointermove', (e) => {
            if (isPointerDown) {
                lastPointerDragDist = Math.max(lastPointerDragDist, Math.hypot(e.clientX - downX, e.clientY - downY));
            }
            moveLens(e);
        });
        vp.addEventListener('pointerup', () => { isPointerDown = false; });
        vp.addEventListener('pointerleave', () => { isPointerDown = false; vp.classList.remove('lens-active'); });
        vp.addEventListener('pointercancel', () => { isPointerDown = false; vp.classList.remove('lens-active'); });
    }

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
            window.StageUI.setFace('07_curiga', 'Tolong bantu aku tandai semua bagian yang bisa dipakai orang asing untuk mencariku!');
        }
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
                if (!guideShownOnce) openGuideModal();
            }, 1080);
        } else if (!guideShownOnce) {
            openGuideModal();
        }
    };

    const monsterTaunts = [
        'Bayanganku makin mendekat... dan aku membaca setiap celah di layarmu.',
        'Koordinat, jam pulang, alamat rumah... semua terpampang jelas di balik lensamu.',
        'Satu saja yang terlewat, aku sudah tahu di mana kamu berada.'
    ];
    let monsterTauntIdx = 0;

    const nayaCheeringLines = [
        'Aku butuh ketelitianmu sekarang. Bantu aku periksa pelan-pelan di bawah lensa, ya!',
        'Jangan biarkan Mata Pengintai menemukan alamat atau jadwalku!'
    ];
    let nayaCheerIdx = 0;

    document.addEventListener('DOMContentLoaded', () => {
        const playStageEl = document.getElementById('play');
        if (playStageEl) playStageEl.classList.add('s3-desk-stage');
        clearWatcherJumpscare();
        renderBookPage();
        applyLensSize(currentLensKey);
        updateHudBars();
        syncActionButtons();
        initMagnifierPointer();
        initTemuankuControls();
        setNayaEmotion('06_pegang_ponsel');

        document.querySelectorAll('.s3-lens-option').forEach((btn) => {
            btn.addEventListener('click', () => {
                window.Sfx.play('click');
                applyLensSize(btn.dataset.lensSize);
            });
        });

        const nayaCard = document.getElementById('nayaCard');
        if (nayaCard) {
            nayaCard.onclick = () => {
                window.Sfx.play('click');
                const line = nayaCheeringLines[nayaCheerIdx % nayaCheeringLines.length];
                nayaCheerIdx++;
                window.StageUI.setFace('12_melawan', line);
            };
        }

        const triggerMonsterWhisper = () => {
            window.Sfx.play('ambientWhisper');
            const line = monsterTaunts[monsterTauntIdx % monsterTaunts.length];
            monsterTauntIdx++;
            sayInChat('MATA PENGINTAI', line, null, 'afraid');
        };
        const monCard = document.getElementById('monsterCard');
        const monSprite = document.getElementById('mon');
        if (monCard) monCard.onclick = triggerMonsterWhisper;
        if (monSprite) monSprite.onclick = triggerMonsterWhisper;

        const nextPostBtn = document.getElementById('nextPostBtn');
        if (nextPostBtn) {
            nextPostBtn.addEventListener('click', goToNextPost);
        }

        document.getElementById('retryBtn').onclick = () => {
            window.Sfx.play('click');
            resetStage3();
        };

        document.getElementById('pageLayerBlur').addEventListener('click', (e) => {
            if (lastPointerDragDist > 12) return;
            const row = e.target.closest('[data-part-key]');
            if (row) toggleMarkedPart(row.dataset.partKey);
        });

        document.getElementById('pageLayerBlur').addEventListener('keydown', (e) => {
            if (e.key !== 'Enter' && e.key !== ' ') return;
            const row = e.target.closest('[data-part-key]');
            if (row) {
                e.preventDefault();
                toggleMarkedPart(row.dataset.partKey);
            }
        });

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
            if (dialogPageIdx < dialogPages.length - 1) {
                window.Sfx.play('click');
                dialogPageIdx++;
                speakCurrentDialogPage();
            }
        };
    });
</script>
@endsection
