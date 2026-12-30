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

        /* Kedipan bayangan halus saat pergantian monster */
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

        /* Topbar ikon konsisten dengan Stage 1 & 2 */
        .welcome-topbar {
            position: fixed;
            top: 20px;
            left: 24px;
            z-index: 22;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Kabut malam bergerak tipis di bagian bawah kiri-kanan */
        .mist-layer {
            position: fixed;
            inset: auto -15% 0 -15%;
            height: 44%;
            pointer-events: none;
            z-index: 2;
            background:
                radial-gradient(ellipse 38% 55% at 18% 82%, rgba(125, 110, 175, 0.14), transparent 70%),
                radial-gradient(ellipse 36% 52% at 82% 80%, rgba(125, 110, 175, 0.14), transparent 70%),
                radial-gradient(ellipse 45% 40% at 50% 95%, rgba(192, 64, 90, 0.08), transparent 75%);
            animation: mistDrift 14s ease-in-out infinite alternate;
        }

        @keyframes mistDrift {
            0%   { transform: translateX(-2.5%) translateY(0px); opacity: 0.75; }
            50%  { transform: translateX(2.5%) translateY(-8px); opacity: 1; }
            100% { transform: translateX(-1.5%) translateY(3px); opacity: 0.8; }
        }

        /* Panggung tengah: 4 monster berjajar melengkung di kabut belakang Naya */
        .center-stage {
            position: absolute;
            left: 50%;
            top: 51%;
            transform: translate(-50%, -50%);
            width: min(1040px, 95vw);
            height: clamp(300px, 46vh, 430px);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: clamp(14px, 2.2vw, 26px);
            pointer-events: none;
        }

        .hero-anchor {
            position: relative;
            order: 3;
            flex: 0 0 auto;
            height: 80%;
            margin-top: 26px;
            z-index: 4;
            pointer-events: auto;
        }

        /* Naya berdiri di tengah panggung dengan animasi cemas/napas bergetar halus */
        #hero {
            position: relative;
            left: auto;
            right: auto;
            bottom: auto;
            height: 100%;
            width: auto;
            display: block;
            pointer-events: auto;
            cursor: pointer;
            image-rendering: pixelated;
            filter: drop-shadow(0 8px 18px rgba(0, 0, 0, 0.96));
            animation: nayaTraumaIdle 4.4s ease-in-out infinite;
            transition: opacity 0.35s ease, filter 0.45s ease;
        }

        @keyframes nayaTraumaIdle {
            0%, 100% { transform: translateY(0px) translateX(0px) scale(1); }
            24%      { transform: translateY(-2px) translateX(0px) scale(1.01); }
            26%      { transform: translateY(-2px) translateX(-1.5px) scale(1.01); }
            28%      { transform: translateY(-2px) translateX(1.5px) scale(1.01); }
            30%      { transform: translateY(-2px) translateX(0px) scale(1.01); }
            55%      { transform: translateY(-4px) translateX(0px) scale(1.015); }
            80%      { transform: translateY(-1px) translateX(0px) scale(1.005); }
        }

        #hero.pose-swap {
            animation: nayaSwap 0.38s steps(3);
        }

        @keyframes nayaSwap {
            0% { opacity: 0.45; transform: scale(0.98); filter: brightness(0.65); }
            60% { opacity: 0.9; transform: scale(1.01); filter: brightness(1.15); }
            100% { opacity: 1; transform: scale(1); filter: brightness(1); }
        }

        /* Pendar cahaya lentera / layar ponsel Naya */
        .prop-glow {
            position: absolute;
            left: 50%;
            top: 54%;
            transform: translate(-50%, -50%);
            width: 250px;
            height: 250px;
            border-radius: 50%;
            pointer-events: none;
            z-index: 3;
            background: radial-gradient(circle, rgba(255, 200, 110, 0.28) 0%, rgba(255, 165, 75, 0.08) 45%, transparent 72%);
            animation: glowPulse 3.2s ease-in-out infinite;
            transition: background .65s ease;
        }

        .prop-glow.phone-mode {
            background: radial-gradient(circle, rgba(140, 195, 255, 0.32) 0%, rgba(110, 165, 255, 0.09) 45%, transparent 72%);
        }

        .prop-glow.dim-mode {
            background: radial-gradient(circle, rgba(192, 64, 90, 0.18) 0%, transparent 65%);
        }

        @keyframes glowPulse {
            0%, 100% { transform: translate(-50%, -50%) scale(1); opacity: 0.85; }
            50% { transform: translate(-50%, -50%) scale(1.12); opacity: 1; }
        }

        /* 4 Monster berjejer simetris dengan jarak sama persis mengapit Naya di tengah */
        .monster-node {
            position: relative;
            flex: 0 1 auto;
            max-width: 19%;
            pointer-events: auto;
            cursor: pointer;
            z-index: 2;
        }

        .monster-node.slot-1 { order: 1; height: 64%; margin-top: 32px; animation: monsterFloatB 5.6s ease-in-out -1.6s infinite; }
        .monster-node.slot-0 { order: 2; height: 68%; margin-top: -28px; animation: monsterFloatA 4.8s ease-in-out infinite; }
        .monster-node.slot-2 { order: 4; height: 68%; margin-top: -28px; animation: monsterFloatB 5.1s ease-in-out -2.7s infinite; }
        .monster-node.slot-3 { order: 5; height: 64%; margin-top: 32px; animation: monsterFloatA 6.0s ease-in-out -2.1s infinite reverse; }

        .lurk-monster {
            display: block;
            height: 100%;
            width: auto;
            max-width: 100%;
            object-fit: contain;
            opacity: 0.52;
            filter: brightness(0.55) contrast(1.12) saturate(0.78) drop-shadow(0 0 16px rgba(0, 0, 0, 0.96));
            animation: monsterBreath 4.4s ease-in-out infinite;
            transition: opacity 0.65s cubic-bezier(0.22, 1, 0.36, 1), filter 0.65s cubic-bezier(0.22, 1, 0.36, 1), transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
        }

        @keyframes monsterBreath {
            0%, 100% { transform: scale(1); }
            50%      { transform: scale(1.03); }
        }

        .lurk-monster.is-pixel {
            image-rendering: pixelated;
        }

        .monster-node.is-focused {
            z-index: 3;
        }

        .monster-node.is-focused .lurk-monster {
            opacity: 0.78;
            filter: brightness(0.8) contrast(1.12) saturate(0.92) drop-shadow(0 0 18px rgba(255, 255, 255, 0.2));
        }

        .monster-node:hover {
            z-index: 5;
        }

        .monster-node:hover .lurk-monster {
            opacity: 0.94;
            filter: brightness(0.94) contrast(1.12) saturate(1) drop-shadow(0 0 18px rgba(255, 92, 124, 0.45));
        }

        .monster-tag {
            position: absolute;
            left: 50%;
            bottom: -16px;
            transform: translate(-50%, 6px) scale(0.92);
            white-space: nowrap;
            padding: 5px 11px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.06em;
            color: #ffffff;
            background: rgba(10, 8, 18, 0.94);
            border: 2px solid #e8e2f5;
            box-shadow: 0 0 0 2px #000, 0 8px 20px rgba(0, 0, 0, 0.9);
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.45s ease, transform 0.5s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .monster-tag.sketch-frame::before {
            inset: -2px;
            border-width: 2px;
            border-color: #e8e2f5;
        }

        .monster-tag-text {
            display: inline-block;
            text-shadow: 1px 1px 0 #000;
        }

        .monster-node.is-focused .monster-tag,
        .monster-node:hover .monster-tag {
            opacity: 1;
            transform: translate(-50%, 0) scale(1);
            animation: tagFloatBob 2.6s ease-in-out infinite;
        }

        .monster-node.is-focused .monster-tag-text,
        .monster-node:hover .monster-tag-text {
            animation: tagTextShimmer 2.2s ease-in-out infinite;
        }

        @keyframes tagFloatBob {
            0%, 100% { transform: translate(-50%, 0) scale(1); }
            50%      { transform: translate(-50%, -3px) scale(1.02); }
        }

        @keyframes tagTextShimmer {
            0%, 100% { color: #ffffff; text-shadow: 1px 1px 0 #000, 0 0 0 rgba(255, 122, 149, 0); }
            50%      { color: #ffe6ec; text-shadow: 1px 1px 0 #000, 0 0 8px rgba(255, 122, 149, 0.55); }
        }

        @keyframes monsterFloatA {
            0%, 100% { transform: translate3d(0px, 4px, 0) rotate(-1deg); }
            50%      { transform: translate3d(0px, -12px, 0) rotate(1.2deg); }
        }

        @keyframes monsterFloatB {
            0%, 100% { transform: translate3d(0px, 3px, 0) rotate(1deg); }
            50%      { transform: translate3d(0px, -11px, 0) rotate(-1.2deg); }
        }

        #page.title-mode {
            pointer-events: none;
            z-index: 5;
        }

        #page.title-mode .classic-title-top,
        #page.title-mode .classic-menu-bar {
            pointer-events: auto;
        }

        /* Opsi 3: Classic Indie Horror Title (Simetris Atas-Bawah, Animasi Hidup) */
        .classic-title-top {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 8px;
            padding-top: 2vh;
            animation: titleDropIn 0.65s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        @keyframes titleDropIn {
            from { opacity: 0; transform: translateY(-14px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .eyebrow {
            display: inline-block;
            width: fit-content;
            font-size: 11.5px;
            letter-spacing: 0.24em;
            text-transform: uppercase;
            color: #ff7a95;
            font-weight: 700;
            background: rgba(8, 6, 14, 0.85);
            padding: 4px 12px;
            border: 1px solid rgba(255, 86, 120, 0.55);
            text-shadow: 2px 2px 0 #000;
            animation: eyebrowPulse 3.2s ease-in-out infinite;
        }

        @keyframes eyebrowPulse {
            0%, 100% { border-color: rgba(255, 86, 120, 0.45); box-shadow: 0 0 0 rgba(255, 86, 120, 0); }
            50%      { border-color: rgba(255, 122, 149, 0.9); box-shadow: 0 0 12px rgba(255, 86, 120, 0.28); }
        }

        .hero-title {
            font-size: clamp(46px, 6vw, 76px);
            line-height: 0.95;
            letter-spacing: 0.06em;
            white-space: nowrap;
            color: #ffffff;
            margin: 2px 0 0;
            animation: titleFloat 5.5s ease-in-out infinite;
            text-shadow:
                -3px -3px 0 #05040a,
                 3px -3px 0 #05040a,
                -3px  3px 0 #05040a,
                 3px  3px 0 #05040a,
                 0px  6px 0 #05040a,
                 6px  6px 0 #05040a,
                 0 0 28px rgba(0, 0, 0, 0.95);
        }

        @keyframes titleFloat {
            0%, 100% { transform: translateY(0px); }
            50%      { transform: translateY(-4px); }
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
            font-size: 14.5px;
            color: #e6e0f5;
            line-height: 1.5;
            max-width: 540px;
            margin: 0;
            text-shadow: 1px 2px 6px #000;
        }

        /* Bar Menu Horizontal Klasik di Bawah-Tengah (Animasi Responsif & Hidup) */
        .classic-menu-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 10px 14px;
            background: rgba(10, 8, 18, 0.92);
            border: 2px solid #e8e2f5;
            box-shadow: 0 0 0 2px #000, 0 12px 28px rgba(0, 0, 0, 0.92);
            animation: menuBarRise 0.6s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        @keyframes menuBarRise {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .classic-menu-bar button {
            position: relative;
            overflow: hidden;
            transition: transform 0.18s cubic-bezier(0.22, 1, 0.36, 1),
                        background 0.2s ease,
                        border-color 0.2s ease,
                        box-shadow 0.2s ease,
                        color 0.2s ease;
        }

        .classic-menu-bar button::after {
            content: '';
            position: absolute;
            top: 0;
            left: -120%;
            width: 55%;
            height: 100%;
            background: linear-gradient(105deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.45s ease;
            pointer-events: none;
        }

        .classic-menu-bar button:hover::after {
            left: 140%;
        }

        .classic-menu-bar button:active {
            transform: translateY(1px) scale(0.97) !important;
        }

        .btn-enter {
            padding: 11px 20px;
            font-size: 16px;
            background: #61192e;
            border: 2px solid #ff5c7c;
            color: #fff;
            letter-spacing: 0.05em;
            box-shadow: 0 0 0 2px #000, 0 0 14px rgba(255, 92, 124, 0.25);
            animation: enterGlowPulse 2.6s ease-in-out infinite;
        }

        @keyframes enterGlowPulse {
            0%, 100% { box-shadow: 0 0 0 2px #000, 0 0 10px rgba(255, 92, 124, 0.22); }
            50%      { box-shadow: 0 0 0 2px #000, 0 0 22px rgba(255, 92, 124, 0.55); }
        }

        .btn-enter .btn-arrow {
            display: inline-block;
            margin-left: 6px;
            transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .btn-enter:hover {
            background: #872340;
            border-color: #ff9eb1;
            transform: translateY(-3px);
            box-shadow: 0 0 0 2px #000, 0 5px 0 #000, 0 0 24px rgba(255, 92, 124, 0.6);
        }

        .btn-enter:hover .btn-arrow {
            transform: translateX(5px);
        }

        .sub-btn {
            background: rgba(24, 19, 40, 0.95);
            border: 2px solid #58507a;
            padding: 10px 14px;
            font-size: 14px;
            color: #ebe7f7;
            justify-content: center;
            box-shadow: 0 0 0 2px #000;
        }

        .sub-btn:hover {
            border-color: #ffffff;
            color: #ffffff;
            background: #2f2752;
            transform: translateY(-3px);
            box-shadow: 0 0 0 2px #000, 0 5px 0 #000;
        }

        /* Sub-halaman gaya buku catatan */
        .notebook-modal {
            width: min(680px, 94vw);
            max-height: 86vh;
        }

        .notebook-modal .book-pages {
            background: #ece7dc;
            color: #16161d;
            border: 2px solid #0b0812;
            border-radius: 6px;
            padding: 20px 22px;
            max-height: 78vh;
            overflow-y: auto;
        }

        .notebook-modal h2 {
            margin: 0 0 6px;
            color: #16161d;
        }

        .notebook-modal .muted {
            color: #544e68;
        }

        .notebook-modal .stage-link {
            background: #f8f5ee;
            border: 2px solid #16161d;
            color: #16161d;
            box-shadow: 3px 3px 0 #16161d;
        }

        .notebook-modal .stage-link:hover {
            background: #fff;
            transform: translate(-1px, -1px);
            box-shadow: 4px 4px 0 #61192e;
            border-color: #61192e;
        }

        .notebook-modal .stage-link .muted {
            color: #61192e;
            font-weight: 700;
        }

        /* Pilih Stage Labirin bergaya Start Page */
        .stage-select-wrap {
            width: min(860px, 94vw);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 16px;
            z-index: 5;
        }

        .stage-select-header {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 8px;
            animation: titleDropIn 0.55s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .stage-select-title {
            font-size: clamp(30px, 4.8vw, 48px);
            line-height: 1.02;
            letter-spacing: 0.04em;
            color: #ffffff;
            margin: 2px 0 0;
            text-shadow:
                -3px -3px 0 #05040a,
                 3px -3px 0 #05040a,
                -3px  3px 0 #05040a,
                 3px  3px 0 #05040a,
                 0px  5px 0 #05040a,
                 5px  5px 0 #05040a,
                 0 0 24px rgba(0, 0, 0, 0.95);
            animation: titleFloat 5.5s ease-in-out infinite;
        }

        .stage-select-panel {
            width: 100%;
            padding: 18px;
            background: rgba(10, 8, 18, 0.92);
            border: 2px solid #e8e2f5;
            box-shadow: 0 0 0 2px #000, 0 14px 34px rgba(0, 0, 0, 0.94);
            display: flex;
            flex-direction: column;
            gap: 14px;
            animation: menuBarRise 0.55s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .stage-select-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            width: 100%;
        }

        .stage-select-card {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 16px;
            text-align: left;
            background: rgba(24, 19, 40, 0.95);
            border: 2px solid #58507a;
            color: #ebe7f7;
            box-shadow: 0 0 0 2px #000;
            text-decoration: none;
            transition: transform 0.18s cubic-bezier(0.22, 1, 0.36, 1),
                        background-color 0.2s ease,
                        border-color 0.2s ease,
                        box-shadow 0.2s ease,
                        color 0.2s ease;
        }

        .stage-select-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: -120%;
            width: 55%;
            height: 100%;
            background: linear-gradient(105deg, transparent, rgba(255, 255, 255, 0.14), transparent);
            transition: left 0.48s ease;
            pointer-events: none;
        }

        .stage-select-card:hover::after,
        .stage-select-card:focus-visible::after {
            left: 140%;
        }

        .stage-select-card:hover,
        .stage-select-card:focus-visible {
            background: #3a1424;
            border-color: #ff7a95;
            color: #ffffff;
            transform: translateY(-3px);
            box-shadow: 0 0 0 2px #000, 0 5px 0 #000, 0 0 22px rgba(255, 92, 124, 0.35);
            outline: none;
        }

        .stage-select-card:active {
            transform: translateY(1px) scale(0.98);
            box-shadow: 0 0 0 2px #000, 0 1px 0 #000;
        }

        .stage-thumb {
            width: 64px;
            height: 64px;
            flex: 0 0 auto;
            display: grid;
            place-items: center;
            background: #120e1e;
            border: 2px solid #58507a;
            box-shadow: 0 0 0 2px #000;
            padding: 4px;
            transition: background-color 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
        }

        .stage-thumb img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            image-rendering: pixelated;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.9));
        }

        .stage-select-card:hover .stage-thumb,
        .stage-select-card:focus-visible .stage-thumb {
            background: #61192e;
            border-color: #ff9eb1;
            transform: scale(1.05);
        }

        .stage-card-info {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .stage-card-meta {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .stage-num-pill {
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #ff9eb1;
            background: rgba(8, 6, 14, 0.88);
            padding: 2px 7px;
            border: 1px solid rgba(255, 86, 120, 0.55);
        }

        .stage-mon-name {
            font-size: 12px;
            font-weight: 700;
            color: #aeb4cc;
            letter-spacing: 0.04em;
        }

        .stage-select-card:hover .stage-mon-name,
        .stage-select-card:focus-visible .stage-mon-name {
            color: #ffe6ec;
        }

        .stage-card-title {
            font-size: 17px;
            font-weight: 700;
            line-height: 1.2;
            color: #ffffff;
            text-shadow: 2px 2px 0 #000;
        }

        .stage-card-go {
            font-size: 12px;
            font-weight: 700;
            color: #ff7a95;
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 2px;
        }

        .stage-card-go .btn-arrow {
            display: inline-block;
            transition: transform 0.2s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .stage-select-card:hover .stage-card-go .btn-arrow,
        .stage-select-card:focus-visible .stage-card-go .btn-arrow {
            transform: translateX(5px);
            color: #ffffff;
        }

        .stage-select-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding-top: 12px;
            border-top: 1px solid rgba(174, 180, 204, 0.2);
        }

        .stage-select-hint {
            font-size: 12.5px;
            color: #9e97b8;
        }

        @media (max-width: 720px) {
            .stage-select-panel {
                padding: 14px;
            }

            .stage-select-grid {
                grid-template-columns: 1fr;
            }

            .stage-select-footer {
                flex-direction: column-reverse;
                align-items: stretch;
                text-align: center;
            }
        }

        /* Prolog / Story Sinematik bergaya Undertale Intro */
        #game.story-cinema-mode {
            background: #000000;
        }

        #game.story-cinema-mode #bg,
        #game.story-cinema-mode #bgArsiranLayer,
        #game.story-cinema-mode .omori-dark-vignette,
        #game.story-cinema-mode .mist-layer,
        #game.story-cinema-mode #fx,
        #game.story-cinema-mode #emberCanvas {
            opacity: 0;
            transition: opacity 0.65s ease;
        }

        /* Semi-VHS global overlay saat mode prolog/storyboard aktif */
        .vhs-cinema-overlay {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 18;
            opacity: 0;
            transition: opacity 0.45s ease;
            overflow: hidden;
            background:
                radial-gradient(ellipse at 50% 48%, transparent 46%, rgba(4, 2, 10, 0.72) 100%),
                repeating-linear-gradient(
                    to bottom,
                    rgba(0, 0, 0, 0) 0px,
                    rgba(0, 0, 0, 0) 2px,
                    rgba(255, 255, 255, 0.025) 3px,
                    rgba(0, 0, 0, 0.16) 4px
                );
        }

        #game.story-cinema-mode .vhs-cinema-overlay {
            opacity: 1;
        }

        .vhs-tracking-band {
            position: absolute;
            left: 0;
            right: 0;
            top: -12%;
            height: 44px;
            background: linear-gradient(
                180deg,
                rgba(255, 255, 255, 0) 0%,
                rgba(195, 225, 255, 0.06) 35%,
                rgba(255, 255, 255, 0.08) 50%,
                rgba(255, 130, 165, 0.05) 65%,
                rgba(255, 255, 255, 0) 100%
            );
            animation: vhsBandDrift 9s linear infinite;
        }

        @keyframes vhsBandDrift {
            0%   { transform: translateY(0vh); opacity: 0.45; }
            50%  { opacity: 0.85; }
            100% { transform: translateY(120vh); opacity: 0.4; }
        }

        .vhs-rec-dot {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #ff3b5c;
            box-shadow: 0 0 8px rgba(255, 59, 92, 0.85);
            animation: vhsRecBlink 1.2s steps(2, start) infinite;
        }

        @keyframes vhsRecBlink {
            0%, 49% { opacity: 1; }
            50%, 100% { opacity: 0.25; }
        }

        .ut-intro-wrap {
            width: min(680px, 92vw);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 16px;
            z-index: 6;
            padding: 12px 0;
        }

        .ut-vhs-osd-top {
            width: min(580px, 90vw);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: rgba(236, 228, 248, 0.78);
            text-shadow:
                -1px 0 rgba(90, 225, 255, 0.3),
                1px 0 rgba(255, 76, 114, 0.35),
                1px 1px 0 #000;
        }

        .ut-vhs-osd-left,
        .ut-vhs-osd-right {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .ut-frame {
            width: min(580px, 90vw);
            aspect-ratio: 16 / 10;
            background: #07050f;
            border: 3px solid #7d7392;
            box-shadow:
                0 0 0 3px #000,
                0 0 28px rgba(130, 96, 185, 0.16),
                inset 0 0 38px rgba(0, 0, 0, 0.92);
            overflow: hidden;
            position: relative;
        }

        .ut-scene {
            position: relative;
            width: 100%;
            height: 100%;
            opacity: 1;
            transition: opacity 0.55s ease;
            filter: contrast(1.06) brightness(0.96);
        }

        .ut-story-art {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            image-rendering: pixelated;
            transform: none;
            animation: none;
        }

        /* Bingkai viewfinder sudut kamera VHS di dalam frame panel */
        .ut-vhs-corners {
            position: absolute;
            inset: 10px;
            pointer-events: none;
            z-index: 9;
            opacity: 0.42;
            background:
                linear-gradient(#f2eafd, #f2eafd) top left / 14px 2px no-repeat,
                linear-gradient(#f2eafd, #f2eafd) top left / 2px 14px no-repeat,
                linear-gradient(#f2eafd, #f2eafd) top right / 14px 2px no-repeat,
                linear-gradient(#f2eafd, #f2eafd) top right / 2px 14px no-repeat,
                linear-gradient(#f2eafd, #f2eafd) bottom left / 14px 2px no-repeat,
                linear-gradient(#f2eafd, #f2eafd) bottom left / 2px 14px no-repeat,
                linear-gradient(#f2eafd, #f2eafd) bottom right / 14px 2px no-repeat,
                linear-gradient(#f2eafd, #f2eafd) bottom right / 2px 14px no-repeat;
        }

        .ut-vhs-stamp {
            position: absolute;
            right: 16px;
            bottom: 13px;
            z-index: 9;
            pointer-events: none;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.14em;
            color: rgba(255, 224, 174, 0.72);
            text-shadow:
                -1px 0 rgba(90, 225, 255, 0.28),
                1px 0 rgba(255, 76, 114, 0.3),
                1px 1px 0 #000;
        }

        .ut-vhs-switch-bar {
            position: absolute;
            left: 0;
            right: 0;
            top: -18%;
            height: 22%;
            z-index: 10;
            pointer-events: none;
            opacity: 0;
            background: linear-gradient(
                180deg,
                rgba(255, 255, 255, 0) 0%,
                rgba(130, 232, 255, 0.22) 32%,
                rgba(255, 255, 255, 0.34) 50%,
                rgba(255, 92, 132, 0.22) 68%,
                rgba(255, 255, 255, 0) 100%
            );
            animation: utVhsSweep 0.62s ease-out forwards;
        }

        @keyframes utVhsSweep {
            0%   { transform: translateY(0%); opacity: 0.88; }
            70%  { opacity: 0.45; }
            100% { transform: translateY(560%); opacity: 0; }
        }

        .ut-sprite {
            position: absolute;
            bottom: 6%;
            width: auto;
            height: 66%;
            image-rendering: pixelated;
            pointer-events: none;
            z-index: 4;
            filter: drop-shadow(0 6px 10px rgba(0, 0, 0, 0.92));
        }

        .ut-sprite.is-naya {
            z-index: 5;
        }

        .ut-sprite.is-bob {
            animation: utNayaBob 2.2s ease-in-out infinite;
        }

        .ut-sprite.is-shiver {
            animation: utNayaShiver 2.6s steps(2) infinite;
        }

        .ut-sprite.is-fall {
            bottom: auto;
            top: 16%;
            height: 64%;
            animation: utFloatFall 4.2s ease-in-out infinite alternate;
        }

        .ut-sprite.is-bully {
            z-index: 4;
            opacity: 0.94;
            filter: drop-shadow(0 4px 12px rgba(0, 0, 0, 0.98));
        }

        .ut-sprite.is-mon-shadow {
            z-index: 3;
            opacity: 0.44;
            filter: brightness(0.32) contrast(1.25) drop-shadow(0 0 12px rgba(0, 0, 0, 0.95));
            animation: monsterBreath 4.2s ease-in-out infinite;
        }

        @keyframes utNayaBob {
            0%, 100% { transform: translateX(-50%) translateY(0px); }
            50%      { transform: translateX(-50%) translateY(-4px); }
        }

        @keyframes utNayaShiver {
            0%, 100% { transform: translateX(-50%) translate(0px, 0px); }
            25%      { transform: translateX(-50%) translate(-1px, 1px); }
            50%      { transform: translateX(-50%) translate(1px, 0px); }
            75%      { transform: translateX(-50%) translate(0px, -1px); }
        }

        @keyframes utFloatFall {
            0%   { transform: translate(-50%, -6px) rotate(-3deg); }
            100% { transform: translate(-50%, 8px) rotate(3deg); }
        }

        .ut-whisper-ring {
            position: absolute;
            left: 38%;
            top: 44%;
            width: 36px;
            height: 36px;
            border: 2px solid rgba(164, 206, 255, 0.72);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            z-index: 3;
            animation: utRippleOut 2.2s ease-out infinite;
        }

        .ut-whisper-ring.delay-2 {
            animation-delay: 1.1s;
        }

        @keyframes utRippleOut {
            0%   { width: 28px; height: 28px; opacity: 0.85; }
            100% { width: 170px; height: 170px; opacity: 0; }
        }

        .ut-paper-scrap {
            position: absolute;
            width: 14px;
            height: 18px;
            background: #e6e0ec;
            border: 2px solid #2b253d;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.65);
            z-index: 3;
            opacity: 0.85;
            animation: utPaperDrift 3.8s ease-in-out infinite alternate;
        }

        @keyframes utPaperDrift {
            0%   { transform: translateY(0px) rotate(-14deg); }
            100% { transform: translateY(-10px) rotate(12deg); }
        }

        .ut-mini-lantern {
            position: absolute;
            left: 66%;
            top: 34%;
            width: 18px;
            height: 24px;
            background: #fff2b2;
            border: 3px solid #2a1e18;
            box-shadow: 0 0 18px rgba(255, 210, 118, 0.9), 0 0 42px rgba(255, 185, 84, 0.55);
            z-index: 4;
            animation: utLanternPulse 2.4s ease-in-out infinite;
        }

        @keyframes utLanternPulse {
            0%, 100% { transform: scale(1); opacity: 0.88; }
            50%      { transform: scale(1.1); opacity: 1; }
        }

        .ut-mote {
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(235, 228, 250, 0.78);
            z-index: 6;
            pointer-events: none;
            animation: utPaperDrift 3.2s ease-in-out infinite alternate;
        }

        .ut-scene.is-fading {
            opacity: 0;
        }

        .ut-scene::after {
            content: '';
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 8;
            background:
                radial-gradient(ellipse at 50% 48%, transparent 38%, rgba(8, 3, 1, 0.88) 100%),
                repeating-linear-gradient(
                    to bottom,
                    rgba(0, 0, 0, 0) 0px,
                    rgba(0, 0, 0, 0) 2px,
                    rgba(0, 0, 0, 0.24) 3px,
                    rgba(0, 0, 0, 0.24) 4px
                );
        }

        .ut-layer-bg {
            position: absolute;
            inset: -6%;
            width: 112%;
            height: 112%;
            object-fit: cover;
            image-rendering: pixelated;
            opacity: 0.72;
        }

        .ut-layer-hero {
            position: absolute;
            left: 50%;
            bottom: 4%;
            transform: translateX(-50%);
            height: 76%;
            width: auto;
            image-rendering: pixelated;
            z-index: 4;
            filter: drop-shadow(0 6px 12px rgba(0, 0, 0, 0.95));
        }

        .ut-layer-hero.is-left {
            left: 34%;
            height: 74%;
        }

        .ut-layer-mon {
            position: absolute;
            bottom: 8%;
            height: 62%;
            width: auto;
            image-rendering: pixelated;
            opacity: 0.78;
            z-index: 3;
            filter: contrast(1.25) brightness(0.76) drop-shadow(0 6px 14px rgba(0, 0, 0, 0.95));
        }

        .ut-layer-portrait {
            position: absolute;
            right: 8%;
            top: 14%;
            width: 92px;
            height: 92px;
            object-fit: cover;
            image-rendering: pixelated;
            border: 2px solid #f0b26a;
            box-shadow: 0 0 0 2px #000, 0 8px 18px rgba(0, 0, 0, 0.9);
            z-index: 5;
        }

        .ut-lantern-halo {
            position: absolute;
            left: 34%;
            top: 46%;
            transform: translate(-50%, -50%);
            width: 190px;
            height: 190px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 206, 118, 0.48) 0%, rgba(255, 160, 64, 0.14) 52%, transparent 74%);
            z-index: 2;
        }

        .ut-dialogue-box {
            width: min(580px, 90vw);
            min-height: 5.4em;
            cursor: pointer;
            text-align: left;
            padding: 12px 16px 14px;
            background: linear-gradient(180deg, rgba(14, 11, 22, 0.72), rgba(6, 5, 11, 0.88));
            border: 1.5px solid rgba(164, 152, 194, 0.3);
            box-shadow: 0 0 0 2px #000, inset 0 0 22px rgba(0, 0, 0, 0.65);
            position: relative;
        }

        .ut-dialogue-text {
            font-size: clamp(18px, 2.2vw, 22px);
            line-height: 1.72;
            letter-spacing: 0.04em;
            color: #ffffff;
            text-shadow:
                -1px 0 rgba(90, 225, 255, 0.24),
                1px 0 rgba(255, 76, 114, 0.28),
                2px 2px 0 #000;
            margin: 0;
        }

        .ut-dialogue-text.typing::after {
            content: '▌';
            margin-left: 3px;
            color: #f5b96b;
            opacity: 0.9;
            animation: vhsRecBlink 0.7s steps(2, start) infinite;
        }

        .ut-next-caret {
            position: absolute;
            right: 12px;
            bottom: 8px;
            font-size: 13px;
            color: #f5b96b;
            text-shadow: 0 0 8px rgba(245, 185, 107, 0.65);
            animation: utPromptBlink 1.1s ease-in-out infinite;
        }

        .ut-next-caret[hidden] {
            display: none;
        }

        .ut-footer-bar {
            width: min(580px, 90vw);
            display: flex;
            flex-direction: column;
            gap: 9px;
            padding-top: 2px;
        }

        .ut-vhs-progress {
            width: 100%;
            height: 3px;
            background: rgba(255, 255, 255, 0.12);
            overflow: hidden;
            box-shadow: 0 0 0 1px #000;
        }

        .ut-vhs-progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #ff6b8d, #f5b96b);
            box-shadow: 0 0 10px rgba(245, 185, 107, 0.55);
            transition: width 0.45s ease;
        }

        .ut-footer-row {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .ut-dots {
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .ut-dot {
            width: 8px;
            height: 8px;
            border: 1px solid #8a755c;
            background: transparent;
        }

        .ut-dot.is-active {
            background: #f5b96b;
            border-color: #f5b96b;
            box-shadow: 0 0 8px rgba(245, 185, 107, 0.65);
        }

        .ut-hint {
            font-size: 12px;
            color: #9e96ad;
            letter-spacing: 0.05em;
        }

        .ut-skip-btn {
            background: transparent;
            color: #c9c2d8;
            border: 1.5px solid #58507a;
            padding: 5px 12px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.06em;
            cursor: pointer;
            transition: border-color 0.15s ease, color 0.15s ease, background 0.15s ease;
        }

        .ut-skip-btn:hover {
            border-color: #f5b96b;
            color: #ffffff;
            background: rgba(245, 185, 107, 0.1);
        }

        .ut-title-slam {
            position: fixed;
            inset: 0;
            background: #000000;
            z-index: 40;
            display: grid;
            place-items: center;
            text-align: center;
            overflow: hidden;
            opacity: 1;
            transition: opacity 0.32s ease;
            animation: utTitleFadeIn 0.35s ease;
        }

        .ut-title-slam::before {
            content: '';
            position: absolute;
            inset: 0;
            pointer-events: none;
            background:
                radial-gradient(ellipse at 50% 48%, transparent 38%, rgba(4, 2, 10, 0.85) 100%),
                repeating-linear-gradient(
                    to bottom,
                    rgba(0, 0, 0, 0) 0px,
                    rgba(0, 0, 0, 0) 2px,
                    rgba(255, 255, 255, 0.03) 3px,
                    rgba(0, 0, 0, 0.22) 4px
                );
        }

        .ut-vhs-gate-osd {
            position: absolute;
            inset: clamp(18px, 3.2vh, 32px) clamp(20px, 3vw, 40px);
            pointer-events: none;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: rgba(236, 228, 248, 0.62);
            text-shadow:
                -1px 0 rgba(90, 225, 255, 0.26),
                1px 0 rgba(255, 76, 114, 0.3);
        }

        .ut-vhs-gate-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .ut-gate-wipe {
            position: absolute;
            left: 0;
            right: 0;
            top: 46%;
            height: 0;
            opacity: 0;
            pointer-events: none;
            background: linear-gradient(
                180deg,
                rgba(130, 232, 255, 0.24),
                rgba(255, 255, 255, 0.65),
                rgba(255, 92, 132, 0.28)
            );
        }

        .ut-title-slam.is-exiting .ut-gate-wipe {
            animation: utGateWipeFlash 0.32s ease forwards;
        }

        @keyframes utGateWipeFlash {
            0%   { height: 2px; opacity: 0.9; transform: scaleY(1); }
            55%  { height: 34px; opacity: 0.72; transform: scaleY(1.2); }
            100% { height: 100vh; opacity: 0; top: 0; }
        }

        .ut-title-slam.is-exiting {
            opacity: 0;
            pointer-events: none;
        }

        .ut-title-content {
            position: relative;
            z-index: 2;
            opacity: 0;
            animation: utTitleReveal 0.45s cubic-bezier(0.16, 1, 0.3, 1) 0.38s forwards;
        }

        @keyframes utTitleReveal {
            0%   { opacity: 0; transform: scale(1.06) skewX(-2deg); }
            65%  { opacity: 0.95; transform: scale(1.01) skewX(1deg); }
            100% { opacity: 1; transform: scale(1) skewX(0deg); }
        }

        .ut-space-prompt {
            margin-top: 34px;
            font-size: 13px;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: #e2dcf0;
            opacity: 0;
            animation: utPromptBlink 1.5s ease-in-out 0.9s infinite;
        }

        @keyframes utPromptBlink {
            0%, 100% { opacity: 0.28; }
            50%      { opacity: 0.96; }
        }

        @keyframes utTitleFadeIn {
            from { opacity: 0; transform: scale(1.04); }
            to   { opacity: 1; transform: scale(1); }
        }

        .ut-title-slam h2 {
            font-size: clamp(44px, 7vw, 78px);
            letter-spacing: 0.08em;
            color: #ffffff;
            margin: 0;
            text-shadow:
                -1.5px 0 rgba(90, 225, 255, 0.42),
                1.5px 0 rgba(255, 76, 114, 0.55),
                0 0 26px rgba(255, 122, 149, 0.42);
        }

        .ut-title-slam p {
            margin: 10px 0 0;
            font-size: 13px;
            letter-spacing: 0.24em;
            text-transform: uppercase;
            color: #ff9eb1;
        }

        @media (prefers-reduced-motion: reduce) {
            .vhs-tracking-band,
            .vhs-rec-dot,
            .ut-vhs-switch-bar,
            .ut-next-caret,
            .ut-dialogue-text.typing::after {
                animation: none !important;
            }
        }

        @media (max-width: 680px) {
            .ut-vhs-osd-top,
            .ut-frame,
            .ut-dialogue-box,
            .ut-footer-bar {
                width: 92vw;
            }
            .ut-vhs-gate-osd {
                font-size: 10px;
                letter-spacing: 0.1em;
            }
            .ut-layer-portrait {
                width: 68px;
                height: 68px;
            }
            .ut-hint {
                display: none;
            }
        }

        /* Galeri Arsip bergaya Stage 1 */
        .gal-stage1-wrap {
            width: min(920px, 95vw);
            position: relative;
            z-index: 5;
            animation: cardIn .22s cubic-bezier(.16, 1, .3, 1);
        }

        .gal-stage1-box {
            background: rgba(8, 6, 14, 0.96);
            color: #ebe7f7;
            padding: 18px 20px;
            display: flex;
            flex-direction: column;
            gap: 14px;
            max-height: 84vh;
        }

        .gal-topbar {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;
            padding-bottom: 12px;
            border-bottom: 1px solid rgba(174, 180, 204, 0.22);
            flex-shrink: 0;
        }

        .gal-topbar-info {
            text-align: left;
        }

        .gal-topbar-info h2 {
            margin: 0 0 4px;
            font-size: 22px;
            color: #ffffff;
            text-shadow: 2px 2px 0 #000;
        }

        .gal-topbar-info .muted {
            font-size: 13.5px;
            color: #aeb4cc;
        }

        .gal-exit-btn {
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #61192e;
            color: #ffffff;
            border: 2px solid #ff5c7c;
            padding: 7px 13px;
            font: inherit;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.05em;
            box-shadow: 0 0 0 2px #000;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease, transform 0.12s ease;
        }

        .gal-exit-btn:hover,
        .gal-exit-btn:focus-visible {
            background: #872340;
            border-color: #ff9eb1;
            transform: translateY(-1px);
            outline: none;
        }

        .gal-tabs-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            flex-shrink: 0;
        }

        .gal-tab-s1 {
            padding: 6px 12px;
            font: inherit;
            font-size: 12.5px;
            font-weight: 700;
            background: #141122;
            color: #d5cee6;
            border: 2px solid #58507a;
            box-shadow: 0 0 0 2px #000;
            cursor: pointer;
            transition: all 0.14s ease;
        }

        .gal-tab-s1:hover {
            background: #231b38;
            border-color: #ffffff;
            color: #ffffff;
        }

        .gal-tab-s1.is-active {
            background: #61192e;
            border-color: #ff7a95;
            color: #ffffff;
        }

        .gal-scroll-area {
            overflow-y: auto;
            padding-right: 6px;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .gal-s1-section-title {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #ff9eb1;
            border-bottom: 1px dashed rgba(255, 122, 149, 0.4);
            padding-bottom: 6px;
            margin-bottom: 10px;
            text-align: left;
        }

        .gal-s1-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(136px, 1fr));
            gap: 12px;
        }

        .gal-s1-grid.is-landscape {
            grid-template-columns: repeat(auto-fill, minmax(190px, 1fr));
        }

        .gal-s1-card {
            margin: 0;
            background: #141122;
            border: 2px solid #58507a;
            box-shadow: 0 0 0 2px #000;
            padding: 8px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            transition: transform 0.14s ease, border-color 0.14s ease, background-color 0.14s ease;
        }

        .gal-s1-card:hover {
            transform: translateY(-2px);
            border-color: #ff7a95;
            background: #1f162b;
        }

        .gal-s1-thumb {
            width: 100%;
            height: 104px;
            background: #090710;
            border: 1.5px solid #352e4d;
            display: grid;
            place-items: center;
            overflow: hidden;
            padding: 4px;
        }

        .gal-s1-grid.is-landscape .gal-s1-thumb {
            height: 112px;
            padding: 0;
        }

        .gal-s1-thumb img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .gal-s1-grid.is-landscape .gal-s1-thumb img {
            object-fit: cover;
        }

        .gal-s1-thumb img.is-pixel {
            image-rendering: pixelated;
        }

        .gal-s1-card figcaption {
            font-size: 12px;
            font-weight: 700;
            line-height: 1.3;
            color: #ebe7f7;
            text-align: center;
            text-transform: capitalize;
        }

        @media (max-width: 640px) {
            .gal-stage1-box {
                padding: 14px;
            }

            .gal-s1-grid {
                grid-template-columns: repeat(auto-fill, minmax(112px, 1fr));
            }
        }

        .how-list {
            display: grid;
            gap: 8px;
            margin: 12px 0 16px;
            text-align: left;
        }

        .how-item {
            background: #f8f5ee;
            border: 2px solid #16161d;
            padding: 9px 12px;
            border-radius: 4px;
            font-size: 14px;
            line-height: 1.45;
        }

        .how-item strong {
            color: #61192e;
        }

        .info-backdrop {
            position: fixed;
            inset: 0;
            z-index: 30;
            background: rgba(5, 4, 10, 0.78);
            display: grid;
            place-items: center;
            padding: 20px;
        }

        .info-backdrop[hidden] {
            display: none;
        }

        /* Galeri bergaya kartu sketsa rapi */
        .gal-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin: 12px 0 14px;
        }

        .gal-tab {
            padding: 6px 12px;
            font-size: 13px;
            font-weight: 700;
            background: #f8f5ee;
            color: #16161d;
            border: 2px solid #16161d;
            border-radius: 6px;
            cursor: pointer;
            transition: all .14s ease;
        }

        .gal-tab:hover {
            background: #fff;
            border-color: #61192e;
        }

        .gal-tab.is-active {
            background: #61192e;
            color: #fff;
            border-color: #16161d;
            box-shadow: 2px 2px 0 #16161d;
        }

        .gal-section-title {
            margin: 14px 0 8px;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #61192e;
            border-bottom: 2px dashed rgba(22, 22, 29, 0.25);
            padding-bottom: 4px;
            text-align: left;
        }

        .notebook-modal .gal {
            width: 100%;
            grid-template-columns: repeat(auto-fill, minmax(124px, 1fr));
            gap: 10px;
        }

        .notebook-modal .gal figure {
            margin: 0;
            background: #f8f5ee;
            border: 2px solid #16161d;
            border-radius: 6px;
            padding: 8px;
            color: #16161d;
            box-shadow: 2px 2px 0 #16161d;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
        }

        .notebook-modal .gal figure:hover {
            transform: translate(-1px, -1px);
            box-shadow: 3px 3px 0 #61192e;
            border-color: #61192e;
        }

        .notebook-modal .gal figure img {
            width: 100%;
            height: 88px;
            object-fit: contain;
            background: #141122;
            border: 1px solid rgba(22, 22, 29, 0.2);
            border-radius: 4px;
            padding: 4px;
        }

        .notebook-modal .gal figure img.is-pixel {
            image-rendering: pixelated;
        }

        .notebook-modal .gal figure figcaption {
            font-size: 12px;
            font-weight: 700;
            line-height: 1.25;
            text-transform: capitalize;
            text-align: center;
            color: #16161d;
        }

        @keyframes glitchSkew {
            0%, 92%, 100% { transform: skewX(0deg); }
            94% { transform: skewX(-12deg); text-shadow: 2px 0 #8fbfae; }
            96% { transform: skewX(10deg); text-shadow: -2px 0 #c0405a; }
        }

        @media (max-width: 860px) {
            .center-stage { top: 49%; width: 96vw; height: clamp(200px, 35vh, 280px); gap: clamp(6px, 1.5vw, 12px); }
            .hero-anchor { height: 78%; margin-top: 16px; }
            .monster-node { max-width: 19%; }
            .monster-node.slot-1 { height: 54%; margin-top: 22px; }
            .monster-node.slot-0 { height: 58%; margin-top: -18px; }
            .monster-node.slot-2 { height: 58%; margin-top: -18px; }
            .monster-node.slot-3 { height: 54%; margin-top: 22px; }
            .monster-tag { font-size: 9.5px; padding: 2px 6px; }
            .prop-glow { left: 50%; width: 175px; height: 175px; }
            .hero-title { white-space: normal; }
            .classic-menu-bar { width: min(440px, 92vw); display: grid; grid-template-columns: 1fr 1fr; }
            .btn-enter { grid-column: 1 / -1; }
        }
    </style>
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
    <audio id="storyGateSfx" src="{{ asset('assets/audio/undertale-intro-sfx.mp3') }}" preload="auto"></audio>
    <audio id="storyIntroBgm" src="{{ asset('assets/audio/once-upon-a-time.mp3') }}" preload="auto" loop></audio>
    <img id="bg" src="{{ asset('assets/latar/judul.png') }}" alt="">
    <svg id="bgArsiranLayer" class="bg-arsiran-layer" viewBox="0 0 1200 720" preserveAspectRatio="none" aria-hidden="true"></svg>
    <div class="omori-dark-vignette" aria-hidden="true"></div>
    <div class="mist-layer" aria-hidden="true"></div>
    <canvas id="fx" width="240" height="135"></canvas>
    <canvas id="emberCanvas" width="320" height="180"></canvas>
    <div class="crt-overlay" aria-hidden="true"></div>
    <div class="vhs-cinema-overlay" aria-hidden="true"><div class="vhs-tracking-band"></div></div>
    <div class="horror-flash" id="horrorFlash" aria-hidden="true"></div>

    <div class="welcome-topbar">
        <button type="button" class="icon-btn" id="btnSfxCorner" title="Suara: ON" aria-label="Matikan atau nyalakan suara">
            <svg class="icon-on" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3A4.5 4.5 0 0 0 14 7.97v8.05c1.48-.73 2.5-2.25 2.5-4.02zM14 3.23v2.06a7 7 0 0 1 0 13.42v2.06A9 9 0 0 0 14 3.23z"/></svg>
            <svg class="icon-off" viewBox="0 0 24 24" aria-hidden="true"><path d="M16.5 12c0-1.77-1.02-3.29-2.5-4.03v2.21l2.45 2.45c.03-.2.05-.41.05-.63zm2.5 0c0 .94-.2 1.82-.54 2.64l1.51 1.51A8.8 8.8 0 0 0 21 12c0-4.28-2.99-7.86-7-8.77v2.06c2.89.86 5 3.54 5 6.71zM4.27 3L3 4.27 7.73 9H3v6h4l5 5v-6.73l4.25 4.25c-.67.52-1.42.93-2.25 1.18v2.06a8.99 8.99 0 0 0 3.69-1.81L19.73 21 21 19.73l-9-9L4.27 3zM12 4L9.91 6.09 12 8.18V4z"/></svg>
        </button>
        <button type="button" class="icon-btn" id="btnInfoCorner" title="Tentang Permainan" aria-label="Tentang permainan">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M11 18h2v-2h-2v2zm1-16C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm0-14a4 4 0 0 0-4 4h2a2 2 0 1 1 2.83 1.83c-.9.41-1.83 1.15-1.83 2.67v.5h2v-.5c0-.72.42-1.15 1.17-1.5A4 4 0 0 0 12 6z"/></svg>
        </button>
    </div>

    <div id="menus">
        <div class="center-stage">
            <div class="prop-glow" id="propGlow"></div>
            <div class="monster-node slot-0" data-idx="0">
                <img class="lurk-monster is-pixel" src="{{ asset('assets/monster/1_lidah_tinta_v1.png') }}" alt="Lidah Tinta">
                <span class="monster-tag sketch-frame"><span class="monster-tag-text" data-label="Stage 1 • Lidah Tinta">Stage 1 • Lidah Tinta</span></span>
            </div>
            <div class="monster-node slot-1" data-idx="1">
                <img class="lurk-monster is-pixel" src="{{ asset('assets/monster/2_si_dua_mulut_v1.png') }}" alt="Si Dua Mulut">
                <span class="monster-tag sketch-frame"><span class="monster-tag-text" data-label="Stage 2 • Si Dua Mulut">Stage 2 • Si Dua Mulut</span></span>
            </div>
            <div class="monster-node slot-2" data-idx="2">
                <img class="lurk-monster is-pixel" src="{{ asset('assets/monster/3_mata_pengintai.png') }}" alt="Mata Pengintai">
                <span class="monster-tag sketch-frame"><span class="monster-tag-text" data-label="Stage 3 • Mata Pengintai">Stage 3 • Mata Pengintai</span></span>
            </div>
            <div class="monster-node slot-3 is-focused" data-idx="3">
                <img class="lurk-monster is-pixel" src="{{ asset('assets/monster/4_gema_tv_full.png') }}" alt="Gema">
                <span class="monster-tag sketch-frame"><span class="monster-tag-text" data-label="Stage 4 • Gema">Stage 4 • Gema</span></span>
            </div>
            <div class="hero-anchor">
                <img id="hero" src="{{ asset('assets/tubuh/terpuruk_v2.png') }}" alt="Naya" title="Klik untuk ganti bayangan">
            </div>
        </div>
    </div>

    <div class="screen" id="page"></div>

    <div class="info-backdrop" id="infoModal" hidden>
        <div class="omori-book sketch-frame notebook-modal" style="max-width:460px">
            <div class="book-ribbon" aria-hidden="true"></div>
            <div class="book-spine" aria-hidden="true">
                <span class="book-ring"></span>
                <span class="book-ring"></span>
                <span class="book-ring"></span>
                <span class="book-ring"></span>
            </div>
            <div class="book-pages">
                <h2>Tentang OVER/SHARE</h2>
                <p class="muted" style="margin-bottom:12px">Game edukasi psikologis tentang batas privasi dan jejak digital.</p>
                <div class="how-list">
                    <div class="how-item"><strong>Interaksi:</strong> Klik siluet monster di latar atau Naya untuk melihat perubahan bayangan dan catatannya.</div>
                    <div class="how-item"><strong>Catatan Konten:</strong> Mengangkat tema kecemasan digital &amp; oversharing. Seluruh nama, cerita, dan data di permainan ini bersifat fiksi.</div>
                </div>
                <div class="row">
                    <button type="button" class="main" id="btnCloseInfo">Tutup</button>
                </div>
            </div>
        </div>
    </div>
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
    const infoBtn = document.getElementById('btnInfoCorner');
    const infoModal = document.getElementById('infoModal');
    const monsterEls = Array.from(document.querySelectorAll('.monster-node'));

    const NAYA_STATES = [
        { naya: "{{ asset('assets/tubuh/lentera_v2.png') }}",  glow: 'lantern', col: '#ffd280' },
        { naya: "{{ asset('assets/tubuh/ponsel_v2.png') }}",   glow: 'phone',   col: '#96e6c8' },
        { naya: "{{ asset('assets/tubuh/tudung_v2.png') }}",   glow: 'phone',   col: '#b8dcff' },
        { naya: "{{ asset('assets/tubuh/terpuruk_v2.png') }}", glow: 'dim',     col: '#c4aef8' }
    ];

    let activeMonsterIdx = 3;
    let lastShiftTime = 0;
    let storyTimer = null;
    let idleMonsterTimer = null;
    let currentScreen = 'title';
    let isTransitioning = false;

    // Arsiran latar tipis ala Stage 1 & 2
    (function initBgArsiran() {
        const svg = document.getElementById('bgArsiranLayer');
        if (!svg) return;
        const lines = [];
        for (let i = -200; i < 1400; i += 38) {
            lines.push(`<line x1="${i}" y1="0" x2="${i + 240}" y2="720" stroke="rgba(220,210,245,0.04)" stroke-width="1"/>`);
        }
        svg.innerHTML = lines.join('');
    })();

    function navigateWithCurtains(url) {
        if (isTransitioning) return;
        isTransitioning = true;
        window.Sfx.play('good');
        window.location.href = url;
    }

    let tagTypeTimer = null;

    function animateTagText(nodeEl) {
        const txtEl = nodeEl ? nodeEl.querySelector('.monster-tag-text') : null;
        if (!txtEl) return;
        const full = txtEl.getAttribute('data-label') || txtEl.textContent;
        if (tagTypeTimer) {
            clearInterval(tagTypeTimer);
            tagTypeTimer = null;
        }
        if (window.matchMedia('(prefers-reduced-motion:reduce)').matches) {
            txtEl.textContent = full;
            return;
        }
        txtEl.textContent = '';
        let i = 0;
        tagTypeTimer = setInterval(() => {
            i++;
            txtEl.textContent = full.slice(0, i);
            if (i >= full.length) {
                clearInterval(tagTypeTimer);
                tagTypeTimer = null;
            }
        }, 18);
    }

    function setNayaPose(idx, withEffect = true) {
        const now = performance.now();
        if (withEffect && now - lastShiftTime < 220) return;
        lastShiftTime = now;

        activeMonsterIdx = (idx + NAYA_STATES.length) % NAYA_STATES.length;
        const st = NAYA_STATES[activeMonsterIdx];

        monsterEls.forEach((el, i) => {
            const focused = i === activeMonsterIdx;
            el.classList.toggle('is-focused', focused);
            if (focused) animateTagText(el);
        });

        heroEl.src = st.naya;
        glowEl.classList.remove('phone-mode', 'dim-mode');
        if (st.glow === 'phone') glowEl.classList.add('phone-mode');
        if (st.glow === 'dim') glowEl.classList.add('dim-mode');

        if (!withEffect) return;

        heroEl.classList.remove('pose-swap');
        void heroEl.offsetWidth;
        heroEl.classList.add('pose-swap');
        window.Sfx.play('click');
        window.spawnFxBurst(st.col, 10, 0.5, 0.52);
    }

    function resetIdleMonsterTimer() {
        if (idleMonsterTimer) clearInterval(idleMonsterTimer);
        idleMonsterTimer = setInterval(() => {
            if (currentScreen !== 'title' || isTransitioning) return;
            setNayaPose(activeMonsterIdx + 1, false);
        }, 3000);
    }

    monsterEls.forEach((el, i) => {
        el.onmouseenter = () => animateTagText(el);
        el.onclick = () => {
            resetIdleMonsterTimer();
            setNayaPose(i === activeMonsterIdx ? activeMonsterIdx + 1 : i, true);
        };
    });
    heroEl.onclick = () => {
        resetIdleMonsterTimer();
        setNayaPose(activeMonsterIdx + 1, true);
    };

    // Partikel kunang-kunang / abu cahaya pixel yang naik dari bawah ke langit atas
    (function initFloatingEmbers() {
        const ec = document.getElementById('emberCanvas');
        if (!ec) return;
        const ctx = ec.getContext('2d');
        const W = ec.width, H = ec.height;

        const embers = Array.from({ length: 48 }, (_, i) => ({
            x: (i * 23.7) % W,
            y: (i * 11.7) % H,
            vy: 0.14 + (i % 4) * 0.07,
            swayAmp: 0.22 + (i % 3) * 0.12,
            phase: i * 0.85,
            size: i % 5 === 0 ? 2 : 1,
            baseAlpha: 0.28 + (i % 4) * 0.14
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
        ['story_01_ceria', 'Dahulu, Naya adalah siswi yang ceria dan ramah. Banyak orang menyukainya dan ingin menjadi temannya.'],
        ['story_02_rahasia', 'Namun suatu hari, ia tak sengaja membocorkan rahasia yang dipercayakan sahabatnya.'],
        ['story_03_fitnah', 'Kecewa, sahabatnya berbalik menyebarkan fitnah. Naya pun menjadi korban perundungan akibat oversharing itu.'],
        ['story_04_menyendiri', 'Tak kuat menahan luka dan cemoohan, ia mengurung diri di rumah—merenung seorang diri dalam sunyi.'],
        ['story_05_terlelap', 'Hingga rasa lelah membuatnya terlelap... dan terjebak di dalam dunia gelap yang dibentuk pikirannya sendiri.'],
        ['story_06_labirin', 'Di ujung kegelapan, ia membuka mata. Hanya ada satu jalan pulang—menghadapi bayangan di dalam kepalanya.']
    ];

    function updateSfxBtn() {
        const muted = window.Sfx.isMuted();
        sfxBtn.classList.toggle('is-muted', muted);
        sfxBtn.title = muted ? 'Suara: OFF' : 'Suara: ON';
    }

    sfxBtn.onclick = () => {
        window.Sfx.toggle();
        updateSfxBtn();
        const muted = window.Sfx.isMuted();
        const gateSfx = document.getElementById('storyGateSfx');
        const storyBgm = document.getElementById('storyIntroBgm');
        if (currentScreen === 'story-gate' && gateSfx) {
            if (muted) {
                gateSfx.pause();
            } else {
                gateSfx.muted = false;
                gateSfx.volume = 0.62;
                gateSfx.play().catch(() => {});
            }
        }
        if (currentScreen === 'story' && storyBgm) {
            if (muted) {
                storyBgm.pause();
            } else {
                storyBgm.muted = false;
                storyBgm.volume = 0.56;
                storyBgm.play().catch(() => {});
            }
        }
    };

    infoBtn.onclick = () => {
        window.Sfx.play('click');
        infoModal.hidden = false;
    };
    document.getElementById('btnCloseInfo').onclick = () => {
        window.Sfx.play('click');
        infoModal.hidden = true;
    };
    infoModal.onclick = (e) => {
        if (e.target === infoModal) infoModal.hidden = true;
    };

    function stopTypewriter() {
        if (storyTimer) {
            clearInterval(storyTimer);
            storyTimer = null;
        }
    }

    function typeInto(el, fullText, onDone) {
        stopTypewriter();
        if (!el) return;
        if (window.matchMedia('(prefers-reduced-motion:reduce)').matches) {
            el.textContent = fullText;
            if (typeof onDone === 'function') onDone();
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
                if (typeof onDone === 'function') onDone();
            }
        }, 22);
    }

    function renderTitle() {
        leaveStoryMode();
        currentScreen = 'title';
        stopTypewriter();
        setScene('judul');
        menusEl.hidden = false;
        pageEl.classList.add('title-mode');
        pageEl.style.cssText = 'align-items:center;justify-content:space-between;padding:3.2vh 20px clamp(44px, 6.5vh, 64px)';
        pageEl.innerHTML = `
            <div class="classic-title-top">
                <span class="eyebrow">Pikir Sebelum Posting</span>
                <h1 class="hero-title">OVER<span class="slash">/</span><span class="share-word">SHARE</span></h1>
                <p class="subtitle" id="titleSubtitle" style="min-height:3em"></p>
            </div>

            <div class="classic-menu-bar sketch-frame">
                <button type="button" class="sub-btn" id="btnHow">Cara Bermain</button>
                <button type="button" class="main btn-enter" id="btnStart">Masuki Labirin <span class="btn-arrow">&rarr;</span></button>
                <button type="button" class="sub-btn" id="btnStages">Daftar Stage</button>
                <button type="button" class="sub-btn" id="btnGallery">Galeri</button>
            </div>
        `;

        setNayaPose(activeMonsterIdx, false);
        resetIdleMonsterTimer();
        typeInto(
            document.getElementById('titleSubtitle'),
            'Labirin di dalam kepala Naya. Saring setiap kata sebelum jejak digitalmu menjelma monster.'
        );

        document.getElementById('btnStart').onclick = () => {
            window.spawnFxBurst('#c0405a', 22, 0.72, 0.55);
            window.MiniGame.resetProgress();
            navigateWithCurtains(ONBOARDING_URL);
        };
        document.getElementById('btnStages').onclick = () => { window.Sfx.play('click'); renderStages(); };
        document.getElementById('btnHow').onclick = () => { window.Sfx.play('click'); renderHow(); };
        document.getElementById('btnGallery').onclick = () => { window.Sfx.play('click'); renderGallery(); };
    }

    let storyAutoTimer = null;
    let storyFadeTimer = null;
    let storyUnlockHandler = null;
    let storyKeyHandler = null;
    let storySlamActive = false;

    const STORY_PANELS = [
        () => `
            <img class="ut-story-art" src="{{ asset('assets/story/story_01_ceria.png') }}" alt="Ilustrasi Prolog 1">
            <span class="ut-mote" style="left:16%;top:28%"></span>
            <span class="ut-mote" style="left:64%;top:22%;animation-delay:.7s"></span>
            <span class="ut-mote" style="left:82%;top:40%;animation-delay:1.3s"></span>
        `,
        () => `
            <img class="ut-story-art" src="{{ asset('assets/story/story_02_rahasia.png') }}" alt="Ilustrasi Prolog 2">
            <span class="ut-mote" style="left:24%;top:36%"></span>
            <span class="ut-mote" style="left:70%;top:28%;animation-delay:.9s"></span>
        `,
        () => `
            <img class="ut-story-art" src="{{ asset('assets/story/story_03_fitnah.png') }}" alt="Ilustrasi Prolog 3">
            <span class="ut-mote" style="left:22%;top:74%"></span>
            <span class="ut-mote" style="left:78%;top:72%;animation-delay:.9s"></span>
        `,
        () => `
            <img class="ut-story-art" src="{{ asset('assets/story/story_04_menyendiri.png') }}" alt="Ilustrasi Prolog 4">
            <span class="ut-mote" style="left:26%;top:52%"></span>
            <span class="ut-mote" style="left:36%;top:66%;animation-delay:.8s"></span>
        `,
        () => `
            <img class="ut-story-art" src="{{ asset('assets/story/story_05_terlelap.png') }}" alt="Ilustrasi Prolog 5">
            <span class="ut-mote" style="left:20%;top:36%"></span>
            <span class="ut-mote" style="left:60%;top:20%;animation-delay:.6s"></span>
            <span class="ut-mote" style="left:72%;top:76%;animation-delay:1.2s"></span>
        `,
        () => `
            <img class="ut-story-art" src="{{ asset('assets/story/story_06_labirin.png') }}" alt="Ilustrasi Prolog 6">
            <span class="ut-mote" style="left:18%;top:76%"></span>
            <span class="ut-mote" style="left:82%;top:78%;animation-delay:1.1s"></span>
        `
    ];

    function clearStoryTimers() {
        stopTypewriter();
        if (storyAutoTimer) {
            clearTimeout(storyAutoTimer);
            storyAutoTimer = null;
        }
        if (storyFadeTimer) {
            clearTimeout(storyFadeTimer);
            storyFadeTimer = null;
        }
    }

    function detachStoryListeners() {
        if (storyKeyHandler) {
            document.removeEventListener('keydown', storyKeyHandler);
            storyKeyHandler = null;
        }
        if (storyUnlockHandler) {
            window.removeEventListener('pointerdown', storyUnlockHandler);
            window.removeEventListener('keydown', storyUnlockHandler);
            storyUnlockHandler = null;
        }
    }

    function stopStoryBgm(fadeMs = 350) {
        const bgm = document.getElementById('storyIntroBgm');
        if (!bgm) return;
        if (bgm.paused || fadeMs <= 0) {
            bgm.pause();
            bgm.currentTime = 0;
            return;
        }
        const startVol = bgm.volume || 0.55;
        const start = performance.now();
        const step = (now) => {
            const p = Math.min(1, (now - start) / fadeMs);
            bgm.volume = Math.max(0, startVol * (1 - p));
            if (p < 1) {
                requestAnimationFrame(step);
            } else {
                bgm.pause();
                bgm.currentTime = 0;
                bgm.volume = startVol;
            }
        };
        requestAnimationFrame(step);
    }

    let storyBgmStarted = false;
    let storyTimecodeTimer = null;
    let storyTapeSeconds = 0;

    function formatVhsClock(sec) {
        const total = Math.max(0, Math.floor(sec));
        const h = String(Math.floor(total / 3600)).padStart(2, '0');
        const m = String(Math.floor((total % 3600) / 60)).padStart(2, '0');
        const s = String(total % 60).padStart(2, '0');
        return `${h}:${m}:${s}`;
    }

    function updateVhsClockDisplay() {
        const clockEl = document.getElementById('utVhsClock');
        if (clockEl) clockEl.textContent = formatVhsClock(storyTapeSeconds);
    }

    function startVhsClock() {
        stopVhsClock();
        storyTapeSeconds = 0;
        updateVhsClockDisplay();
        storyTimecodeTimer = setInterval(() => {
            storyTapeSeconds++;
            updateVhsClockDisplay();
        }, 1000);
    }

    function stopVhsClock() {
        if (storyTimecodeTimer) {
            clearInterval(storyTimecodeTimer);
            storyTimecodeTimer = null;
        }
    }

    function stopGateSfx(fadeMs = 160) {
        const gateSfx = document.getElementById('storyGateSfx');
        if (!gateSfx) return;
        if (gateSfx.paused || fadeMs <= 0) {
            gateSfx.pause();
            try { gateSfx.currentTime = 0; } catch (e) {}
            gateSfx.volume = 0.62;
            return;
        }
        const startVol = gateSfx.volume || 0.62;
        const start = performance.now();
        const step = (now) => {
            const p = Math.min(1, (now - start) / fadeMs);
            gateSfx.volume = Math.max(0, startVol * (1 - p));
            if (p < 1) {
                requestAnimationFrame(step);
            } else {
                gateSfx.pause();
                try { gateSfx.currentTime = 0; } catch (e) {}
                gateSfx.volume = 0.62;
            }
        };
        requestAnimationFrame(step);
    }

    function playGateSfx() {
        const gateSfx = document.getElementById('storyGateSfx');
        if (!gateSfx || window.Sfx.isMuted()) return;
        gateSfx.muted = false;
        gateSfx.loop = false;
        gateSfx.volume = 0.62;
        try { gateSfx.currentTime = 0; } catch (e) {}
        const attempt = gateSfx.play();
        if (attempt && typeof attempt.catch === 'function') {
            attempt.catch(() => {
                if (storyUnlockHandler) return;
                storyUnlockHandler = () => {
                    if (currentScreen !== 'story-gate' || window.Sfx.isMuted()) return;
                    gateSfx.muted = false;
                    gateSfx.volume = 0.62;
                    gateSfx.play().catch(() => {});
                    if (storyUnlockHandler) {
                        window.removeEventListener('pointerdown', storyUnlockHandler);
                        window.removeEventListener('keydown', storyUnlockHandler);
                        storyUnlockHandler = null;
                    }
                };
                window.addEventListener('pointerdown', storyUnlockHandler, { once: true });
                window.addEventListener('keydown', storyUnlockHandler, { once: true });
            });
        }
    }

    function startStoryBgm(forceRestart = false) {
        const bgm = document.getElementById('storyIntroBgm');
        if (!bgm || window.Sfx.isMuted()) return;
        bgm.muted = false;
        if (forceRestart) {
            try { bgm.currentTime = 0; } catch (e) {}
        }
        bgm.volume = 0.56;
        bgm.loop = true;
        storyBgmStarted = true;
        const attempt = bgm.play();
        if (attempt && typeof attempt.catch === 'function') {
            attempt.catch(() => {
                if (storyUnlockHandler) return;
                storyUnlockHandler = () => {
                    if (currentScreen !== 'story' || window.Sfx.isMuted()) return;
                    bgm.muted = false;
                    bgm.volume = 0.56;
                    bgm.play().catch(() => {});
                    if (storyUnlockHandler) {
                        window.removeEventListener('pointerdown', storyUnlockHandler);
                        window.removeEventListener('keydown', storyUnlockHandler);
                        storyUnlockHandler = null;
                    }
                };
                window.addEventListener('pointerdown', storyUnlockHandler, { once: true });
                window.addEventListener('keydown', storyUnlockHandler, { once: true });
            });
        }
    }

    function leaveStoryMode() {
        clearStoryTimers();
        detachStoryListeners();
        stopGateSfx(0);
        stopStoryBgm(0);
        stopVhsClock();
        storySlamActive = false;
        storyBgmStarted = false;
        const gameEl = document.getElementById('game');
        if (gameEl) gameEl.classList.remove('story-cinema-mode');
        const slam = document.getElementById('utTitleSlam');
        if (slam) slam.remove();
        const gate = document.getElementById('utOpeningGate');
        if (gate) gate.remove();
    }

    function typeStoryUndertale(el, fullText, onDone) {
        stopTypewriter();
        if (!el) return;
        if (window.matchMedia('(prefers-reduced-motion:reduce)').matches) {
            el.textContent = fullText;
            if (typeof onDone === 'function') onDone();
            return;
        }
        el.textContent = '';
        el.classList.add('typing');
        let idx = 0;
        const reveal = () => {
            if (idx >= fullText.length) {
                storyTimer = null;
                el.classList.remove('typing');
                if (typeof onDone === 'function') onDone();
                return;
            }
            const ch = fullText.charAt(idx++);
            el.textContent = fullText.slice(0, idx);
            if (ch.trim()) {
                window.Sfx.play('storyVoice');
            }
            let delay = 46;
            if (ch === '.' || ch === '!' || ch === '?') delay += 240;
            else if (ch === ',' || ch === ':' || ch === ';') delay += 140;
            storyTimer = setTimeout(reveal, delay);
        };
        reveal();
    }

    function exitStoryToStage1() {
        clearStoryTimers();
        detachStoryListeners();
        stopStoryBgm(260);
        navigateWithCurtains(STAGE_URLS[1]);
    }

    function showTitleSlamThenEnterStage() {
        if (storySlamActive || isTransitioning) return;
        storySlamActive = true;
        clearStoryTimers();
        detachStoryListeners();
        stopStoryBgm(700);
        stopVhsClock();
        playGateSfx();

        const slam = document.createElement('div');
        slam.id = 'utTitleSlam';
        slam.className = 'ut-title-slam';
        slam.innerHTML = `
            <div class="ut-vhs-gate-osd" aria-hidden="true">
                <div class="ut-vhs-gate-row">
                    <span class="ut-vhs-osd-left"><span class="vhs-rec-dot"></span> &#9654; PLAY</span>
                    <span>SP ${formatVhsClock(storyTapeSeconds)}</span>
                </div>
                <div class="ut-vhs-gate-row">
                    <span>TAPE: NAYA_MEMORY.VHS</span>
                    <span>HI-FI STEREO</span>
                </div>
            </div>
            <div class="ut-title-content">
                <h2>OVER/SHARE</h2>
                <p>Pikir Sebelum Posting</p>
            </div>
        `;
        document.body.appendChild(slam);

        storyAutoTimer = setTimeout(() => {
            navigateWithCurtains(STAGE_URLS[1]);
        }, 2200);
    }

    function renderStoryIntroGate() {
        leaveStoryMode();
        currentScreen = 'story-gate';
        menusEl.hidden = true;
        pageEl.classList.remove('title-mode');
        pageEl.innerHTML = '';

        const gameEl = document.getElementById('game');
        if (gameEl) gameEl.classList.add('story-cinema-mode');

        const gateSfx = document.getElementById('storyGateSfx');
        if (gateSfx) {
            gateSfx.preload = 'auto';
            if (gateSfx.readyState === 0) gateSfx.load();
        }
        const bgm = document.getElementById('storyIntroBgm');
        if (bgm) {
            bgm.preload = 'auto';
            if (bgm.readyState === 0) bgm.load();
        }

        const gate = document.createElement('div');
        gate.id = 'utOpeningGate';
        gate.className = 'ut-title-slam';
        gate.innerHTML = `
            <div class="ut-vhs-gate-osd" aria-hidden="true">
                <div class="ut-vhs-gate-row">
                    <span class="ut-vhs-osd-left"><span class="vhs-rec-dot"></span> &#9654; PLAY</span>
                    <span>SP 00:00:00</span>
                </div>
                <div class="ut-vhs-gate-row">
                    <span>TAPE: NAYA_MEMORY.VHS</span>
                    <span>HI-FI STEREO</span>
                </div>
            </div>
            <div class="ut-title-content">
                <h2>OVER/SHARE</h2>
                <p>Pikir Sebelum Posting</p>
                <div class="ut-space-prompt">Tekan [SPACE] untuk melanjutkan</div>
            </div>
            <div class="ut-gate-wipe" aria-hidden="true"></div>
        `;
        document.body.appendChild(gate);

        playGateSfx();

        let gateTriggered = false;
        const enterStoryboard = () => {
            if (gateTriggered) return;
            gateTriggered = true;

            if (bgm && !window.Sfx.isMuted()) {
                bgm.muted = true;
                try { bgm.currentTime = 0; } catch (e) {}
                const prime = bgm.play();
                if (prime && typeof prime.then === 'function') {
                    prime.then(() => {
                        if (!storyBgmStarted) {
                            bgm.pause();
                            try { bgm.currentTime = 0; } catch (e) {}
                        }
                    }).catch(() => {});
                }
            }

            stopGateSfx(180);
            window.Sfx.play('click');
            detachStoryListeners();
            gate.classList.add('is-exiting');
            storyFadeTimer = setTimeout(() => {
                gate.remove();
                startVhsClock();
                startStoryBgm(true);
                renderStory(0);
            }, 320);
        };

        detachStoryListeners();
        storyKeyHandler = (e) => {
            if (currentScreen !== 'story-gate') return;
            if (e.code === 'Space' || e.key === ' ') {
                e.preventDefault();
                enterStoryboard();
            } else if (e.key === 'Escape') {
                e.preventDefault();
                exitStoryToStage1();
            }
        };
        document.addEventListener('keydown', storyKeyHandler);
    }

    function renderStory(index) {
        clearStoryTimers();
        currentScreen = 'story';
        menusEl.hidden = true;
        pageEl.classList.remove('title-mode');
        pageEl.style.cssText = '';

        const gameEl = document.getElementById('game');
        if (gameEl) gameEl.classList.add('story-cinema-mode');
        if (index === 0 && !storyBgmStarted) {
            startVhsClock();
            startStoryBgm(false);
        }

        const total = STORY.length;
        const isLast = index >= total - 1;
        const numStr = String(index + 1).padStart(2, '0');
        const totStr = String(total).padStart(2, '0');
        const progressPct = Math.round(((index + 1) / total) * 100);
        const dotsHtml = STORY.map((_, i) => `<span class="ut-dot ${i === index ? 'is-active' : ''}"></span>`).join('');
        const panelFn = STORY_PANELS[index] || STORY_PANELS[0];

        pageEl.innerHTML = `
            <section class="ut-intro-wrap" aria-label="Prolog Kisah Naya">
                <div class="ut-vhs-osd-top" aria-hidden="true">
                    <span class="ut-vhs-osd-left">
                        <span class="vhs-rec-dot"></span>
                        <span>&#9654; PLAY</span>
                        <span style="opacity:.7">MEMORI ${numStr} / ${totStr}</span>
                    </span>
                    <span class="ut-vhs-osd-right">
                        <span id="utVhsClock">${formatVhsClock(storyTapeSeconds)}</span>
                        <span style="opacity:.65">SP</span>
                    </span>
                </div>

                <div class="ut-frame">
                    <div class="ut-scene is-fading" id="utScene">
                        ${panelFn()}
                    </div>
                    <div class="ut-vhs-corners" aria-hidden="true"></div>
                    <span class="ut-vhs-stamp" aria-hidden="true">REC // ${numStr}-${totStr}</span>
                    <div class="ut-vhs-switch-bar" aria-hidden="true"></div>
                </div>

                <div class="ut-dialogue-box" id="utDialogueBox" title="Klik untuk mempercepat atau lanjut">
                    <p class="ut-dialogue-text" id="storyText"></p>
                    <span class="ut-next-caret" id="utNextCaret" hidden aria-hidden="true">&#9662;</span>
                </div>

                <div class="ut-footer-bar">
                    <div class="ut-vhs-progress" aria-hidden="true">
                        <div class="ut-vhs-progress-fill" style="width:${progressPct}%"></div>
                    </div>
                    <div class="ut-footer-row">
                        <div class="ut-dots" aria-hidden="true">${dotsHtml}</div>
                        <span class="ut-hint">Klik / [SPACE] lanjut</span>
                        <button type="button" class="ut-skip-btn" id="btnSkipStory">Lewati [ESC]</button>
                    </div>
                </div>
            </section>
        `;

        const sceneEl = document.getElementById('utScene');
        const storyTextEl = document.getElementById('storyText');
        const caretEl = document.getElementById('utNextCaret');
        const boxEl = document.getElementById('utDialogueBox');
        const fullText = STORY[index][1];
        updateVhsClockDisplay();

        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                if (sceneEl) sceneEl.classList.remove('is-fading');
            });
        });

        const advanceFromSlide = () => {
            clearStoryTimers();
            if (isLast) {
                if (sceneEl) sceneEl.classList.add('is-fading');
                storyFadeTimer = setTimeout(showTitleSlamThenEnterStage, 520);
            } else {
                if (sceneEl) sceneEl.classList.add('is-fading');
                storyFadeTimer = setTimeout(() => renderStory(index + 1), 540);
            }
        };

        typeStoryUndertale(storyTextEl, fullText, () => {
            if (caretEl) caretEl.hidden = false;
            storyAutoTimer = setTimeout(advanceFromSlide, 2600);
        });

        const handleAdvanceClick = () => {
            if (storySlamActive) return;
            if (storyTextEl.classList.contains('typing')) {
                clearStoryTimers();
                storyTextEl.classList.remove('typing');
                storyTextEl.textContent = fullText;
                if (caretEl) caretEl.hidden = false;
                storyAutoTimer = setTimeout(advanceFromSlide, 2200);
                return;
            }
            window.Sfx.play('click');
            advanceFromSlide();
        };

        boxEl.onclick = handleAdvanceClick;
        if (sceneEl) sceneEl.onclick = handleAdvanceClick;
        document.getElementById('btnSkipStory').onclick = (e) => {
            e.stopPropagation();
            exitStoryToStage1();
        };

        detachStoryListeners();
        storyKeyHandler = (e) => {
            if (currentScreen !== 'story') return;
            if (e.key === 'Escape') {
                e.preventDefault();
                exitStoryToStage1();
            } else if (e.key === ' ' || e.key === 'Enter') {
                e.preventDefault();
                handleAdvanceClick();
            }
        };
        document.addEventListener('keydown', storyKeyHandler);
    }

    function renderStages() {
        currentScreen = 'sub';
        menusEl.hidden = true;
        pageEl.classList.remove('title-mode');
        setScene('judul');
        pageEl.style.cssText = '';
        pageEl.innerHTML = `
            <section class="stage-select-wrap" aria-labelledby="stageSelectHeading">
                <header class="stage-select-header">
                    <span class="eyebrow">Peta Labirin &bull; Pilih Stage</span>
                    <h2 class="stage-select-title" id="stageSelectHeading">Pilih Stage Labirin</h2>
                    <p class="subtitle" id="stagesSubtitle" style="min-height:1.6em"></p>
                </header>

                <div class="stage-select-panel">
                    <div class="stage-select-grid">
                        <a class="stage-select-card" href="${STAGE_URLS[1]}" data-stage-nav="${STAGE_URLS[1]}">
                            <span class="stage-thumb" aria-hidden="true">
                                <img src="{{ asset('assets/monster/1_lidah_tinta_v1.png') }}" alt="">
                            </span>
                            <span class="stage-card-info">
                                <span class="stage-card-meta">
                                    <span class="stage-num-pill">Stage 1</span>
                                    <span class="stage-mon-name">Lidah Tinta</span>
                                </span>
                                <strong class="stage-card-title">Coret Kata Yang Sensitif</strong>
                                <span class="stage-card-go">Hadapi bayangan <span class="btn-arrow">&rarr;</span></span>
                            </span>
                        </a>

                        <a class="stage-select-card" href="${STAGE_URLS[2]}" data-stage-nav="${STAGE_URLS[2]}">
                            <span class="stage-thumb" aria-hidden="true">
                                <img src="{{ asset('assets/monster/2_si_dua_mulut_v1.png') }}" alt="">
                            </span>
                            <span class="stage-card-info">
                                <span class="stage-card-meta">
                                    <span class="stage-num-pill">Stage 2</span>
                                    <span class="stage-mon-name">Si Dua Mulut</span>
                                </span>
                                <strong class="stage-card-title">Pilih Kata Yang Aman</strong>
                                <span class="stage-card-go">Hadapi bayangan <span class="btn-arrow">&rarr;</span></span>
                            </span>
                        </a>

                        <a class="stage-select-card" href="${STAGE_URLS[3]}" data-stage-nav="${STAGE_URLS[3]}">
                            <span class="stage-thumb" aria-hidden="true">
                                <img src="{{ asset('assets/monster/3_mata_pengintai.png') }}" alt="">
                            </span>
                            <span class="stage-card-info">
                                <span class="stage-card-meta">
                                    <span class="stage-num-pill">Stage 3</span>
                                    <span class="stage-mon-name">Mata Pengintai</span>
                                </span>
                                <strong class="stage-card-title">Periksa Ulang Postingan</strong>
                                <span class="stage-card-go">Hadapi bayangan <span class="btn-arrow">&rarr;</span></span>
                            </span>
                        </a>

                        <a class="stage-select-card" href="${STAGE_URLS[4]}" data-stage-nav="${STAGE_URLS[4]}">
                            <span class="stage-thumb" aria-hidden="true">
                                <img src="{{ asset('assets/monster/4_gema.png') }}" alt="">
                            </span>
                            <span class="stage-card-info">
                                <span class="stage-card-meta">
                                    <span class="stage-num-pill">Stage 4</span>
                                    <span class="stage-mon-name">Gema</span>
                                </span>
                                <strong class="stage-card-title">Suaramu Ceritamu</strong>
                                <span class="stage-card-go">Hadapi bayangan <span class="btn-arrow">&rarr;</span></span>
                            </span>
                        </a>
                    </div>

                    <div class="stage-select-footer">
                        <button type="button" class="sub-btn" id="btnBack">&larr; Kembali</button>
                        <span class="stage-select-hint">4 bayangan menunggu di dalam labirin</span>
                    </div>
                </div>
            </section>
        `;
        pageEl.querySelectorAll('[data-stage-nav]').forEach((a) => {
            a.onclick = (e) => {
                e.preventDefault();
                navigateWithCurtains(a.getAttribute('data-stage-nav'));
            };
        });
        document.getElementById('btnBack').onclick = () => { window.Sfx.play('click'); renderTitle(); };
        typeInto(
            document.getElementById('stagesSubtitle'),
            'Klik salah satu bayangan untuk langsung menghadapi traumanya.'
        );
    }

    const HOW_SLIDES = [
        {
            speaker: 'NAYA',
            text: 'Selamat datang di OVER/SHARE! Di labirin ini, kamu akan membantuku menghadapi 4 bayangan oversharing sebelum semuanya terlanjur tersebar.'
        },
        {
            speaker: 'STAGE 1 • LIDAH TINTA',
            text: 'Coret kalimat atau detail pribadi yang terlalu sensitif sebelum diunggah ke ruang publik.'
        },
        {
            speaker: 'STAGE 2 • SI DUA MULUT',
            text: 'Pilih kata pengganti yang aman melalui pop-up opsi agar makna kalimat tidak memicu bahaya.'
        },
        {
            speaker: 'STAGE 3 • MATA PENGINTAI',
            text: 'Periksa ulang tiga postingan untuk menemukan celah lokasi, waktu, atau identitas.'
        },
        {
            speaker: 'STAGE 4 • GEMA',
            text: 'Bungkam potongan audio yang berisiko oversharing sebelum suaranya menyebar.'
        },
        {
            speaker: 'CATATAN PENTING',
            text: 'Jawaban yang kurang tepat akan mengisi bar Luka Lama. Semua nama dan kasus di game ini adalah fiksi.'
        }
    ];

    function renderHow(slideIdx = 0) {
        currentScreen = 'sub';
        menusEl.hidden = true;
        pageEl.classList.remove('title-mode');
        setScene('judul');
        pageEl.style.cssText = '';

        const idx = Math.max(0, Math.min(slideIdx, HOW_SLIDES.length - 1));
        const slide = HOW_SLIDES[idx];
        const isLast = idx >= HOW_SLIDES.length - 1;

        pageEl.innerHTML = `
            <div class="guide-chat-wrap" role="region" aria-label="Cara Bermain">
                <div class="omori-nameplate sketch-frame" id="howSpeaker">${slide.speaker}</div>
                <div class="omori-chatbox sketch-frame" id="howChatBox" tabindex="0" title="Klik untuk melanjutkan panduan">
                    <p class="omori-say" id="howSay"></p>
                    <span class="omori-cursor-hand" id="howCursor" hidden>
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
                    <span class="guide-step-meta" id="howStepMeta">Panduan ${idx + 1} / ${HOW_SLIDES.length} — ${isLast ? 'Klik kotak dialog untuk kembali ke menu' : 'Klik kotak dialog untuk lanjut'}</span>
                    <button type="button" class="guide-skip-btn" id="btnBack">Kembali</button>
                </div>
            </div>
        `;

        const sayEl = document.getElementById('howSay');
        const cursorEl = document.getElementById('howCursor');
        const chatBoxEl = document.getElementById('howChatBox');

        typeInto(sayEl, slide.text, () => {
            if (cursorEl) cursorEl.hidden = false;
        });

        function advanceHow() {
            if (sayEl.classList.contains('typing')) {
                stopTypewriter();
                sayEl.classList.remove('typing');
                sayEl.textContent = slide.text;
                if (cursorEl) cursorEl.hidden = false;
                return;
            }
            window.Sfx.play('click');
            if (!isLast) {
                renderHow(idx + 1);
            } else {
                renderTitle();
            }
        }

        chatBoxEl.onclick = advanceHow;
        chatBoxEl.onkeydown = (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                advanceHow();
            }
        };
        document.getElementById('btnBack').onclick = () => {
            stopTypewriter();
            window.Sfx.play('click');
            renderTitle();
        };
        chatBoxEl.focus({ preventScroll: true });
    }

    function renderGallery() {
        currentScreen = 'sub';
        menusEl.hidden = true;
        pageEl.classList.remove('title-mode');
        setScene('judul');
        pageEl.style.cssText = '';

        const gallerySections = [
            {
                id: 'naya',
                title: 'Ekspresi & Potret Naya',
                landscape: false,
                items: [
                    { src: "{{ asset('assets/potret/naya_stage_neutral.png') }}", label: 'Naya — Netral', pixel: true },
                    { src: "{{ asset('assets/potret/naya_stage_lega.png') }}", label: 'Naya — Lega', pixel: true },
                    { src: "{{ asset('assets/potret/naya_stage_melawan.png') }}", label: 'Naya — Melawan', pixel: true },
                    { src: "{{ asset('assets/potret/naya_stage_curiga.png') }}", label: 'Naya — Curiga', pixel: true },
                    { src: "{{ asset('assets/potret/naya_stage_cemas.png') }}", label: 'Naya — Cemas', pixel: true },
                    { src: "{{ asset('assets/potret/naya_stage_terluka.png') }}", label: 'Naya — Terluka', pixel: true },
                    ...Object.entries(window.GAME_ASSETS.ch).map(([k, v]) => ({
                        src: v,
                        label: k.replace(/^\d+_/, '').replace(/_/g, ' '),
                        pixel: true
                    }))
                ]
            },
            {
                id: 'pose',
                title: 'Pose Karakter Naya',
                landscape: false,
                items: Object.entries(window.GAME_ASSETS.body).map(([k, v]) => ({
                    src: v,
                    label: `Pose ${k.replace(/_/g, ' ')}`,
                    pixel: true
                }))
            },
            {
                id: 'monster',
                title: 'Empat Monster Bayangan',
                landscape: false,
                items: [
                    { src: "{{ asset('assets/monster/1_lidah_tinta_v2.png') }}", label: 'Lidah Tinta (Sketsa)', pixel: true },
                    { src: "{{ asset('assets/monster/1_lidah_tinta_v1.png') }}", label: 'Lidah Tinta (Klasik)', pixel: true },
                    { src: "{{ asset('assets/monster/1_lidah_tinta_boss.png') }}", label: 'Lidah Tinta (Boss)', pixel: true },
                    { src: "{{ asset('assets/monster/2_si_dua_mulut_v2.png') }}", label: 'Si Dua Mulut (Sketsa)', pixel: true },
                    { src: "{{ asset('assets/monster/2_si_dua_mulut_v1.png') }}", label: 'Si Dua Mulut (Klasik)', pixel: true },
                    { src: "{{ asset('assets/monster/3_mata_pengintai_v2.png') }}", label: 'Mata Pengintai (Sketsa)', pixel: true },
                    { src: "{{ asset('assets/monster/3_mata_pengintai.png') }}", label: 'Mata Pengintai (Klasik)', pixel: true },
                    { src: "{{ asset('assets/monster/4_gema_v2.png') }}", label: 'Gema (Sketsa)', pixel: true },
                    { src: "{{ asset('assets/monster/4_gema.png') }}", label: 'Gema (Klasik)', pixel: true },
                    { src: "{{ asset('assets/monster/4_gema_tv.png') }}", label: 'Gema (Terbaru)', pixel: true }
                ]
            },
            {
                id: 'latar',
                title: 'Latar Labirin',
                landscape: true,
                items: [
                    { src: "{{ asset('assets/latar/judul.png') }}", label: 'Latar Judul', pixel: true },
                    { src: "{{ asset('assets/latar/tinta.png') }}", label: 'Latar Lidah Tinta', pixel: true },
                    { src: "{{ asset('assets/latar/topeng.png') }}", label: 'Latar Si Dua Mulut', pixel: true },
                    { src: "{{ asset('assets/latar/mata.png') }}", label: 'Latar Mata Pengintai', pixel: true },
                    { src: "{{ asset('assets/latar/gema.png') }}", label: 'Latar Gema', pixel: true },
                    { src: "{{ asset('assets/latar/luka.png') }}", label: 'Latar Luka Lama', pixel: true },
                    { src: "{{ asset('assets/latar/fajar.png') }}", label: 'Latar Fajar', pixel: true }
                ]
            }
        ];

        const renderSection = (sec) => `
            <div class="gal-section" data-section="${sec.id}">
                <div class="gal-s1-section-title">${sec.title}</div>
                <div class="gal-s1-grid ${sec.landscape ? 'is-landscape' : ''}">
                    ${sec.items.map((item) => `
                        <figure class="gal-s1-card">
                            <div class="gal-s1-thumb">
                                <img src="${item.src}" alt="${item.label}" class="${item.pixel ? 'is-pixel' : ''}" loading="lazy">
                            </div>
                            <figcaption>${item.label}</figcaption>
                        </figure>
                    `).join('')}
                </div>
            </div>
        `;

        pageEl.innerHTML = `
            <div class="gal-stage1-wrap" role="dialog" aria-modal="true" aria-label="Galeri Arsip">
                <div class="omori-nameplate sketch-frame">GALERI ARSIP</div>
                <div class="omori-chatbox sketch-frame gal-stage1-box">
                    <div class="gal-topbar">
                        <div class="gal-topbar-info">
                            <h2>Arsip Visual Labirin</h2>
                            <p class="muted" id="galSubtitle" style="min-height:1.5em"></p>
                        </div>
                        <button type="button" class="gal-exit-btn" id="btnBack" aria-label="Keluar dari galeri">
                            <span aria-hidden="true">&#10005;</span>
                            <span>Exit</span>
                        </button>
                    </div>

                    <div class="gal-tabs-bar" role="tablist">
                        <button type="button" class="gal-tab-s1 is-active" data-filter="all">Semua</button>
                        <button type="button" class="gal-tab-s1" data-filter="naya">Potret Naya</button>
                        <button type="button" class="gal-tab-s1" data-filter="pose">Pose</button>
                        <button type="button" class="gal-tab-s1" data-filter="monster">Monster</button>
                        <button type="button" class="gal-tab-s1" data-filter="latar">Latar</button>
                    </div>

                    <div class="gal-scroll-area" id="galContent">
                        ${gallerySections.map(renderSection).join('')}
                    </div>
                </div>
            </div>
        `;

        const tabs = Array.from(pageEl.querySelectorAll('.gal-tab-s1'));
        const sections = Array.from(pageEl.querySelectorAll('.gal-section'));
        const scrollArea = document.getElementById('galContent');

        tabs.forEach((tab) => {
            tab.onclick = () => {
                window.Sfx.play('click');
                const filter = tab.getAttribute('data-filter');
                tabs.forEach((t) => t.classList.toggle('is-active', t === tab));
                sections.forEach((sec) => {
                    sec.hidden = filter !== 'all' && sec.getAttribute('data-section') !== filter;
                });
                if (scrollArea) scrollArea.scrollTop = 0;
            };
        });

        const exitGallery = () => {
            window.Sfx.play('click');
            document.removeEventListener('keydown', onEscGallery);
            renderTitle();
        };

        const onEscGallery = (e) => {
            if (e.key === 'Escape') exitGallery();
        };

        document.addEventListener('keydown', onEscGallery);
        document.getElementById('btnBack').onclick = exitGallery;
        typeInto(
            document.getElementById('galSubtitle'),
            'Koleksi ekspresi Naya, pose, monster bayangan, dan latar labirin.'
        );
    }

    updateSfxBtn();
    renderTitle();
    if (AUTO_START_STORY || new URLSearchParams(window.location.search).get('story') === '1') {
        window.MiniGame.resetProgress();
        renderStoryIntroGate();
    }
</script>
</body>
</html>
