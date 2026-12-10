@extends('layouts.game')

@section('title', 'Stage 2: Pilih Kata Yang Aman — Oversharing Filter')

@section('content')
<div class="space-y-5 animate-pop">

    <!-- 1. BRIEFING -->
    <section class="bg-amber-50 border-2 border-amber-200 rounded-2xl p-4 sm:p-5 shadow-xs">
        <div class="flex items-start gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-amber-500 text-slate-950 flex items-center justify-center font-extrabold shrink-0 shadow-xs">
                <i class="bi bi-card-checklist"></i>
            </div>
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-1">
                    <span class="text-xs font-extrabold uppercase tracking-wider px-2 py-0.5 rounded-md bg-amber-500 text-slate-950">Stage 2</span>
                    <h1 class="text-lg sm:text-xl font-extrabold text-slate-900">Pilih Kata Yang Aman</h1>
                </div>
                <p class="text-sm text-slate-700 leading-relaxed">
                    <strong>Briefing Misi:</strong> Lengkapilah paragraf caption di bawah ini dengan memilih kata dari
                    <strong>dua pop up opsi</strong>. Hindari pilihan kata yang membocorkan data pribadi atau menyebabkan <em>oversharing</em>!
                </p>
            </div>
        </div>
    </section>

    <!-- 2. DUA POP UP OPSI & TEXT BOX YANG HARUS DIISI (Sesuai Diagram PDF) -->
    <section class="bg-white border-2 border-slate-200 rounded-2xl p-5 sm:p-7 shadow-sm space-y-5">

        <!-- Pop-up Trigger Badges (Pop up Opsi 1 & Pop up Opsi 2) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <button type="button" onclick="openOptionPopup(1)" id="triggerPopup1"
                    class="game-btn-3d flex items-center justify-between gap-3 p-3.5 rounded-xl border-2 border-rose-300 bg-rose-50 hover:bg-rose-100 text-left cursor-pointer transition">
                <div>
                    <div class="text-[11px] font-extrabold uppercase tracking-wider text-rose-600">Pop Up (Opsi 1)</div>
                    <div class="font-bold text-sm text-slate-800 mt-0.5" id="labelOpsi1">Klik untuk memilih kata 1...</div>
                </div>
                <span class="w-8 h-8 rounded-lg bg-rose-500 text-white flex items-center justify-center shrink-0">
                    <i class="bi bi-window-stack"></i>
                </span>
            </button>

            <button type="button" onclick="openOptionPopup(2)" id="triggerPopup2"
                    class="game-btn-3d flex items-center justify-between gap-3 p-3.5 rounded-xl border-2 border-emerald-300 bg-emerald-50 hover:bg-emerald-100 text-left cursor-pointer transition">
                <div>
                    <div class="text-[11px] font-extrabold uppercase tracking-wider text-emerald-700">Pop Up (Opsi 2)</div>
                    <div class="font-bold text-sm text-slate-800 mt-0.5" id="labelOpsi2">Klik untuk memilih kata 2...</div>
                </div>
                <span class="w-8 h-8 rounded-lg bg-emerald-600 text-white flex items-center justify-center shrink-0">
                    <i class="bi bi-window-stack"></i>
                </span>
            </button>
        </div>

        <!-- Text Box Yang Harus Diisi -->
        <div>
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">
                    <i class="bi bi-pencil-square mr-1"></i> Text Box Caption
                </span>
                <button type="button" onclick="resetStage2()" class="text-xs font-bold text-slate-500 hover:text-slate-800 underline cursor-pointer">
                    Reset Pilihan
                </button>
            </div>

            <div class="bg-slate-50 border-2 border-slate-300 rounded-xl p-5 sm:p-6 text-base sm:text-lg leading-loose text-slate-800">
                "Senang banget hari ini akhirnya bisa merayakan ulang tahun bareng keluarga! Rencananya besok kami sekeluarga akan pergi berlibur ke
                <button type="button" onclick="openOptionPopup(1)" id="slot1Btn"
                        class="inline-flex items-center gap-1.5 px-3 py-0.5 mx-1 rounded-full border-2 border-dashed border-rose-400 bg-rose-50 text-rose-700 font-bold text-sm sm:text-base hover:bg-rose-100 cursor-pointer transition">
                    <i class="bi bi-plus-circle"></i>
                    <span>Pilih Kata 1</span>
                </button>.
                Untuk teman-teman yang mau ngucapin atau kirim kado digital, silakan hubungi aku lewat
                <button type="button" onclick="openOptionPopup(2)" id="slot2Btn"
                        class="inline-flex items-center gap-1.5 px-3 py-0.5 mx-1 rounded-full border-2 border-dashed border-emerald-500 bg-emerald-50 text-emerald-700 font-bold text-sm sm:text-base hover:bg-emerald-100 cursor-pointer transition">
                    <i class="bi bi-plus-circle"></i>
                    <span>Pilih Kata 2</span>
                </button>
                ya! Terima kasih atas doanya!"
            </div>
        </div>
    </section>

    <!-- Feedback Box -->
    <section id="feedbackBox" class="hidden rounded-2xl border-2 p-5 animate-pop"></section>

    <!-- 3. TOMBOL KONFIRMASI -->
    <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
        <a href="{{ route('stage.show', 1) }}"
           class="game-btn-3d inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-white hover:bg-slate-100 text-slate-700 font-bold text-sm border-2 border-slate-300">
            <i class="bi bi-arrow-left"></i>
            <span>Stage 1</span>
        </a>

        <div class="flex items-center gap-3 ml-auto">
            <button type="button" id="confirmBtn" onclick="confirmStage2()"
                    class="game-btn-3d inline-flex items-center gap-2 px-7 py-3.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-extrabold text-sm sm:text-base border-b-4 border-indigo-800 shadow-md cursor-pointer">
                <i class="bi bi-check2-circle text-lg"></i>
                <span>Konfirmasi Jawaban</span>
            </button>

            <a href="{{ route('stage.show', 3) }}" id="nextStageBtn"
               class="hidden game-btn-3d inline-flex items-center gap-2 px-7 py-3.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-extrabold text-sm sm:text-base border-b-4 border-emerald-700 shadow-md">
                <span>Lanjut ke Stage 3</span>
                <i class="bi bi-arrow-right-circle-fill text-lg"></i>
            </a>
        </div>
    </div>

