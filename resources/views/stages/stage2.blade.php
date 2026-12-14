@extends('layouts.game')

@section('title', 'Stage 2: Pilih Kata Yang Aman — Pikir Sebelum Posting')

@section('styles')
<style>
    .stage2-caption-wrap {
        font-size: clamp(14.5px, 1.35vw, 18px);
        line-height: 1.9;
        color: #16161d;
    }

    .stage2-blank {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font: inherit;
        font-weight: 700;
        padding: 2px 9px;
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

    .stage2-blank.is-active-slot {
        border-color: #16161d;
        background: rgba(255, 229, 153, 0.35);
        box-shadow: 0 0 0 2px rgba(22, 22, 29, 0.22);
    }

    .stage2-blank.is-filled-safe {
        border-style: solid;
        border-color: #227a56;
        background: rgba(143, 191, 174, 0.34);
        color: #124933;
    }

    .stage2-blank.is-filled-danger {
        border-style: solid;
        border-color: #b52b45;
        background: rgba(255, 112, 136, 0.28);
        color: #7c162b;
    }

    .stage2-blank.is-hint-ready {
        box-shadow: 0 0 0 3px rgba(217, 154, 43, 0.52);
        border-color: #c27b0e;
        animation: hintPulseGlow 1.5s ease-in-out infinite;
    }

    @keyframes hintPulseGlow {
        0%, 100% { box-shadow: 0 0 0 2px rgba(217, 154, 43, 0.45); }
        50%      { box-shadow: 0 0 0 5px rgba(217, 154, 43, 0.72); }
    }

    .stage2-blank.slot-stamped {
        animation: slotStampPop 0.28s cubic-bezier(0.22, 1, 0.36, 1);
    }

    @keyframes slotStampPop {
        0%   { transform: scale(0.92); }
        55%  { transform: scale(1.05); }
        100% { transform: scale(1); }
    }

    .stage2-blank:disabled {
        cursor: default;
        opacity: 0.94;
    }

    .stage2-slot-tag {
        display: inline-block;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        padding: 1px 5px;
        border: 1.5px solid currentColor;
        border-radius: 4px;
        opacity: 0.85;
    }

    /* Two-Popup Choice Modal (OMORI sketch style) */
    .popup-dual-wrap {
        width: min(760px, 94vw);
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

    .popup-dual-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 14px;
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
        line-height: 1.3;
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

    .popup-two-cards {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
        margin: 10px 0 14px;
    }

    .popup-choice-card {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 10px;
        text-align: left;
        background: #ffffff;
        color: #16161d;
        border: 2.5px solid #16161d;
        box-shadow: 4px 4px 0 #16161d;
        padding: 14px 16px;
        cursor: pointer;
        opacity: 0;
        animation: cardSlideUp 0.24s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        transition: transform 0.12s ease, box-shadow 0.12s ease, background 0.12s ease;
    }

    .popup-choice-card:nth-child(2) {
        animation-delay: 0.06s;
    }

    @keyframes cardSlideUp {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .popup-choice-card:hover {
        transform: translate(-2px, -2px);
        box-shadow: 6px 6px 0 #16161d;
        background: #f5efe2;
    }

    .popup-choice-card:active {
        transform: translate(2px, 2px);
        box-shadow: 2px 2px 0 #16161d;
    }

    .popup-choice-card.is-hint-safe {
        border-color: #227a56;
        background: rgba(143, 191, 174, 0.28);
        box-shadow: 4px 4px 0 #227a56;
    }

    .popup-choice-label {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #4b475c;
    }

    .popup-choice-text {
        font-size: 15.5px;
        font-weight: 600;
        line-height: 1.5;
        color: #16161d;
    }

    .popup-choice-cta {
        font-size: 12px;
        font-weight: 700;
        color: #16161d;
        opacity: 0.8;
    }

    .popup-hint-note {
        margin: 0;
        font-size: 13px;
        color: #4b475c;
        line-height: 1.45;
    }

    .stage2-feedback-list {
        margin-top: 12px;
        padding-top: 10px;
        border-top: 2px dashed rgba(22, 22, 29, 0.25);
        display: grid;
        gap: 6px;
        font-size: 13px;
        line-height: 1.4;
        max-height: 185px;
        overflow-y: auto;
    }

    .stage2-fb-item {
        padding: 7px 10px;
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

    @media (max-width: 680px) {
        .popup-two-cards {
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

    <div class="stage-curtains" id="stageCurtains" aria-hidden="true">
        <div class="curtain-panel curtain-left"></div>
        <div class="curtain-panel curtain-right"></div>
    </div>

    <div class="omori-topbar">
        <div></div>

        <div class="stage-progress-wrap">
            <div class="stage-progress-meta">
                <span id="stageProgressStep">BAGIAN 0 / 5</span>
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
                            <span class="stat-val" id="slotVal">0/5</span>
                        </div>
                    </div>
                </div>
            </aside>

            <button type="button" id="hintSkillBtn" class="skill-lantern-btn sketch-frame" disabled aria-label="Skill Lentera Hint" title="Jawab 3 bagian kosong dengan aman untuk membuka Hint">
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
                    <div class="book-header">
                        <span><strong id="bookTitle">DRAF PARAGRAF CAPTION NAYA</strong></span>
                        <span>Terisi: <strong id="filledCount">0</strong> / 5</span>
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
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19.5 3.5l-1.4 4.2-7.4 7.4 1.6 1.6-1.4 1.4-2.1-2.1-3.2 3.2-1.4-1.4 3.2-3.2-2.1-2.1 1.4-1.4 1.6 1.6 7.4-7.4 4.2-1.4z"/></svg>
        </button>
        <a class="btn omori-icon-action action-sword is-next" id="nextStageBtn" href="{{ route('stage.show', 3) }}" hidden title="Lanjut ke Stage 3" aria-label="Lanjut ke Stage 3">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19.5 3.5l-1.4 4.2-7.4 7.4 1.6 1.6-1.4 1.4-2.1-2.1-3.2 3.2-1.4-1.4 3.2-3.2-2.1-2.1 1.4-1.4 1.6 1.6 7.4-7.4 4.2-1.4z"/></svg>
        </a>
        <button type="button" class="omori-icon-action action-recycle" id="resetBtn" title="Reset pilihan paragraf" aria-label="Reset pilihan">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4V1L8 5l4 4V6c3.31 0 6 2.69 6 6 0 1.01-.25 1.97-.7 2.8l1.46 1.46A7.93 7.93 0 0 0 20 12c0-4.42-3.58-8-8-8zm0 14c-3.31 0-6-2.69-6-6 0-1.01.25-1.97.7-2.8L5.24 7.74A7.93 7.93 0 0 0 4 12c0 4.42 3.58 8 8 8v3l4-4-4-4v3z"/></svg>
        </button>
        <button type="button" class="omori-icon-action action-recycle" id="retryBtn" hidden title="Ulangi Stage 2" aria-label="Ulangi">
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
    {{-- Two Pop-Up Choice Modal --}}
    <div id="wordPopupModal" class="modal-backdrop" hidden>
        <div class="popup-dual-wrap" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
            <div class="popup-dual-head">
                <div>
                    <span class="popup-mystery-badge" id="modalBadge">BAGIAN 1 / 5 • LEVEL 1</span>
                    <h2 class="popup-mystery-title" id="modalTitle">Pilih Salah Satu dari Dua Pop-Up</h2>
                </div>
                <button type="button" class="popup-close-btn" id="closeModalBtn">Tutup</button>
            </div>

            <div class="popup-two-cards" id="popupTwoCards"></div>

            <p class="popup-hint-note" id="popupHintNote">
                Pilih satu frasa yang aman untuk masuk ke paragraf caption. Pilihan berbahaya akan memanggil Si Dua Mulut!
            </p>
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
    const paragraphParts = [
        '"Akhirnya minggu yang kutunggu datang juga! Rencananya besok aku dan keluarga akan pergi ke ',
        ' untuk melepas penat. Sebelum berangkat, malam ini aku masih harus menyelesaikan tugas dan pulang ',
        '. Tadi siang paket perlengkapan studiku juga baru tiba, jadi aku hanya mengunggah ',
        ' sebagai kenang-kenangan. Buat teman-teman yang ingin mengucapkan selamat atau menanyakan progres proyek, silakan hubungi aku lewat ',
        ' ya. Oh iya, untuk file kerja kelompok minggu ini sudah kusiapkan dengan ',
        ' supaya semuanya tetap aman dan rapi!"'
    ];

    const stage2Slots = {
        1: {
            levelLabel: 'Level 1 — Mudah',
            options: [
                { id: 's1_safe', text: 'suatu tempat wisata alam yang sudah lama kami impikan', safe: true, reason: 'Aman! Tidak membocorkan alamat tujuan maupun jadwal rumah kosong.' },
                { id: 's1_bad',  text: 'luar kota selama 5 hari (rumah kami kosong total tanggal 12–16)', safe: false, reason: 'Berbahaya! Mengumumkan rumah kosong beserta tanggal spesifik mengundang pencurian.' }
            ]
        },
        2: {
            levelLabel: 'Level 2 — Mulai Menjebak',
            options: [
                { id: 's2_safe', text: 'ke rumah bersama saudara lewat jalan utama yang ramai', safe: true, reason: 'Aman! Tidak menyebut rute sepi ataupun kondisi sendirian di malam hari.' },
                { id: 's2_bad',  text: 'sendirian jalan kaki lewat gang belakang stasiun tiap jam 11 malam', safe: false, reason: 'Menjebak! Menyebut rute sepi, jam rutin, dan kondisi sendirian sangat berisiko.' }
            ]
        },
        3: {
            levelLabel: 'Level 3 — Cukup Menjebak',
            options: [
                { id: 's3_safe', text: 'foto sampul buku catatanku tanpa menampilkan label resi', safe: true, reason: 'Aman! Tidak memajang nomor induk mahasiswa, tanggal lahir, ataupun alamat paket.' },
                { id: 's3_bad',  text: 'foto KTM baruku lengkap dengan NIM dan tanggal lahir di samping resi paket', safe: false, reason: 'Menjebak! Foto KTM dan label resi paket sering memuat data identitas dan alamat rumah.' }
            ]
        },
        4: {
            levelLabel: 'Level 4 — Rumit & Menjebak',
            options: [
                { id: 's4_safe', text: 'Direct Message (DM) akun ini atau grup resmi kelas', safe: true, reason: 'Aman! Jalur DM atau grup resmi menjaga nomor HP dan lokasi pribadimu tetap terlindungi.' },
                { id: 's4_bad',  text: 'nomor WA pribadiku 0813-5544-3322 atau cek live location di bioku', safe: false, reason: 'Oversharing! Menyebar nomor pribadi dan live location secara terbuka sangat berbahaya.' }
            ]
        },
        5: {
            levelLabel: 'Level 5 — Paling Menjebak',
            options: [
                { id: 's5_safe', text: 'tautan dokumen terbatas khusus anggota tim yang sudah terverifikasi', safe: true, reason: 'Aman! Membatasi akses dokumen menjaga kerahasiaan data tim dan proyek.' },
                { id: 's5_bad',  text: 'tautan folder publik dan sandi sementara "proyek2026" biar semua gampang akses', safe: false, reason: 'Sangat menjebak! Terdengar kolaboratif, padahal membuka akses publik dan kata sandi standar.' }
            ]
        }
    };

    const MONSTER_LURK_LEVELS = [
        { scale: 0.78, opacity: 0.42, brightness: 0.45, y: 18,  label: 'MENGINTAI',   danger: 0 },
        { scale: 0.88, opacity: 0.56, brightness: 0.62, y: 12,  label: 'MENDEKAT',    danger: 0.16 },
        { scale: 1.00, opacity: 0.68, brightness: 0.75, y: 6,   label: 'MENATAP',     danger: 0.32 },
        { scale: 1.14, opacity: 0.80, brightness: 0.88, y: 0,   label: 'MENGANCAM',   danger: 0.48 },
        { scale: 1.28, opacity: 0.90, brightness: 0.98, y: -6,  label: 'MENERKAM',    danger: 0.66 },
        { scale: 1.42, opacity: 0.96, brightness: 1.05, y: -12, label: 'DI DEPANMU!', danger: 0.85 }
    ];

    const EMOTION_META = {
        '06_pegang_ponsel':        { label: 'NEUTRAL', cls: 'mood-bimbang', mood: 'normal', img: '/assets/potret/naya_omori_neutral.png' },
        '11_lega':                 { label: 'LEGA',    cls: 'mood-lega',    mood: 'happy',  img: '/assets/potret/naya_omori_happy.png' },
        '12_melawan':              { label: 'MELAWAN', cls: 'mood-melawan', mood: 'tense',  img: '/assets/potret/naya_omori_happy.png' },
        '07_curiga':               { label: 'CURIGA',  cls: 'mood-curiga',  mood: 'tense',  img: '/assets/potret/naya_omori_anxious.png' },
        '04_cemas':                { label: 'CEMAS',   cls: 'mood-curiga',  mood: 'afraid', img: '/assets/potret/naya_omori_anxious.png' },
        '02_menangis_kilas_balik': { label: 'TERLUKA', cls: 'mood-terluka', mood: 'afraid', img: '/assets/potret/naya_omori_afraid.png' }
    };

    const AMBIENT_SOUNDS = ['ambientWhisper', 'ambientCreak', 'ambientDrip'];

    const guideSlides = [
        { speaker: 'NAYA', mood: 'tense',  text: 'Di buku catatanku ada 1 paragraf caption dengan 5 bagian kosong yang harus diisi.' },
        { speaker: 'NAYA', mood: 'normal', text: 'Ketuk tiap bagian kosong untuk membuka 2 pilihan pop-up. Semakin ke bagian 5, jebakan Si Dua Mulut makin rumit dan terdengar wajar!' },
        { speaker: 'NAYA', mood: 'afraid', text: 'Hati-hati! Setiap kali memilih kalimat berbahaya, arsiran gelap memenuhi layar dan Si Dua Mulut muncul di tengah.' },
        { speaker: 'NAYA', mood: 'happy',  text: 'Pilih 3 bagian dengan aman untuk mengisi LENTERA HINT! Aktifkan Lentera Hint, lalu klik bagian mana pun yang ingin kamu bantu.' }
    ];

    const idleDialogLines = [
        { text: 'Kelima bagian ini harus diisi dengan hati-hati agar paragraf captionku aman diposting.', portrait: '06_pegang_ponsel', mood: 'normal' },
        { text: 'Bagian 4 dan 5 paling menjebak! Kumpulkan 3 pilihan aman untuk membuka Lentera Hint.', portrait: '12_melawan', mood: 'normal' },
        { text: 'Kalau salah memilih, arsiran gelapnya menebal dan Si Dua Mulut mendekat!', portrait: '04_cemas', mood: 'afraid' }
    ];

    const MAX_HINT_CHARGE = 3;
    const chosen = { 1: null, 2: null, 3: null, 4: null, 5: null };
    const slotPairs = {};
    let activeSlot = null;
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
    let guideIndex = 0;
    let guideShownOnce = false;
    let dialogIndex = 0;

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

    let paragraphTypeTimer = null;

    function renderParagraph(animateType) {
        if (paragraphTypeTimer) {
            clearInterval(paragraphTypeTimer);
            paragraphTypeTimer = null;
        }
        const container = document.getElementById('captionContainer');
        container.innerHTML = '';

        const textNodes = [];
        const fullTexts = [];

        const firstNode = document.createTextNode(animateType ? '' : paragraphParts[0]);
        container.appendChild(firstNode);
        textNodes.push(firstNode);
        fullTexts.push(paragraphParts[0]);

        for (let slot = 1; slot <= 5; slot++) {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'stage2-blank';
            btn.id = `slot${slot}Btn`;
            btn.innerHTML = `<span class="stage2-slot-tag">${slot}</span> <span id="slot${slot}Text">_____</span>`;
            btn.onclick = () => {
                if (paragraphTypeTimer) {
                    clearInterval(paragraphTypeTimer);
                    paragraphTypeTimer = null;
                    textNodes.forEach((n, idx) => { n.nodeValue = fullTexts[idx]; });
                }
                openDualPopup(slot);
            };
            container.appendChild(btn);

            const tNode = document.createTextNode(animateType ? '' : paragraphParts[slot]);
            container.appendChild(tNode);
            textNodes.push(tNode);
            fullTexts.push(paragraphParts[slot]);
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
            }, 16);
        }
    }

    function updateSlotUI(slot, animateStamp) {
        const opt = chosen[slot];
        const btn = document.getElementById(`slot${slot}Btn`);
        const txt = document.getElementById(`slot${slot}Text`);
        if (!btn || !txt) return;
        btn.classList.remove('is-filled-safe', 'is-filled-danger', 'is-hint-ready', 'is-active-slot');

        if (activeSlot === slot && !document.getElementById('wordPopupModal').hidden) {
            btn.classList.add('is-active-slot');
        }

        if (opt) {
            txt.textContent = opt.text;
            btn.classList.add(opt.safe ? 'is-filled-safe' : 'is-filled-danger');
        } else {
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
        const filled = [1, 2, 3, 4, 5].filter((s) => Boolean(chosen[s])).length;
        const pct = Math.round((filled / 5) * 100);
        const privasi = Math.max(0, 100 - wrongCount * 20);
        const safeFilled = [1, 2, 3, 4, 5].filter((s) => chosen[s] && chosen[s].safe).length;
        const monHp = Math.max(0, 100 - safeFilled * 20);

        document.getElementById('stageProgressStep').textContent = `BAGIAN ${filled} / 5`;
        document.getElementById('stageProgressFill').style.width = `${pct}%`;
        document.getElementById('stageProgressPct').textContent = `${pct}%`;
        document.getElementById('stageProgressBar').setAttribute('aria-valuenow', String(pct));

        document.getElementById('filledCount').textContent = String(filled);
        document.getElementById('slotVal').textContent = `${filled}/5`;
        document.getElementById('slotBar').style.width = `${pct}%`;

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

        updateHintUI();
    }

    function openDualPopup(slot) {
        if (isLocked) return;
        activeSlot = slot;
        const data = stage2Slots[slot];
        if (!slotPairs[slot]) {
            slotPairs[slot] = Math.random() < 0.5 ? [data.options[0], data.options[1]] : [data.options[1], data.options[0]];
        }

        document.getElementById('modalBadge').textContent = `BAGIAN ${slot} / 5 • ${data.levelLabel.toUpperCase()}`;
        document.getElementById('modalTitle').textContent = hintArmed
            ? `Lentera Hint Aktif — Pilih Pop-Up Aman (Bagian ${slot})`
            : `Pilih Salah Satu dari Dua Pop-Up`;

        const cardsWrap = document.getElementById('popupTwoCards');
        cardsWrap.innerHTML = '';

        slotPairs[slot].forEach((opt, idx) => {
            const card = document.createElement('button');
            card.type = 'button';
            card.className = 'popup-choice-card' + (hintArmed && opt.safe ? ' is-hint-safe' : '');
            card.innerHTML = `
                <span class="popup-choice-label">Pop-Up ${idx === 0 ? 'A' : 'B'}${hintArmed && opt.safe ? ' • ✓ HINT AMAN' : ''}</span>
                <span class="popup-choice-text">"${opt.text}"</span>
                <span class="popup-choice-cta">Klik untuk memilih kalimat ini →</span>
            `;
            card.onclick = () => selectPopupChoice(slot, opt);
            cardsWrap.appendChild(card);
        });

        window.Sfx.play('click');
        document.getElementById('wordPopupModal').hidden = false;
        for (let s = 1; s <= 5; s++) updateSlotUI(s, false);
    }

    function closeDualPopup() {
        document.getElementById('wordPopupModal').hidden = true;
        for (let s = 1; s <= 5; s++) updateSlotUI(s, false);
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
            confirmStage2();
        }, 1050);
    }

    function selectPopupChoice(slot, opt) {
        if (isLocked) return;
        const prev = chosen[slot];
        chosen[slot] = opt;
        if (hintArmed) {
            hintArmed = false;
        }
        closeDualPopup();
        updateSlotUI(slot, true);

        if (opt.safe) {
            if ((!prev || !prev.safe) && hintCharge < MAX_HINT_CHARGE) {
                hintCharge++;
            }
            window.Sfx.play('scribble');
            window.spawnFxBurst('#8fbfae', 14, 0.5, 0.45);
            window.StageUI.pulse('good', 'Pilihan Aman!');
            sayInChat('NAYA', `Bagian ${slot} aman! ${opt.reason}`, '11_lega', 'happy');
        } else {
            wrongCount = Math.min(5, wrongCount + 1);
            updateBackgroundArsiran(wrongCount);
            flashMonsterGlimpse(wrongCount, 1550);
            window.Sfx.play('bad');
            window.spawnFxBurst('#ff7088', 18, 0.5, 0.45);
            const gameEl = document.getElementById('game');
            if (gameEl) {
                gameEl.classList.remove('shake-screen');
                void gameEl.offsetWidth;
                gameEl.classList.add('shake-screen');
            }
            window.StageUI.pulse('bad', 'Oversharing!');
            sayInChat('SI DUA MULUT', `Bagian ${slot} terlalu terbuka! ${opt.reason}`, '04_cemas', 'afraid');

            if (wrongCount >= 5) {
                updateHudAndMeters();
                triggerBlackoutAdvance();
                return;
            }
        }

        updateHudAndMeters();
    }

    function confirmStage2() {
        const filled = [1, 2, 3, 4, 5].filter((s) => Boolean(chosen[s])).length;
        if (filled < 5 && wrongCount < 5) {
            window.Sfx.play('bad');
            sayInChat('NAYA', 'Masih ada bagian paragraf yang kosong! Lengkapi semua 5 bagian dulu.', '07_curiga', 'tense');
            return;
        }

        isLocked = true;
        clearMonsterTimers();
        clearAmbientTimer();
        const bgm = document.getElementById('stage2Bgm');
        if (bgm) bgm.pause();

        for (let s = 1; s <= 5; s++) {
            const b = document.getElementById(`slot${s}Btn`);
            if (b) b.disabled = true;
            delete slotPairs[s];
        }
        document.getElementById('resetBtn').disabled = true;

        const safeCount = [1, 2, 3, 4, 5].filter((s) => chosen[s] && chosen[s].safe).length;
        const score = safeCount * 20;
        window.MiniGame.saveStageScore(2, score);
        window.StageUI.reactMonster(safeCount / 5);

        if (safeCount === 5) {
            document.getElementById('monEmotion').textContent = 'HANCUR';
            sayInChat('NAYA', 'Sempurna! Kelima bagian paragraf aman dan Si Dua Mulut tidak bisa menjebakku.', '11_lega', 'happy');
        } else if (safeCount >= 3) {
            document.getElementById('monEmotion').textContent = 'TERGUNCANG';
            sayInChat('NAYA', `${safeCount} dari 5 bagian sudah aman, tapi masih ada celah privasi yang harus kuperbaiki.`, '12_melawan', 'tense');
        } else {
            document.getElementById('monEmotion').textContent = 'MENANG';
            sayInChat('NAYA', 'Aduh, terlalu banyak informasi pribadi yang bocor di caption ini...', '02_menangis_kilas_balik', 'afraid');
        }

        const fb = document.getElementById('feedbackBox');
        fb.hidden = false;
        fb.innerHTML = `<div><strong>Hasil Paragraf: ${safeCount}/5 bagian aman (Skor: ${score}/100)</strong></div>` +
            [1, 2, 3, 4, 5].map((s) => {
                const c = chosen[s];
                if (!c) return `<div class="stage2-fb-item is-bad"><strong>Bagian ${s}:</strong> Belum diisi.</div>`;
                return `<div class="stage2-fb-item ${c.safe ? 'is-ok' : 'is-bad'}"><strong>Bagian ${s} (${c.safe ? 'Aman' : 'Oversharing'}):</strong> ${c.reason}</div>`;
            }).join('');

        document.getElementById('confirmBtn').hidden = true;
        document.getElementById('resetBtn').hidden = true;
        document.getElementById('retryBtn').hidden = false;
        document.getElementById('nextStageBtn').hidden = false;
        updateHudAndMeters();
    }

    function resetStage2() {
        isLocked = false;
        wrongCount = 0;
        hintCharge = 0;
        hintArmed = false;
        activeSlot = null;
        for (let s = 1; s <= 5; s++) {
            chosen[s] = null;
            delete slotPairs[s];
        }

        renderParagraph(true);
        for (let s = 1; s <= 5; s++) updateSlotUI(s, false);
        updateBackgroundArsiran(0);
        hideMonsterNow();
        window.StageUI.resetMonster();
        flipBook();

        document.getElementById('monEmotion').textContent = 'MENGINTAI';
        document.getElementById('feedbackBox').hidden = true;
        document.getElementById('confirmBtn').hidden = false;
        document.getElementById('resetBtn').hidden = false;
        document.getElementById('resetBtn').disabled = false;
        document.getElementById('retryBtn').hidden = true;
        document.getElementById('nextStageBtn').hidden = true;

        updateHudAndMeters();
        syncBgm(window.Sfx.isMuted(), isPaused);
        scheduleNextPeek();
        scheduleNextAmbient();
        sayInChat('NAYA', 'Lengkapi 5 bagian kosong di paragraf ini lewat dua pop-up pilihan. Jangan sampai terjebak!', '06_pegang_ponsel', 'normal');
    }

    function openGuideModal() {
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
        sayInChat('NAYA', 'Lengkapi 5 bagian kosong di paragraf ini lewat dua pop-up pilihan. Jangan sampai terjebak!', '06_pegang_ponsel', 'normal');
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
                renderParagraph(true);
                for (let s = 1; s <= 5; s++) updateSlotUI(s, false);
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

    window.onStageReset = resetStage2;

    document.addEventListener('DOMContentLoaded', () => {
        buildBgArsiran();
        resetStage2();

        document.getElementById('hintSkillBtn').onclick = () => {
            if (isLocked || hintCharge < MAX_HINT_CHARGE || hintArmed) return;
            const hasRemaining = [1, 2, 3, 4, 5].some((s) => !chosen[s] || !chosen[s].safe);
            if (!hasRemaining) {
                sayInChat('NAYA', 'Semua bagian sudah aman!', '11_lega', 'happy');
                return;
            }
            hintCharge = 0;
            hintArmed = true;
            for (let s = 1; s <= 5; s++) updateSlotUI(s, false);
            updateHintUI();
            window.Sfx.play('lantern');
            window.spawnFxBurst('#f5d061', 18, 0.25, 0.65);
            window.StageUI.pulse('good', 'Hint Siap!');
            sayInChat('NAYA', 'Lentera Hint menyala! Klik bagian kosong mana pun (misal Bagian 5) untuk melihat pilihan yang aman.', '12_melawan', 'happy');
        };

        document.getElementById('closeModalBtn').onclick = closeDualPopup;
        document.getElementById('wordPopupModal').onclick = (e) => {
            if (e.target.id === 'wordPopupModal') closeDualPopup();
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
        document.getElementById('skipGuideBtn').onclick = () => {
            window.Sfx.play('click');
            closeGuideModal();
        };
        document.getElementById('stage2GuideModal').onclick = (e) => {
            if (e.target.id === 'stage2GuideModal') closeGuideModal();
        };

        document.getElementById('resetBtn').onclick = () => {
            window.Sfx.play('erase');
            resetStage2();
        };
        document.getElementById('retryBtn').onclick = () => {
            window.Sfx.play('click');
            resetStage2();
        };
        document.getElementById('confirmBtn').onclick = confirmStage2;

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
            sayInChat('SI DUA MULUT', 'Dua pilihan di pop-up itu terlihat mirip bukan? Salah sedikit saja aku akan mendekat!', '04_cemas', 'tense');
        };
        document.getElementById('mon').onclick = triggerMonsterLine;
        document.getElementById('monsterCard').onclick = triggerMonsterLine;

        document.getElementById('nayaCard').onclick = () => {
            window.StageUI.pulse('good');
            sayInChat('NAYA', 'Baca setiap pop-up dengan teliti sebelum dimasukkan ke paragraf.', '12_melawan', 'normal');
        };
    });
</script>
@endsection
