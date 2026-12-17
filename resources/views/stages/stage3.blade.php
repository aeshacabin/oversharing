@extends('layouts.game')

@section('title', 'Stage 3: Berkas Penyelidikan — Mata Pengintai')

@section('styles')
<style>
    /* =========================================================
       STAGE 3: BUKU DETEKTIF (3 Kolom, muat 1366x768 tanpa scroll)
       ========================================================= */
    #play.omori-stage.s3-stage {
        padding: 8px 14px 10px;
        gap: 8px;
        grid-template-rows: auto minmax(0, 1fr);
        grid-template-areas:
            "topbar"
            "arena";
    }

    .s3-stage .omori-topbar {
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
    .s3-stage .omori-card.sticky-note {
        width: 100%;
        margin-top: 10px;
        padding: 18px 8px 7px;
        gap: 5px;
    }

    .s3-stage .naya-card.sticky-note,
    .s3-stage .monster-card.sticky-note {
        animation: none;
    }

    .s3-stage .omori-card.sticky-note .emotion-tag {
        top: -13px;
        font-size: 13px;
        padding: 2px 6px;
        width: 80%;
    }

    .s3-stage .omori-card.sticky-note .card-portrait {
        aspect-ratio: auto;
        height: 98px;
    }

    .s3-stage .omori-card-name {
        font-size: 12px;
        padding-top: 0;
    }

    .s3-stage .stat-track {
        height: 18px;
    }

    .s3-stage .stat-val {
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
        padding: 10px 12px 10px 20px;
        display: flex;
        flex-direction: column;
        min-height: 0;
    }

    .s3-book-paper {
        position: relative;
        flex: 1;
        min-height: 0;
        background:
            radial-gradient(circle at 90% 10%, rgba(168, 126, 78, 0.14) 0%, transparent 26%),
            radial-gradient(circle at 8% 84%, rgba(140, 100, 62, 0.12) 0%, transparent 22%),
            linear-gradient(90deg, transparent 22px, rgba(192, 64, 90, 0.28) 22px, rgba(192, 64, 90, 0.28) 23px, transparent 23px),
            #f4ede0;
        color: #161224;
        border: 2px solid #161224;
        box-shadow: 4px 4px 0 #cfc4b0, 6px 6px 0 #120d1c;
        padding: 10px 14px 10px 28px;
        display: flex;
        flex-direction: column;
        gap: 8px;
        overflow: hidden;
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
        #play.omori-stage.s3-stage {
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
                <div class="s3-book-shell sketch-frame" id="bookShell">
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
                            <span><strong id="bookHeaderTitle">BERKAS PENYELIDIKAN</strong></span>
                            <span id="postStepText">Bukti 1 / 3</span>
                        </div>
                        <div id="bookContentHost"></div>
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

@section('scripts')
<script>
    window.onCustomFace = function (portraitKey, sayText) {
        const sayEl = document.getElementById('say');
        if (sayEl) sayEl.textContent = sayText || '';
    };
</script>
@endsection