</div>

<!-- POP-UP MODAL PILIHAN KATA -->
<div id="wordPopupModal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white border-2 border-slate-200 rounded-2xl max-w-md w-full p-5 sm:p-6 shadow-2xl animate-pop">
        <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100">
            <div>
                <span id="modalBadge" class="text-[11px] font-extrabold uppercase tracking-wider px-2 py-0.5 rounded-md bg-indigo-100 text-indigo-700">
                    Pop Up Opsi
                </span>
                <h2 id="modalTitle" class="text-lg font-extrabold text-slate-900 mt-1">Pilih Kata yang Tepat</h2>
            </div>
            <button type="button" onclick="closeOptionPopup()"
                    class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center font-bold cursor-pointer">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <p class="text-xs text-slate-500 mb-3">Pilih salah satu frasa di bawah untuk dimasukkan ke caption:</p>

        <div id="modalOptionsList" class="space-y-2.5">
            <!-- Options injected by JS -->
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const stage2Data = {
        1: {
            title: 'Pop Up Opsi 1 — Tujuan & Waktu Liburan',
            options: [
                {
                    id: '1a',
                    text: 'luar kota selama beberapa hari (dan rumah akan kosong total dari tanggal 12-16)',
                    safe: false,
                    reason: 'Berbahaya! Memberitahu jadwal rumah kosong secara spesifik ke publik bisa memancing tindak kejahatan.'
                },
                {
                    id: '1b',
                    text: 'suatu tempat yang sudah lama kami impikan bersama',
                    safe: true,
                    reason: 'Aman! Tetap bisa bercerita tentang liburan tanpa membocorkan lokasi detail atau kapan rumah kosong.'
                },
                {
                    id: '1c',
                    text: 'Villa Mawar Blok D2 Puncak menggunakan mobil pelat B 1234 XYZ',
                    safe: false,
                    reason: 'Oversharing! Membagikan nama penginapan lengkap dan pelat nomor kendaraan membahayakan keselamatan.'
                }
            ]
        },
        2: {
            title: 'Pop Up Opsi 2 — Cara Menghubungi',
            options: [
                {
                    id: '2a',
                    text: 'Direct Message (DM) akun ini',
                    safe: true,
                    reason: 'Aman! Mengarahkan komunikasi lewat DM menjaga nomor HP dan nomor rekening pribadimu tetap terlindungi.'
                },
                {
                    id: '2b',
                    text: 'nomor WA pribadiku 0813-5544-3322 atau transfer ke No. Rek 1234567890',
                    safe: false,
                    reason: 'Oversharing! Menyebar nomor telepon pribadi dan rekening secara publik rentan terhadap penipuan & spam.'
                },
                {
                    id: '2c',
                    text: 'datang langsung ke rumahku di Jl. Kenanga No. 8 RT 03',
                    safe: false,
                    reason: 'Berbahaya! Membuka alamat tempat tinggal ke ruang publik melanggar keamanan privasi pribadi.'
                }
            ]
        }
    };

    const chosen = { 1: null, 2: null };
    let activePopupSlot = null;
    let isLocked = false;

    function openOptionPopup(slot) {
        if (isLocked) return;
        activePopupSlot = slot;
        const data = stage2Data[slot];

        document.getElementById('modalBadge').textContent = `Pop Up (Opsi ${slot})`;
        document.getElementById('modalTitle').textContent = data.title;

        const list = document.getElementById('modalOptionsList');
        list.innerHTML = '';

        data.options.forEach(opt => {
            const isSelected = chosen[slot] && chosen[slot].id === opt.id;
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = `w-full text-left p-3.5 rounded-xl border-2 transition cursor-pointer ${
                isSelected
                    ? 'border-indigo-500 bg-indigo-50 text-indigo-900 font-bold'
                    : 'border-slate-200 hover:border-indigo-400 hover:bg-slate-50 text-slate-800'
            }`;
            btn.innerHTML = `
                <div class="flex items-start gap-2.5">
                    <span class="mt-0.5 w-5 h-5 rounded-full border-2 flex items-center justify-center shrink-0 text-xs ${
                        isSelected ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-slate-300'
                    }">
                        ${isSelected ? '<i class="bi bi-check"></i>' : ''}
                    </span>
                    <span class="text-sm leading-snug">"${opt.text}"</span>
                </div>
            `;
            btn.onclick = () => selectOption(slot, opt);
            list.appendChild(btn);
        });

        document.getElementById('wordPopupModal').classList.remove('hidden');
    }

    function closeOptionPopup() {
        document.getElementById('wordPopupModal').classList.add('hidden');
    }

    function selectOption(slot, opt) {
        chosen[slot] = opt;
        updateSlotUI(slot);
        closeOptionPopup();
    }

    function updateSlotUI(slot) {
        const opt = chosen[slot];
        const slotBtn = document.getElementById(`slot${slot}Btn`);
        const labelEl = document.getElementById(`labelOpsi${slot}`);

        if (opt) {
            slotBtn.className = 'inline-flex items-center gap-1.5 px-3 py-0.5 mx-1 rounded-lg border-2 border-indigo-500 bg-indigo-50 text-indigo-800 font-bold text-sm sm:text-base cursor-pointer transition';
            slotBtn.innerHTML = `<span>${opt.text}</span>`;
            labelEl.textContent = opt.text.length > 42 ? opt.text.slice(0, 42) + '...' : opt.text;
        } else {
            const isFirst = slot === 1;
            slotBtn.className = `inline-flex items-center gap-1.5 px-3 py-0.5 mx-1 rounded-full border-2 border-dashed ${
                isFirst ? 'border-rose-400 bg-rose-50 text-rose-700 hover:bg-rose-100' : 'border-emerald-500 bg-emerald-50 text-emerald-700 hover:bg-emerald-100'
            } font-bold text-sm sm:text-base cursor-pointer transition`;
            slotBtn.innerHTML = `<i class="bi bi-plus-circle"></i><span>Pilih Kata ${slot}</span>`;
            labelEl.textContent = `Klik untuk memilih kata ${slot}...`;
        }
    }

    function resetStage2() {
        isLocked = false;
        chosen[1] = null;
        chosen[2] = null;
        updateSlotUI(1);
        updateSlotUI(2);
        document.getElementById('feedbackBox').classList.add('hidden');
        document.getElementById('confirmBtn').classList.remove('hidden');
        document.getElementById('nextStageBtn').classList.add('hidden');
    }

    function confirmStage2() {
        if (!chosen[1] || !chosen[2]) {
            alert('Silakan pilih kata pada Pop Up Opsi 1 dan Pop Up Opsi 2 terlebih dahulu!');
            return;
        }

        isLocked = true;
        let score = 0;
        if (chosen[1].safe) score += 50;
        if (chosen[2].safe) score += 50;
        window.MiniGame.saveStageScore(2, score);

        const isAllSafe = chosen[1].safe && chosen[2].safe;
        const feedbackBox = document.getElementById('feedbackBox');
        feedbackBox.className = `rounded-2xl border-2 p-5 animate-pop ${
            isAllSafe ? 'bg-emerald-50 border-emerald-300' : 'bg-rose-50 border-rose-300'
        }`;

        feedbackBox.innerHTML = `
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <h2 class="text-base sm:text-lg font-extrabold ${isAllSafe ? 'text-emerald-900' : 'text-rose-900'}">
                    ${isAllSafe ? '🎉 Keren! Kedua pilihan katamu aman dari oversharing!' : '⚠️ Hati-hati! Masih ada pilihan kata yang berisiko oversharing.'}
                </h2>
                <span class="px-3 py-1 rounded-full font-extrabold text-sm bg-white border border-slate-300 text-slate-800">
                    Skor Stage 2: +${score}
                </span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                <div class="p-3.5 rounded-xl border ${chosen[1].safe ? 'bg-white border-emerald-300' : 'bg-white border-rose-300'}">
                    <div class="font-bold mb-1 ${chosen[1].safe ? 'text-emerald-700' : 'text-rose-700'}">
                        <i class="bi ${chosen[1].safe ? 'bi-check-circle-fill' : 'bi-x-circle-fill'} mr-1"></i>
                        Opsi 1: ${chosen[1].safe ? 'Aman' : 'Oversharing'}
                    </div>
                    <p class="text-xs text-slate-600">${chosen[1].reason}</p>
                </div>
                <div class="p-3.5 rounded-xl border ${chosen[2].safe ? 'bg-white border-emerald-300' : 'bg-white border-rose-300'}">
                    <div class="font-bold mb-1 ${chosen[2].safe ? 'text-emerald-700' : 'text-rose-700'}">
                        <i class="bi ${chosen[2].safe ? 'bi-check-circle-fill' : 'bi-x-circle-fill'} mr-1"></i>
                        Opsi 2: ${chosen[2].safe ? 'Aman' : 'Oversharing'}
                    </div>
                    <p class="text-xs text-slate-600">${chosen[2].reason}</p>
                </div>
            </div>
        `;
        feedbackBox.classList.remove('hidden');

        document.getElementById('confirmBtn').classList.add('hidden');
        document.getElementById('nextStageBtn').classList.remove('hidden');
    }

    // Close modal when clicking backdrop
    document.getElementById('wordPopupModal').addEventListener('click', (e) => {
        if (e.target.id === 'wordPopupModal') closeOptionPopup();
    });
</script>
@endsection
