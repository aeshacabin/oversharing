@extends('layouts.game')

@section('title', 'Stage 3: Periksa Ulang Postingan — Oversharing Filter')

@section('content')
<div class="space-y-5 animate-pop">

    <!-- 1. BRIEFING -->
    <section class="bg-sky-50 border-2 border-sky-200 rounded-2xl p-4 sm:p-5 shadow-xs">
        <div class="flex items-start gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-sky-600 text-white flex items-center justify-center font-extrabold shrink-0 shadow-xs">
                <i class="bi bi-search"></i>
            </div>
            <div class="flex-1">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-extrabold uppercase tracking-wider px-2 py-0.5 rounded-md bg-sky-600 text-white">Stage 3</span>
                        <h1 class="text-lg sm:text-xl font-extrabold text-slate-900">Periksa Ulang Postingan</h1>
                    </div>
                    <span class="text-xs font-extrabold px-3 py-1 rounded-full bg-white border border-sky-300 text-sky-800">
                        Postingan <span id="postStepText">1 / 3</span>
                    </span>
                </div>
                <p class="text-sm text-slate-700 leading-relaxed">
                    <strong>Briefing Misi:</strong> Periksa 3 postingan berikut sebelum dipublikasikan.
                    Bagian bertanda <strong><i class="bi bi-lock-fill text-slate-600"></i> Terkunci</strong> tidak bisa diubah. Modifikasi atau hapus bagian lain jika berpotensi <em>oversharing</em>!
                </p>
            </div>
        </div>
    </section>

    <!-- Post Progress Dots -->
    <div class="flex items-center justify-center gap-2">
        <span id="dot1" class="px-3 py-1 rounded-full text-xs font-bold bg-indigo-600 text-white">Postingan 1</span>
        <span class="text-slate-300 font-bold">→</span>
        <span id="dot2" class="px-3 py-1 rounded-full text-xs font-bold bg-slate-200 text-slate-600">Postingan 2</span>
        <span class="text-slate-300 font-bold">→</span>
        <span id="dot3" class="px-3 py-1 rounded-full text-xs font-bold bg-slate-200 text-slate-600">Postingan 3</span>
    </div>

    <!-- 2. KARTU POSTINGAN (Foto, Caption, Additional Info, Metadata sesuai PDF) -->
    <section id="postCardContainer" class="bg-white border-2 border-slate-200 rounded-2xl p-5 sm:p-7 shadow-sm space-y-5">
        <!-- Rendered dynamically by JS -->
    </section>

    <!-- Feedback Area -->
    <section id="feedbackBox" class="hidden rounded-2xl border-2 p-5 animate-pop"></section>

    <!-- 3. CONFIRMATION BUTTONS -->
    <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
        <a href="{{ route('stage.show', 2) }}"
           class="game-btn-3d inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-white hover:bg-slate-100 text-slate-700 font-bold text-sm border-2 border-slate-300">
            <i class="bi bi-arrow-left"></i>
            <span>Stage 2</span>
        </a>

        <div class="flex items-center gap-3 ml-auto">
            <button type="button" id="confirmBtn" onclick="confirmCurrentPost()"
                    class="game-btn-3d inline-flex items-center gap-2 px-7 py-3.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-extrabold text-sm sm:text-base border-b-4 border-indigo-800 shadow-md cursor-pointer">
                <i class="bi bi-check2-circle text-lg"></i>
                <span>Konfirmasi Postingan</span>
            </button>

            <button type="button" id="nextPostBtn" onclick="goToNextPost()"
                    class="hidden game-btn-3d inline-flex items-center gap-2 px-7 py-3.5 rounded-xl bg-sky-500 hover:bg-sky-400 text-white font-extrabold text-sm sm:text-base border-b-4 border-sky-700 shadow-md cursor-pointer">
                <span id="nextPostBtnText">Postingan Berikutnya</span>
                <i class="bi bi-arrow-right-circle-fill text-lg"></i>
            </button>

            <a href="{{ route('stage.show', 4) }}" id="nextStageBtn"
               class="hidden game-btn-3d inline-flex items-center gap-2 px-7 py-3.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-extrabold text-sm sm:text-base border-b-4 border-emerald-700 shadow-md">
                <span>Lanjut ke Stage 4</span>
                <i class="bi bi-arrow-right-circle-fill text-lg"></i>
            </a>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
    const posts = [
        {
            id: 1,
            scenarioTitle: 'Skenario 1: Postingan Liburan',
            foto: {
                locked: true,
                title: 'Foto Pantai & Matahari',
                icon: 'bi-sun-fill text-amber-500',
                bg: 'bg-gradient-to-br from-sky-100 to-amber-100',
                previewText: 'Foto pemandangan pantai saat sore hari (Aman)',
                state: 'keep',
                expected: 'keep',
                reason: 'Foto pemandangan aman dan tidak bisa diubah.'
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
                expected: 'modify', // either modify or delete is acceptable!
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
                icon: 'bi-box-seam-fill text-amber-700',
                bg: 'bg-gradient-to-br from-amber-50 to-orange-100',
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
                icon: 'bi-cup-hot-fill text-amber-800',
                bg: 'bg-gradient-to-br from-stone-100 to-amber-50',
                previewText: 'Foto secangkir kopi di meja kayu (Aman)',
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
    ];

    let currentIndex = 0;
    let totalPostScores = [];
    let postEvaluated = false;

    function renderCurrentPost() {
        const p = posts[currentIndex];
        postEvaluated = false;

        document.getElementById('postStepText').textContent = `${currentIndex + 1} / ${posts.length}`;
        for (let i = 1; i <= 3; i++) {
            const dot = document.getElementById(`dot${i}`);
            if (i - 1 === currentIndex) {
                dot.className = 'px-3 py-1 rounded-full text-xs font-bold bg-indigo-600 text-white shadow-xs';
            } else if (i - 1 < currentIndex) {
                dot.className = 'px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300';
            } else {
                dot.className = 'px-3 py-1 rounded-full text-xs font-bold bg-slate-200 text-slate-600';
            }
        }

        const container = document.getElementById('postCardContainer');

        // Foto block
        const fotoText = (p.foto.state === 'modify' && p.foto.safePreviewText) ? p.foto.safePreviewText : p.foto.previewText;
        const fotoActionHtml = p.foto.locked
            ? `<span class="inline-flex items-center gap-1 text-[11px] font-bold px-2 py-0.5 rounded bg-slate-200 text-slate-600"><i class="bi bi-lock-fill"></i> Terkunci</span>`
            : `<div class="flex gap-1.5 mt-2">
                    <button type="button" onclick="setFieldState('foto', 'keep')"
                            class="px-2.5 py-1 rounded-lg text-xs font-bold border cursor-pointer ${p.foto.state === 'keep' ? 'bg-slate-800 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-300'}">
                        Pertahankan Asli
                    </button>
                    <button type="button" onclick="setFieldState('foto', 'modify')"
                            class="px-2.5 py-1 rounded-lg text-xs font-bold border cursor-pointer ${p.foto.state === 'modify' ? 'bg-emerald-600 text-white border-emerald-700' : 'bg-white text-emerald-700 border-emerald-300'}">
                        <i class="bi bi-eye-slash-fill mr-1"></i>Sensor / Blur Resi
                    </button>
               </div>`;

        // Caption block
        const captionDisplay = p.caption.locked
            ? p.caption.text
            : (p.caption.state === 'modify' ? p.caption.safeText : (p.caption.state === 'delete' ? '<em class="text-slate-400">(Caption dihapus)</em>' : p.caption.originalText));

        const captionActionHtml = p.caption.locked
            ? `<span class="inline-flex items-center gap-1 text-[11px] font-bold px-2 py-0.5 rounded bg-slate-200 text-slate-600"><i class="bi bi-lock-fill"></i> Terkunci</span>`
            : `<div class="flex flex-wrap gap-1.5 mt-2.5">
                    <button type="button" onclick="setFieldState('caption', 'keep')"
                            class="px-2.5 py-1 rounded-lg text-xs font-bold border cursor-pointer ${p.caption.state === 'keep' ? 'bg-slate-800 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-300'}">
                        Biarkan Asli
                    </button>
                    <button type="button" onclick="setFieldState('caption', 'modify')"
                            class="px-2.5 py-1 rounded-lg text-xs font-bold border cursor-pointer ${p.caption.state === 'modify' ? 'bg-emerald-600 text-white border-emerald-700' : 'bg-white text-emerald-700 border-emerald-300'}">
                        <i class="bi bi-pencil-fill mr-1"></i>Ubah ke Caption Aman
                    </button>
                    <button type="button" onclick="setFieldState('caption', 'delete')"
                            class="px-2.5 py-1 rounded-lg text-xs font-bold border cursor-pointer ${p.caption.state === 'delete' ? 'bg-rose-600 text-white border-rose-700' : 'bg-white text-rose-700 border-rose-300'}">
                        <i class="bi bi-trash-fill mr-1"></i>Hapus
                    </button>
               </div>`;

        // Additional Info block
        const addDisplay = p.additionalInfo.locked
            ? p.additionalInfo.originalText
            : (p.additionalInfo.state === 'modify' ? p.additionalInfo.safeText : (p.additionalInfo.state === 'delete' ? '<em class="text-slate-400">(Info tambahan dihapus)</em>' : p.additionalInfo.originalText));

        const addActionHtml = p.additionalInfo.locked
            ? `<span class="inline-flex items-center gap-1 text-[11px] font-bold px-2 py-0.5 rounded bg-slate-200 text-slate-600"><i class="bi bi-lock-fill"></i> Terkunci</span>`
            : `<div class="flex flex-wrap gap-1.5 mt-2">
                    <button type="button" onclick="setFieldState('additionalInfo', 'keep')"
                            class="px-2.5 py-1 rounded-lg text-xs font-bold border cursor-pointer ${p.additionalInfo.state === 'keep' ? 'bg-slate-800 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-300'}">
                        Pertahankan
                    </button>
                    ${p.additionalInfo.safeText && p.additionalInfo.safeText !== '(Dihapus)' ? `
                    <button type="button" onclick="setFieldState('additionalInfo', 'modify')"
                            class="px-2.5 py-1 rounded-lg text-xs font-bold border cursor-pointer ${p.additionalInfo.state === 'modify' ? 'bg-emerald-600 text-white border-emerald-700' : 'bg-white text-emerald-700 border-emerald-300'}">
                        <i class="bi bi-pencil-fill mr-1"></i>Ubah Aman
                    </button>` : ''}
                    <button type="button" onclick="setFieldState('additionalInfo', 'delete')"
                            class="px-2.5 py-1 rounded-lg text-xs font-bold border cursor-pointer ${p.additionalInfo.state === 'delete' ? 'bg-rose-600 text-white border-rose-700' : 'bg-white text-rose-700 border-rose-300'}">
                        <i class="bi bi-trash-fill mr-1"></i>Hapus
                    </button>
               </div>`;

        // Metadata block
        const metaDisplay = p.metadata.locked
            ? p.metadata.originalText
            : (p.metadata.state === 'delete' ? '<em class="text-emerald-700 font-semibold">(Metadata sensitif telah dihapus)</em>' : p.metadata.originalText);

        const metaActionHtml = p.metadata.locked
            ? `<span class="inline-flex items-center gap-1 text-[11px] font-bold px-2 py-0.5 rounded bg-slate-200 text-slate-600"><i class="bi bi-lock-fill"></i> Terkunci</span>`
            : `<div class="flex flex-wrap gap-1.5 mt-2">
                    <button type="button" onclick="setFieldState('metadata', 'keep')"
                            class="px-2.5 py-1 rounded-lg text-xs font-bold border cursor-pointer ${p.metadata.state === 'keep' ? 'bg-slate-800 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-300'}">
                        Pertahankan
                    </button>
                    <button type="button" onclick="setFieldState('metadata', 'delete')"
                            class="px-2.5 py-1 rounded-lg text-xs font-bold border cursor-pointer ${p.metadata.state === 'delete' ? 'bg-rose-600 text-white border-rose-700' : 'bg-white text-rose-700 border-rose-300'}">
                        <i class="bi bi-trash-fill mr-1"></i>Hapus Metadata
                    </button>
               </div>`;

        container.innerHTML = `
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h2 class="font-extrabold text-base text-slate-800">${p.scenarioTitle}</h2>
                <span class="text-xs font-semibold text-slate-500">Preview Postingan</span>
            </div>

            <!-- Top Row: Foto (kiri) + Caption (kanan), sesuai sketsa PDF -->
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <!-- FOTO -->
                <div class="md:col-span-2 p-4 rounded-xl border-2 ${p.foto.locked ? 'border-slate-200 bg-slate-50' : 'border-indigo-200 bg-indigo-50/30'} flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-extrabold uppercase tracking-wider text-slate-500">Foto</span>
                            ${p.foto.locked ? '<i class="bi bi-lock-fill text-slate-400"></i>' : '<span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-indigo-100 text-indigo-700">Bisa Diubah</span>'}
                        </div>
                        <div class="rounded-xl ${p.foto.bg} border border-slate-200 p-4 text-center mb-2 relative overflow-hidden">
                            <i class="bi ${p.foto.icon} text-4xl"></i>
                            <div class="text-xs font-bold text-slate-800 mt-2">${p.foto.title}</div>
                            <div class="text-[11px] mt-1 px-2 py-1 rounded ${p.foto.state === 'modify' ? 'bg-emerald-100 text-emerald-800 font-bold' : 'bg-white/80 text-slate-700'}">
                                ${fotoText}
                            </div>
                        </div>
                    </div>
                    <div>${fotoActionHtml}</div>
                </div>

                <!-- CAPTION -->
                <div class="md:col-span-3 p-4 rounded-xl border-2 ${p.caption.locked ? 'border-slate-200 bg-slate-50' : 'border-indigo-200 bg-indigo-50/30'} flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-extrabold uppercase tracking-wider text-slate-500">Caption</span>
                            ${p.caption.locked ? '<i class="bi bi-lock-fill text-slate-400"></i>' : '<span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-indigo-100 text-indigo-700">Bisa Diubah</span>'}
                        </div>
                        <div class="bg-white border border-slate-200 rounded-xl p-4 text-sm sm:text-base text-slate-800 leading-relaxed min-h-[100px]">
                            ${captionDisplay}
                        </div>
                    </div>
                    <div>${captionActionHtml}</div>
                </div>
            </div>

            <!-- Bottom Rows: Additional Info & Metadata, sesuai sketsa PDF -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="p-4 rounded-xl border-2 ${p.additionalInfo.locked ? 'border-slate-200 bg-slate-50' : 'border-indigo-200 bg-indigo-50/30'}">
                    <div class="flex items-center justify-between mb-1.5">
                        <span class="text-xs font-extrabold uppercase tracking-wider text-slate-500">${p.additionalInfo.label}</span>
                        ${p.additionalInfo.locked ? '<i class="bi bi-lock-fill text-slate-400"></i>' : '<span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-indigo-100 text-indigo-700">Bisa Diubah</span>'}
                    </div>
                    <div class="text-sm font-medium text-slate-800 bg-white border border-slate-200 rounded-lg p-3">
                        ${addDisplay}
                    </div>
                    ${addActionHtml}
                </div>

                <div class="p-4 rounded-xl border-2 ${p.metadata.locked ? 'border-slate-200 bg-slate-50' : 'border-indigo-200 bg-indigo-50/30'}">
                    <div class="flex items-center justify-between mb-1.5">
                        <span class="text-xs font-extrabold uppercase tracking-wider text-slate-500">${p.metadata.label}</span>
                        ${p.metadata.locked ? '<i class="bi bi-lock-fill text-slate-400"></i>' : '<span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-indigo-100 text-indigo-700">Bisa Diubah</span>'}
                    </div>
                    <div class="text-sm font-medium text-slate-800 bg-white border border-slate-200 rounded-lg p-3">
                        ${metaDisplay}
                    </div>
                    ${metaActionHtml}
                </div>
            </div>
        `;
    }

    function setFieldState(fieldName, newState) {
        if (postEvaluated) return;
        posts[currentIndex][fieldName].state = newState;
        renderCurrentPost();
    }

    function isFieldCorrect(field) {
        if (field.locked) return true;
        if (field.expected === 'modify' && field.allowDelete) {
            return field.state === 'modify' || field.state === 'delete';
        }
        return field.state === field.expected;
    }

    function confirmCurrentPost() {
        const p = posts[currentIndex];
        postEvaluated = true;

        const editableFields = [
            { name: 'Foto', data: p.foto },
            { name: 'Caption', data: p.caption },
            { name: p.additionalInfo.label, data: p.additionalInfo },
            { name: p.metadata.label, data: p.metadata },
        ].filter(f => !f.data.locked);

        let correctCount = 0;
        const rowsHtml = editableFields.map(f => {
            const ok = isFieldCorrect(f.data);
            if (ok) correctCount++;
            return `
                <div class="p-3 rounded-xl border ${ok ? 'bg-white border-emerald-300' : 'bg-white border-rose-300'} text-xs sm:text-sm">
                    <div class="font-bold ${ok ? 'text-emerald-700' : 'text-rose-700'} mb-0.5">
                        <i class="bi ${ok ? 'bi-check-circle-fill' : 'bi-x-circle-fill'} mr-1"></i>
                        ${f.name}: ${ok ? 'Tepat!' : 'Kurang Tepat'}
                    </div>
                    <p class="text-slate-600 text-xs">${f.data.reason}</p>
                </div>
            `;
        }).join('');

        const postScore = Math.round((correctCount / editableFields.length) * 100);
        totalPostScores[currentIndex] = postScore;

        const avgStageScore = Math.round(
            totalPostScores.reduce((a, b) => a + b, 0) / posts.length
        );
        window.MiniGame.saveStageScore(3, avgStageScore);

        const allOk = correctCount === editableFields.length;
        const feedbackBox = document.getElementById('feedbackBox');
        feedbackBox.className = `rounded-2xl border-2 p-5 animate-pop ${
            allOk ? 'bg-emerald-50 border-emerald-300' : 'bg-amber-50 border-amber-300'
        }`;
        feedbackBox.innerHTML = `
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <h3 class="font-extrabold text-base ${allOk ? 'text-emerald-900' : 'text-amber-900'}">
                    ${allOk ? '✅ Postingan Aman Dipublikasikan!' : '🔎 Hasil Pemeriksaan Postingan'}
                </h3>
                <span class="px-3 py-1 rounded-full font-extrabold text-xs bg-white border border-slate-300 text-slate-800">
                    Skor Postingan ${currentIndex + 1}: ${postScore}/100
                </span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">${rowsHtml}</div>
        `;
        feedbackBox.classList.remove('hidden');

        document.getElementById('confirmBtn').classList.add('hidden');
        if (currentIndex < posts.length - 1) {
            document.getElementById('nextPostBtnText').textContent = `Postingan Berikutnya (${currentIndex + 2}/3)`;
            document.getElementById('nextPostBtn').classList.remove('hidden');
        } else {
            document.getElementById('nextStageBtn').classList.remove('hidden');
        }
    }

    function goToNextPost() {
        if (currentIndex < posts.length - 1) {
            currentIndex++;
            document.getElementById('feedbackBox').classList.add('hidden');
            document.getElementById('confirmBtn').classList.remove('hidden');
            document.getElementById('nextPostBtn').classList.add('hidden');
            renderCurrentPost();
        }
    }

    document.addEventListener('DOMContentLoaded', renderCurrentPost);
</script>
@endsection
