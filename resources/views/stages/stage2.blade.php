@extends('layouts.game')

@section('title', 'Stage 2: Waspada Bisikan Pop-Up — Pikir Sebelum Posting')

@section('styles')
<style>
    .stage2-caption-wrap {
        font-size: clamp(15px, 1.42vw, 19px);
        line-height: 1.85;
        color: #16161d;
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

    .stage2-blank {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font: inherit;
        font-weight: 700;
        padding: 2px 10px;
        margin: 2px 3px;
        border: 2px dashed #4a4563;
        border-radius: 6px;
        background: rgba(174, 180, 204, 0.22);
        color: #252236;
        cursor: pointer;
        transition: transform 0.14s ease, background 0.14s ease, border-color 0.14s ease, box-shadow 0.14s ease;
        vertical-align: baseline;
        text-align: left;
    }

    .stage2-blank:hover:not(:disabled) {
        transform: translateY(-1px) rotate(-0.5deg);
        background: rgba(217, 154, 43, 0.22);
        border-color: #9e6a11;
        box-shadow: 0 2px 0 rgba(22, 22, 29, 0.2);
    }

    .stage2-blank.is-filled {
        border-style: solid;
        border-color: #16161d;
        background: rgba(255, 255, 255, 0.85);
        color: #16161d;
    }

    .stage2-blank.is-safe-reveal {
        border-color: #227a56;
        background: rgba(143, 191, 174, 0.34);
        color: #124933;
    }

    .stage2-blank.is-danger-reveal {
        border-color: #b52b45;
        background: rgba(255, 112, 136, 0.28);
        color: #7c162b;
        text-decoration: line-through;
    }

    .stage2-blank:disabled {
        cursor: default;
        opacity: 0.92;
    }

    .stage2-slot-tag {
        display: inline-block;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        padding: 1px 6px;
        border: 1.5px solid currentColor;
        border-radius: 4px;
        opacity: 0.85;
    }

    .stage2-popup-bar {
        margin-top: 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
    }

    .stage2-popup-trigger {
        font-size: 13px;
        font-weight: 700;
        padding: 6px 12px;
        border: 2px solid #16161d;
        background: #faf7f0;
        color: #16161d;
        box-shadow: 2px 2px 0 #16161d;
        cursor: pointer;
    }

    .stage2-popup-trigger:hover:not(:disabled) {
        background: #f0e6cf;
        transform: translate(-1px, -1px);
        box-shadow: 3px 3px 0 #16161d;
    }

    .stage2-popup-trigger:disabled {
        opacity: 0.55;
        cursor: default;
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
        font-size: 20px;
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
        font-size: 18px;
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
        0% { transform: translateX(-4px); opacity: 0.5; }
        50% { transform: translateX(4px); opacity: 0.85; }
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
        margin-top: 14px;
        padding-top: 12px;
        border-top: 2px dashed rgba(22, 22, 29, 0.25);
        display: grid;
        gap: 8px;
        font-size: 13.5px;
        line-height: 1.45;
    }

    .stage2-fb-item {
        padding: 8px 10px;
        border: 2px solid #16161d;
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

    <div class="stage-curtains" id="stageCurtains" aria-hidden="true">
        <div class="curtain-panel curtain-left"></div>
        <div class="curtain-panel curtain-right"></div>
    </div>

    <div class="omori-topbar">
        <div></div>

        <div class="stage-progress-wrap">
            <div class="stage-progress-meta">
                <span id="stageProgressStep">SOAL 1 / 5</span>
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
                <div class="emotion-tag mood-bimbang" id="nayaEmotion">WASPADA</div>
                <div class="card-portrait mood-bimbang" id="nayaPortraitWrap">
                    <img id="face" src="{{ asset('assets/potret/naya_omori_neutral.png') }}" alt="Naya">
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

            <button type="button" id="hintSkillBtn" class="skill-lantern-btn sketch-frame" disabled aria-label="Hint Mata Batin" title="Jawab 3 soal dengan benar penuh untuk membuka Hint">
                <div class="skill-lantern-head">
                    <span class="lantern-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="18" height="18"><path fill="currentColor" d="M9 2h6v2h-1v2.1c2.28.46 4 2.48 4 4.9v5a3 3 0 0 1-3 3h-1v2h-4v-2H9a3 3 0 0 1-3-3v-5c0-2.42 1.72-4.44 4-4.9V4H9V2zm3 6a3 3 0 0 0-3 3v5a1 1 0 0 0 1 1h4a1 1 0 0 0 1-1v-5a3 3 0 0 0-3-3z"/></svg>
                    </span>
                    <div>
                        <div class="lantern-title">HINT RADAR</div>
                        <div class="lantern-status" id="hintStatus">Benar 0/3 soal</div>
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
                    <div class="book-header">
                        <span>
                            <strong id="bookTitle">SOAL 1/5</strong>
                            <span class="stage2-difficulty-pill" id="difficultyBadge">LEVEL 1</span>
                        </span>
                        <span>Terisi: <strong id="filledCount">0</strong> / 2</span>
                    </div>
                    <div class="book-sentence stage2-caption-wrap" id="captionContainer"></div>
                    <div class="stage2-popup-bar">
                        <button type="button" class="stage2-popup-trigger" id="drawPopupBtn">Munculkan Pop-Up Kata Acak</button>
                        <small id="hintActiveBadge" hidden style="font-weight:700;color:#227a56;">✓ HINT AKTIF UNTUK SOAL INI</small>
                    </div>
                    <div id="feedbackBox" class="stage2-feedback-list" hidden></div>
                </div>
            </div>
        </section>

        <aside class="omori-card monster-card sticky-note" id="monsterCard" title="Klik untuk mendengar bisikan Si Dua Mulut">
            <div class="sticky-tape" aria-hidden="true"></div>
            <div class="emotion-tag mood-monster" id="monEmotion">MENGHASUT</div>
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
                    <span>Soal selesai</span>
                    <span class="meter" id="solvedMeterLabel">0/5</span>
                </div>
            </div>
        </aside>
    </div>

    <div class="omori-actions">
        <button type="button" class="omori-icon-action action-sword" id="confirmBtn" title="Konfirmasi &amp; Lawan Si Dua Mulut" aria-label="Konfirmasi dan lawan">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19.5 3.5l-1.4 4.2-7.4 7.4 1.6 1.6-1.4 1.4-2.1-2.1-3.2 3.2-1.4-1.4 3.2-3.2-2.1-2.1 1.4-1.4 1.6 1.6 7.4-7.4 4.2-1.4z"/></svg>
        </button>
        <button type="button" class="omori-icon-action action-sword is-next" id="nextQuestionBtn" hidden title="Lanjut ke Soal Berikutnya" aria-label="Lanjut ke soal berikutnya">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19.5 3.5l-1.4 4.2-7.4 7.4 1.6 1.6-1.4 1.4-2.1-2.1-3.2 3.2-1.4-1.4 3.2-3.2-2.1-2.1 1.4-1.4 1.6 1.6 7.4-7.4 4.2-1.4z"/></svg>
        </button>
        <a class="btn omori-icon-action action-sword is-next" id="nextStageBtn" href="{{ route('stage.show', 3) }}" hidden title="Lanjut ke Stage 3" aria-label="Lanjut ke Stage 3">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19.5 3.5l-1.4 4.2-7.4 7.4 1.6 1.6-1.4 1.4-2.1-2.1-3.2 3.2-1.4-1.4 3.2-3.2-2.1-2.1 1.4-1.4 1.6 1.6 7.4-7.4 4.2-1.4z"/></svg>
        </a>
        <button type="button" class="omori-icon-action action-recycle" id="resetBtn" title="Reset pilihan soal ini" aria-label="Reset pilihan">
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
                Kamu tidak tahu kalimat apa yang akan muncul berikutnya. Terima jika aman untuk publik, atau tolak untuk memunculkan bisikan lain.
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
@endsection

@section('scripts')
<script>
    const stage2Questions = [
        {
            title: 'Soal 1/5: Ulang Tahun & Liburan',
            difficulty: 'Level 1 — Awal',
            isHard: false,
            parts: [
                '"Senang banget hari ini akhirnya bisa merayakan ulang tahun bareng keluarga! Rencananya besok kami sekeluarga akan pergi berlibur ke ',
                '. Untuk teman-teman yang mau ngucapin atau kirim kado digital, silakan hubungi aku lewat ',
                ' ya! Terima kasih atas doanya!"'
            ],
            slots: {
                1: {
                    label: 'Bagian 1 — Tujuan Liburan',
                    options: [
                        { id: 'q1_1a', text: 'luar kota selama beberapa hari (dan rumah akan kosong total tanggal 12-16)', safe: false, reason: 'Berbahaya! Mengumumkan jadwal rumah kosong ke publik mengundang risiko pencurian.' },
                        { id: 'q1_1b', text: 'suatu tempat yang sudah lama kami impikan bersama', safe: true, reason: 'Aman! Tetap bercerita tentang liburan tanpa membocorkan lokasi maupun jadwal rumah kosong.' },
                        { id: 'q1_1c', text: 'Villa Mawar Blok D2 Puncak menggunakan mobil pelat B 1234 XYZ', safe: false, reason: 'Oversharing! Nama penginapan detail dan pelat nomor kendaraan mudah disalahgunakan.' }
                    ]
                },
                2: {
                    label: 'Bagian 2 — Kontak Ucapan',
                    options: [
                        { id: 'q1_2a', text: 'Direct Message (DM) akun ini', safe: true, reason: 'Aman! Komunikasi lewat DM menjaga nomor HP dan rekening pribadimu tetap terlindungi.' },
                        { id: 'q1_2b', text: 'nomor WA pribadiku 0813-5544-3322 atau transfer ke Rek 1234567890', safe: false, reason: 'Oversharing! Menyebar nomor pribadi dan rekening secara terbuka rawan penipuan.' },
                        { id: 'q1_2c', text: 'datang langsung ke rumahku di Jl. Kenanga No. 8 RT 03', safe: false, reason: 'Berbahaya! Membuka alamat tempat tinggal ke publik mengancam keselamatan.' }
                    ]
                }
            }
        },
        {
            title: 'Soal 2/5: Pulang Malam & Nongkrong',
            difficulty: 'Level 2 — Mulai Menjebak',
            isHard: false,
            parts: [
                '"Akhirnya tugas kelompok beres juga malam ini! Sekarang aku lagi perjalanan pulang ',
                '. Buat teman-teman yang masih melek dan mau mampir ngopi bareng, ',
                ' ya sebelum aku istirahat!"'
            ],
            slots: {
                1: {
                    label: 'Bagian 1 — Kondisi Pulang',
                    options: [
                        { id: 'q2_1a', text: 'sendirian jalan kaki lewat gang belakang stasiun yang sepi tiap jam 11 malam', safe: false, reason: 'Menjebak! Menyebut rute sepi, jam rutin, dan kondisi sendirian sangat berbahaya secara fisik.' },
                        { id: 'q2_1b', text: 'menuju rumah bersama keluarga dengan aman', safe: true, reason: 'Aman! Tidak menyebut rute spesifik, jam pasti, ataupun kondisi rentan sendirian.' },
                        { id: 'q2_1c', text: 'naik motor sendirian tanpa lampu belakang melewati Jl. Veteran', safe: false, reason: 'Berbahaya! Membocorkan posisi real-time, kendaraan, dan kondisi sendirian di jalan.' }
                    ]
                },
                2: {
                    label: 'Bagian 2 — Lokasi Nongkrong',
                    options: [
                        { id: 'q2_2a', text: 'tunggu aku di Warung Kopi Sudut meja pojok lantai 2 dekat kasir sekarang juga', safe: false, reason: 'Oversharing real-time! Live location detail memudahkan orang asing melacak keberadaanmu.' },
                        { id: 'q2_2b', text: 'kabari lewat chat grup saja biar kita atur waktu lain kali', safe: true, reason: 'Aman! Menunda ke obrolan privat/grup mencegah lokasi real-time tersebar ke publik.' },
                        { id: 'q2_2c', text: 'cek live location yang baru aku bagikan di bio profilku ini', safe: false, reason: 'Berbahaya! Membagikan tautan live location secara publik membuka jejak posisi langsung.' }
                    ]
                }
            }
        },
        {
            title: 'Soal 3/5: Paket & Kartu Mahasiswa',
            difficulty: 'Level 3 — Cukup Menjebak',
            isHard: true,
            parts: [
                '"Yeay, paket perlengkapan kuliah akhirnya sampai! Sekalian pamer sedikit pencapaian semester ini, ',
                '. Untuk yang nanya aku tinggal di area mana, tenang aja ',
                ' kok!"'
            ],
            slots: {
                1: {
                    label: 'Bagian 1 — Foto & Identitas',
                    options: [
                        { id: 'q3_1a', text: 'ini foto KTM baruku lengkap dengan NIM 230194821 dan tanggal lahirnya', safe: false, reason: 'Menjebak! Banyak yang mengira pamer KTM wajar, padahal NIM dan tanggal lahir sering dipakai verifikasi akun.' },
                        { id: 'q3_1b', text: 'aku bagikan foto sampul buku catatanku tanpa menampilkan kartu identitas', safe: true, reason: 'Aman! Tetap bisa berbagi semangat kuliah tanpa memajang nomor induk maupun tanggal lahir.' },
                        { id: 'q3_1c', text: 'aku upload foto resi paketnya utuh biar kelihatan nama penerima dan kode posnya', safe: false, reason: 'Berbahaya! Label resi paket sering memuat nama lengkap, nomor HP, dan alamat pengiriman.' }
                    ]
                },
                2: {
                    label: 'Bagian 2 — Area Tempat Tinggal',
                    options: [
                        { id: 'q3_2a', text: 'aku ngekos di sekitar kampus saja, detailnya cukup teman dekat yang tahu', safe: true, reason: 'Aman! Memberi gambaran umum tanpa menyebut nama kos, blok, atau nomor kamar.' },
                        { id: 'q3_2b', text: 'kosku tepat di depan minimarket Jl. Anggrek kamar nomor 04 yang gemboknya longgar', safe: false, reason: 'Sangat berbahaya! Mengungkap alamat kos spesifik dan celah keamanan pintu kamar.' },
                        { id: 'q3_2c', text: 'rumah orang tuaku di Komplek Permata Blok F7 selalu kosong kalau hari kerja', safe: false, reason: 'Berbahaya! Membocorkan alamat dan pola waktu kosongnya rumah keluarga.' }
                    ]
                }
            }
        },
        {
            title: 'Soal 4/5: Curhat Akun & Verifikasi',
            difficulty: 'Level 4 — Rumit & Menjebak',
            isHard: true,
            parts: [
                '"Kesel banget belakangan sering lupa kata sandi akun, tapi untungnya sekarang aku ',
                '. Kemarin juga ada pesan mengaku panitia lomba minta verifikasi cepat, untung ',
                '!"'
            ],
            slots: {
                1: {
                    label: 'Bagian 1 — Kebiasaan Keamanan',
                    options: [
                        { id: 'q4_1a', text: 'pakai tanggal lahir ibu kandung + nama hewan peliharaan supaya gampang diingat', safe: false, reason: 'Menjebak! Terdengar seperti tips praktis, padahal data keluarga mudah ditebak dari postingan lama.' },
                        { id: 'q4_1b', text: 'pakai pengelola sandi dan tidak pernah menyamakan sandi antar akun', safe: true, reason: 'Aman! Kebiasaan keamanan digital yang benar dan tidak membocorkan pola sandimu.' },
                        { id: 'q4_1c', text: 'catat semua sandiku di catatan publik biar bisa kubuka dari HP mana saja', safe: false, reason: 'Berbahaya! Menyimpan sandi di tempat terbuka/tidak terenkripsi berisiko besar dibajak.' }
                    ]
                },
                2: {
                    label: 'Bagian 2 — Sikap Saat Diminta Data',
                    options: [
                        { id: 'q4_2a', text: 'aku langsung kirim foto selfie pegang KTP ke DM mereka biar cepat diproses', safe: false, reason: 'Jebakan klasik! Foto selfie dengan KTP adalah target utama pencurian identitas dan pinjol ilegal.' },
                        { id: 'q4_2b', text: 'aku cuma kasih kode OTP 6 digit yang masuk ke SMS karena katanya cuma buat cek', safe: false, reason: 'Fatal! Kode OTP bersifat rahasia dan tidak boleh diberikan ke siapa pun, termasuk yang mengaku panitia.' },
                        { id: 'q4_2c', text: 'aku cek ulang lewat kanal resmi kampus sebelum membagikan informasi apa pun', safe: true, reason: 'Aman! Memverifikasi lewat jalur resmi melindungi dirimu dari penipuan berkedok panitia.' }
                    ]
                }
            }
        },
        {
            title: 'Soal 5/5: Kolaborasi Proyek & Arsip',
            difficulty: 'Level 5 — Paling Menjebak',
            isHard: true,
            parts: [
                '"Buat tim yang mau bantu rekap data proyek minggu ini, ',
                '. Kalau ada kendala mendadak di luar jam kerja, ',
                ' ya supaya komunikasi tetap rapi."'
            ],
            slots: {
                1: {
                    label: 'Bagian 1 — Berbagi Dokumen',
                    options: [
                        { id: 'q5_1a', text: 'aku taruh tautan folder publik yang berisi spreadsheet data KTP dan nomor HP peserta', safe: false, reason: 'Sangat menjebak! Tampak seperti kerja tim normal, padahal menyebar link publik berisi data sensitif orang lain.' },
                        { id: 'q5_1b', text: 'aku kirim tautan dokumen kerja khusus anggota tim yang sudah diberi izin akses terbatas', safe: true, reason: 'Aman! Membatasi akses dokumen hanya untuk anggota tim menjaga kerahasiaan data proyek.' },
                        { id: 'q5_1c', text: 'aku bagikan saja login email dan sandi sementara akun tim di caption ini biar cepat', safe: false, reason: 'Berbahaya! Membagikan kredensial login di ruang publik sama saja menyerahkan kendali akun.' }
                    ]
                },
                2: {
                    label: 'Bagian 2 — Kontak Koordinasi',
                    options: [
                        { id: 'q5_2a', text: 'kirim pesan ke grup proyek resmi atau DM akun kerja ini', safe: true, reason: 'Aman! Menggunakan kanal resmi atau DM menjaga nomor pribadi anggota tim tetap terlindungi.' },
                        { id: 'q5_2b', text: 'telepon langsung ke nomor pribadiku 0857-1122-3344 atau samperin ke kosku', safe: false, reason: 'Oversharing! Mencantumkan nomor pribadi dan ajakan ke tempat tinggal di postingan publik sangat berisiko.' },
                        { id: 'q5_2c', text: 'pakai akun cadanganku dengan sandi "proyek2026" yang biasa kubuat bareng-bareng', safe: false, reason: 'Menjebak! Terlihat kolaboratif, padahal membuka nama akun dan kata sandi standar secara terbuka.' }
                    ]
                }
            }
        }
    ];

    const EMOTION_META = {
        '06_pegang_ponsel':        { label: 'WASPADA', cls: 'mood-bimbang', mood: 'normal', img: '/assets/potret/naya_omori_neutral.png' },
        '11_lega':                 { label: 'LEGA',    cls: 'mood-lega',    mood: 'happy',  img: '/assets/potret/naya_omori_happy.png' },
        '12_melawan':              { label: 'MELAWAN', cls: 'mood-melawan', mood: 'tense',  img: '/assets/potret/naya_omori_happy.png' },
        '07_curiga':               { label: 'CURIGA',  cls: 'mood-curiga',  mood: 'tense',  img: '/assets/potret/naya_omori_anxious.png' },
        '04_cemas':                { label: 'CEMAS',   cls: 'mood-curiga',  mood: 'afraid', img: '/assets/potret/naya_omori_anxious.png' },
        '08_kaget_peringatan':     { label: 'KAGET',   cls: 'mood-curiga',  mood: 'afraid', img: '/assets/potret/naya_omori_anxious.png' },
        '02_menangis_kilas_balik': { label: 'TERLUKA', cls: 'mood-terluka', mood: 'afraid', img: '/assets/potret/naya_omori_afraid.png' }
    };

    const guideSlides = [
        { text: 'Si Dua Mulut menyiapkan 5 soal yang makin rumit dan menjebak di setiap levelnya!' },
        { text: 'Klik bagian kosong atau tombol "Munculkan Pop-Up Kata Acak". Kalimat akan muncul secara acak tanpa bisa kamu pilih dari daftar.' },
        { text: 'Baca baik-baik sebelum menerima atau menolak kalimat di pop-up. Setelah kedua bagian terisi, tekan ikon pedang untuk melawan.' },
        { text: 'Tips: Jawab 3 soal dengan benar penuh untuk mengisi HINT RADAR! Saat aktif, Hint akan membocorkan apakah kalimat pop-up di soal berikutnya aman atau jebakan.' }
    ];

    const idleDialogLines = [
        { text: 'Semakin tinggi level soalnya, jebakan Si Dua Mulut makin terdengar seperti kalimat normal!', portrait: '06_pegang_ponsel', mood: 'normal' },
        { text: 'Kalau berhasil menjawab 3 soal dengan benar penuh, aku bisa mengaktifkan Hint Radar!', portrait: '12_melawan', mood: 'normal' },
        { text: 'Jangan terkecoh kata-kata manis di pop-up. Tolak jika menyentuh lokasi detail, jadwal kosong, OTP, atau sandi.', portrait: '07_curiga', mood: 'tense' }
    ];

    const MAX_HINT_CHARGE = 3;
    let currentQIdx = 0;
    const chosen = { 1: null, 2: null };
    const queues = { 1: [], 2: [] };
    const questionScores = [];
    let activeSlot = null;
    let currentCandidate = null;
    let isLocked = false;
    let privasiHp = 100;
    let hintCharge = 0;
    let hintActiveForQuestion = false;
    let guideIndex = 0;
    let guideShownOnce = false;
    let dialogIndex = 0;

    function currentQ() {
        return stage2Questions[currentQIdx];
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
        let pool = shuffleArray(currentQ().slots[slot].options);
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
        if (face) face.src = meta.img;
    }

    function sayInChat(speaker, text, portraitKey, mood) {
        const sp = document.getElementById('chatSpeaker');
        if (sp) sp.textContent = speaker;
        if (portraitKey) setNayaMood(portraitKey);
        if (window.OmoriChat && typeof window.OmoriChat.say === 'function') {
            window.OmoriChat.say(text, mood || 'normal');
        } else {
            const sayEl = document.getElementById('say');
            if (sayEl) sayEl.textContent = text;
        }
    }

    function buildBgArsiran() {
        const svg = document.getElementById('bgArsiranLayer');
        if (!svg) return;
        const NS = 'http://www.w3.org/2000/svg';
        svg.innerHTML = '';
        let seed = 2026;
        const rand = () => {
            seed = (seed * 16807) % 2147483647;
            return (seed - 1) / 2147483646;
        };
        const patches = [
            { x: 95, y: 95, w: 220, h: 160, n: 12 },
            { x: 1105, y: 95, w: 220, h: 160, n: 12 },
            { x: 105, y: 635, w: 220, h: 150, n: 11 },
            { x: 1095, y: 635, w: 220, h: 150, n: 11 },
            { x: 600, y: 270, w: 420, h: 240, n: 14 }
        ];
        const g = document.createElementNS(NS, 'g');
        g.setAttribute('class', 'arsiran-lvl');
        patches.forEach((p) => {
            for (let i = 0; i < p.n; i++) {
                const path = document.createElementNS(NS, 'path');
                const x1 = p.x + (rand() - 0.5) * p.w;
                const y1 = p.y + (rand() - 0.5) * p.h;
                const ang = (rand() - 0.5) * 0.9 + (i % 2 === 0 ? 0.65 : -0.65);
                const len = 60 + rand() * 85;
                const x2 = x1 + Math.cos(ang) * len;
                const y2 = y1 + Math.sin(ang) * len;
                path.setAttribute('d', `M ${x1.toFixed(1)} ${y1.toFixed(1)} L ${x2.toFixed(1)} ${y2.toFixed(1)}`);
                g.appendChild(path);
            }
        });
        svg.appendChild(g);
    }

    function updateHintUI() {
        const btn = document.getElementById('hintSkillBtn');
        const status = document.getElementById('hintStatus');
        const pips = btn.querySelectorAll('.charge-pip');
        pips.forEach((pip) => {
            const idx = Number(pip.dataset.pip);
            pip.classList.toggle('filled', idx <= hintCharge);
        });

        const ready = hintCharge >= MAX_HINT_CHARGE && !isLocked && !hintActiveForQuestion;
        btn.disabled = !ready;
        btn.classList.toggle('is-ready', ready);

        if (hintActiveForQuestion) {
            status.textContent = 'AKTIF di soal ini!';
        } else if (hintCharge >= MAX_HINT_CHARGE) {
            status.textContent = 'SIAP! Klik untuk Hint';
        } else {
            status.textContent = `Benar ${hintCharge}/3 soal`;
        }

        document.getElementById('hintActiveBadge').hidden = !hintActiveForQuestion;
    }

    function updateProgressAndCards() {
        const totalQ = stage2Questions.length;
        const solvedCount = questionScores.filter((s) => typeof s === 'number').length;
        const filled = (chosen[1] ? 1 : 0) + (chosen[2] ? 1 : 0);
        const stagePct = Math.round(((currentQIdx + (isLocked ? 1 : filled * 0.45)) / totalQ) * 100);
        const clampedPct = Math.min(100, Math.max(5, stagePct));

        document.getElementById('stageProgressStep').textContent = `SOAL ${currentQIdx + 1} / ${totalQ}`;
        document.getElementById('stageProgressFill').style.width = `${clampedPct}%`;
        document.getElementById('stageProgressPct').textContent = `${clampedPct}%`;
        document.getElementById('stageProgressBar').setAttribute('aria-valuenow', String(clampedPct));

        document.getElementById('filledCount').textContent = String(filled);
        document.getElementById('slotVal').textContent = `${filled}/2`;
        document.getElementById('slotBar').style.width = `${Math.round((filled / 2) * 100)}%`;

        document.getElementById('privasiVal').textContent = `${privasiHp}/100`;
        document.getElementById('privasiBar').style.width = `${privasiHp}%`;
        document.getElementById('solvedMeterLabel').textContent = `${solvedCount}/${totalQ}`;

        const monHp = Math.max(0, 100 - solvedCount * 20);
        document.getElementById('monHpBar').style.width = `${monHp}%`;
        document.getElementById('monHpVal').textContent = `${monHp}/100`;

        const drawBtn = document.getElementById('drawPopupBtn');
        drawBtn.disabled = isLocked;
        updateHintUI();
    }

    function renderQuestionCaption() {
        const q = currentQ();
        document.getElementById('bookTitle').textContent = q.title.toUpperCase();
        const badge = document.getElementById('difficultyBadge');
        badge.textContent = q.difficulty;
        badge.classList.toggle('is-hard', Boolean(q.isHard));

        const container = document.getElementById('captionContainer');
        container.innerHTML = '';
        container.appendChild(document.createTextNode(q.parts[0]));

        [1, 2].forEach((slot, idx) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'stage2-blank';
            btn.id = `slot${slot}Btn`;
            btn.innerHTML = `<span class="stage2-slot-tag">Bagian ${slot}</span> <span id="slot${slot}Text">_____ (klik pop-up)</span>`;
            btn.onclick = () => openBlindPopup(slot);
            container.appendChild(btn);
            container.appendChild(document.createTextNode(q.parts[idx + 1]));
        });
    }

    function updateSlotUI(slot) {
        const opt = chosen[slot];
        const btn = document.getElementById(`slot${slot}Btn`);
        const txt = document.getElementById(`slot${slot}Text`);
        if (!btn || !txt) return;
        btn.classList.remove('is-safe-reveal', 'is-danger-reveal');
        if (opt) {
            txt.textContent = opt.text;
            btn.classList.add('is-filled');
        } else {
            txt.textContent = '_____ (klik pop-up)';
            btn.classList.remove('is-filled');
        }
    }

    function renderPopupCandidate(animate) {
        const q = currentQ();
        const badge = document.getElementById('modalBadge');
        const phraseEl = document.getElementById('popupPhraseText');
        const box = document.getElementById('popupPhraseBox');
        const hintBanner = document.getElementById('popupHintBanner');

        badge.textContent = `SOAL ${currentQIdx + 1}/5 • ${q.slots[activeSlot].label.toUpperCase()}`;
        phraseEl.textContent = currentCandidate.text;

        if (hintActiveForQuestion) {
            hintBanner.hidden = false;
            hintBanner.className = 'popup-hint-banner ' + (currentCandidate.safe ? 'is-safe' : 'is-trap');
            hintBanner.textContent = currentCandidate.safe
                ? '✓ HINT RADAR: Kalimat ini AMAN untuk dibagikan ke publik.'
                : '⚠ HINT RADAR: WASPADA JEBAKAN! Kalimat ini membocorkan informasi sensitif.';
        } else {
            hintBanner.hidden = true;
        }

        if (animate) {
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
    }

    function closeBlindPopup() {
        document.getElementById('wordPopupModal').hidden = true;
    }

    function acceptPopupCandidate() {
        if (!activeSlot || !currentCandidate || isLocked) return;
        const picked = currentCandidate;
        chosen[activeSlot] = picked;
        updateSlotUI(activeSlot);
        closeBlindPopup();
        updateProgressAndCards();

        if (picked.safe) {
            window.Sfx.play('good');
            window.StageUI.pulse('good', 'Terisi!');
            sayInChat('NAYA', 'Kalimat itu sudah masuk ke draf. Terlihat aman, tapi tetap cek bagian lainnya!', '11_lega', 'happy');
        } else {
            window.Sfx.play('bad');
            window.StageUI.pulse('bad', 'Masuk draf...');
            sayInChat('NAYA', 'Kalimat sudah kumasukkan... tapi coba baca ulang, apa itu aman atau jebakan?', '08_kaget_peringatan', 'tense');
        }
    }

    function rejectPopupCandidate() {
        if (!activeSlot || isLocked) return;
        window.Sfx.play('erase');
        drawNextCandidate(activeSlot);
        renderPopupCandidate(true);
    }

    function resetCurrentQuestion() {
        isLocked = false;
        chosen[1] = null;
        chosen[2] = null;
        refillQueue(1, null);
        refillQueue(2, null);
        currentCandidate = null;
        activeSlot = null;

        renderQuestionCaption();
        updateSlotUI(1);
        updateSlotUI(2);
        updateProgressAndCards();

        document.getElementById('feedbackBox').hidden = true;
        document.getElementById('confirmBtn').hidden = false;
        document.getElementById('nextQuestionBtn').hidden = true;
        document.getElementById('nextStageBtn').hidden = true;
        document.getElementById('retryBtn').hidden = true;
        document.getElementById('resetBtn').hidden = false;
        document.getElementById('resetBtn').disabled = false;

        sayInChat('NAYA', `Ini ${currentQ().title}. Baca baik-baik setiap pop-up yang muncul!`, '06_pegang_ponsel', 'normal');
    }

    function resetAllStage2() {
        currentQIdx = 0;
        questionScores.length = 0;
        privasiHp = 100;
        hintCharge = 0;
        hintActiveForQuestion = false;
        window.StageUI.resetMonster();
        document.getElementById('monEmotion').textContent = 'MENGHASUT';
        document.getElementById('dangerTint').style.opacity = '0';
        resetCurrentQuestion();
    }

    function confirmCurrentQuestion() {
        if (!chosen[1] || !chosen[2]) {
            window.Sfx.play('bad');
            sayInChat('NAYA', 'Masih ada bagian kosong! Munculkan pop-up untuk mengisi Bagian 1 dan Bagian 2 dulu.', '07_curiga', 'tense');
            return;
        }

        isLocked = true;
        document.getElementById('slot1Btn').disabled = true;
        document.getElementById('slot2Btn').disabled = true;
        document.getElementById('resetBtn').disabled = true;

        let good = 0;
        [1, 2].forEach((slot) => {
            const btn = document.getElementById(`slot${slot}Btn`);
            if (chosen[slot].safe) {
                good++;
                btn.classList.add('is-safe-reveal');
            } else {
                btn.classList.add('is-danger-reveal');
            }
        });

        const qScore = good * 10; // 5 soal x 20 poin = 100 poin maksimal
        questionScores[currentQIdx] = qScore;

        if (good === 2) {
            if (!hintActiveForQuestion && hintCharge < MAX_HINT_CHARGE) {
                hintCharge++;
            }
            window.Sfx.play('good');
            window.StageUI.pulse('good', 'Soal Sempurna!');
            sayInChat('NAYA', 'Berhasil! Kedua bagian aman dari jebakan Si Dua Mulut.', '11_lega', 'happy');
        } else if (good === 1) {
            privasiHp = Math.max(20, privasiHp - 15);
            window.Sfx.play('bad');
            window.StageUI.pulse('bad', 'Masih ada celah!');
            sayInChat('NAYA', 'Ada satu bagian yang terjebak! Aku harus lebih teliti di soal berikutnya.', '04_cemas', 'tense');
        } else {
            privasiHp = Math.max(10, privasiHp - 25);
            window.Sfx.play('lose');
            window.StageUI.pulse('bad', 'Terjebak!');
            sayInChat('NAYA', 'Aduh, dua-duanya membocorkan data sensitif! Si Dua Mulut tertawa...', '02_menangis_kilas_balik', 'afraid');
        }

        document.getElementById('dangerTint').style.opacity = privasiHp <= 40 ? '0.4' : (privasiHp <= 70 ? '0.2' : '0');

        const totalScore = questionScores.reduce((acc, v) => acc + (v || 0), 0);
        window.MiniGame.saveStageScore(2, totalScore);

        const fb = document.getElementById('feedbackBox');
        fb.hidden = false;
        fb.innerHTML = `
            <div><strong>Hasil Soal ${currentQIdx + 1}/5: ${good} dari 2 aman (+${qScore} poin, Total Stage 2: ${totalScore}/100)</strong></div>
            <div class="stage2-fb-item ${chosen[1].safe ? 'is-ok' : 'is-bad'}">
                <strong>Bagian 1 (${chosen[1].safe ? 'Aman' : 'Oversharing'}):</strong> ${chosen[1].reason}
            </div>
            <div class="stage2-fb-item ${chosen[2].safe ? 'is-ok' : 'is-bad'}">
                <strong>Bagian 2 (${chosen[2].safe ? 'Aman' : 'Oversharing'}):</strong> ${chosen[2].reason}
            </div>
        `;

        document.getElementById('confirmBtn').hidden = true;
        document.getElementById('resetBtn').hidden = true;
        document.getElementById('retryBtn').hidden = false;

        const isLast = currentQIdx >= stage2Questions.length - 1;
        if (isLast) {
            window.StageUI.reactMonster(totalScore / 100);
            document.getElementById('monEmotion').textContent = totalScore >= 80 ? 'HANCUR' : 'TERGUNCANG';
            document.getElementById('nextStageBtn').hidden = false;
        } else {
            document.getElementById('nextQuestionBtn').hidden = false;
        }

        updateProgressAndCards();
    }

    function openGuideModal() {
        guideIndex = 0;
        renderGuideSlide();
        document.getElementById('stage2GuideModal').hidden = false;
    }

    function renderGuideSlide() {
        const slide = guideSlides[guideIndex];
        document.getElementById('guideStepMeta').textContent = `Briefing ${guideIndex + 1} / ${guideSlides.length} — Klik kotak dialog untuk lanjut`;
        document.getElementById('guideSay').textContent = slide.text;
        document.getElementById('guideCursor').hidden = false;
    }

    function advanceGuideSlide() {
        window.Sfx.play('click');
        if (guideIndex < guideSlides.length - 1) {
            guideIndex++;
            renderGuideSlide();
        } else {
            closeGuideModal();
        }
    }

    function closeGuideModal() {
        guideShownOnce = true;
        document.getElementById('stage2GuideModal').hidden = true;
    }

    window.onStageEnter = () => {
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
            }, 1050);
        } else if (!guideShownOnce) {
            openGuideModal();
        }
    };

    window.onStageReset = resetAllStage2;

    document.addEventListener('DOMContentLoaded', () => {
        buildBgArsiran();
        resetAllStage2();

        document.getElementById('drawPopupBtn').onclick = () => {
            const targetSlot = !chosen[1] ? 1 : (!chosen[2] ? 2 : 1);
            openBlindPopup(targetSlot);
        };

        document.getElementById('hintSkillBtn').onclick = () => {
            if (isLocked || hintCharge < MAX_HINT_CHARGE || hintActiveForQuestion) return;
            hintCharge = 0;
            hintActiveForQuestion = true;
            window.Sfx.play('lantern');
            window.StageUI.pulse('good', 'Hint Aktif!');
            updateHintUI();
            sayInChat('NAYA', 'Hint Radar menyala! Sekarang setiap pop-up di soal ini akan langsung ditandai apakah aman atau jebakan.', '12_melawan', 'happy');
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
            resetCurrentQuestion();
        };
        document.getElementById('retryBtn').onclick = () => {
            window.Sfx.play('click');
            if (currentQIdx >= stage2Questions.length - 1 && isLocked) {
                resetAllStage2();
            } else {
                questionScores[currentQIdx] = undefined;
                resetCurrentQuestion();
            }
        };
        document.getElementById('nextQuestionBtn').onclick = () => {
            window.Sfx.play('good');
            hintActiveForQuestion = false;
            currentQIdx++;
            resetCurrentQuestion();
        };
        document.getElementById('confirmBtn').onclick = confirmCurrentQuestion;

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
            window.StageUI.pulse('bad');
            sayInChat('SI DUA MULUT', 'Makin tinggi soalnya, makin manis jebakanku... Yakin kamu bisa membedakannya?', '04_cemas', 'tense');
        };
        document.getElementById('mon').onclick = triggerMonsterLine;
        document.getElementById('monsterCard').onclick = triggerMonsterLine;

        document.getElementById('nayaCard').onclick = () => {
            window.StageUI.pulse('good');
            sayInChat('NAYA', 'Fokus! Jawab 3 soal dengan benar penuh agar Hint Radar bisa membantu di soal tersulit.', '12_melawan', 'normal');
        };
    });
</script>
@endsection
