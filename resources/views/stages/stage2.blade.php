@extends('layouts.game')

@section('title', 'Stage 2: Waspada Bisikan Pop-Up — Pikir Sebelum Posting')

@section('styles')
<style>
    .stage2-caption-wrap {
        font-size: clamp(15px, 1.4vw, 18px);
        line-height: 1.75;
        color: #16161d;
    }

    #omoriBook .book-pages {
        transition: opacity 0.22s ease, transform 0.22s ease;
    }

    #omoriBook .book-pages.is-leaving {
        opacity: 0;
        transform: translateX(-14px);
    }

    #omoriBook .book-pages.is-entering {
        animation: stage2PageEnter 0.34s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    @keyframes stage2PageEnter {
        from { opacity: 0; transform: translateX(16px); }
        to   { opacity: 1; transform: translateX(0); }
    }

    .stage2-difficulty-pill {
        display: inline-block;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        padding: 2px 8px;
        border: 2px solid #16161d;
        background: #ece7dc;
        color: #16161d;
        margin-left: 8px;
        vertical-align: middle;
    }

    .stage2-difficulty-pill.is-hard {
        background: #f5d0d6;
        color: #5b1121;
        border-color: #7c162b;
    }

    #captionContainer .stage2-blank {
        display: inline-flex;
        align-items: baseline;
        gap: 4px;
        font: inherit;
        font-weight: 700;
        padding: 0 7px 1px;
        margin: 0 2px;
        border: none;
        border-radius: 4px;
        box-shadow: none;
        background: rgba(174, 180, 204, 0.18);
        color: #252236;
        cursor: pointer;
        transition: background 0.16s ease, color 0.16s ease, transform 0.14s ease;
        vertical-align: baseline;
        text-align: left;
    }

    #captionContainer .stage2-blank:hover:not(:disabled) {
        transform: translateY(-1px);
        background: rgba(217, 154, 43, 0.25);
        color: #16161d;
    }

    #captionContainer .stage2-blank.is-active-slot {
        background: rgba(255, 229, 153, 0.45);
        color: #16161d;
    }

    #captionContainer .stage2-blank.is-filled-neutral {
        background: rgba(174, 180, 204, 0.28);
        color: #16161d;
    }

    #captionContainer .stage2-blank.is-filled-safe {
        background: rgba(143, 191, 174, 0.36);
        color: #124933;
    }

    #captionContainer .stage2-blank.is-filled-danger {
        background: rgba(255, 112, 136, 0.28);
        color: #7c162b;
    }

    #captionContainer .stage2-blank.is-hint-ready {
        background: rgba(255, 229, 153, 0.5);
        animation: hintPulseGlow 1.5s ease-in-out infinite;
    }

    @keyframes hintPulseGlow {
        0%, 100% { background-color: rgba(255, 229, 153, 0.38); }
        50%      { background-color: rgba(245, 208, 97, 0.72); }
    }

    #captionContainer .stage2-blank.slot-stamped {
        animation: slotInkSettle 0.26s ease-out;
    }

    @keyframes slotInkSettle {
        0%   { background-color: rgba(255, 229, 153, 0.55); }
        100% { background-color: rgba(174, 180, 204, 0.28); }
    }

    #captionContainer .stage2-blank:disabled {
        cursor: default;
        opacity: 0.96;
    }

    .stage2-slot-tag {
        display: inline-block;
        font-size: 10px;
        font-weight: 700;
        line-height: 1.2;
        padding: 0 4px;
        border: 1.5px solid currentColor;
        border-radius: 3px;
        opacity: 0.72;
        vertical-align: middle;
    }

    /* Blind Pop-Up Modal (OMORI sketch style) */
    .popup-mystery-card {
        width: min(560px, 92vw);
        background: #faf7f0;
        color: #16161d;
        border: 3px solid #16161d;
        box-shadow: 8px 8px 0 #16161d;
        padding: 20px 22px;
        position: relative;
        animation: popInSketch 0.18s ease-out;
    }

    @keyframes popInSketch {
        from { opacity: 0; transform: scale(0.94) translateY(8px); }
        to   { opacity: 1; transform: scale(1) translateY(0); }
    }

    .popup-mystery-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 12px;
    }

    .popup-mystery-badge {
        display: inline-block;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        padding: 3px 8px;
        background: #16161d;
        color: #faf7f0;
        margin-bottom: 6px;
    }

    .popup-mystery-title {
        margin: 0;
        font-size: 19px;
        line-height: 1.25;
        color: #16161d;
    }

    .popup-close-btn {
        background: #fff;
        color: #16161d;
        border: 2px solid #16161d;
        font-weight: 700;
        padding: 4px 10px;
        cursor: pointer;
    }

    .popup-close-btn:hover {
        background: #ece7dc;
    }

    .popup-phrase-box {
        background: #ffffff;
        border: 2.5px solid #16161d;
        padding: 16px 18px;
        margin: 12px 0;
        font-size: 17.5px;
        line-height: 1.55;
        font-weight: 600;
        color: #16161d;
        position: relative;
        box-shadow: inset 0 0 0 2px rgba(22, 22, 29, 0.06);
    }

    .popup-phrase-box.is-rerolling {
        animation: rerollFlash 0.22s ease;
    }

    @keyframes rerollFlash {
        0%   { transform: translateX(-4px); opacity: 0.5; }
        50%  { transform: translateX(4px); opacity: 0.85; }
        100% { transform: translateX(0); opacity: 1; }
    }

    .popup-hint-banner {
        padding: 9px 12px;
        margin-bottom: 12px;
        border: 2px solid #16161d;
        font-size: 13px;
        font-weight: 700;
        line-height: 1.4;
    }

    .popup-hint-banner.is-safe {
        background: rgba(143, 191, 174, 0.35);
        border-color: #227a56;
        color: #103b29;
    }

    .popup-hint-banner.is-trap {
        background: rgba(255, 112, 136, 0.24);
        border-color: #b52b45;
        color: #6b1123;
    }

    .popup-hint-note {
        margin: 0 0 16px;
        font-size: 13px;
        color: #4b475c;
        line-height: 1.45;
    }

    .popup-decision-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    .popup-btn-accept,
    .popup-btn-reject {
        padding: 11px 14px;
        font-size: 14px;
        font-weight: 700;
        border: 2.5px solid #16161d;
        cursor: pointer;
        transition: transform 0.12s ease, box-shadow 0.12s ease;
        box-shadow: 3px 3px 0 #16161d;
    }

    .popup-btn-accept {
        background: #8fbfae;
        color: #102920;
    }

    .popup-btn-reject {
        background: #f5d0d6;
        color: #5b1121;
    }

    .popup-btn-accept:hover,
    .popup-btn-reject:hover {
        transform: translate(-1px, -1px);
        box-shadow: 4px 4px 0 #16161d;
    }

    .popup-btn-accept:active,
    .popup-btn-reject:active {
        transform: translate(2px, 2px);
        box-shadow: 1px 1px 0 #16161d;
    }

    .stage2-feedback-list {
        margin-top: 8px;
        padding-top: 7px;
        border-top: 2px dashed rgba(22, 22, 29, 0.22);
        display: grid;
        gap: 4px;
        font-size: 12px;
        line-height: 1.32;
    }

    .stage2-fb-item {
        padding: 4px 8px;
        border: 1.5px solid #16161d;
        background: rgba(255, 255, 255, 0.72);
    }

    .stage2-fb-item.is-ok {
        border-color: #227a56;
        background: rgba(143, 191, 174, 0.25);
    }

    .stage2-fb-item.is-bad {
        border-color: #b52b45;
        background: rgba(255, 112, 136, 0.2);
    }

    .omori-icon-action svg[hidden],
    .omori-icon-action span[hidden] {
        display: none !important;
    }

    .omori-icon-action.action-sword {
        transition: width 0.25s cubic-bezier(0.22, 1, 0.36, 1),
                    background-color 0.25s ease,
                    border-color 0.25s ease,
                    color 0.25s ease,
                    padding 0.25s ease;
    }

    .omori-icon-action.action-sword.is-confirm-ready {
        display: inline-flex;
        flex-direction: row;
        align-items: center;
        justify-content: center;
        gap: 7px;
        width: auto;
        min-width: 118px;
        padding: 0 15px;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        background: #181426;
        border: 3px solid #aeb4cc;
        border-radius: 12px 9px 13px 10px;
        box-shadow: 0 0 0 3px #000, 0 6px 18px rgba(0, 0, 0, .85);
        color: #f5f2ff;
        animation: turbBoilHeavy .36s steps(1) infinite, actionJitter .48s steps(2) infinite;
    }

    .omori-icon-action.action-next-page {
        display: inline-flex;
        flex-direction: row;
        align-items: center;
        justify-content: center;
        gap: 7px;
        width: auto;
        min-width: 118px;
        padding: 0 15px;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        background: #1a0810;
        border: 3px solid #e85574;
        border-radius: 12px 9px 13px 10px;
        box-shadow: 0 0 0 3px #000, 0 6px 18px rgba(0, 0, 0, .85);
        color: #ffd4de;
        animation: turbBoilHeavy .36s steps(1) infinite, actionJitter .48s steps(2) infinite;
        transition: background-color 0.25s ease, border-color 0.25s ease, color 0.25s ease;
    }

    .omori-icon-action.action-next-page.is-friendly {
        background: #241d0d;
        border-color: #f5d061;
        color: #fff3c4;
        animation: turbBoilHeavy .45s steps(1) infinite;
    }

    .omori-icon-action.action-next-page.is-danger {
        background: #1a0810;
        border-color: #e85574;
        color: #ffd4de;
        animation: turbBoilHeavy .36s steps(1) infinite, actionJitter .42s steps(2) infinite;
    }

    .omori-icon-action.action-next-page svg,
    .omori-icon-action.action-sword.is-confirm-ready svg {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
    }

    .omori-icon-action.action-next-page:disabled {
        background: #0d0c12;
        color: rgba(214, 210, 224, 0.36);
        border-color: rgba(214, 210, 224, 0.28);
        box-shadow: 0 0 0 3px #000, 0 4px 12px rgba(0, 0, 0, .6);
        cursor: not-allowed;
        animation: none;
        transform: none;
    }

    /* Stage 2 Theater + Dual Mask Curtains (clean & fast like Stage 1) */
    .stage2-curtains .curtain-panel {
        background: repeating-linear-gradient(
            90deg,
            rgba(16, 13, 28, 0.96) 0px,
            rgba(28, 22, 48, 0.96) 24px,
            rgba(13, 10, 22, 0.98) 48px
        );
        border-color: #2f2848;
        display: flex;
        align-items: center;
        overflow: hidden;
    }

    .stage2-curtains .curtain-left {
        justify-content: flex-end;
        box-shadow: inset -14px 0 32px rgba(0, 0, 0, 0.72);
    }

    .stage2-curtains .curtain-right {
        justify-content: flex-start;
        box-shadow: inset 14px 0 32px rgba(0, 0, 0, 0.72);
    }

    .curtain-mask-half {
        width: clamp(120px, 18vw, 220px);
        height: auto;
        opacity: 0.92;
        filter: drop-shadow(0 8px 20px rgba(0, 0, 0, 0.85));
    }

    .stage2-curtains .curtain-left .curtain-mask-half {
        margin-right: 12px;
        transform: rotate(-4deg);
    }

    .stage2-curtains .curtain-right .curtain-mask-half {
        margin-left: 12px;
        transform: rotate(4deg);
    }

    @media (max-width: 640px) {
        .popup-decision-row {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('custom_stage')
    <div class="omori-dark-vignette" aria-hidden="true"></div>
    <div class="omori-danger-tint" id="dangerTint" aria-hidden="true"></div>

    <svg id="bgArsiranLayer" class="bg-arsiran-layer" viewBox="0 0 1200 720" preserveAspectRatio="none" aria-hidden="true"></svg>

    <audio id="stage2Bgm" src="{{ asset('assets/audio/stage1-bgm.mp3') }}" loop preload="auto"></audio>

    <div class="stage-curtains stage2-curtains" id="stageCurtains" aria-hidden="true">
        <div class="curtain-panel curtain-left">
            <svg class="curtain-mask-half" viewBox="0 0 180 220" aria-hidden="true">
                <path d="M24,38 C52,16 128,16 154,38 C166,92 152,164 90,204 C28,164 14,92 24,38 Z"
                      fill="#e3e5ee" stroke="#16161d" stroke-width="5"/>
                <path d="M112,24 L98,58 L114,76 L104,96" fill="none" stroke="#16161d" stroke-width="3.5" stroke-linecap="round"/>
                <ellipse cx="62" cy="88" rx="14" ry="18" fill="#16161d"/>
                <ellipse cx="118" cy="88" rx="14" ry="18" fill="#16161d"/>
                <path d="M50,134 Q90,174 130,134 Q90,154 50,134 Z" fill="#16161d"/>
            </svg>
        </div>
        <div class="curtain-panel curtain-right">
            <svg class="curtain-mask-half" viewBox="0 0 180 220" aria-hidden="true">
                <path d="M26,38 C52,18 128,18 156,38 C166,94 150,164 90,204 C30,164 14,94 26,38 Z"
                      fill="#cfd3e2" stroke="#16161d" stroke-width="5"/>
                <path d="M126,26 L108,64 L122,88 L98,128 L112,152" fill="none" stroke="#16161d" stroke-width="3.5" stroke-linecap="round"/>
                <path d="M44,82 L76,94 L48,104 Z" fill="#16161d"/>
                <path d="M136,82 L104,94 L132,104 Z" fill="#16161d"/>
                <path d="M46,128 L66,144 L80,130 L92,146 L106,130 L120,144 L134,128 L120,176 L90,184 L60,176 Z"
                      fill="#9e3b52" stroke="#16161d" stroke-width="4" stroke-linejoin="round"/>
            </svg>
        </div>
    </div>

    <div class="omori-topbar">
        <div></div>

        <div class="stage-progress-wrap">
            <div class="stage-progress-meta">
                <span id="stageProgressStep">KALIMAT 1 / 5</span>
                <span>ALUR STAGE 2</span>
            </div>
            <div class="stage-progress-bar sketch-frame" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" id="stageProgressBar">
                <div class="stage-progress-inner">
                    <div class="stage-progress-fill" id="stageProgressFill" style="width:0%"></div>
                    <span class="stage-progress-pct" id="stageProgressPct">0%</span>
                </div>
            </div>
        </div>

        <div class="row">
            <button type="button" id="openGuideBtn" class="icon-btn" title="Cara kerja Stage 2" aria-label="Cara kerja Stage 2">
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
                 src="{{ asset('assets/monster/2_si_dua_mulut_v2.png') }}"
                 alt="Monster Si Dua Mulut"
                 title="Klik untuk mendengar bisikan Si Dua Mulut">
        </div>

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
                            <div class="stat-fill ink" id="slotBar" style="width:0%"></div>
                            <span class="stat-val" id="slotVal">0/2</span>
                        </div>
                    </div>
                </div>
            </aside>

            <button type="button" id="hintSkillBtn" class="skill-lantern-btn sketch-frame" disabled aria-label="Skill Lentera Hint" title="Pilih 3 bagian aman untuk membuka Lentera Hint">
                <div class="skill-lantern-head">
                    <span class="lantern-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="18" height="18"><path fill="currentColor" d="M9 2h6v2h-1v2.1c2.28.46 4 2.48 4 4.9v5a3 3 0 0 1-3 3h-1v2h-4v-2H9a3 3 0 0 1-3-3v-5c0-2.42 1.72-4.44 4-4.9V4H9V2zm3 6a3 3 0 0 0-3 3v5a1 1 0 0 0 1 1h4a1 1 0 0 0 1-1v-5a3 3 0 0 0-3-3z"/></svg>
                    </span>
                    <div>
                        <div class="lantern-title">LENTERA HINT</div>
                        <div class="lantern-status" id="hintStatus">Isi 0/3 pilihan aman</div>
                    </div>
                </div>
                <div class="lantern-charge-bar" aria-hidden="true">
                    <span class="charge-pip" data-pip="1"></span>
                    <span class="charge-pip" data-pip="2"></span>
                    <span class="charge-pip" data-pip="3"></span>
                </div>
            </button>
        </div>

        <section class="omori-center-col">
            <div class="omori-book sketch-frame" id="omoriBook">
                <div class="book-ribbon" aria-hidden="true"></div>
                <div class="book-spine" aria-hidden="true">
                    <span class="book-ring"></span>
                    <span class="book-ring"></span>
                    <span class="book-ring"></span>
                    <span class="book-ring"></span>
                    <span class="book-ring"></span>
                </div>
                <div class="book-pages">
                    <div class="book-header" style="padding-right:22px;">
                        <span><strong id="bookTitle">RENCANA LIBURAN</strong></span>
                        <span>Terisi: <strong id="filledCount">0</strong> / <strong id="totalSlotCount">2</strong></span>
                    </div>
                    <div class="book-sentence stage2-caption-wrap" id="captionContainer"></div>
                    <div id="feedbackBox" class="stage2-feedback-list" hidden></div>
                </div>
            </div>
        </section>

        <aside class="omori-card monster-card sticky-note" id="monsterCard" title="Klik untuk mendengar bisikan Si Dua Mulut">
            <div class="sticky-tape" aria-hidden="true"></div>
            <div class="emotion-tag mood-monster" id="monEmotion">MENGINTAI</div>
            <div class="card-portrait">
                <img src="{{ asset('assets/monster/2_si_dua_mulut_v2.png') }}" alt="Si Dua Mulut">
            </div>
            <div class="omori-card-name">SI DUA MULUT</div>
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
                    <span>Kesalahan</span>
                    <span class="meter" id="wrongMeter"></span>
                </div>
            </div>
        </aside>
    </div>

    <div class="omori-actions">
        <button type="button" class="omori-icon-action action-sword" id="confirmBtn" title="Konfirmasi &amp; Lawan Si Dua Mulut" aria-label="Konfirmasi dan lawan">
            <svg class="icon-sword" viewBox="0 0 24 24" aria-hidden="true"><path d="M19.5 3.5l-1.4 4.2-7.4 7.4 1.6 1.6-1.4 1.4-2.1-2.1-3.2 3.2-1.4-1.4 3.2-3.2-2.1-2.1 1.4-1.4 1.6 1.6 7.4-7.4 4.2-1.4z"/></svg>
            <svg class="icon-check" viewBox="0 0 24 24" aria-hidden="true" hidden style="width:18px;height:18px"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
            <span class="confirm-label" hidden>Confirm</span>
        </button>
        <button type="button" class="omori-icon-action action-next-page" id="nextQuestionBtn" disabled title="Selesaikan soal ini dulu untuk lanjut" aria-label="Lanjut ke soal berikutnya">
            <span>Next</span>
            <svg viewBox="0 0 24 24" aria-hidden="true" style="width:18px;height:18px"><path d="M5 12h12.17l-4.58-4.59L14 6l7 7-7 7-1.41-1.41L17.17 13H5v-1z"/></svg>
        </button>
        <a class="btn omori-icon-action action-sword is-next" id="nextStageBtn" href="{{ route('stage.show', 3) }}" hidden title="Lanjut ke Stage 3" aria-label="Lanjut ke Stage 3">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19.5 3.5l-1.4 4.2-7.4 7.4 1.6 1.6-1.4 1.4-2.1-2.1-3.2 3.2-1.4-1.4 3.2-3.2-2.1-2.1 1.4-1.4 1.6 1.6 7.4-7.4 4.2-1.4z"/></svg>
        </a>
        <button type="button" class="omori-icon-action action-recycle" id="resetBtn" title="Reset pilihan kalimat ini" aria-label="Reset pilihan">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4V1L8 5l4 4V6c3.31 0 6 2.69 6 6 0 1.01-.25 1.97-.7 2.8l1.46 1.46A7.93 7.93 0 0 0 20 12c0-4.42-3.58-8-8-8zm0 14c-3.31 0-6-2.69-6-6 0-1.01.25-1.97.7-2.8L5.24 7.74A7.93 7.93 0 0 0 4 12c0 4.42 3.58 8 8 8v3l4-4-4-4v3z"/></svg>
        </button>
        <button type="button" class="omori-icon-action action-recycle" id="retryBtn" hidden title="Ulangi" aria-label="Ulangi">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4V1L8 5l4 4V6c3.31 0 6 2.69 6 6 0 1.01-.25 1.97-.7 2.8l1.46 1.46A7.93 7.93 0 0 0 20 12c0-4.42-3.58-8-8-8zm0 14c-3.31 0-6-2.69-6-6 0-1.01.25-1.97.7-2.8L5.24 7.74A7.93 7.93 0 0 0 4 12c0 4.42 3.58 8 8 8v3l4-4-4-4v3z"/></svg>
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
    {{-- Blind / Mystery Pop-Up Modal --}}
    <div id="wordPopupModal" class="modal-backdrop" hidden>
        <div class="popup-mystery-card" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
            <div class="popup-mystery-head">
                <div>
                    <span class="popup-mystery-badge" id="modalBadge">POP-UP BISIKAN • BAGIAN 1</span>
                    <h2 class="popup-mystery-title" id="modalTitle">Si Dua Mulut Menawarkan Kalimat...</h2>
                </div>
                <button type="button" class="popup-close-btn" id="closeModalBtn">Tutup</button>
            </div>

            <div class="popup-phrase-box" id="popupPhraseBox">
                &ldquo;<span id="popupPhraseText">...</span>&rdquo;
            </div>

            <div id="popupHintBanner" class="popup-hint-banner" hidden></div>

            <p class="popup-hint-note" id="popupHintNote">
                Kamu tidak tahu kalimat apa yang akan muncul berikutnya. Pakai jika aman, atau tolak untuk memunculkan bisikan lain.
            </p>

            <div class="popup-decision-row">
                <button type="button" class="popup-btn-accept" id="acceptPopupBtn">Pakai Kalimat Ini</button>
                <button type="button" class="popup-btn-reject" id="rejectPopupBtn">Tolak &amp; Munculkan Lain</button>
            </div>
        </div>
    </div>

    {{-- OMORI-style Briefing Modal --}}
    <div id="stage2GuideModal" class="modal-backdrop" hidden>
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

    <div id="blackoutOverlay" class="blackout-overlay" hidden></div>
@endsection

@section('scripts')
<script>
    const stage2Sentences = [
        {
            title: 'Rencana Liburan',
            parts: [
                '"Besok aku dan keluarga berlibur ke ',
                ', jadi rumah bakal ',
                ' sampai hari Minggu!"'
            ],
            slots: {
                1: [
                    { id: 'q1_1a', text: 'Villa Mawar B2', safe: false, reason: 'Berbahaya! Membocorkan nama dan blok penginapan spesifik ke publik.' },
                    { id: 'q1_1b', text: 'luar kota', safe: true, reason: 'Aman! Tidak menyebut alamat atau lokasi spesifik.' },
                    { id: 'q1_1c', text: 'Puncak Km 14', safe: false, reason: 'Oversharing! Menyebut titik lokasi detail mempermudah pelacakan.' }
                ],
                2: [
                    { id: 'q1_2a', text: 'dijaga kerabat', safe: true, reason: 'Aman! Tidak memberi tahu bahwa rumah dalam keadaan kosong.' },
                    { id: 'q1_2b', text: 'kosong total', safe: false, reason: 'Berbahaya! Mengumumkan rumah kosong mengundang risiko pencurian.' },
                    { id: 'q1_2c', text: 'tanpa penjaga', safe: false, reason: 'Berbahaya! Menyebut rumah tidak dijaga sangat rawan kejahatan.' }
                ]
            }
        },
        {
            title: 'Pulang Malam',
            parts: [
                '"Akhirnya tugas selesai! Malam ini aku pulang ',
                ' lewat ',
                ' ya."'
            ],
            slots: {
                1: [
                    { id: 'q2_1a', text: 'sendirian', safe: false, reason: 'Menjebak! Menyatakan sedang sendirian di malam hari berisiko tinggi.' },
                    { id: 'q2_1b', text: 'bareng teman', safe: true, reason: 'Aman! Tidak menunjukkan kondisi rentan sendirian.' },
                    { id: 'q2_1c', text: 'pukul 23:30', safe: false, reason: 'Berbahaya! Membocorkan jam rutin kepulangan membuka pola harianmu.' }
                ],
                2: [
                    { id: 'q2_2a', text: 'Gang Mawar', safe: false, reason: 'Berbahaya! Rute jalan spesifik mudah dimanfaatkan penguntit.' },
                    { id: 'q2_2b', text: 'jalan besar', safe: true, reason: 'Aman! Gambaran umum tanpa menyebut nama jalan atau gang spesifik.' },
                    { id: 'q2_2c', text: 'gang sepi', safe: false, reason: 'Menjebak! Memberi tahu rute sepi di malam hari sangat berbahaya.' }
                ]
            }
        },
        {
            title: 'Unboxing Paket',
            parts: [
                '"Paket kuliahku sudah datang! Aku cuma bagikan foto ',
                ', menulis ',
                ', dan menyebut area ',
                '."'
            ],
            slots: {
                1: [
                    { id: 'q3_1a', text: 'kartu KTM', safe: false, reason: 'Menjebak! Foto KTM memuat NIM dan tanggal lahir untuk verifikasi.' },
                    { id: 'q3_1b', text: 'isi paket', safe: true, reason: 'Aman! Membagikan isi barang tanpa menampilkan dokumen identitas.' },
                    { id: 'q3_1c', text: 'label resi', safe: false, reason: 'Berbahaya! Label resi memuat nama lengkap, nomor HP, dan alamat.' }
                ],
                2: [
                    { id: 'q3_2a', text: 'nomor HP', safe: false, reason: 'Oversharing! Menyebar nomor pribadi rawan spam dan penipuan.' },
                    { id: 'q3_2b', text: 'ulasan barang', safe: true, reason: 'Aman! Membahas kualitas barang tanpa menyertakan data pribadi.' },
                    { id: 'q3_2c', text: 'NIM lengkap', safe: false, reason: 'Menjebak! Nomor induk mahasiswa sering dipakai untuk akses portal.' }
                ],
                3: [
                    { id: 'q3_3a', text: 'sekitar kampus', safe: true, reason: 'Aman! Memberi gambaran umum tanpa alamat kos atau nomor kamar.' },
                    { id: 'q3_3b', text: 'Kos Melati 04', safe: false, reason: 'Berbahaya! Membuka nama kos dan nomor kamar secara terbuka.' },
                    { id: 'q3_3c', text: 'Komplek F7', safe: false, reason: 'Berbahaya! Menyebut komplek tempat tinggal memudahkan pelacakan.' }
                ]
            }
        },
        {
            title: 'Keamanan Akun',
            parts: [
                '"Untuk verifikasi akun, aku cek lewat ',
                ', memakai sandi ',
                ', dan cukup memberi ',
                '!"'
            ],
            slots: {
                1: [
                    { id: 'q4_1a', text: 'tautan random', safe: false, reason: 'Berbahaya! Tautan acak berisiko phishing pencurian akun.' },
                    { id: 'q4_1b', text: 'situs resmi', safe: true, reason: 'Aman! Memverifikasi lewat jalur resmi mencegah penipuan.' },
                    { id: 'q4_1c', text: 'DM asing', safe: false, reason: 'Menjebak! Akun tak dikenal sering menyamar sebagai panitia.' }
                ],
                2: [
                    { id: 'q4_2a', text: 'tanggal lahir', safe: false, reason: 'Menjebak! Tanggal lahir mudah ditebak dari postingan ulang tahun.' },
                    { id: 'q4_2b', text: 'kombinasi acak', safe: true, reason: 'Aman! Sandi acak sulit ditebak dan tidak membocorkan data diri.' },
                    { id: 'q4_2c', text: 'nama ibu', safe: false, reason: 'Berbahaya! Nama ibu kandung sering jadi pertanyaan keamanan bank.' }
                ],
                3: [
                    { id: 'q4_3a', text: 'kode OTP', safe: false, reason: 'Fatal! Kode OTP bersifat rahasia dan tidak boleh dibagikan.' },
                    { id: 'q4_3b', text: 'foto KTP', safe: false, reason: 'Jebakan klasik! Foto KTP rawan disalahgunakan untuk pinjol ilegal.' },
                    { id: 'q4_3c', text: 'email kampus', safe: true, reason: 'Aman! Cukup memakai email institusi resmi tanpa membocorkan OTP/KTP.' }
                ]
            }
        },
        {
            title: 'Kolaborasi Proyek',
            parts: [
                '"Untuk kerja tim minggu ini, silakan buka ',
                ', masuk memakai ',
                ', dan hubungi ',
                ' ya!"'
            ],
            slots: {
                1: [
                    { id: 'q5_1a', text: 'folder publik', safe: false, reason: 'Sangat menjebak! Folder publik bisa diakses siapa saja di internet.' },
                    { id: 'q5_1b', text: 'dokumen tim', safe: true, reason: 'Aman! Membatasi akses dokumen menjaga kerahasiaan data proyek.' },
                    { id: 'q5_1c', text: 'arsip terbuka', safe: false, reason: 'Berbahaya! Arsip terbuka rentan membocorkan data peserta.' }
                ],
                2: [
                    { id: 'q5_2a', text: 'sandi proyek2026', safe: false, reason: 'Menjebak! Menyebar kata sandi standar di caption sangat berisiko.' },
                    { id: 'q5_2b', text: 'email kampus', safe: true, reason: 'Aman! Setiap anggota memakai akun resmi masing-masing.' },
                    { id: 'q5_2c', text: 'akun pribadiku', safe: false, reason: 'Berbahaya! Membagikan akses akun pribadi menghilangkan kendali.' }
                ],
                3: [
                    { id: 'q5_3a', text: 'grup resmi', safe: true, reason: 'Aman! Komunikasi lewat grup resmi menjaga privasi nomor pribadi.' },
                    { id: 'q5_3b', text: 'WA 0857-1122', safe: false, reason: 'Oversharing! Mencantumkan nomor HP pribadi di ruang publik.' },
                    { id: 'q5_3c', text: 'PIN loker', safe: false, reason: 'Menjebak! Terdengar membantu tim, padahal membocorkan PIN fisik.' }
                ]
            }
        }
    ];

    const MONSTER_LURK_LEVELS = [
        { scale: 0.78, opacity: 0.42, brightness: 0.45, y: 18,  label: 'MENGINTAI',   danger: 0 },
        { scale: 0.88, opacity: 0.56, brightness: 0.62, y: 12,  label: 'MENDEKAT',    danger: 0.16 },
        { scale: 1.00, opacity: 0.68, brightness: 0.75, y: 6,   label: 'MENATAP',     danger: 0.32 },
        { scale: 1.14, opacity: 0.80, brightness: 0.88, y: 0,   label: 'MENGANCAM',   danger: 0.48 },
        { scale: 1.28, opacity: 0.90, brightness: 0.98, y: -6,  label: 'MENERKAM',    danger: 0.66 },
        { scale: 1.42, opacity: 0.96, brightness: 1.05, y: -12, label: 'DI DEPANMU!', danger: 0.85 }
    ];

    const EMOTION_META = {
        '06_pegang_ponsel':        { label: 'NEUTRAL', cls: 'mood-bimbang', mood: 'normal', img: '/assets/potret/naya_stage_neutral.png' },
        '11_lega':                 { label: 'LEGA',    cls: 'mood-lega',    mood: 'happy',  img: '/assets/potret/naya_stage_lega.png' },
        '12_melawan':              { label: 'MELAWAN', cls: 'mood-melawan', mood: 'tense',  img: '/assets/potret/naya_stage_melawan.png' },
        '07_curiga':               { label: 'CURIGA',  cls: 'mood-curiga',  mood: 'tense',  img: '/assets/potret/naya_stage_curiga.png' },
        '04_cemas':                { label: 'CEMAS',   cls: 'mood-curiga',  mood: 'afraid', img: '/assets/potret/naya_stage_cemas.png' },
        '02_menangis_kilas_balik': { label: 'TERLUKA', cls: 'mood-terluka', mood: 'afraid', img: '/assets/potret/naya_stage_terluka.png' }
    };

    const AMBIENT_SOUNDS = ['ambientWhisper', 'ambientCreak', 'ambientDrip'];

    const guideSlides = [
        { speaker: 'NAYA', mood: 'tense',  text: 'Ada 5 kalimat berbeda yang masing-masing punya 2–3 bagian kosong. Semakin ke kalimat 5, jebakannya makin rumit!' },
        { speaker: 'NAYA', mood: 'normal', text: 'Ketuk tiap bagian kosong untuk memunculkan Blind Pop-Up. Kamu tidak tahu kalimat apa yang akan muncul — pilih "Pakai" jika aman atau "Tolak" untuk menarik bisikan lain!' },
        { speaker: 'NAYA', mood: 'afraid', text: 'Hati-hati! Memakai kalimat berbahaya akan menambah arsiran gelap di layar dan memanggil Si Dua Mulut di tengah.' },
        { speaker: 'NAYA', mood: 'happy',  text: 'Mengisi 3 bagian dengan aman akan mengisi LENTERA HINT. Aktifkan lalu buka bagian mana pun yang ingin kamu bantu!' }
    ];

    const doubtfulPickLines = [
        { speaker: 'NAYA', text: 'Hmm... kedengarannya sih wajar, tapi aman nggak ya kalau dibaca orang asing?', portrait: '07_curiga', mood: 'tense' },
        { speaker: 'NAYA', text: 'Sudah masuk ke kalimat. Rasanya agak mengganjal, atau aku saja yang terlalu cemas?', portrait: '04_cemas', mood: 'tense' },
        { speaker: 'NAYA', text: 'Bisa jadi ini aman... tapi bisa juga jebakan. Aku cek lagi sebelum Confirm deh.', portrait: '06_pegang_ponsel', mood: 'normal' },
        { speaker: 'SI DUA MULUT', text: 'Hehe, pilihan yang manis... yakin tidak ada yang terlewat di kalimat itu?', portrait: '07_curiga', mood: 'tense' },
        { speaker: 'NAYA', text: 'Tulisannya sudah terisi. Menurutmu ini sudah cukup aman untuk diposting?', portrait: '07_curiga', mood: 'normal' }
    ];
    const idleDialogLines = [
        { text: 'Ketuk bagian kosong untuk membuka Blind Pop-Up. Jangan terkecoh kalimat yang terdengar wajar!', portrait: '06_pegang_ponsel', mood: 'normal' },
        { text: 'Kalau ragu pada salah satu kalimat, tolak saja agar muncul bisikan lain yang aman.', portrait: '12_melawan', mood: 'normal' },
        { text: 'Isi 3 bagian dengan aman untuk menyalakan Lentera Hint di kalimat tersulit!', portrait: '07_curiga', mood: 'tense' }
    ];

    const MAX_HINT_CHARGE = 3;
    let currentSentenceIdx = 0;
    const chosen = {};
    const queues = {};
    const sentenceScores = [];
    const sentenceReviews = [];
    let activeSlot = null;
    let currentCandidate = null;
    let isLocked = false;
    let stageEntered = false;
    let isPaused = false;
    let wrongCount = 0;
    let hintCharge = 0;
    let hintArmed = false;
    let peekTimer = null;
    let hideMonTimer = null;
    let ambientTimer = null;
    let lastAmbientIdx = -1;
    let paragraphTypeTimer = null;
    let guideIndex = 0;
    let guideShownOnce = false;
    let dialogIndex = 0;

    function currentS() {
        return stage2Sentences[currentSentenceIdx];
    }

    function slotCount() {
        return Object.keys(currentS().slots).length;
    }

    function shuffleArray(arr) {
        const copy = arr.slice();
        for (let i = copy.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [copy[i], copy[j]] = [copy[j], copy[i]];
        }
        return copy;
    }

    function refillQueue(slot, excludeId) {
        let pool = shuffleArray(currentS().slots[slot]);
        if (excludeId && pool.length > 1 && pool[0].id === excludeId) {
            pool.push(pool.shift());
        }
        queues[slot] = pool;
    }

    function drawNextCandidate(slot) {
        const lastId = currentCandidate ? currentCandidate.id : null;
        if (!queues[slot] || queues[slot].length === 0) {
            refillQueue(slot, lastId);
        }
        currentCandidate = queues[slot].shift();
    }

    function syncBgm(muted, paused) {
        const bgm = document.getElementById('stage2Bgm');
        if (!bgm || !stageEntered || isLocked) return;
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

    function clearAmbientTimer() {
        if (ambientTimer) { clearTimeout(ambientTimer); ambientTimer = null; }
    }

    function hideMonsterNow() {
        const monEl = document.getElementById('mon');
        if (monEl) {
            monEl.classList.remove('is-peeking');
            monEl.style.opacity = '0';
        }
    }

    function scheduleNextPeek() {
        if (peekTimer) { clearTimeout(peekTimer); peekTimer = null; }
        if (!stageEntered || isLocked || isPaused || !guideShownOnce) return;
        const delay = 5200 + Math.floor(Math.random() * 2200);
        peekTimer = setTimeout(() => {
            if (!stageEntered || isLocked || isPaused) return;
            flashMonsterGlimpse(Math.min(5, wrongCount), 1350);
            scheduleNextPeek();
        }, delay);
    }

    function scheduleNextAmbient() {
        clearAmbientTimer();
        if (!stageEntered || isLocked || isPaused || !guideShownOnce) return;
        const modal = document.getElementById('stage2GuideModal');
        if (modal && !modal.hidden) return;
        const delay = 7000 + Math.floor(Math.random() * 6000);
        ambientTimer = setTimeout(() => {
            if (!stageEntered || isLocked || isPaused) return;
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
            clearMonsterTimers();
            clearAmbientTimer();
            hideMonsterNow();
        } else {
            scheduleNextPeek();
            scheduleNextAmbient();
        }
    };

    function flipBook() {
        const book = document.getElementById('omoriBook');
        if (!book) return;
        book.classList.remove('page-flip');
        void book.offsetWidth;
        book.classList.add('page-flip');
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

    function updateBackgroundArsiran(wrong) {
        document.querySelectorAll('#bgArsiranLayer .bg-hatch-group').forEach((grp) => {
            const lvl = Number(grp.dataset.level || 0);
            grp.classList.toggle('is-active', lvl <= wrong);
        });
        const dangerTint = document.getElementById('dangerTint');
        const cfg = MONSTER_LURK_LEVELS[Math.max(0, Math.min(MONSTER_LURK_LEVELS.length - 1, wrong))];
        if (dangerTint && cfg) {
            dangerTint.style.setProperty('--danger', String(cfg.danger));
        }
    }

    function flashMonsterGlimpse(level, holdMs) {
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
        hideMonTimer = setTimeout(() => {
            if (!isLocked) hideMonsterNow();
        }, holdMs || 1550);
    }

    function setNayaMood(portraitKey) {
        const meta = EMOTION_META[portraitKey] || EMOTION_META['06_pegang_ponsel'];
        const emo = document.getElementById('nayaEmotion');
        const wrap = document.getElementById('nayaPortraitWrap');
        const face = document.getElementById('face');
        if (emo) {
            emo.textContent = meta.label;
            emo.className = 'emotion-tag ' + meta.cls;
        }
        if (wrap) wrap.className = 'card-portrait ' + meta.cls;
        if (face) {
            if (meta.img && !face.src.endsWith(meta.img)) face.src = meta.img;
            face.classList.remove('face-pop');
            void face.offsetWidth;
            face.classList.add('face-pop');
        }
    }

    function sayInChat(speaker, text, portraitKey, moodOverride) {
        if (portraitKey) {
            setNayaMood(portraitKey);
        }
        const meta = EMOTION_META[portraitKey] || EMOTION_META['06_pegang_ponsel'];
        const isMonster = speaker !== 'NAYA';
        if (window.OmoriChat && typeof window.OmoriChat.speak === 'function') {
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
        } else {
            const sp = document.getElementById('chatSpeaker');
            const sayEl = document.getElementById('say');
            if (sp) sp.textContent = speaker;
            if (sayEl) sayEl.textContent = text;
        }
    }

    function renderSentence(animateType) {
        if (paragraphTypeTimer) {
            clearInterval(paragraphTypeTimer);
            paragraphTypeTimer = null;
        }
        const s = currentS();
        const nSlots = slotCount();

        document.getElementById('bookTitle').textContent = s.title.toUpperCase();
        document.getElementById('totalSlotCount').textContent = String(nSlots);

        const container = document.getElementById('captionContainer');
        container.innerHTML = '';

        const textNodes = [];
        const fullTexts = [];

        const firstNode = document.createTextNode(animateType ? '' : s.parts[0]);
        container.appendChild(firstNode);
        textNodes.push(firstNode);
        fullTexts.push(s.parts[0]);

        for (let slot = 1; slot <= nSlots; slot++) {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'stage2-blank';
            btn.id = `slot${slot}Btn`;
            btn.innerHTML = `<span id="slot${slot}Text">_____</span>`;
            btn.onclick = () => {
                if (paragraphTypeTimer) {
                    clearInterval(paragraphTypeTimer);
                    paragraphTypeTimer = null;
                    textNodes.forEach((n, idx) => { n.nodeValue = fullTexts[idx]; });
                }
                openBlindPopup(slot);
            };
            container.appendChild(btn);

            const tNode = document.createTextNode(animateType ? '' : s.parts[slot]);
            container.appendChild(tNode);
            textNodes.push(tNode);
            fullTexts.push(s.parts[slot]);
        }

        if (animateType) {
            let seg = 0;
            let charIdx = 0;
            paragraphTypeTimer = setInterval(() => {
                if (seg >= fullTexts.length) {
                    clearInterval(paragraphTypeTimer);
                    paragraphTypeTimer = null;
                    return;
                }
                const targetStr = fullTexts[seg];
                charIdx = Math.min(targetStr.length, charIdx + 4);
                textNodes[seg].nodeValue = targetStr.slice(0, charIdx);
                if (charIdx >= targetStr.length) {
                    seg++;
                    charIdx = 0;
                }
            }, 15);
        }
    }

    const slotTypeTimers = {};

    function typeSlotText(txtEl, slot, fullText) {
        if (slotTypeTimers[slot]) {
            clearInterval(slotTypeTimers[slot]);
            delete slotTypeTimers[slot];
        }
        let idx = 0;
        txtEl.textContent = '';
        slotTypeTimers[slot] = setInterval(() => {
            idx = Math.min(fullText.length, idx + 2);
            txtEl.textContent = fullText.slice(0, idx);
            if (idx >= fullText.length) {
                clearInterval(slotTypeTimers[slot]);
                delete slotTypeTimers[slot];
            }
        }, 18);
    }

    function updateSlotUI(slot, animateStamp) {
        const opt = chosen[slot];
        const btn = document.getElementById(`slot${slot}Btn`);
        const txt = document.getElementById(`slot${slot}Text`);
        if (!btn || !txt) return;
        btn.classList.remove('is-filled-neutral', 'is-filled-safe', 'is-filled-danger', 'is-hint-ready', 'is-active-slot');

        if (activeSlot === slot && !document.getElementById('wordPopupModal').hidden) {
            btn.classList.add('is-active-slot');
        }

        if (opt) {
            if (animateStamp) {
                typeSlotText(txt, slot, opt.text);
            } else {
                txt.textContent = opt.text;
            }
            if (isLocked) {
                btn.classList.add(opt.safe ? 'is-filled-safe' : 'is-filled-danger');
            } else {
                btn.classList.add('is-filled-neutral');
            }
        } else {
            if (slotTypeTimers[slot]) {
                clearInterval(slotTypeTimers[slot]);
                delete slotTypeTimers[slot];
            }
            txt.textContent = '_____';
        }

        if (hintArmed && (!opt || !opt.safe)) {
            btn.classList.add('is-hint-ready');
        }

        if (animateStamp) {
            btn.classList.remove('slot-stamped');
            void btn.offsetWidth;
            btn.classList.add('slot-stamped');
        }
    }

    function updateHintUI() {
        const btn = document.getElementById('hintSkillBtn');
        const status = document.getElementById('hintStatus');
        btn.querySelectorAll('.charge-pip').forEach((pip) => {
            const idx = Number(pip.dataset.pip);
            pip.classList.toggle('filled', idx <= hintCharge);
        });
        const ready = hintCharge >= MAX_HINT_CHARGE && !isLocked && !hintArmed;
        btn.disabled = !ready;
        btn.classList.toggle('is-ready', ready);

        if (hintArmed) {
            status.textContent = 'SIAP! Klik bagian mana pun';
        } else if (hintCharge >= MAX_HINT_CHARGE) {
            status.textContent = 'SIAP! Klik untuk aktifkan';
        } else {
            status.textContent = `Isi ${hintCharge}/3 pilihan aman`;
        }
    }

    function updateHudAndMeters() {
        const totalQ = stage2Sentences.length;
        const nSlots = slotCount();
        let filled = 0;
        for (let s = 1; s <= nSlots; s++) {
            if (chosen[s]) filled++;
        }

        const stagePct = Math.min(100, Math.max(1, Math.round(((currentSentenceIdx + (isLocked ? 1 : (filled / nSlots) * 0.7)) / totalQ) * 100)));
        const privasi = Math.max(0, 100 - wrongCount * 20);
        const solvedCount = sentenceScores.filter((v) => typeof v === 'number').length;
        const monHp = Math.max(0, 100 - solvedCount * 20);

        document.getElementById('stageProgressStep').textContent = `KALIMAT ${currentSentenceIdx + 1} / ${totalQ}`;
        document.getElementById('stageProgressFill').style.width = `${stagePct}%`;
        document.getElementById('stageProgressPct').textContent = `${stagePct}%`;
        document.getElementById('stageProgressBar').setAttribute('aria-valuenow', String(stagePct));

        document.getElementById('filledCount').textContent = String(filled);
        document.getElementById('slotVal').textContent = `${filled}/${nSlots}`;
        document.getElementById('slotBar').style.width = `${Math.round((filled / nSlots) * 100)}%`;

        document.getElementById('privasiVal').textContent = `${privasi}/100`;
        document.getElementById('privasiBar').style.width = `${privasi}%`;

        document.getElementById('monHpVal').textContent = `${monHp}/100`;
        document.getElementById('monHpBar').style.width = `${monHp}%`;

        const meter = document.getElementById('wrongMeter');
        if (meter) {
            meter.innerHTML = '';
            for (let i = 0; i < 5; i++) {
                const dot = document.createElement('i');
                if (i < wrongCount) dot.className = 'on';
                meter.appendChild(dot);
            }
        }

        const confirmBtn = document.getElementById('confirmBtn');
        if (confirmBtn) {
            const allFilled = filled >= nSlots && !isLocked;
            confirmBtn.classList.toggle('is-confirm-ready', allFilled);
            const swordIcon = confirmBtn.querySelector('.icon-sword');
            const checkIcon = confirmBtn.querySelector('.icon-check');
            const labelEl = confirmBtn.querySelector('.confirm-label');
            if (swordIcon) {
                swordIcon.hidden = allFilled;
                swordIcon.style.display = allFilled ? 'none' : 'block';
            }
            if (checkIcon) {
                checkIcon.hidden = !allFilled;
                checkIcon.style.display = allFilled ? 'block' : 'none';
            }
            if (labelEl) {
                labelEl.hidden = !allFilled;
                labelEl.style.display = allFilled ? 'inline' : 'none';
            }
            confirmBtn.title = allFilled ? 'Confirm jawaban soal ini' : 'Lengkapi semua bagian kosong dulu';
        }

        updateHintUI();
    }

    function renderPopupCandidate(animate) {
        const s = currentS();
        document.getElementById('modalBadge').textContent = `BAGIAN ${activeSlot} • ${s.title.toUpperCase()}`;
        document.getElementById('modalTitle').textContent = `Bisikan Tak Terduga`;
        document.getElementById('popupPhraseText').textContent = currentCandidate.text;

        const hintBanner = document.getElementById('popupHintBanner');
        if (hintArmed) {
            hintBanner.hidden = false;
            hintBanner.className = 'popup-hint-banner ' + (currentCandidate.safe ? 'is-safe' : 'is-trap');
            hintBanner.textContent = currentCandidate.safe
                ? '✓ HINT RADAR: Kalimat ini AMAN untuk dipakai!'
                : '⚠ HINT RADAR: WASPADA JEBAKAN! Tolak kalimat ini.';
        } else {
            hintBanner.hidden = true;
        }

        if (animate) {
            const box = document.getElementById('popupPhraseBox');
            box.classList.remove('is-rerolling');
            void box.offsetWidth;
            box.classList.add('is-rerolling');
        }
    }

    function openBlindPopup(slot) {
        if (isLocked) return;
        activeSlot = slot;
        drawNextCandidate(slot);
        renderPopupCandidate(false);
        window.Sfx.play('click');
        document.getElementById('wordPopupModal').hidden = false;
        const nSlots = slotCount();
        for (let s = 1; s <= nSlots; s++) updateSlotUI(s, false);
    }

    function closeBlindPopup() {
        document.getElementById('wordPopupModal').hidden = true;
        const nSlots = slotCount();
        for (let s = 1; s <= nSlots; s++) updateSlotUI(s, false);
    }

    let doubtLineIdx = 0;

    function acceptPopupCandidate() {
        if (!activeSlot || !currentCandidate || isLocked) return;
        const slot = activeSlot;
        const picked = currentCandidate;
        chosen[slot] = picked;
        if (hintArmed) hintArmed = false;

        closeBlindPopup();
        updateSlotUI(slot, true);

        window.Sfx.play('scribble');
        window.spawnFxBurst('#cfd3e2', 12, 0.5, 0.45);

        const line = doubtfulPickLines[doubtLineIdx % doubtfulPickLines.length];
        doubtLineIdx++;
        sayInChat(line.speaker, line.text, line.portrait, line.mood);

        updateHudAndMeters();
    }

    function rejectPopupCandidate() {
        if (!activeSlot || isLocked) return;
        window.Sfx.play('erase');
        drawNextCandidate(activeSlot);
        renderPopupCandidate(true);
    }

    function triggerBlackoutAdvance() {
        isLocked = true;
        clearMonsterTimers();
        clearAmbientTimer();
        hideMonsterNow();

        const bgm = document.getElementById('stage2Bgm');
        if (bgm) bgm.pause();
        window.Sfx.play('lose');

        const overlay = document.getElementById('blackoutOverlay');
        if (overlay) {
            overlay.hidden = false;
            overlay.classList.remove('active');
            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    overlay.classList.add('active');
                });
            });
        }

        setTimeout(() => {
            if (overlay) {
                overlay.classList.remove('active');
                setTimeout(() => { overlay.hidden = true; }, 850);
            }
            confirmCurrentSentence(true);
        }, 1050);
    }

    function confirmCurrentSentence(forcedBlackout) {
        const nSlots = slotCount();
        let filled = 0;
        for (let s = 1; s <= nSlots; s++) {
            if (chosen[s]) filled++;
        }
        if (filled < nSlots && !forcedBlackout) {
            window.Sfx.play('bad');
            sayInChat('NAYA', `Masih ada bagian kosong di kalimat ini! Lengkapi semua ${nSlots} bagian dulu.`, '07_curiga', 'tense');
            return;
        }

        isLocked = true;
        for (let s = 1; s <= nSlots; s++) {
            const b = document.getElementById(`slot${s}Btn`);
            if (b) b.disabled = true;
            updateSlotUI(s, false);
        }
        document.getElementById('resetBtn').disabled = true;

        let safeCount = 0;
        let unsafeInSentence = 0;
        for (let s = 1; s <= nSlots; s++) {
            if (chosen[s] && chosen[s].safe) {
                safeCount++;
            } else {
                unsafeInSentence++;
            }
        }

        hintCharge = Math.min(MAX_HINT_CHARGE, hintCharge + safeCount);
        if (unsafeInSentence > 0) {
            wrongCount = Math.min(5, wrongCount + unsafeInSentence);
            updateBackgroundArsiran(wrongCount);
            flashMonsterGlimpse(wrongCount, 1750);
            window.spawnFxBurst('#ff7088', 20, 0.5, 0.45);
            const gameEl = document.getElementById('game');
            if (gameEl) {
                gameEl.classList.remove('shake-screen');
                void gameEl.offsetWidth;
                gameEl.classList.add('shake-screen');
            }
            window.StageUI.pulse('bad', 'Oversharing!');
        }

        const qScore = Math.round((safeCount / nSlots) * 20);
        sentenceScores[currentSentenceIdx] = qScore;
        const totalScore = sentenceScores.reduce((acc, v) => acc + (v || 0), 0);

        const curItems = [];
        for (let s = 1; s <= nSlots; s++) {
            const c = chosen[s];
            if (!c) {
                curItems.push({
                    ok: false,
                    title: `[Kalimat ${currentSentenceIdx + 1}] Belum diisi (Bagian ${s})`,
                    detail: forcedBlackout ? 'Waktu habis karena kehabisan nyawa di kalimat ini.' : 'Bagian ini belum diisi.'
                });
            } else {
                curItems.push({
                    ok: Boolean(c.safe),
                    title: `[Kalimat ${currentSentenceIdx + 1}] ${c.safe ? 'Tepat Aman' : 'Oversharing'}: "${c.text}"`,
                    detail: c.reason
                });
            }
        }
        sentenceReviews[currentSentenceIdx] = curItems;

        const allStage2Items = [];
        sentenceReviews.forEach((list) => {
            if (Array.isArray(list)) allStage2Items.push(...list);
        });
        const answeredSentences = sentenceScores.filter((v) => typeof v === 'number').length;
        window.MiniGame.saveStageReview(2, {
            stageTitle: 'Stage 2: Si Dua Mulut (5 Kalimat)',
            score: totalScore,
            summary: `Skor Stage 2 dari ${answeredSentences}/${stage2Sentences.length} kalimat adalah ${totalScore}/100.`,
            items: allStage2Items
        });

        window.MiniGame.saveStageScore(2, totalScore);

        if (safeCount === nSlots) {
            window.Sfx.play('good');
            window.spawnFxBurst('#8fbfae', 20, 0.5, 0.45);
            window.StageUI.pulse('good', 'Semua Aman!');
            sayInChat('NAYA', `Kalimat ${currentSentenceIdx + 1} beres! Semua bagian aman dari jebakan Si Dua Mulut.`, '11_lega', 'happy');
        } else {
            window.Sfx.play('bad');
            sayInChat('SI DUA MULUT', `Haha! ${unsafeInSentence} bagian di kalimat ini terlalu terbuka dan membocorkan privasimu!`, '04_cemas', 'afraid');
        }

        const fb = document.getElementById('feedbackBox');
        fb.hidden = false;
        const itemsHtml = [];
        for (let s = 1; s <= nSlots; s++) {
            const c = chosen[s];
            if (!c) {
                itemsHtml.push(`<div class="stage2-fb-item is-bad"><strong>Bagian ${s}:</strong> Belum diisi.</div>`);
            } else {
                itemsHtml.push(`<div class="stage2-fb-item ${c.safe ? 'is-ok' : 'is-bad'}"><strong>Bagian ${s} (${c.safe ? 'Aman' : 'Oversharing'}):</strong> ${c.reason}</div>`);
            }
        }
        fb.innerHTML = `<div><strong>Hasil Kalimat ${currentSentenceIdx + 1}/5: ${safeCount}/${nSlots} aman (+${qScore} poin, Total: ${totalScore}/100)</strong></div>` + itemsHtml.join('');

        document.getElementById('confirmBtn').hidden = true;
        document.getElementById('resetBtn').hidden = true;
        document.getElementById('retryBtn').hidden = false;

        const isLast = currentSentenceIdx >= stage2Sentences.length - 1;
        if (isLast) {
            clearMonsterTimers();
            clearAmbientTimer();
            const bgm = document.getElementById('stage2Bgm');
            if (bgm) bgm.pause();
            window.StageUI.reactMonster(totalScore / 100);
            document.getElementById('monEmotion').textContent = totalScore >= 80 ? 'HANCUR' : 'TERGUNCANG';
            document.getElementById('nextQuestionBtn').hidden = true;
            document.getElementById('nextStageBtn').hidden = false;
        } else {
            const nextBtn = document.getElementById('nextQuestionBtn');
            nextBtn.hidden = false;
            nextBtn.disabled = false;
            nextBtn.classList.toggle('is-friendly', safeCount === nSlots);
            nextBtn.classList.toggle('is-danger', safeCount < nSlots);
            nextBtn.title = safeCount === nSlots
                ? 'Semua aman! Lanjut ke kalimat berikutnya'
                : 'Masih ada celah privasi! Lanjut ke kalimat berikutnya';
        }

        updateHudAndMeters();
    }

    function resetSentenceState(animateType) {
        isLocked = false;
        activeSlot = null;
        currentCandidate = null;
        const nSlots = slotCount();
        for (let s = 1; s <= 3; s++) {
            delete chosen[s];
            delete queues[s];
        }
        for (let s = 1; s <= nSlots; s++) {
            refillQueue(s, null);
        }

        renderSentence(animateType);
        for (let s = 1; s <= nSlots; s++) updateSlotUI(s, false);

        document.getElementById('feedbackBox').hidden = true;
        document.getElementById('confirmBtn').hidden = false;
        const nextBtn = document.getElementById('nextQuestionBtn');
        nextBtn.hidden = currentSentenceIdx >= stage2Sentences.length - 1;
        nextBtn.disabled = true;
        nextBtn.classList.remove('is-friendly', 'is-danger');
        nextBtn.title = 'Selesaikan soal ini dulu untuk lanjut';
        document.getElementById('nextStageBtn').hidden = true;
        document.getElementById('resetBtn').hidden = false;
        document.getElementById('resetBtn').disabled = false;
        document.getElementById('retryBtn').hidden = true;

        updateHudAndMeters();
        if (stageEntered) {
            syncBgm(window.Sfx.isMuted(), isPaused);
            scheduleNextPeek();
            scheduleNextAmbient();
        }
    }

    function resetAllStage2() {
        currentSentenceIdx = 0;
        sentenceScores.length = 0;
        sentenceReviews.length = 0;
        wrongCount = 0;
        hintCharge = 0;
        hintArmed = false;
        updateBackgroundArsiran(0);
        hideMonsterNow();
        window.StageUI.resetMonster();
        document.getElementById('monEmotion').textContent = 'MENGINTAI';
        flipBook();
        resetSentenceState(true);
        sayInChat('NAYA', 'Lengkapi bagian kosong di 5 kalimat ini lewat Blind Pop-Up. Jangan sampai terjebak!', '06_pegang_ponsel', 'normal');
    }

    function openGuideModal() {
        clearMonsterTimers();
        clearAmbientTimer();
        guideIndex = 0;
        renderGuideSlide();
        document.getElementById('stage2GuideModal').hidden = false;
    }

    function renderGuideSlide() {
        const slide = guideSlides[guideIndex] || guideSlides[0];
        const actionHint = guideIndex >= guideSlides.length - 1 ? 'Klik kotak dialog untuk mulai!' : 'Klik kotak dialog untuk lanjut';
        document.getElementById('guideStepMeta').textContent = `Briefing ${guideIndex + 1} / ${guideSlides.length} — ${actionHint}`;
        if (window.OmoriChat && typeof window.OmoriChat.speak === 'function') {
            window.OmoriChat.speak(
                document.getElementById('guideSay'),
                document.getElementById('guideSpeaker'),
                document.getElementById('guideCursor'),
                slide.speaker,
                slide.text,
                {
                    voice: 'talk',
                    mood: slide.mood,
                    speed: 19
                }
            );
        } else {
            document.getElementById('guideSay').textContent = slide.text;
            document.getElementById('guideCursor').hidden = false;
        }
    }

    function closeGuideModal() {
        if (window.OmoriChat && window.OmoriChat.isTyping()) {
            window.OmoriChat.complete();
        }
        guideShownOnce = true;
        document.getElementById('stage2GuideModal').hidden = true;
        window.Sfx.play('click');
        syncBgm(window.Sfx.isMuted(), isPaused);
        scheduleNextPeek();
        scheduleNextAmbient();
        sayInChat('NAYA', `Ini ${currentS().title}. Ketuk bagian kosong untuk memunculkan Blind Pop-Up!`, '06_pegang_ponsel', 'normal');
    }

    function advanceGuideSlide() {
        if (window.OmoriChat && window.OmoriChat.isTyping()) {
            window.OmoriChat.complete();
            return;
        }
        window.Sfx.play('click');
        if (guideIndex < guideSlides.length - 1) {
            guideIndex++;
            renderGuideSlide();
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
                flipBook();
                renderSentence(true);
                for (let s = 1; s <= slotCount(); s++) updateSlotUI(s, false);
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

    window.onStageReset = resetAllStage2;

    document.addEventListener('DOMContentLoaded', () => {
        buildBgArsiran();
        resetAllStage2();

        document.getElementById('hintSkillBtn').onclick = () => {
            if (isLocked || hintCharge < MAX_HINT_CHARGE || hintArmed) return;
            const nSlots = slotCount();
            let hasRemaining = false;
            for (let s = 1; s <= nSlots; s++) {
                if (!chosen[s] || !chosen[s].safe) hasRemaining = true;
            }
            if (!hasRemaining) {
                sayInChat('NAYA', 'Semua bagian di kalimat ini sudah aman! Simpan Lentera Hint untuk kalimat berikutnya.', '11_lega', 'happy');
                return;
            }
            hintCharge = 0;
            hintArmed = true;
            for (let s = 1; s <= nSlots; s++) updateSlotUI(s, false);
            const confirmBtn = document.getElementById('confirmBtn');
        if (confirmBtn) {
            const allFilled = filled >= nSlots && !isLocked;
            confirmBtn.classList.toggle('is-confirm-ready', allFilled);
            const swordIcon = confirmBtn.querySelector('.icon-sword');
            const checkIcon = confirmBtn.querySelector('.icon-check');
            const labelEl = confirmBtn.querySelector('.confirm-label');
            if (swordIcon) {
                swordIcon.hidden = allFilled;
                swordIcon.style.display = allFilled ? 'none' : 'block';
            }
            if (checkIcon) {
                checkIcon.hidden = !allFilled;
                checkIcon.style.display = allFilled ? 'block' : 'none';
            }
            if (labelEl) {
                labelEl.hidden = !allFilled;
                labelEl.style.display = allFilled ? 'inline' : 'none';
            }
            confirmBtn.title = allFilled ? 'Confirm jawaban soal ini' : 'Lengkapi semua bagian kosong dulu';
        }

        updateHintUI();
            window.Sfx.play('lantern');
            window.spawnFxBurst('#f5d061', 18, 0.25, 0.65);
            window.StageUI.pulse('good', 'Hint Siap!');
            sayInChat('NAYA', 'Lentera Hint menyala! Buka bagian kosong mana pun untuk mendeteksi apakah pop-upnya aman atau jebakan.', '12_melawan', 'happy');
        };

        document.getElementById('acceptPopupBtn').onclick = acceptPopupCandidate;
        document.getElementById('rejectPopupBtn').onclick = rejectPopupCandidate;
        document.getElementById('closeModalBtn').onclick = closeBlindPopup;
        document.getElementById('wordPopupModal').onclick = (e) => {
            if (e.target.id === 'wordPopupModal') closeBlindPopup();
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
        document.getElementById('stage2GuideModal').onclick = (e) => {
            if (e.target.id === 'stage2GuideModal') closeGuideModal();
        };

        document.getElementById('resetBtn').onclick = () => {
            window.Sfx.play('erase');
            resetSentenceState(false);
        };
        document.getElementById('retryBtn').onclick = () => {
            window.Sfx.play('click');
            if (currentSentenceIdx >= stage2Sentences.length - 1 && isLocked) {
                resetAllStage2();
            } else {
                sentenceScores[currentSentenceIdx] = undefined;
                sentenceReviews[currentSentenceIdx] = undefined;
                resetSentenceState(false);
            }
        };
        document.getElementById('nextQuestionBtn').onclick = () => {
            const pages = document.querySelector('#omoriBook .book-pages');
            window.Sfx.play('good');
            if (pages) {
                pages.classList.remove('is-entering');
                pages.classList.add('is-leaving');
            }
            setTimeout(() => {
                currentSentenceIdx++;
                flipBook();
                resetSentenceState(true);
                if (pages) {
                    pages.classList.remove('is-leaving');
                    void pages.offsetWidth;
                    pages.classList.add('is-entering');
                }
                sayInChat('NAYA', `Lanjut ke ${currentS().title}. Makin rumit nih, hati-hati!`, '07_curiga', 'tense');
            }, 210);
        };
        document.getElementById('confirmBtn').onclick = () => confirmCurrentSentence(false);

        document.getElementById('dialog').onclick = () => {
            if (window.OmoriChat && window.OmoriChat.isTyping()) {
                window.OmoriChat.complete();
                return;
            }
            window.Sfx.play('click');
            dialogIndex = (dialogIndex + 1) % idleDialogLines.length;
            const line = idleDialogLines[dialogIndex];
            sayInChat('NAYA', line.text, line.portrait, line.mood);
        };

        const triggerMonsterLine = () => {
            flashMonsterGlimpse(Math.min(5, wrongCount), 1550);
            window.StageUI.pulse('bad');
            sayInChat('SI DUA MULUT', 'Bisikanku muncul satu per satu tanpa bisa kamu tebak... Salah pilih saja aku mendekat!', '04_cemas', 'tense');
        };
        document.getElementById('mon').onclick = triggerMonsterLine;
        document.getElementById('monsterCard').onclick = triggerMonsterLine;

        document.getElementById('nayaCard').onclick = () => {
            window.StageUI.pulse('good');
            sayInChat('NAYA', 'Baca baik-baik tiap kalimat di Blind Pop-Up sebelum memasukkannya ke buku catatan.', '12_melawan', 'normal');
        };
    });
</script>
@endsection
