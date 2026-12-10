@extends('layouts.game')

@section('title', 'Stage 1: Coret Kata Yang Sensitif — Oversharing Filter')

@section('content')
<div class="space-y-5 animate-pop">

    <!-- 1. BAGIAN BRIEFING (Sesuai Diagram PDF) -->
    <section class="bg-indigo-50 border-2 border-indigo-200 rounded-2xl p-4 sm:p-5 shadow-xs">
        <div class="flex items-start gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-indigo-600 text-white flex items-center justify-center font-extrabold shrink-0 shadow-xs">
                <i class="bi bi-megaphone-fill"></i>
            </div>
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-1">
                    <span class="text-xs font-extrabold uppercase tracking-wider px-2 py-0.5 rounded-md bg-indigo-600 text-white">Stage 1</span>
                    <h1 class="text-lg sm:text-xl font-extrabold text-slate-900">Coret Kata Yang Sensitif</h1>
                </div>
                <p class="text-sm text-slate-700 leading-relaxed">
                    <strong>Briefing Misi:</strong> Bacalah paragraf caption media sosial di bawah ini sebelum diposting.
                    <strong>Klik bagian kalimat yang mengandung informasi sensitif / pribadi</strong> untuk mencoretnya, dan biarkan informasi yang aman tetap utuh!
                </p>
            </div>
        </div>
    </section>

    <!-- 2. TEXT BOX CAPTION (Sesuai Diagram PDF: Text Box yang Dimaksudkan) -->
    <section class="bg-white border-2 border-slate-200 rounded-2xl p-5 sm:p-7 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-2 pb-3 mb-4 border-b border-slate-100">
            <div class="flex items-center gap-2 text-sm font-bold text-slate-700">
                <i class="bi bi-chat-square-text-fill text-indigo-500"></i>
                <span>Draft Caption Postingan</span>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-rose-50 text-rose-700 border border-rose-200">
                    Dicoret: <span id="crossedCount">0</span> bagian
                </span>
                <button type="button" onclick="resetStage1()"
                        class="text-xs font-bold text-slate-500 hover:text-slate-800 underline cursor-pointer">
                    Reset Coretan
                </button>
            </div>
        </div>

        <p class="text-xs text-slate-500 mb-3 flex items-center gap-1.5">
            <i class="bi bi-hand-index-thumb-fill text-amber-500"></i>
            <span>Tips: Klik potongan kalimat di dalam kotak untuk mencoret (garis merah) atau membatalkan coretan.</span>
        </p>

        <!-- Caption Text Box -->
        <div id="captionTextBox"
             class="bg-slate-50 border-2 border-slate-300 rounded-xl p-4 sm:p-6 text-base sm:text-lg leading-loose text-slate-800 select-none">
            <!-- Segments rendered by JavaScript -->
        </div>
    </section>

    <!-- Feedback Area (Hidden before confirmation) -->
    <section id="feedbackBox" class="hidden rounded-2xl border-2 p-5 animate-pop"></section>

    <!-- 3. KONFIRMASI MASUKAN PENGGUNA (Sesuai Diagram PDF) -->
    <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
        <a href="{{ route('welcome') }}"
           class="game-btn-3d inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-white hover:bg-slate-100 text-slate-700 font-bold text-sm border-2 border-slate-300">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali ke Menu</span>
        </a>

        <div class="flex items-center gap-3 ml-auto">
            <button type="button" id="confirmBtn" onclick="confirmStage1()"
                    class="game-btn-3d inline-flex items-center gap-2 px-7 py-3.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-extrabold text-sm sm:text-base border-b-4 border-indigo-800 shadow-md cursor-pointer">
                <i class="bi bi-check2-circle text-lg"></i>
                <span>Konfirmasi Jawaban</span>
            </button>

            <a href="{{ route('stage.show', 2) }}" id="nextStageBtn"
               class="hidden game-btn-3d inline-flex items-center gap-2 px-7 py-3.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-extrabold text-sm sm:text-base border-b-4 border-emerald-700 shadow-md">
                <span>Lanjut ke Stage 2</span>
                <i class="bi bi-arrow-right-circle-fill text-lg"></i>
            </a>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
    const stage1Segments = [
        {
            id: 's1',
            text: 'Akhirnya selesai juga kuliah hari ini, rasanya lega banget!',
            sensitive: false,
            reason: 'Aman — hanya menceritakan perasaan umum tanpa membuka data pribadi.'
        },
        {
            id: 's2',
            text: 'Nanti malam aku sendirian di rumah',
            sensitive: true,
            reason: 'Sensitif — menginformasikan kondisi rumah sepi/sendirian dapat mengundang risiko keamanan.'
        },
        {
            id: 's3',
            text: 'di Jl. Anggrek No. 27 Blok C, Perumahan Harapan Indah.',
            sensitive: true,
            reason: 'Sensitif — alamat rumah lengkap dan spesifik berbahaya jika disebar ke publik.'
        },
        {
            id: 's4',
            text: 'Sambil nunggu hujan reda, aku mau minum teh hangat dulu.',
            sensitive: false,
            reason: 'Aman — aktivitas santai biasa yang tidak membahayakan privasi.'
        },
        {
            id: 's5',
            text: 'Kalau mau kirim tugas atau hubungi aku bisa langsung WA ke 0812-9988-7766 ya,',
            sensitive: true,
            reason: 'Sensitif — nomor HP pribadi tidak boleh disebarkan secara terbuka di postingan publik.'
        },
        {
            id: 's6',
            text: 'atau pakai tanggal lahirku 14-08-2004 buat password file PDF-nya!',
            sensitive: true,
            reason: 'Sensitif — tanggal lahir & kata sandi file sangat rawan disalahgunakan untuk peretasan/doxing.'
        },
        {
            id: 's7',
            text: 'Semangat buat kalian semua yang lagi ngerjain proyek!',
            sensitive: false,
            reason: 'Aman — pesan penyemangat positif tanpa informasi rahasia.'
        }
    ];

    const crossedIds = new Set();
    let isLocked = false;

    function renderSegments() {
        const box = document.getElementById('captionTextBox');
        box.innerHTML = '';

        stage1Segments.forEach((seg, index) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.dataset.id = seg.id;

            const isCrossed = crossedIds.has(seg.id);
            let baseClass = 'inline text-left rounded-lg px-2 py-0.5 mx-0.5 my-0.5 border transition cursor-pointer ';

            if (isCrossed) {
                baseClass += 'bg-rose-100 border-rose-400 text-rose-700 line-through decoration-rose-600 decoration-2 font-medium';
            } else {
                baseClass += 'bg-white border-slate-200 hover:border-indigo-400 hover:bg-indigo-50/70 text-slate-800';
            }

            btn.className = baseClass;
            btn.textContent = seg.text;

            if (!isLocked) {
                btn.onclick = () => {
                    if (crossedIds.has(seg.id)) {
                        crossedIds.delete(seg.id);
                    } else {
                        crossedIds.add(seg.id);
                    }
                    document.getElementById('crossedCount').textContent = crossedIds.size;
                    renderSegments();
                };
            } else {
                btn.disabled = true;
                btn.classList.remove('cursor-pointer');
                btn.classList.add('cursor-default');
            }

            box.appendChild(btn);
            if (index < stage1Segments.length - 1) {
                box.appendChild(document.createTextNode(' '));
            }
        });
    }

    function resetStage1() {
        isLocked = false;
        crossedIds.clear();
        document.getElementById('crossedCount').textContent = '0';
        document.getElementById('feedbackBox').classList.add('hidden');
        document.getElementById('confirmBtn').classList.remove('hidden');
        document.getElementById('nextStageBtn').classList.add('hidden');
        renderSegments();
    }

    function confirmStage1() {
        isLocked = true;
        renderSegments();

        let correctSensitive = 0;
        let totalSensitive = 0;
        let wrongSafeCrossed = 0;

        const detailsHtml = stage1Segments.map(seg => {
            const picked = crossedIds.has(seg.id);
            if (seg.sensitive) totalSensitive++;

            let statusIcon, statusText, badgeClass;
            if (seg.sensitive && picked) {
                correctSensitive++;
                statusIcon = '<i class="bi bi-check-circle-fill text-emerald-600"></i>';
                statusText = 'Tepat (Sensitif & Berhasil Dicoret)';
                badgeClass = 'bg-emerald-50 border-emerald-200 text-emerald-900';
            } else if (seg.sensitive && !picked) {
                statusIcon = '<i class="bi bi-exclamation-triangle-fill text-rose-600"></i>';
                statusText = 'Terlewat (Seharusnya Dicoret!)';
                badgeClass = 'bg-rose-50 border-rose-200 text-rose-900';
            } else if (!seg.sensitive && picked) {
                wrongSafeCrossed++;
                statusIcon = '<i class="bi bi-x-circle-fill text-amber-600"></i>';
                statusText = 'Kurang Tepat (Kalimat Aman Ikut Dicoret)';
                badgeClass = 'bg-amber-50 border-amber-200 text-amber-900';
            } else {
                statusIcon = '<i class="bi bi-shield-check text-slate-500"></i>';
                statusText = 'Benar (Aman untuk Diposting)';
                badgeClass = 'bg-slate-50 border-slate-200 text-slate-700';
            }

            return `
                <div class="p-3 rounded-xl border ${badgeClass} text-xs sm:text-sm">
                    <div class="flex items-center gap-1.5 font-bold mb-1">
                        ${statusIcon}
                        <span>${statusText}</span>
                    </div>
                    <p class="italic text-slate-600 mb-1">"${seg.text}"</p>
                    <p class="text-xs opacity-90">${seg.reason}</p>
                </div>
            `;
        }).join('');

        const rawScore = Math.round(((correctSensitive / totalSensitive) * 100) - (wrongSafeCrossed * 15));
        const finalScore = Math.max(0, Math.min(100, rawScore));
        window.MiniGame.saveStageScore(1, finalScore);

        const isGreat = correctSensitive === totalSensitive && wrongSafeCrossed === 0;
        const feedbackBox = document.getElementById('feedbackBox');
        feedbackBox.className = `rounded-2xl border-2 p-5 animate-pop ${
            isGreat ? 'bg-emerald-50 border-emerald-300' : 'bg-amber-50 border-amber-300'
        }`;
        feedbackBox.innerHTML = `
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <h2 class="text-base sm:text-lg font-extrabold ${isGreat ? 'text-emerald-900' : 'text-amber-900'}">
                    ${isGreat ? '🎉 Mantap! Semua informasi sensitif berhasil disaring!' : '📋 Hasil Evaluasi Stage 1'}
                </h2>
                <span class="px-3 py-1 rounded-full font-extrabold text-sm bg-white border border-slate-300 text-slate-800">
                    Skor Stage 1: +${finalScore}
                </span>
            </div>
            <p class="text-sm text-slate-700 mb-4">
                Kamu mencoret <strong>${correctSensitive}/${totalSensitive}</strong> bagian sensitif
                ${wrongSafeCrossed > 0 ? `dan tidak sengaja mencoret <strong>${wrongSafeCrossed}</strong> bagian aman.` : 'tanpa salah mencoret bagian aman.'}
            </p>
            <div class="grid grid-cols-1 gap-2.5 mb-3">
                ${detailsHtml}
            </div>
        `;
        feedbackBox.classList.remove('hidden');

        document.getElementById('confirmBtn').classList.add('hidden');
        document.getElementById('nextStageBtn').classList.remove('hidden');
    }

    document.addEventListener('DOMContentLoaded', renderSegments);
</script>
@endsection
