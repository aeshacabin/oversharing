@extends('layouts.game')

@section('title', 'Stage 1: Coret Kata Yang Sensitif — Pikir Sebelum Posting')

@section('custom_stage')
    <div class="omori-dark-vignette" aria-hidden="true"></div>
    <div class="omori-danger-tint" id="dangerTint" aria-hidden="true"></div>

    <svg id="bgArsiranLayer" class="bg-arsiran-layer" viewBox="0 0 1200 720" preserveAspectRatio="none" aria-hidden="true"></svg>

    <audio id="stage1Bgm" src="{{ asset('assets/audio/stage1-bgm.mp3') }}" loop preload="auto"></audio>

    <div class="stage-curtains" id="stageCurtains" aria-hidden="true">
        <div class="curtain-panel curtain-left"></div>
        <div class="curtain-panel curtain-right"></div>
    </div>

    <div class="omori-topbar">
        <div></div>

        <div class="stage-progress-wrap">
            <div class="stage-progress-meta">
                <span id="stageProgressStep">KALIMAT 1 / 3</span>
                <span>ALUR STAGE 1</span>
            </div>
            <div class="stage-progress-bar sketch-frame" role="progressbar" aria-valuemin="1" aria-valuemax="100" aria-valuenow="1" id="stageProgressBar">
                <div class="stage-progress-inner">
                    <div class="stage-progress-fill" id="stageProgressFill" style="width:1%"></div>
                    <span class="stage-progress-pct" id="stageProgressPct">1%</span>
                </div>
            </div>
        </div>

        <div class="row">
            <button type="button" id="openGuideBtn" class="icon-btn" title="Cara kerja Stage 1" aria-label="Cara kerja Stage 1">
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
                 src="{{ asset('assets/monster/1_lidah_tinta_v2.png') }}"
                 alt="Monster Lidah Tinta"
                 title="Klik untuk mendengar bisikan Lidah Tinta">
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
                            <div class="stat-fill ink" id="coretBar" style="width:0%"></div>
                            <span class="stat-val" id="coretVal">0/4</span>
                        </div>
                    </div>
                </div>
            </aside>

            <button type="button" id="lanternSkillBtn" class="skill-lantern-btn sketch-frame" disabled aria-label="Skill Lentera Pikiran" title="Jawab 3 kata sensitif dengan benar untuk mengisi Lentera Pikiran">
                <div class="skill-lantern-head">
                    <span class="lantern-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="18" height="18"><path fill="currentColor" d="M9 2h6v2h-1v2.1c2.28.46 4 2.48 4 4.9v5a3 3 0 0 1-3 3h-1v2h-4v-2H9a3 3 0 0 1-3-3v-5c0-2.42 1.72-4.44 4-4.9V4H9V2zm3 6a3 3 0 0 0-3 3v5a1 1 0 0 0 1 1h4a1 1 0 0 0 1-1v-5a3 3 0 0 0-3-3z"/></svg>
                    </span>
                    <div>
                        <div class="lantern-title">LENTERA PIKIRAN</div>
                        <div class="lantern-status" id="lanternStatus">Isi 0/3 jawaban benar</div>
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
                        <span><strong id="bookTitle">CATATAN HARIAN NAYA (1/3)</strong></span>
                        <span>Dicoret: <strong id="crossedCount">0</strong> kata</span>
                    </div>
                    <div class="book-sentence" id="captionTextBox"></div>
                </div>
            </div>
        </section>

        <aside class="omori-card monster-card sticky-note" id="monsterCard" title="Klik untuk mendengar bisikan Lidah Tinta">
            <div class="sticky-tape" aria-hidden="true"></div>
            <div class="emotion-tag mood-monster" id="monEmotion">MENGINTAI</div>
            <div class="card-portrait">
                <img src="{{ asset('assets/monster/1_lidah_tinta_v2.png') }}" alt="Lidah Tinta">
            </div>
            <div class="omori-card-name">LIDAH TINTA</div>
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
    </div>

    <div class="omori-actions">
        <button type="button" class="omori-icon-action action-sword" id="confirmBtn" title="Konfirmasi &amp; Lawan Lidah Tinta" aria-label="Konfirmasi dan lawan">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19.5 3.5l-1.4 4.2-7.4 7.4 1.6 1.6-1.4 1.4-2.1-2.1-3.2 3.2-1.4-1.4 3.2-3.2-2.1-2.1 1.4-1.4 1.6 1.6 7.4-7.4 4.2-1.4z"/></svg>
        </button>
        <button type="button" class="omori-icon-action action-sword is-next" id="nextSentenceBtn" hidden title="Lanjut ke Kalimat Berikutnya" aria-label="Lanjut ke kalimat berikutnya">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19.5 3.5l-1.4 4.2-7.4 7.4 1.6 1.6-1.4 1.4-2.1-2.1-3.2 3.2-1.4-1.4 3.2-3.2-2.1-2.1 1.4-1.4 1.6 1.6 7.4-7.4 4.2-1.4z"/></svg>
        </button>
        <a class="btn omori-icon-action action-sword is-next" id="nextStageBtn" href="{{ route('stage.show', 2) }}" hidden title="Lanjut ke Stage 2" aria-label="Lanjut ke Stage 2">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19.5 3.5l-1.4 4.2-7.4 7.4 1.6 1.6-1.4 1.4-2.1-2.1-3.2 3.2-1.4-1.4 3.2-3.2-2.1-2.1 1.4-1.4 1.6 1.6 7.4-7.4 4.2-1.4z"/></svg>
        </a>
        <button type="button" class="omori-icon-action action-recycle" id="resetBtn" title="Reset arsiran kalimat ini" aria-label="Reset arsiran">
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
    <div id="stage1GuideModal" class="modal-backdrop" hidden>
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
    const stage1Sentences = [
        {
            title: 'Kalimat 1: Status Pulang Kuliah',
            words: [
                { id: 's1_w1',  text: 'Lega',           sensitive: false },
                { id: 's1_w2',  text: 'banget',         sensitive: false },
                { id: 's1_w3',  text: 'akhirnya',       sensitive: false },
                { id: 's1_w4',  text: 'selesai',        sensitive: false },
                { id: 's1_w5',  text: 'kuliah,',        sensitive: false },
                { id: 's1_w6',  text: 'nanti',          sensitive: false },
                { id: 's1_w7',  text: 'malam',          sensitive: false },
                { id: 's1_w8',  text: 'aku',            sensitive: false },
                { id: 's1_w9',  text: 'sendirian',      sensitive: true, reason: 'Sensitif — memberi tahu sedang sendirian di kos dapat mengundang risiko keamanan.' },
                { id: 's1_w10', text: 'di',             sensitive: false },
                { id: 's1_w11', text: 'kosan',          sensitive: false },
                { id: 's1_w12', text: 'Melati-12,',     sensitive: true, reason: 'Sensitif — alamat spesifik kosan berbahaya jika disebar ke publik.' },
                { id: 's1_w13', text: 'kalau',          sensitive: false },
                { id: 's1_w14', text: 'penting',        sensitive: false },
                { id: 's1_w15', text: 'WA',             sensitive: false },
                { id: 's1_w16', text: 'ke',             sensitive: false },
                { id: 's1_w17', text: '0812-9988-7766', sensitive: true, reason: 'Sensitif — nomor HP pribadi tidak boleh dibagikan terbuka.' },
                { id: 's1_w18', text: 'atau',           sensitive: false },
                { id: 's1_w19', text: 'pakai',          sensitive: false },
                { id: 's1_w20', text: 'password',       sensitive: false },
                { id: 's1_w21', text: '14-08-2004',     sensitive: true, reason: 'Sensitif — tanggal lahir yang dipakai sebagai password sangat rawan disalahgunakan.' },
                { id: 's1_w22', text: 'ya!',            sensitive: false }
            ]
        },
        {
            title: 'Kalimat 2: Rencana Liburan Keluarga',
            words: [
                { id: 's2_w1',  text: 'Asyik',          sensitive: false },
                { id: 's2_w2',  text: 'besok',          sensitive: false },
                { id: 's2_w3',  text: 'sekeluarga',     sensitive: false },
                { id: 's2_w4',  text: 'liburan,',       sensitive: false },
                { id: 's2_w5',  text: 'rumahku',        sensitive: false },
                { id: 's2_w6',  text: 'kosong-total',   sensitive: true, reason: 'Sensitif — mengumumkan rumah dalam kondisi kosong total mengundang pencurian.' },
                { id: 's2_w7',  text: 'di',             sensitive: false },
                { id: 's2_w8',  text: 'Perum-Asri-B4',  sensitive: true, reason: 'Sensitif — alamat rumah spesifik tidak boleh dibagikan ke ruang publik.' },
                { id: 's2_w9',  text: 'sampai',         sensitive: false },
                { id: 's2_w10', text: '18-Desember,',   sensitive: true, reason: 'Sensitif — jadwal kepulangan memberi tahu kapan rumah kosong.' },
                { id: 's2_w11', text: 'kunci',          sensitive: false },
                { id: 's2_w12', text: 'cadangan',       sensitive: false },
                { id: 's2_w13', text: 'ada',            sensitive: false },
                { id: 's2_w14', text: 'di',             sensitive: false },
                { id: 's2_w15', text: 'pot-depan',      sensitive: true, reason: 'Sensitif — lokasi penyimpanan kunci cadangan sangat berbahaya jika diketahui orang lain.' },
                { id: 's2_w16', text: 'ya!',            sensitive: false }
            ]
        },
        {
            title: 'Kalimat 3: Tiket Konser & Loker',
            words: [
                { id: 's3_w1',  text: 'Akhirnya',       sensitive: false },
                { id: 's3_w2',  text: 'tiket',          sensitive: false },
                { id: 's3_w3',  text: 'konser',         sensitive: false },
                { id: 's3_w4',  text: 'aman,',          sensitive: false },
                { id: 's3_w5',  text: 'kode',           sensitive: false },
                { id: 's3_w6',  text: 'bookingku',      sensitive: false },
                { id: 's3_w7',  text: 'ABX-9942,',      sensitive: true, reason: 'Sensitif — kode booking tiket dapat disalahgunakan atau dibajak pihak lain.' },
                { id: 's3_w8',  text: 'nanti',          sensitive: false },
                { id: 's3_w9',  text: 'pulang',         sensitive: false },
                { id: 's3_w10', text: 'malam',          sensitive: false },
                { id: 's3_w11', text: 'sendirian',      sensitive: true, reason: 'Sensitif — menyatakan pulang sendirian malam hari membahayakan keselamatan.' },
                { id: 's3_w12', text: 'lewat',          sensitive: false },
                { id: 's3_w13', text: 'Gang-Mawar',     sensitive: true, reason: 'Sensitif — rute spesifik lokasi pulang rentan dimanfaatkan penguntit.' },
                { id: 's3_w14', text: 'jam',            sensitive: false },
                { id: 's3_w15', text: '23:30',          sensitive: true, reason: 'Sensitif — jam kepulangan spesifik membuka pola pergerakan pribadi.' },
                { id: 's3_w16', text: 'pakai',          sensitive: false },
                { id: 's3_w17', text: 'PIN-0305',       sensitive: true, reason: 'Sensitif — PIN loker bersifat rahasia dan tidak boleh diposting.' },
                { id: 's3_w18', text: 'buat',           sensitive: false },
                { id: 's3_w19', text: 'loker!',         sensitive: false }
            ]
        }
    ];

    const MONSTER_LURK_LEVELS = [
        { scale: 0.78, opacity: 0.42, brightness: 0.45, y: 18,  label: 'MENGINTAI',   danger: 0 },
        { scale: 0.88, opacity: 0.56, brightness: 0.62, y: 12,  label: 'MENDEKAT',    danger: 0.14 },
        { scale: 1.00, opacity: 0.68, brightness: 0.75, y: 6,   label: 'MENATAP',     danger: 0.28 },
        { scale: 1.14, opacity: 0.80, brightness: 0.88, y: 0,   label: 'MENGANCAM',   danger: 0.44 },
        { scale: 1.28, opacity: 0.90, brightness: 0.98, y: -6,  label: 'MENERKAM',    danger: 0.62 },
        { scale: 1.42, opacity: 0.96, brightness: 1.05, y: -12, label: 'DI DEPANMU!', danger: 0.80 }
    ];

    const STAGE2_URL = @json(route('stage.show', 2));

    const nayaDialogLines = [
        { text: 'Lidah Tinta mengintai dari balik gelap... Coret kata yang membocorkan privasiku di 3 kalimat ini!', portrait: '06_pegang_ponsel', mood: 'tense' },
        { text: 'Kalau aku salah mencoret kata yang aman 5 kali, kegelapan akan menelan halaman ini dan memaksaku lanjut...', portrait: '04_cemas', mood: 'afraid' },
        { text: 'Lokasi spesifik, nomor HP, kode booking, kunci cadangan, dan PIN/password itu terlalu berbahaya!', portrait: '07_curiga', mood: 'tense' },
        { text: 'Kata-kata biasa yang aman tidak perlu dicoret supaya ceritaku tetap wajar.', portrait: '11_lega', mood: 'normal' },
        { text: 'Ketuk buku catatanku untuk mengarsir kata, lalu tekan ikon Pedang saat aku siap melawan.', portrait: '12_melawan', mood: 'happy' }
    ];

    const postSentenceLines = [
        { text: 'Kalimat ini sudah diperiksa! Tekan ikon Pedang hijau untuk lanjut ke kalimat berikutnya.', portrait: '12_melawan', mood: 'normal' },
        { text: 'Atau tekan ikon Recycle jika ingin memperbaiki arsiran pada kalimat ini.', portrait: '11_lega', mood: 'happy' }
    ];

    const postConfirmLines = [
        { text: 'Ketiga kalimat selesai! Klik ikon Pedang hijau untuk lanjut ke Stage 2, atau ikon Recycle untuk mengulang.', portrait: '12_melawan', mood: 'normal' },
        { text: 'Review detail setiap kalimat sudah kusimpan dan bisa kamu cek di halaman skor akhir nanti.', portrait: '11_lega', mood: 'happy' }
    ];

    const guideSlides = [
        {
            speaker: 'NAYA',
            mood: 'tense',
            text: 'Saring 3 kalimat di buku catatanku! Pantau progress bar berarsir merah (1%–100%) di atas untuk melihat kesiapan Stage 1.'
        },
        {
            speaker: 'NAYA',
            mood: 'normal',
            text: 'Ketuk kata sensitif atau oversharing (lokasi, sendirian, nomor HP, kode booking, atau PIN/password) agar tertutup arsiran tinta.'
        },
        {
            speaker: 'NAYA',
            mood: 'afraid',
            text: 'Hati-hati! Tiap salah mencoret kata aman menambah arsiran gelap dan memanggil monster sekilas. Salah 5 kali membuat layar gelap lalu lanjut otomatis!'
        },
        {
            speaker: 'NAYA',
            mood: 'happy',
            text: 'Menjawab 3 kata sensitif dengan benar akan mengisi skill LENTERA PIKIRAN untuk menyorot 1–2 jawaban! Pakai ikon Pedang untuk lanjut & Recycle untuk reset.'
        }
    ];

    const crossedIds = new Set();
    const wordButtons = new Map();
    const eraseTimers = new Map();
    let currentSentenceIdx = 0;
    let sentenceResults = [];
    let isLocked = false;
    let stageEntered = false;
    let isPaused = false;
    let guideShownOnce = false;
    let guideSlideIdx = 0;
    let dialogIndex = 0;
    let wrongClicks = 0;
    let peekTimer = null;
    let hideMonTimer = null;

    const MAX_SKILL_CHARGE = 3;
    let skillCharge = 0;
    const creditedWordIds = new Set();

    const AMBIENT_SOUNDS = ['ambientWhisper', 'ambientCreak', 'ambientDrip'];
    let ambientTimer = null;
    let lastAmbientIdx = -1;

    const EMOTION_META = {
        '06_pegang_ponsel':        { label: 'NEUTRAL', cls: 'mood-bimbang', mood: 'normal', img: '/assets/potret/naya_stage_neutral.png' },
        '11_lega':                 { label: 'LEGA',    cls: 'mood-lega',    mood: 'happy',  img: '/assets/potret/naya_stage_lega.png' },
        '12_melawan':              { label: 'MELAWAN', cls: 'mood-melawan', mood: 'tense',  img: '/assets/potret/naya_stage_melawan.png' },
        '07_curiga':               { label: 'CURIGA',  cls: 'mood-curiga',  mood: 'tense',  img: '/assets/potret/naya_stage_curiga.png' },
        '04_cemas':                { label: 'CEMAS',   cls: 'mood-curiga',  mood: 'afraid', img: '/assets/potret/naya_stage_cemas.png' },
        '02_menangis_kilas_balik': { label: 'TERLUKA', cls: 'mood-terluka', mood: 'afraid', img: '/assets/potret/naya_stage_terluka.png' }
    };

    function currentWords() {
        return stage1Sentences[currentSentenceIdx].words;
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
                { x: 95,  y: 95,  w: 220, h: 160, n: 12 },
                { x: 1105, y: 95, w: 220, h: 160, n: 12 },
                { x: 105, y: 635, w: 220, h: 150, n: 11 },
                { x: 1095, y: 635, w: 220, h: 150, n: 11 }
            ],
            2: [
                { x: 110, y: 340, w: 240, h: 210, n: 13 },
                { x: 1090, y: 340, w: 240, h: 210, n: 13 },
                { x: 260, y: 185, w: 210, h: 140, n: 10 },
                { x: 940, y: 185, w: 210, h: 140, n: 10 }
            ],
            3: [
                { x: 420, y: 85,  w: 260, h: 145, n: 13 },
                { x: 780, y: 85,  w: 260, h: 145, n: 13 },
                { x: 350, y: 610, w: 260, h: 160, n: 12 },
                { x: 850, y: 610, w: 260, h: 160, n: 12 }
            ],
            4: [
                { x: 340, y: 310, w: 260, h: 220, n: 14 },
                { x: 860, y: 310, w: 260, h: 220, n: 14 },
                { x: 600, y: 145, w: 280, h: 160, n: 13 }
            ],
            5: [
                { x: 600, y: 270, w: 540, h: 320, n: 22 },
                { x: 600, y: 470, w: 480, h: 240, n: 18 },
                { x: 240, y: 470, w: 260, h: 220, n: 12 },
                { x: 960, y: 470, w: 260, h: 220, n: 12 }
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
        const bgm = document.getElementById('stage1Bgm');
        if (!bgm || !stageEntered || isLocked) return;
        if (muted) {
            bgm.pause();
            return;
        }
        bgm.volume = paused ? 0.14 : 0.38;
        bgm.play().catch(() => {});
    }

    function clearMonsterTimers() {
        if (peekTimer) {
            clearTimeout(peekTimer);
            peekTimer = null;
        }
        if (hideMonTimer) {
            clearTimeout(hideMonTimer);
            hideMonTimer = null;
        }
    }

    function hideMonsterNow() {
        const monEl = document.getElementById('mon');
        if (monEl) {
            monEl.classList.remove('is-peeking');
            monEl.style.opacity = '0';
        }
    }

    function updateBackgroundArsiran(wrongCount) {
        document.querySelectorAll('#bgArsiranLayer .bg-hatch-group').forEach((grp) => {
            const lvl = Number(grp.dataset.level || 0);
            grp.classList.toggle('is-active', lvl <= wrongCount);
        });
        const dangerTint = document.getElementById('dangerTint');
        const cfg = MONSTER_LURK_LEVELS[Math.max(0, Math.min(MONSTER_LURK_LEVELS.length - 1, wrongCount))];
        if (dangerTint && cfg) {
            dangerTint.style.setProperty('--danger', String(cfg.danger));
        }
    }

    function flashMonsterGlimpse(level, holdMs) {
        const clamped = Math.max(0, Math.min(MONSTER_LURK_LEVELS.length - 1, level));
        const cfg = MONSTER_LURK_LEVELS[clamped];
        const monEl = document.getElementById('mon');
        const monEmotion = document.getElementById('monEmotion');

        if (hideMonTimer) {
            clearTimeout(hideMonTimer);
            hideMonTimer = null;
        }
        if (monEmotion) {
            monEmotion.textContent = cfg.label;
        }
        if (monEl) {
            monEl.classList.add('is-peeking');
            monEl.style.opacity = String(cfg.opacity);
            monEl.style.transform = `translateY(${cfg.y}px) scale(${cfg.scale})`;
            monEl.style.filter = `brightness(${cfg.brightness}) contrast(1.12) drop-shadow(0 8px 24px rgba(0, 0, 0, .92))`;
        }
        hideMonTimer = setTimeout(() => {
            if (!isLocked) {
                hideMonsterNow();
            }
        }, holdMs || 1350);
    }

    function scheduleNextPeek() {
        if (peekTimer) {
            clearTimeout(peekTimer);
            peekTimer = null;
        }
        if (!stageEntered || isLocked || isPaused || !guideShownOnce) return;
        const delay = 5000 + Math.floor(Math.random() * 2000);
        peekTimer = setTimeout(() => {
            if (!stageEntered || isLocked || isPaused) return;
            flashMonsterGlimpse(Math.min(5, wrongClicks), 1350);
            scheduleNextPeek();
        }, delay);
    }

    function clearAmbientTimer() {
        if (ambientTimer) {
            clearTimeout(ambientTimer);
            ambientTimer = null;
        }
    }

    function scheduleNextAmbient() {
        clearAmbientTimer();
        if (!stageEntered || isLocked || isPaused || !guideShownOnce) return;
        const modal = document.getElementById('stage1GuideModal');
        if (modal && !modal.hidden) return;
        const delay = 7000 + Math.floor(Math.random() * 6000);
        ambientTimer = setTimeout(() => {
            if (!stageEntered || isLocked || isPaused) return;
            const guideModal = document.getElementById('stage1GuideModal');
            if (guideModal && !guideModal.hidden) return;
            let idx = Math.floor(Math.random() * AMBIENT_SOUNDS.length);
            if (AMBIENT_SOUNDS.length > 1 && idx === lastAmbientIdx) {
                idx = (idx + 1 + Math.floor(Math.random() * (AMBIENT_SOUNDS.length - 1))) % AMBIENT_SOUNDS.length;
            }
            lastAmbientIdx = idx;
            window.Sfx.play(AMBIENT_SOUNDS[idx]);
            scheduleNextAmbient();
        }, delay);
    }

    function updateLanternUI() {
        const btn = document.getElementById('lanternSkillBtn');
        const statusEl = document.getElementById('lanternStatus');
        if (!btn) return;
        const ready = !isLocked && skillCharge >= MAX_SKILL_CHARGE;
        btn.disabled = !ready;
        btn.classList.toggle('is-ready', ready);
        if (statusEl) {
            statusEl.textContent = ready
                ? 'SIAP DIPAKAI! Sorot 1–2 jawaban'
                : `Isi ${skillCharge}/${MAX_SKILL_CHARGE} jawaban benar`;
        }
        btn.querySelectorAll('.charge-pip').forEach((pip) => {
            const idx = Number(pip.dataset.pip || 0);
            pip.classList.toggle('filled', idx <= skillCharge);
        });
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
        if (wrapEl) {
            wrapEl.className = 'card-portrait ' + meta.cls;
        }
        if (tagEl) {
            tagEl.textContent = meta.label;
            tagEl.className = 'emotion-tag ' + meta.cls;
        }
    }

    function sayInChat(speaker, text, portraitKey, moodOverride) {
        if (portraitKey) {
            setNayaEmotion(portraitKey);
        }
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
                speed: isMonster ? 28 : 22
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
            {
                voice: 'talk',
                mood: slide.mood,
                speed: 20
            }
        );
    }

    function openGuideModal() {
        clearMonsterTimers();
        clearAmbientTimer();
        guideSlideIdx = 0;
        const modal = document.getElementById('stage1GuideModal');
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
        const modal = document.getElementById('stage1GuideModal');
        if (modal) modal.hidden = true;
        window.Sfx.play('click');
        if (!guideShownOnce) {
            guideShownOnce = true;
            dialogIndex = 0;
            const first = nayaDialogLines[0];
            sayInChat('NAYA', first.text, first.portrait, first.mood);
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

    function updateStageProgress() {
        const words = currentWords();
        const totalSensitive = words.filter((w) => w.sensitive).length;
        let sensCut = 0;
        words.forEach((w) => {
            if (crossedIds.has(w.id) && w.sensitive) sensCut++;
        });

        const completed = sentenceResults.filter(Boolean).length;
        let pct;
        if (completed >= stage1Sentences.length) {
            pct = 100;
        } else {
            const basePct = (completed / stage1Sentences.length) * 100;
            const partialPct = (sensCut / Math.max(1, totalSensitive)) * 28;
            pct = Math.max(1, Math.min(99, Math.round(basePct + partialPct)));
        }

        const fillEl = document.getElementById('stageProgressFill');
        const pctEl = document.getElementById('stageProgressPct');
        const barEl = document.getElementById('stageProgressBar');
        const stepEl = document.getElementById('stageProgressStep');

        if (fillEl) fillEl.style.width = pct + '%';
        if (pctEl) pctEl.textContent = pct + '%';
        if (barEl) barEl.setAttribute('aria-valuenow', String(pct));
        if (stepEl) stepEl.textContent = `KALIMAT ${currentSentenceIdx + 1} / ${stage1Sentences.length}`;
    }

    function getMissingSensitiveCount() {
        return currentWords().filter((w) => w.sensitive && !crossedIds.has(w.id)).length;
    }

    function updateSwordState() {
        const btn = document.getElementById('confirmBtn');
        if (!btn) return;
        const missing = getMissingSensitiveCount();
        const ready = !isLocked && missing === 0;
        btn.classList.toggle('is-locked-action', !isLocked && missing > 0);
        btn.classList.toggle('is-ready', ready);
        btn.setAttribute('aria-disabled', ready ? 'false' : 'true');
        if (crossedIds.size === 0) {
            btn.title = 'Coret kata-kata sensitif terlebih dahulu sebelum melanjutkan';
        } else if (missing > 0) {
            btn.title = `Masih ada ${missing} kata sensitif yang belum ditemukan`;
        } else {
            btn.title = 'Semua kata sensitif ditemukan! Klik Pedang untuk konfirmasi & lanjut';
        }
    }

    function updateBattleBars() {
        const words = currentWords();
        const totalSensitive = words.filter((w) => w.sensitive).length;
        let sensCut = 0;
        words.forEach((w) => {
            if (crossedIds.has(w.id) && w.sensitive) sensCut++;
        });

        const privasi = Math.max(0, Math.min(100, 100 - wrongClicks * 20));
        const monHp = Math.max(0, Math.round(((totalSensitive - sensCut) / totalSensitive) * 100));

        document.getElementById('crossedCount').textContent = crossedIds.size;
        document.getElementById('privasiBar').style.width = privasi + '%';
        document.getElementById('privasiVal').textContent = privasi + '/100';

        const coretPct = Math.min(100, Math.round((sensCut / Math.max(1, totalSensitive)) * 100));
        document.getElementById('coretBar').style.width = coretPct + '%';
        document.getElementById('coretVal').textContent = `${sensCut}/${totalSensitive}`;

        document.getElementById('monHpBar').style.width = monHp + '%';
        document.getElementById('monHpVal').textContent = monHp + '/100';

        updateStageProgress();
        updateSwordState();
    }

    function syncLockState() {
        wordButtons.forEach((btn, id) => {
            btn.disabled = isLocked;
            btn.setAttribute('aria-pressed', crossedIds.has(id) ? 'true' : 'false');
        });
        updateLanternUI();
        updateSwordState();
    }

    function buildSentenceReview(words, forcedFailNote) {
        let correctCount = 0;
        let correctSensitive = 0;
        let totalSensitive = 0;
        let wrongSafeCrossed = 0;
        const items = [];

        words.forEach((w) => {
            const picked = crossedIds.has(w.id);
            if (w.sensitive) totalSensitive++;
            if (picked === w.sensitive) correctCount++;

            if (w.sensitive && picked) {
                correctSensitive++;
                items.push({
                    ok: true,
                    title: `[Kalimat ${currentSentenceIdx + 1}] Tepat: "${w.text}"`,
                    detail: w.reason
                });
            } else if (w.sensitive && !picked) {
                items.push({
                    ok: false,
                    title: `[Kalimat ${currentSentenceIdx + 1}] Terlewat: "${w.text}"`,
                    detail: w.reason
                });
            } else if (!w.sensitive && picked) {
                wrongSafeCrossed++;
                items.push({
                    ok: false,
                    title: `[Kalimat ${currentSentenceIdx + 1}] Salah coret: "${w.text}"`,
                    detail: forcedFailNote || 'Kata ini aman dan tidak membocorkan privasi.'
                });
            }
        });

        const rawScore = forcedFailNote
            ? 0
            : Math.round(((correctSensitive / totalSensitive) * 100) - (wrongSafeCrossed * 15));
        const score = Math.max(0, Math.min(100, rawScore));

        return {
            score,
            correctCount,
            totalWords: words.length,
            correctSensitive,
            totalSensitive,
            wrongSafeCrossed,
            items
        };
    }

    function saveAllStage1Results() {
        const allItems = [];
        let sumScore = 0;
        sentenceResults.forEach((res) => {
            if (!res) return;
            sumScore += res.score;
            allItems.push(...res.items);
        });
        const avgScore = Math.round(sumScore / stage1Sentences.length);

        window.MiniGame.saveStageReview(1, {
            stageTitle: 'Stage 1: Lidah Tinta (3 Kalimat)',
            score: avgScore,
            summary: `Skor rata-rata Stage 1 dari ${stage1Sentences.length} kalimat adalah ${avgScore}/100.`,
            items: allItems
        });
        window.MiniGame.saveStageScore(1, avgScore);
        return avgScore;
    }

    function triggerBlackoutAdvance() {
        isLocked = true;
        syncLockState();
        clearMonsterTimers();
        clearAmbientTimer();
        hideMonsterNow();

        const bgm = document.getElementById('stage1Bgm');
        if (bgm) bgm.pause();
        window.Sfx.play('lose');

        sentenceResults[currentSentenceIdx] = buildSentenceReview(
            currentWords(),
            'Mencapai 5 kesalahan kata aman sehingga kegelapan menelan kalimat ini.'
        );
        updateStageProgress();

        const isLastSentence = currentSentenceIdx >= stage1Sentences.length - 1;
        if (isLastSentence) {
            saveAllStage1Results();
        }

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
            if (isLastSentence) {
                window.location.href = STAGE2_URL;
                return;
            }

            currentSentenceIdx++;
            resetSentenceState(true);
            flipBook();
            sayInChat('NAYA', `Layar sempat gelap... Aku harus lebih berhati-hati di kalimat ${currentSentenceIdx + 1} ini!`, '02_menangis_kilas_balik', 'afraid');

            if (overlay) {
                overlay.classList.remove('active');
                setTimeout(() => {
                    overlay.hidden = true;
                }, 850);
            }
            syncBgm(window.Sfx.isMuted(), isPaused);
            scheduleNextPeek();
            scheduleNextAmbient();
        }, 1050);
    }

    function buildWords() {
        const box = document.getElementById('captionTextBox');
        const titleEl = document.getElementById('bookTitle');
        if (titleEl) {
            titleEl.textContent = `CATATAN HARIAN NAYA (${currentSentenceIdx + 1}/${stage1Sentences.length})`;
        }

        box.innerHTML = '';
        wordButtons.clear();

        currentWords().forEach((word, index) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'word-ink';
            btn.style.setProperty('--wd', `${(0.18 + index * 0.018).toFixed(2)}s`);
            btn.setAttribute('aria-pressed', 'false');
            btn.innerHTML = `
                <span class="sent-label"></span>
                <svg class="arsiran-svg" viewBox="0 0 120 36" preserveAspectRatio="none" aria-hidden="true">
                    <path class="hatch-1" pathLength="100" d="M3,20 L117,15 M6,29 L114,7 M8,7 L112,29"/>
                    <path class="hatch-2" pathLength="100" d="M4,10 L26,31 L48,5 L70,31 L92,5 L116,29"/>
                    <path class="hatch-3" pathLength="100" d="M116,11 L94,30 L72,6 L50,30 L28,6 L4,28"/>
                </svg>
            `;
            btn.querySelector('.sent-label').textContent = word.text;

            btn.onclick = () => {
                if (isLocked) return;

                if (eraseTimers.has(word.id)) {
                    clearTimeout(eraseTimers.get(word.id));
                    eraseTimers.delete(word.id);
                }

                const adding = !crossedIds.has(word.id);
                if (adding) {
                    crossedIds.add(word.id);
                    btn.classList.remove('uncutting', 'lantern-hint');
                    void btn.offsetWidth;
                    btn.classList.add('cut');
                    window.Sfx.play('scribble');

                    if (word.sensitive) {
                        if (!creditedWordIds.has(word.id)) {
                            creditedWordIds.add(word.id);
                            skillCharge = Math.min(MAX_SKILL_CHARGE, skillCharge + 1);
                            updateLanternUI();
                        }
                        window.StageUI.pulse('good');
                        sayInChat('NAYA', `Bagus! Kata "${word.text.replace(/,$/, '')}" terlalu sensitif kalau dibaca orang asing.`, '11_lega', 'happy');
                    } else {
                        wrongClicks++;
                        updateBackgroundArsiran(wrongClicks);
                        if (wrongClicks >= 5) {
                            updateBattleBars();
                            btn.setAttribute('aria-pressed', 'true');
                            triggerBlackoutAdvance();
                            return;
                        }
                        flashMonsterGlimpse(wrongClicks, 1550);
                        window.StageUI.pulse('bad');
                        sayInChat('NAYA', `Itu kalimat aman! Arsiran gelapnya makin pekat... (Salah ${wrongClicks}/5)`, '04_cemas', 'afraid');
                    }
                } else {
                    crossedIds.delete(word.id);
                    btn.classList.add('uncutting');
                    window.Sfx.play('erase');

                    const t = setTimeout(() => {
                        btn.classList.remove('cut', 'uncutting');
                        eraseTimers.delete(word.id);
                    }, 200);
                    eraseTimers.set(word.id, t);

                    sayInChat('NAYA', 'Aku baca ulang dulu kata demi katanya.', '06_pegang_ponsel', 'normal');
                }

                btn.setAttribute('aria-pressed', crossedIds.has(word.id) ? 'true' : 'false');
                updateBattleBars();
            };

            wordButtons.set(word.id, btn);
            box.appendChild(btn);
        });
    }

    function resetSentenceState(silentIntro) {
        isLocked = false;
        dialogIndex = 0;
        wrongClicks = 0;
        crossedIds.clear();
        clearMonsterTimers();
        clearAmbientTimer();
        hideMonsterNow();
        updateBackgroundArsiran(0);
        eraseTimers.forEach((timer) => clearTimeout(timer));
        eraseTimers.clear();

        buildWords();
        syncLockState();
        updateBattleBars();
        updateLanternUI();
        updateSwordState();
        window.StageUI.resetMonster();
        hideMonsterNow();
        document.getElementById('monEmotion').textContent = 'MENGINTAI';
        syncBgm(window.Sfx.isMuted(), isPaused);

        document.getElementById('confirmBtn').hidden = false;
        document.getElementById('nextSentenceBtn').hidden = true;
        document.getElementById('nextStageBtn').hidden = true;
        document.getElementById('resetBtn').hidden = false;
        document.getElementById('resetBtn').disabled = false;
        document.getElementById('retryBtn').hidden = true;

        if (!silentIntro) {
            flipBook();
            sayInChat('NAYA', `Aku periksa ulang kalimat ${currentSentenceIdx + 1} di buku catatanku.`, '06_pegang_ponsel', 'normal');
            scheduleNextPeek();
            scheduleNextAmbient();
        } else {
            setNayaEmotion('06_pegang_ponsel');
        }
    }

    function resetAllStage1(silentIntro) {
        currentSentenceIdx = 0;
        sentenceResults = [];
        skillCharge = 0;
        creditedWordIds.clear();
        resetSentenceState(silentIntro);
    }

    function confirmCurrentSentence() {
        if (isLocked) return;
        const missing = getMissingSensitiveCount();
        if (missing > 0) {
            const btn = document.getElementById('confirmBtn');
            window.Sfx.play('bad');
            if (btn) {
                btn.classList.remove('shake-deny');
                void btn.offsetWidth;
                btn.classList.add('shake-deny');
                setTimeout(() => btn.classList.remove('shake-deny'), 320);
            }
            if (crossedIds.size === 0) {
                sayInChat('NAYA', 'Aku belum mencoret satu pun kata sensitif! Cari dan coret dulu kata yang berbahaya sebelum menekan Pedang.', '04_cemas', 'afraid');
            } else {
                sayInChat('NAYA', `Belum bisa lanjut! Masih ada ${missing} kata sensitif yang harus kucari dan coret di kalimat ini.`, '04_cemas', 'tense');
            }
            return;
        }

        isLocked = true;
        dialogIndex = 0;
        clearMonsterTimers();
        clearAmbientTimer();
        syncLockState();
        flipBook();

        const res = buildSentenceReview(currentWords(), null);
        sentenceResults[currentSentenceIdx] = res;
        updateStageProgress();

        const isLastSentence = currentSentenceIdx >= stage1Sentences.length - 1;
        const ratio = res.score / 100;
        window.StageUI.reactMonster(ratio);

        const monEmotion = document.getElementById('monEmotion');
        if (ratio >= 1) {
            monEmotion.textContent = 'LENYAP';
        } else if (ratio >= 0.6) {
            monEmotion.textContent = 'MELEMAH';
        } else {
            monEmotion.textContent = 'MERAJALELA';
        }

        document.getElementById('confirmBtn').hidden = true;
        document.getElementById('resetBtn').hidden = true;
        document.getElementById('retryBtn').hidden = false;

        if (isLastSentence) {
            saveAllStage1Results();
            document.getElementById('nextSentenceBtn').hidden = true;
            document.getElementById('nextStageBtn').hidden = false;
        } else {
            document.getElementById('nextSentenceBtn').hidden = false;
            document.getElementById('nextStageBtn').hidden = true;
        }
    }

    window.onStageEnter = () => {
        stageEntered = true;
        syncBgm(window.Sfx.isMuted(), false);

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
                if (!guideShownOnce) {
                    openGuideModal();
                }
            }, 1080);
        } else if (!guideShownOnce) {
            openGuideModal();
        }
    };
    window.onStageReset = () => resetAllStage1(false);

    document.addEventListener('DOMContentLoaded', () => {
        buildBgArsiran();
        resetAllStage1(true);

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
        document.getElementById('stage1GuideModal').onclick = (e) => {
            if (e.target.id === 'stage1GuideModal') closeGuideModal();
        };

        document.getElementById('lanternSkillBtn').onclick = () => {
            if (isLocked || skillCharge < MAX_SKILL_CHARGE) return;
            const candidates = currentWords().filter((w) => {
                if (!w.sensitive || crossedIds.has(w.id)) return false;
                const b = wordButtons.get(w.id);
                return b && !b.classList.contains('lantern-hint');
            });
            if (candidates.length === 0) {
                sayInChat('NAYA', 'Semua kata sensitif di kalimat ini sudah terlihat atau terarsir!', '11_lega', 'happy');
                return;
            }

            const shuffled = candidates.slice().sort(() => Math.random() - 0.5);
            const pickCount = shuffled.length >= 3 ? 2 : 1;
            const picked = shuffled.slice(0, pickCount);
            picked.forEach((w) => {
                const b = wordButtons.get(w.id);
                if (b) b.classList.add('lantern-hint');
            });

            skillCharge = 0;
            updateLanternUI();
            window.Sfx.play('lantern');
            window.StageUI.pulse('good');
            sayInChat('NAYA', `Lentera Pikiran menyala! ${pickCount} kata sensitif sekarang bersinar di catatanku.`, '12_melawan', 'happy');
        };

        document.getElementById('resetBtn').onclick = () => {
            window.Sfx.play('erase');
            resetSentenceState(false);
        };
        document.getElementById('confirmBtn').onclick = confirmCurrentSentence;
        document.getElementById('nextSentenceBtn').onclick = () => {
            if (!isLocked || !sentenceResults[currentSentenceIdx] || currentSentenceIdx >= stage1Sentences.length - 1) return;
            window.Sfx.play('good');
            currentSentenceIdx++;
            resetSentenceState(false);
        };
        document.getElementById('nextStageBtn').onclick = (e) => {
            if (!isLocked || sentenceResults.filter(Boolean).length < stage1Sentences.length) {
                e.preventDefault();
                return;
            }
        };
        document.getElementById('retryBtn').onclick = () => {
            window.Sfx.play('click');
            if (currentSentenceIdx >= stage1Sentences.length - 1 && sentenceResults[currentSentenceIdx]) {
                resetAllStage1(false);
            } else {
                sentenceResults[currentSentenceIdx] = null;
                resetSentenceState(false);
            }
        };

        document.getElementById('dialog').onclick = () => {
            if (window.OmoriChat.isTyping()) {
                window.OmoriChat.complete();
                return;
            }
            window.Sfx.play('click');
            const isLastDone = currentSentenceIdx >= stage1Sentences.length - 1 && isLocked;
            const pool = isLastDone ? postConfirmLines : (isLocked ? postSentenceLines : nayaDialogLines);
            dialogIndex = (dialogIndex + 1) % pool.length;
            const nextLine = pool[dialogIndex];
            sayInChat('NAYA', nextLine.text, nextLine.portrait, nextLine.mood);
        };

        const triggerMonsterLine = () => {
            flashMonsterGlimpse(Math.min(5, wrongClicks), 1550);
            window.StageUI.pulse('bad');
            sayInChat('LIDAH TINTA', 'Biarkan saja alamat, nomor HP, dan password itu tertulis... Bukankah kamu ingin diperhatikan?', '04_cemas', 'tense');
        };
        document.getElementById('mon').onclick = triggerMonsterLine;
        document.getElementById('monsterCard').onclick = triggerMonsterLine;

        document.getElementById('nayaCard').onclick = () => {
            window.StageUI.pulse('good');
            sayInChat('NAYA', 'Tarik napas dulu. Aku hanya perlu mencoret kata yang berbahaya bagi privasiku.', '12_melawan', 'normal');
        };
    });
</script>
@endsection
