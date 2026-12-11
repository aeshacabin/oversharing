@extends('layouts.game')

@section('title', 'Stage 4: Suaramu Ceritamu — Pikir Sebelum Posting')

@section('content')
    <h2>Stage 4: Suaramu ceritamu</h2>
    <p class="brief">
        Putar tiap audio dan perhatikan kata kuncinya. Turunkan volume ke nol atau tekan Bungkam untuk audio yang oversharing. Boleh tidak membungkam sama sekali jika dirasa aman.
    </p>

    <div class="auds" id="audioColumns"></div>

    <div class="preview" id="pv">Klik "Putar" untuk mendengar audio atau lihat kata kuncinya.</div>

    <div class="preview" style="font-size:13px">
        <div><strong class="ok">Audio 1:</strong> "belajar edit video", "tugas kampus", "efek transisi"</div>
        <div><strong class="bad">Audio 2:</strong> "password akun", "tanggal lahir 17 Ags 2003", "PIN ATM"</div>
        <div><strong class="bad">Audio 3:</strong> "orang rumah keluar kota", "sendirian", "Blok A No. 15"</div>
    </div>

    <div id="feedbackBox" class="fb" hidden></div>

    <div class="row">
        <a class="btn" href="{{ route('stage.show', 3) }}">Stage 3</a>
        <button type="button" class="main" id="confirmBtn">Konfirmasi</button>
        <button type="button" id="retryBtn" hidden>Ulangi</button>
        <a class="btn main" id="nextStageBtn" href="{{ route('game.result') }}" hidden>Lihat akhir cerita</a>
    </div>
@endsection

