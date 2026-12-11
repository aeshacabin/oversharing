@extends('layouts.game')

@section('title', 'Stage 2: Pilih Kata Yang Aman — Pikir Sebelum Posting')

@section('content')
    <h2>Stage 2: Pilih kata yang aman</h2>
    <p class="brief">
        Lengkapi dua bagian kosong dengan memilih kata lewat dua pop-up opsi. Hindari pilihan kata yang membocorkan data pribadi!
    </p>

    <div class="pops">
        <button type="button" id="triggerPopup1">Pop Up Opsi 1: <span id="labelOpsi1">Pilih Kata 1</span></button>
        <button type="button" id="triggerPopup2">Pop Up Opsi 2: <span id="labelOpsi2">Pilih Kata 2</span></button>
        <button type="button" id="resetBtn">Reset</button>
    </div>

    <div class="text">
        "Senang banget hari ini akhirnya bisa merayakan ulang tahun bareng keluarga! Rencananya besok kami sekeluarga akan pergi berlibur ke
        <button type="button" class="blank" id="slot1Btn">_____</button>.
        Untuk teman-teman yang mau ngucapin atau kirim kado digital, silakan hubungi aku lewat
        <button type="button" class="blank" id="slot2Btn">_____</button>
        ya! Terima kasih atas doanya!"
    </div>

    <div id="feedbackBox" class="fb" hidden></div>

    <div class="row">
        <a class="btn" href="{{ route('stage.show', 1) }}">Stage 1</a>
        <button type="button" class="main" id="confirmBtn">Konfirmasi</button>
        <button type="button" id="retryBtn" hidden>Ulangi</button>
        <a class="btn main" id="nextStageBtn" href="{{ route('stage.show', 3) }}" hidden>Lanjut ke stage 3</a>
    </div>
@endsection

