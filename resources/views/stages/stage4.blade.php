@extends('layouts.game')

@section('title', 'Stage 4: Suaramu Ceritamu — Oversharing Filter')

@section('styles')
<style>
    @keyframes barDance {
        0%, 100% { height: 28%; }
        50% { height: 92%; }
    }
    .eq-bar-active {
        animation: barDance 0.65s ease-in-out infinite alternate;
    }
</style>
@endsection

@section('content')
<div class="space-y-5 animate-pop">

    <!-- 1. BRIEFING -->
    <section class="bg-emerald-50 border-2 border-emerald-200 rounded-2xl p-4 sm:p-5 shadow-xs">
        <div class="flex items-start gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-extrabold shrink-0 shadow-xs">
                <i class="bi bi-volume-up-fill"></i>
            </div>
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-1">
                    <span class="text-xs font-extrabold uppercase tracking-wider px-2 py-0.5 rounded-md bg-emerald-600 text-white">Stage 4</span>
                    <h1 class="text-lg sm:text-xl font-extrabold text-slate-900">Suaramu Ceritamu</h1>
                </div>
                <p class="text-sm text-slate-700 leading-relaxed">
                    <strong>Briefing Misi:</strong> Dengarkan ke-3 rekaman audio di bawah ini dan perhatikan <em>preview kata kunci</em>-nya.
                    Jika suatu audio memberikan informasi berlebihan (<em>oversharing</em>), <strong>bungkam dengan menurunkan volumenya hingga 0% atau klik Bungkam</strong>. (Kamu bebas membungkam 1, 2, 3, atau tidak sama sekali jika dirasa aman!)
                </p>
            </div>
        </div>
    </section>

    <!-- 2. TIGA AUDIO VERTIKAL + KONTROL VOLUME / BUNGKAM (Sesuai Diagram PDF) -->
    <section class="bg-white border-2 border-slate-200 rounded-2xl p-5 sm:p-7 shadow-sm space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4" id="audioColumns">
            <!-- Rendered by JS -->
        </div>

        <!-- Preview Audio (*kata kuncinya aja, sesuai sketsa PDF) -->
        <div class="bg-slate-900 text-slate-100 rounded-xl p-4 border border-slate-700">
            <div class="flex items-center justify-between mb-2.5">
                <span class="text-xs font-extrabold uppercase tracking-wider text-emerald-400">
                    <i class="bi bi-chat-left-quote-fill mr-1"></i> Preview Audio (*kata kuncinya saja)
                </span>
                <span class="text-[11px] text-slate-400">Klik "Putar" untuk mendengar suara lengkap</span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-xs">
                <div class="bg-slate-800/80 border border-slate-700 rounded-lg p-3">
                    <div class="font-bold text-indigo-300 mb-1">Audio 1:</div>
                    <div class="text-slate-300">"belajar edit video", "tugas kampus", "efek transisi"</div>
                </div>
                <div class="bg-slate-800/80 border border-slate-700 rounded-lg p-3">
                    <div class="font-bold text-indigo-300 mb-1">Audio 2:</div>
                    <div class="text-slate-300">"password akun", "tanggal lahir 17 Ags 2003", "PIN ATM"</div>
                </div>
                <div class="bg-slate-800/80 border border-slate-700 rounded-lg p-3">
                    <div class="font-bold text-indigo-300 mb-1">Audio 3:</div>
                    <div class="text-slate-300">"orang rumah keluar kota", "sendirian", "Blok A No. 15"</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Feedback Box -->
    <section id="feedbackBox" class="hidden rounded-2xl border-2 p-5 animate-pop"></section>

    <!-- 3. CONFIRMATION BUTTONS -->
    <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
        <a href="{{ route('stage.show', 3) }}"
           class="game-btn-3d inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-white hover:bg-slate-100 text-slate-700 font-bold text-sm border-2 border-slate-300">
            <i class="bi bi-arrow-left"></i>
            <span>Stage 3</span>
        </a>

        <div class="flex items-center gap-3 ml-auto">
            <button type="button" id="confirmBtn" onclick="confirmStage4()"
                    class="game-btn-3d inline-flex items-center gap-2 px-7 py-3.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-extrabold text-sm sm:text-base border-b-4 border-indigo-800 shadow-md cursor-pointer">
                <i class="bi bi-check2-circle text-lg"></i>
                <span>Konfirmasi Pilihan Audio</span>
            </button>

            <a href="{{ route('game.result') }}" id="nextStageBtn"
               class="hidden game-btn-3d inline-flex items-center gap-2 px-7 py-3.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-extrabold text-sm sm:text-base border-b-4 border-emerald-700 shadow-md">
                <span>Lihat Hasil Akhir</span>
                <i class="bi bi-trophy-fill text-lg"></i>
            </a>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
    const audioTracks = [
        {
            id: 1,
            title: 'Audio 1',
            subtitle: 'Cerita Aktivitas Harian',
            transcript: 'Halo teman-teman! Hari ini aku lagi belajar edit video buat tugas kampus, seru banget ternyata belajar efek transisi.',
            oversharing: false,
            volume: 80,
            muted: false,
            reason: 'Aman — hanya bercerita soal hobi dan belajar editing tanpa menyentuh informasi pribadi.'
        },
        {
            id: 2,
            title: 'Audio 2',
            subtitle: 'Obrolan Akun & PIN',
            transcript: 'Eh guys, kalau mau masuk akun pakai password tanggal lahirku tujuh belas Agustus dua ribu tiga, PIN ATM aku juga sama.',
            oversharing: true,
            volume: 80,
            muted: false,
            reason: 'Oversharing! Menyebutkan password, tanggal lahir, dan PIN ATM dalam rekaman sangat berbahaya.'
        },
        {
            id: 3,
            title: 'Audio 3',
            subtitle: 'Kabar Kondisi Rumah',
            transcript: 'Nanti malam orang rumah pada keluar kota semua, jadi aku sendirian di rumah Blok A nomor lima belas sampai besok.',
            oversharing: true,
            volume: 80,
            muted: false,
            reason: 'Oversharing! Memberitahu rumah kosong dan alamat lengkap Blok A No. 15 mengancam keselamatan.'
        }
    ];

    let playingId = null;
    let isLocked = false;
    let fallbackTimer = null;

    function stopAllAudio() {
        if ('speechSynthesis' in window) {
            window.speechSynthesis.cancel();
        }
        if (fallbackTimer) {
            clearTimeout(fallbackTimer);
            fallbackTimer = null;
        }
        playingId = null;
        renderAudioColumns();
    }

    function playTrackAudio(id) {
        const track = audioTracks.find(t => t.id === id);
        if (!track) return;

        if (playingId === id) {
            stopAllAudio();
            return;
        }

        stopAllAudio();
        playingId = id;
        renderAudioColumns();

        const effectiveVol = track.muted ? 0 : (track.volume / 100);

        if ('speechSynthesis' in window) {
            const utter = new SpeechSynthesisUtterance(track.transcript);
            utter.lang = 'id-ID';
            utter.rate = 1.0;
            utter.volume = effectiveVol;
            utter.onend = () => {
                if (playingId === id) {
                    playingId = null;
                    renderAudioColumns();
                }
            };
            utter.onerror = () => {
                if (playingId === id) {
                    playingId = null;
                    renderAudioColumns();
                }
            };
            window.speechSynthesis.speak(utter);
        } else {
            // Fallback visual duration if browser doesn't support SpeechSynthesis
            fallbackTimer = setTimeout(() => {
                playingId = null;
                renderAudioColumns();
            }, 3500);
        }
    }

    function updateTrackVolume(id, val) {
        if (isLocked) return;
        const track = audioTracks.find(t => t.id === id);
        if (!track) return;

        track.volume = Number(val);
        track.muted = (track.volume <= 5);

        // Update UI elements cleanly without losing slider focus
        const volBadge = document.getElementById(`volBadge-${id}`);
        const statusBadge = document.getElementById(`statusBadge-${id}`);
        const muteBtn = document.getElementById(`muteBtn-${id}`);
        const card = document.getElementById(`audioCard-${id}`);

        if (volBadge) volBadge.textContent = `${track.volume}%`;
        if (track.muted) {
            if (statusBadge) {
                statusBadge.className = 'text-[11px] font-extrabold px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-700 border border-rose-300';
                statusBadge.textContent = 'Dibungkam';
            }
            if (muteBtn) {
                muteBtn.className = 'w-full py-2 rounded-xl text-xs font-extrabold bg-rose-600 text-white border border-rose-700 cursor-pointer transition';
                muteBtn.innerHTML = '<i class="bi bi-volume-mute-fill mr-1"></i> Dibungkam (Aktifkan)';
            }
            if (card) {
                card.classList.add('bg-rose-50/50', 'border-rose-300');
                card.classList.remove('bg-slate-50', 'border-slate-200');
            }
        } else {
            if (statusBadge) {
                statusBadge.className = 'text-[11px] font-extrabold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-700 border border-emerald-300';
                statusBadge.textContent = 'Suara Aktif';
            }
            if (muteBtn) {
                muteBtn.className = 'w-full py-2 rounded-xl text-xs font-extrabold bg-white hover:bg-rose-50 text-rose-700 border-2 border-rose-300 cursor-pointer transition';
                muteBtn.innerHTML = '<i class="bi bi-volume-mute mr-1"></i> Bungkam Audio';
            }
            if (card) {
                card.classList.remove('bg-rose-50/50', 'border-rose-300');
                card.classList.add('bg-slate-50', 'border-slate-200');
            }
        }
    }

    function toggleMuteTrack(id) {
        if (isLocked) return;
        const track = audioTracks.find(t => t.id === id);
        if (!track) return;

        if (track.muted) {
            track.muted = false;
            track.volume = 80;
        } else {
            track.muted = true;
            track.volume = 0;
        }
        if (playingId === id) {
            stopAllAudio();
        }
        renderAudioColumns();
    }

    function renderAudioColumns() {
        const container = document.getElementById('audioColumns');
        container.innerHTML = '';

        audioTracks.forEach(track => {
            const isPlaying = (playingId === track.id);
            const isMuted = track.muted || track.volume <= 5;

            const col = document.createElement('div');
            col.id = `audioCard-${track.id}`;
            col.className = `rounded-2xl border-2 p-4 flex flex-col justify-between gap-4 transition ${
                isMuted ? 'bg-rose-50/50 border-rose-300' : 'bg-slate-50 border-slate-200'
            }`;

            col.innerHTML = `
                <!-- Header -->
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="font-extrabold text-base text-slate-900">${track.title}</h2>
                        <div class="text-xs text-slate-500">${track.subtitle}</div>
                    </div>
                    <span id="statusBadge-${track.id}" class="text-[11px] font-extrabold px-2.5 py-0.5 rounded-full border ${
                        isMuted ? 'bg-rose-100 text-rose-700 border-rose-300' : 'bg-emerald-100 text-emerald-700 border-emerald-300'
                    }">
                        ${isMuted ? 'Dibungkam' : 'Suara Aktif'}
                    </span>
                </div>

                <!-- Vertical Audio Equalizer Track (Sesuai Diagram PDF) -->
                <div class="bg-slate-900 rounded-xl h-36 p-4 flex flex-col items-center justify-between relative overflow-hidden">
                    <div class="flex items-end justify-center gap-2 h-20 w-full">
                        ${[0.1, 0.25, 0.05, 0.35, 0.15, 0.3].map((delay, i) => `
                            <div class="w-3 rounded-t-md transition-all ${
                                isMuted ? 'bg-rose-500/40 h-2' : (isPlaying ? 'bg-emerald-400 eq-bar-active' : 'bg-indigo-400/70')
                            }" style="${!isMuted && !isPlaying ? `height:${30 + ((i * 19) % 45)}%` : ''}; ${isPlaying && !isMuted ? `animation-delay:${delay}s` : ''}"></div>
                        `).join('')}
                    </div>

                    <button type="button" onclick="playTrackAudio(${track.id})"
                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-bold cursor-pointer transition ${
                                isPlaying ? 'bg-rose-500 text-white' : 'bg-white text-slate-900 hover:bg-emerald-400'
                            }">
                        <i class="bi ${isPlaying ? 'bi-stop-fill' : 'bi-play-fill'}"></i>
                        <span>${isPlaying ? 'Berhenti' : 'Putar Audio'}</span>
                    </button>
                </div>

                <!-- Volume Slider & Tombol Bungkam -->
                <div class="space-y-2.5">
                    <div class="flex items-center justify-between text-xs font-bold text-slate-600">
                        <span><i class="bi bi-volume-down-fill"></i> Volume</span>
                        <span id="volBadge-${track.id}">${track.volume}%</span>
                    </div>

                    <input type="range" min="0" max="100" value="${track.volume}"
                           ${isLocked ? 'disabled' : ''}
                           oninput="updateTrackVolume(${track.id}, this.value)"
                           class="w-full accent-indigo-600 cursor-pointer">

                    <button type="button" id="muteBtn-${track.id}"
                            ${isLocked ? 'disabled' : ''}
                            onclick="toggleMuteTrack(${track.id})"
                            class="w-full py-2 rounded-xl text-xs font-extrabold transition ${
                                isMuted
                                    ? 'bg-rose-600 text-white border border-rose-700'
                                    : 'bg-white hover:bg-rose-50 text-rose-700 border-2 border-rose-300'
                            } ${isLocked ? 'opacity-70 cursor-default' : 'cursor-pointer'}">
                        <i class="bi ${isMuted ? 'bi-volume-mute-fill' : 'bi-volume-mute'} mr-1"></i>
                        ${isMuted ? 'Dibungkam (Aktifkan)' : 'Bungkam Audio'}
                    </button>
                </div>
            `;

            container.appendChild(col);
        });
    }

    function confirmStage4() {
        stopAllAudio();
        isLocked = true;
        renderAudioColumns();

        let correct = 0;
        const detailsHtml = audioTracks.map(t => {
            const isMuted = t.muted || t.volume <= 5;
            const ok = (t.oversharing && isMuted) || (!t.oversharing && !isMuted);
            if (ok) correct++;

            return `
                <div class="p-3.5 rounded-xl border ${ok ? 'bg-white border-emerald-300' : 'bg-white border-rose-300'} text-xs sm:text-sm">
                    <div class="flex items-center justify-between font-bold mb-1 ${ok ? 'text-emerald-700' : 'text-rose-700'}">
                        <span>
                            <i class="bi ${ok ? 'bi-check-circle-fill' : 'bi-x-circle-fill'} mr-1"></i>
                            ${t.title} — ${t.oversharing ? 'Oversharing' : 'Aman'}
                        </span>
                        <span class="text-[11px] px-2 py-0.5 rounded bg-slate-100 text-slate-700">
                            Pilihanmu: ${isMuted ? 'Dibungkam' : 'Tetap Aktif'}
                        </span>
                    </div>
                    <p class="italic text-slate-500 text-xs mb-1">"${t.transcript}"</p>
                    <p class="text-xs text-slate-700">${t.reason}</p>
                </div>
            `;
        }).join('');

        const score = Math.round((correct / audioTracks.length) * 100);
        window.MiniGame.saveStageScore(4, score);

        const allOk = correct === audioTracks.length;
        const feedbackBox = document.getElementById('feedbackBox');
        feedbackBox.className = `rounded-2xl border-2 p-5 animate-pop ${
            allOk ? 'bg-emerald-50 border-emerald-300' : 'bg-amber-50 border-amber-300'
        }`;
        feedbackBox.innerHTML = `
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <h2 class="text-base sm:text-lg font-extrabold ${allOk ? 'text-emerald-900' : 'text-amber-900'}">
                    ${allOk ? '🎧 Sempurna! Kamu berhasil membungkam audio yang oversharing!' : '📋 Hasil Evaluasi Stage 4'}
                </h2>
                <span class="px-3 py-1 rounded-full font-extrabold text-sm bg-white border border-slate-300 text-slate-800">
                    Skor Stage 4: +${score}
                </span>
            </div>
            <div class="grid grid-cols-1 gap-2.5">${detailsHtml}</div>
        `;
        feedbackBox.classList.remove('hidden');

        document.getElementById('confirmBtn').classList.add('hidden');
        document.getElementById('nextStageBtn').classList.remove('hidden');
    }

    document.addEventListener('DOMContentLoaded', renderAudioColumns);
</script>
@endsection