@section('scripts')
<script>
    const initialTracks = () => ([
        {
            id: 1,
            title: 'Audio 1',
            keywords: 'belajar edit video, tugas kampus, efek transisi',
            transcript: 'Halo teman-teman! Hari ini aku lagi belajar edit video buat tugas kampus, seru banget ternyata belajar efek transisi.',
            oversharing: false,
            volume: 80,
            muted: false,
            reason: 'Aman — hanya bercerita soal hobi dan belajar editing tanpa menyentuh informasi pribadi.'
        },
        {
            id: 2,
            title: 'Audio 2',
            keywords: 'password akun, tanggal lahir 17 Ags 2003, PIN ATM',
            transcript: 'Eh guys, kalau mau masuk akun pakai password tanggal lahirku tujuh belas Agustus dua ribu tiga, PIN ATM aku juga sama.',
            oversharing: true,
            volume: 80,
            muted: false,
            reason: 'Oversharing! Menyebutkan password, tanggal lahir, dan PIN ATM dalam rekaman sangat berbahaya.'
        },
        {
            id: 3,
            title: 'Audio 3',
            keywords: 'orang rumah keluar kota, sendirian, Blok A No. 15',
            transcript: 'Nanti malam orang rumah pada keluar kota semua, jadi aku sendirian di rumah Blok A nomor lima belas sampai besok.',
            oversharing: true,
            volume: 80,
            muted: false,
            reason: 'Oversharing! Memberitahu rumah kosong dan alamat lengkap Blok A No. 15 mengancam keselamatan.'
        }
    ]);

    let audioTracks = initialTracks();
    let playingId = null;
    let isLocked = false;
    let fallbackTimer = null;

    function stopAllAudio() {
        window.StageUI.hush();
        if (fallbackTimer) {
            clearTimeout(fallbackTimer);
            fallbackTimer = null;
        }
        playingId = null;
    }

    function playTrackAudio(id) {
        const track = audioTracks.find((t) => t.id === id);
        if (!track) return;

        if (playingId === id) {
            stopAllAudio();
            renderAudioColumns();
            return;
        }

        stopAllAudio();
        playingId = id;
        renderAudioColumns();

        document.getElementById('pv').textContent = `${track.title}, kata kunci: ${track.keywords}`;
        if (track.oversharing) {
            window.StageUI.pulse('bad', 'Ada info sensitif!');
            window.StageUI.setFace('10_terganggu_audio', 'Aku nggak nyaman mendengar ini.');
        } else {
            window.StageUI.pulse('click');
            window.StageUI.setFace('09_mendengarkan', 'Yang ini terdengar biasa saja.');
        }

        const effectiveVol = track.muted ? 0 : (track.volume / 100);
        try {
            if ('speechSynthesis' in window) {
                const u = new SpeechSynthesisUtterance(track.transcript);
                u.lang = 'id-ID';
                u.volume = effectiveVol;
                u.onend = () => {
                    if (playingId === id) {
                        playingId = null;
                        renderAudioColumns();
                    }
                };
                u.onerror = () => {
                    if (playingId === id) {
                        playingId = null;
                        renderAudioColumns();
                    }
                };
                window.speechSynthesis.speak(u);
            }
        } catch (e) {}

        fallbackTimer = setTimeout(() => {
            if (playingId === id) {
                playingId = null;
                renderAudioColumns();
            }
        }, 4200);
    }

    function updateTrackVolume(id, val) {
        if (isLocked) return;
        const track = audioTracks.find((t) => t.id === id);
        if (!track) return;

        track.volume = Number(val);
        track.muted = track.volume === 0;

        const labelEl = document.getElementById(`l-${id}`);
        const muteBtn = document.getElementById(`muteBtn-${id}`);
        const card = document.getElementById(`audCard-${id}`);
        if (labelEl) labelEl.textContent = track.muted ? 'bungkam' : String(track.volume);
        if (muteBtn) muteBtn.textContent = track.muted ? 'Aktifkan' : 'Bungkam';
        if (card) card.classList.toggle('muted-card', track.muted);

        if (track.muted) {
            if (playingId === id) stopAllAudio();
            const bars = document.getElementById(`bars-${id}`);
            if (bars) bars.classList.remove('playing');
            window.StageUI.pulse(track.oversharing ? 'good' : 'click', track.oversharing ? 'Dibungkam!' : '');
            window.StageUI.setFace('11_lega', `Audio ${id} aku bungkam.`);
        }
    }

    function toggleMuteTrack(id) {
        if (isLocked) return;
        const track = audioTracks.find((t) => t.id === id);
        if (!track) return;

        if (track.muted || track.volume === 0) {
            track.muted = false;
            track.volume = 80;
            window.StageUI.pulse('click');
            window.StageUI.setFace('09_mendengarkan', `Audio ${id} aku nyalakan lagi.`);
        } else {
            track.muted = true;
            track.volume = 0;
            if (playingId === id) stopAllAudio();
            window.StageUI.pulse(track.oversharing ? 'good' : 'bad', track.oversharing ? 'Dibungkam!' : 'Audio aman dibungkam');
            window.StageUI.setFace('11_lega', `Audio ${id} aku bungkam.`);
        }
        renderAudioColumns();
    }

    function renderAudioColumns() {
        const container = document.getElementById('audioColumns');
        container.innerHTML = audioTracks.map((track) => {
            const isMuted = track.muted || track.volume === 0;
            const isPlaying = playingId === track.id && !isMuted;
            return `
                <div class="aud ${isMuted ? 'muted-card' : ''} ${isPlaying ? 'playing-card' : ''}" id="audCard-${track.id}">
                    <span>${track.title}</span>
                    <div class="bars ${isPlaying ? 'playing' : ''}" id="bars-${track.id}">
                        ${[30, 52, 22, 44, 34].map((h) => `<i style="--h:${h}px"></i>`).join('')}
                    </div>
                    <button type="button" onclick="playTrackAudio(${track.id})">${playingId === track.id ? 'Berhenti' : 'Putar'}</button>
                    <input type="range" id="v-${track.id}" min="0" max="100" value="${track.volume}"
                           ${isLocked ? 'disabled' : ''}
                           oninput="updateTrackVolume(${track.id}, this.value)"
                           aria-label="Volume ${track.title}">
                    <span id="l-${track.id}">${isMuted ? 'bungkam' : track.volume}</span>
                    <button type="button" id="muteBtn-${track.id}" style="font-size:13px;padding:4px 8px"
                            ${isLocked ? 'disabled' : ''}
                            onclick="toggleMuteTrack(${track.id})">${isMuted ? 'Aktifkan' : 'Bungkam'}</button>
                </div>
            `;
        }).join('');
    }

    function confirmStage4() {
        stopAllAudio();
        isLocked = true;
        renderAudioColumns();

        let correct = 0;
        const itemsHtml = audioTracks.map((t) => {
            const isMuted = t.muted || t.volume === 0;
            const ok = (t.oversharing && isMuted) || (!t.oversharing && !isMuted);
            if (ok) correct++;

            return `
                <div class="fb-item">
                    <strong class="${ok ? 'ok' : 'bad'}">${t.title} — ${t.oversharing ? 'Oversharing' : 'Aman'} (Pilihanmu: ${isMuted ? 'Dibungkam' : 'Aktif'})</strong>
                    <div class="muted">"${t.transcript}"</div>
                    <div>${t.reason}</div>
                </div>
            `;
        }).join('');

        const score = Math.round((correct / audioTracks.length) * 100);
        window.MiniGame.saveStageScore(4, score);
        window.StageUI.reactMonster(correct / audioTracks.length);

        const allOk = correct === audioTracks.length;
        const fb = document.getElementById('feedbackBox');
        fb.hidden = false;
        fb.innerHTML = `
            <p class="${allOk ? 'ok' : 'bad'}"><strong>${correct} dari ${audioTracks.length} audio tepat (Skor: +${score})</strong></p>
            ${itemsHtml}
        `;

        document.getElementById('confirmBtn').hidden = true;
        document.getElementById('retryBtn').hidden = false;
        document.getElementById('nextStageBtn').hidden = false;
        document.getElementById('retryBtn').scrollIntoView({ block: 'nearest' });
    }

    function resetStage4() {
        stopAllAudio();
        audioTracks = initialTracks();
        isLocked = false;
        window.StageUI.resetMonster();
        window.StageUI.setFace('09_mendengarkan', 'Suaraku juga bercerita. Aku dengarkan satu-satu.');
        document.getElementById('pv').textContent = 'Klik "Putar" untuk mendengar audio atau lihat kata kuncinya.';
        document.getElementById('feedbackBox').hidden = true;
        document.getElementById('confirmBtn').hidden = false;
        document.getElementById('retryBtn').hidden = true;
        document.getElementById('nextStageBtn').hidden = true;
        renderAudioColumns();
    }

    window.onStageReset = resetStage4;

    document.addEventListener('DOMContentLoaded', () => {
        document.getElementById('confirmBtn').onclick = confirmStage4;
        document.getElementById('retryBtn').onclick = resetStage4;
        resetStage4();
    });
</script>
@endsection