@section('modals')
    <div id="wordPopupModal" class="modal-backdrop" hidden>
        <div class="box modal-card">
            <div class="row" style="justify-content:space-between">
                <div>
                    <small class="muted" id="modalBadge">Pop Up Opsi</small>
                    <h2 id="modalTitle">Pilih Kata yang Tepat</h2>
                </div>
                <button type="button" id="closeModalBtn">Tutup</button>
            </div>
            <p class="muted" style="font-size:14px">Pilih salah satu frasa untuk dimasukkan ke caption:</p>
            <div id="modalOptionsList" class="menu" style="width:100%"></div>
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
    let isLocked = false;

    function openOptionPopup(slot) {
        if (isLocked) return;
        const data = stage2Data[slot];
        document.getElementById('modalBadge').textContent = `Pop Up (Opsi ${slot})`;
        document.getElementById('modalTitle').textContent = data.title;

        const list = document.getElementById('modalOptionsList');
        list.innerHTML = '';

        data.options.forEach((opt) => {
            const isSelected = chosen[slot] && chosen[slot].id === opt.id;
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'opt-btn' + (isSelected ? ' selected' : '');
            btn.textContent = `"${opt.text}"`;
            btn.onclick = () => {
                chosen[slot] = opt;
                updateSlotUI(slot);
                closeOptionPopup();
                if (opt.safe) {
                    window.StageUI.pulse('good', 'Pilihan aman!');
                    window.StageUI.setFace('11_lega', 'Cukup jelas, dan tetap aman.');
                } else {
                    window.StageUI.pulse('bad', 'Oversharing!');
                    window.StageUI.setFace('08_kaget_peringatan', 'Tunggu! Itu bisa menunjukkan di mana dan kapan aku berada.');
                }
            };
            list.appendChild(btn);
        });

        document.getElementById('wordPopupModal').hidden = false;
    }

    function closeOptionPopup() {
        document.getElementById('wordPopupModal').hidden = true;
    }

    function updateSlotUI(slot) {
        const opt = chosen[slot];
        const slotBtn = document.getElementById(`slot${slot}Btn`);
        const labelEl = document.getElementById(`labelOpsi${slot}`);

        if (opt) {
            slotBtn.textContent = opt.text;
            slotBtn.classList.add('filled');
            labelEl.textContent = opt.text.length > 22 ? opt.text.slice(0, 22) + '...' : opt.text;
        } else {
            slotBtn.textContent = `Pilih Kata ${slot}`;
            slotBtn.classList.remove('filled');
            labelEl.textContent = `Pilih Kata ${slot}`;
        }
    }

    function resetStage2() {
        isLocked = false;
        chosen[1] = null;
        chosen[2] = null;
        updateSlotUI(1);
        updateSlotUI(2);
        window.StageUI.resetMonster();
        window.StageUI.setFace('04_cemas', 'Salah pilih kata, orang bisa tahu terlalu banyak.');
        document.getElementById('slot1Btn').disabled = false;
        document.getElementById('slot2Btn').disabled = false;
        document.getElementById('triggerPopup1').disabled = false;
        document.getElementById('triggerPopup2').disabled = false;
        document.getElementById('resetBtn').disabled = false;
        document.getElementById('feedbackBox').hidden = true;
        document.getElementById('confirmBtn').hidden = false;
        document.getElementById('retryBtn').hidden = true;
        document.getElementById('nextStageBtn').hidden = true;
    }

    function confirmStage2() {
        if (!chosen[1] || !chosen[2]) {
            window.StageUI.setFace('07_curiga', 'Masih ada bagian yang kosong. Pilih kedua opsi dulu.');
            return;
        }

        isLocked = true;
        document.getElementById('slot1Btn').disabled = true;
        document.getElementById('slot2Btn').disabled = true;
        document.getElementById('triggerPopup1').disabled = true;
        document.getElementById('triggerPopup2').disabled = true;
        document.getElementById('resetBtn').disabled = true;

        let good = 0;
        if (chosen[1].safe) good++;
        if (chosen[2].safe) good++;
        const score = good * 50;

        window.MiniGame.saveStageScore(2, score);
        window.StageUI.reactMonster(good / 2);

        const allSafe = good === 2;
        const fb = document.getElementById('feedbackBox');
        fb.hidden = false;
        fb.innerHTML = `
            <p class="${allSafe ? 'ok' : 'bad'}"><strong>${good} dari 2 pilihan aman (Skor: +${score})</strong></p>
            <div class="fb-item">
                <strong class="${chosen[1].safe ? 'ok' : 'bad'}">Opsi 1: ${chosen[1].safe ? 'Aman' : 'Oversharing'}</strong>
                <div>${chosen[1].reason}</div>
            </div>
            <div class="fb-item">
                <strong class="${chosen[2].safe ? 'ok' : 'bad'}">Opsi 2: ${chosen[2].safe ? 'Aman' : 'Oversharing'}</strong>
                <div>${chosen[2].reason}</div>
            </div>
        `;

        document.getElementById('confirmBtn').hidden = true;
        document.getElementById('retryBtn').hidden = false;
        document.getElementById('nextStageBtn').hidden = false;
        document.getElementById('retryBtn').scrollIntoView({ block: 'nearest' });
    }

    window.onStageReset = resetStage2;

    document.addEventListener('DOMContentLoaded', () => {
        document.getElementById('triggerPopup1').onclick = () => openOptionPopup(1);
        document.getElementById('triggerPopup2').onclick = () => openOptionPopup(2);
        document.getElementById('slot1Btn').onclick = () => openOptionPopup(1);
        document.getElementById('slot2Btn').onclick = () => openOptionPopup(2);
        document.getElementById('closeModalBtn').onclick = closeOptionPopup;
        document.getElementById('wordPopupModal').onclick = (e) => {
            if (e.target.id === 'wordPopupModal') closeOptionPopup();
        };
        document.getElementById('resetBtn').onclick = resetStage2;
        document.getElementById('confirmBtn').onclick = confirmStage2;
        document.getElementById('retryBtn').onclick = resetStage2;
        resetStage2();
    });
</script>
@endsection
