@extends('layouts.game')

@section('title', 'Stage 3: Periksa Ulang Postingan — Pikir Sebelum Posting')

@section('content')
    <div class="row" style="justify-content:space-between">
        <h2>Stage 3: Periksa ulang postingan</h2>
        <span class="muted" id="postStepText">Postingan 1 / 3</span>
    </div>
    <p class="brief">
        Foto atau bagian bertanda <strong>terkunci</strong> tidak bisa diubah. Modifikasi atau hapus bagian lain yang berpotensi oversharing di ketiga postingan.
    </p>

    <div class="tabs" id="tabs"></div>
    <div class="post" id="postCardContainer"></div>

    <div id="feedbackBox" class="fb" hidden></div>

    <div class="row">
        <a class="btn" href="{{ route('stage.show', 2) }}">Stage 2</a>
        <button type="button" class="main" id="confirmBtn">Konfirmasi postingan</button>
        <button type="button" class="main" id="nextPostBtn" hidden>Postingan berikutnya</button>
        <button type="button" id="retryBtn" hidden>Ulangi stage</button>
        <a class="btn main" id="nextStageBtn" href="{{ route('stage.show', 4) }}" hidden>Lanjut ke stage 4</a>
    </div>
@endsection

@section('scripts')
<script>
    const initialPosts = () => ([
        {
            id: 1,
            scenarioTitle: 'Skenario 1: Postingan Liburan',
            foto: {
                locked: true,
                title: 'Foto Pantai & Matahari',
                previewText: 'Pemandangan pantai saat sore hari (Aman)',
                state: 'keep',
                expected: 'keep',
                reason: 'Foto pemandangan aman dan terkunci.'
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
                expected: 'modify',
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
                previewText: 'Secangkir kopi di meja kayu (Aman)',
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
    ]);

    let posts = initialPosts();
    let currentIndex = 0;
    let totalPostScores = [];
    let postEvaluated = false;

    function isFieldCorrect(field) {
        if (field.locked) return true;
        if (field.expected === 'modify' && field.allowDelete) {
            return field.state === 'modify' || field.state === 'delete';
        }
        return field.state === field.expected;
    }

    function setFieldState(fieldName, newState) {
        if (postEvaluated) return;
        const field = posts[currentIndex][fieldName];
        field.state = newState;

        if (isFieldCorrect(field)) {
            window.StageUI.pulse('good', 'Celah ditutup!');
            window.StageUI.setFace('11_lega', 'Bagus, celah itu tertutup.');
        } else if (newState === 'keep') {
            window.StageUI.pulse('click');
            window.StageUI.setFace('06_pegang_ponsel', 'Aku kembalikan dulu dan periksa lagi.');
        } else {
            window.StageUI.pulse('bad', 'Masih aman kok?');
            window.StageUI.setFace('04_cemas', 'Sebenarnya yang itu tidak apa-apa, kan?');
        }
        renderCurrentPost();
    }

    function renderTabs() {
        const tabsEl = document.getElementById('tabs');
        tabsEl.innerHTML = posts.map((p, i) => {
            const doneMark = totalPostScores[i] !== undefined ? ' ✓' : '';
            return `<button type="button" class="${i === currentIndex ? 'on' : ''}" data-tab="${i}">Postingan ${i + 1}${doneMark}</button>`;
        }).join('');

        tabsEl.querySelectorAll('button').forEach((btn) => {
            btn.onclick = () => {
                const idx = Number(btn.dataset.tab);
                if (idx === currentIndex) return;
                // Allow switching only to already evaluated posts or current active post
                if (idx <= totalPostScores.length) {
                    currentIndex = idx;
                    postEvaluated = totalPostScores[idx] !== undefined;
                    document.getElementById('feedbackBox').hidden = !postEvaluated;
                    document.getElementById('confirmBtn').hidden = postEvaluated;
                    document.getElementById('nextPostBtn').hidden = !(postEvaluated && idx < posts.length - 1);
                    document.getElementById('nextStageBtn').hidden = !(totalPostScores.length === posts.length);
                    renderCurrentPost();
                }
            };
        });
    }

    function renderCurrentPost() {
        const p = posts[currentIndex];
        document.getElementById('postStepText').textContent = `Postingan ${currentIndex + 1} / ${posts.length}`;
        renderTabs();

        const fotoText = (p.foto.state === 'modify' && p.foto.safePreviewText) ? p.foto.safePreviewText : p.foto.previewText;
        const captionDisplay = p.caption.locked
            ? p.caption.text
            : (p.caption.state === 'modify' ? p.caption.safeText : (p.caption.state === 'delete' ? '<em>(Caption dihapus)</em>' : p.caption.originalText));
        const addDisplay = p.additionalInfo.locked
            ? p.additionalInfo.originalText
            : (p.additionalInfo.state === 'modify' ? p.additionalInfo.safeText : (p.additionalInfo.state === 'delete' ? '<em>(Info tambahan dihapus)</em>' : p.additionalInfo.originalText));
        const metaDisplay = p.metadata.locked
            ? p.metadata.originalText
            : (p.metadata.state === 'delete' ? '<em>(Metadata sensitif dihapus)</em>' : p.metadata.originalText);

        const dis = postEvaluated ? 'disabled' : '';

        const fotoActions = p.foto.locked
            ? '<small>Terkunci</small>'
            : `<div class="part-actions">
                <button type="button" ${dis} class="${p.foto.state === 'keep' ? 'active-state' : ''}" onclick="setFieldState('foto','keep')">Asli</button>
                <button type="button" ${dis} class="${p.foto.state === 'modify' ? 'safe-state' : ''}" onclick="setFieldState('foto','modify')">Blur Resi</button>
               </div>`;

        const captionActions = p.caption.locked
            ? '<small>Terkunci</small>'
            : `<div class="part-actions">
                <button type="button" ${dis} class="${p.caption.state === 'keep' ? 'active-state' : ''}" onclick="setFieldState('caption','keep')">Asli</button>
                <button type="button" ${dis} class="${p.caption.state === 'modify' ? 'safe-state' : ''}" onclick="setFieldState('caption','modify')">Ubah Aman</button>
                <button type="button" ${dis} class="${p.caption.state === 'delete' ? 'safe-state' : ''}" onclick="setFieldState('caption','delete')">Hapus</button>
               </div>`;

        const addActions = p.additionalInfo.locked
            ? '<small>Terkunci</small>'
            : `<div class="part-actions">
                <button type="button" ${dis} class="${p.additionalInfo.state === 'keep' ? 'active-state' : ''}" onclick="setFieldState('additionalInfo','keep')">Pertahankan</button>
                ${p.additionalInfo.safeText && p.additionalInfo.safeText !== '(Dihapus)' ? `<button type="button" ${dis} class="${p.additionalInfo.state === 'modify' ? 'safe-state' : ''}" onclick="setFieldState('additionalInfo','modify')">Ubah Aman</button>` : ''}
                <button type="button" ${dis} class="${p.additionalInfo.state === 'delete' ? 'safe-state' : ''}" onclick="setFieldState('additionalInfo','delete')">Hapus</button>
               </div>`;

        const metaActions = p.metadata.locked
            ? '<small>Terkunci</small>'
            : `<div class="part-actions">
                <button type="button" ${dis} class="${p.metadata.state === 'keep' ? 'active-state' : ''}" onclick="setFieldState('metadata','keep')">Pertahankan</button>
                <button type="button" ${dis} class="${p.metadata.state === 'delete' ? 'safe-state' : ''}" onclick="setFieldState('metadata','delete')">Hapus</button>
               </div>`;

        document.getElementById('postCardContainer').innerHTML = `
            <div class="top">
                <div class="photo">
                    <strong>${p.foto.title}</strong>
                    <span>${fotoText}</span>
                    ${p.foto.locked ? '<small>(terkunci)</small>' : ''}
                </div>
                <div style="flex:1">
                    <b>@naya.contoh</b>
                    <div><small>${p.scenarioTitle}</small></div>
                    <div style="margin-top:6px">${fotoActions}</div>
                </div>
            </div>
            <div class="part">
                <span><small>Caption</small><span>${captionDisplay}</span></span>
                ${captionActions}
            </div>
            <div class="part">
                <span><small>${p.additionalInfo.label}</small><span>${addDisplay}</span></span>
                ${addActions}
            </div>
            <div class="part">
                <span><small>${p.metadata.label}</small><span>${metaDisplay}</span></span>
                ${metaActions}
            </div>
        `;
    }

    function confirmCurrentPost() {
        const p = posts[currentIndex];
        postEvaluated = true;
        renderCurrentPost();

        const editableFields = [
            { name: 'Foto', data: p.foto },
            { name: 'Caption', data: p.caption },
            { name: p.additionalInfo.label, data: p.additionalInfo },
            { name: p.metadata.label, data: p.metadata },
        ].filter((f) => !f.data.locked);

        let correctCount = 0;
        const rowsHtml = editableFields.map((f) => {
            const ok = isFieldCorrect(f.data);
            if (ok) correctCount++;
            return `
                <div class="fb-item">
                    <strong class="${ok ? 'ok' : 'bad'}">${f.name}: ${ok ? 'Tepat!' : 'Kurang tepat'}</strong>
                    <div>${f.data.reason}</div>
                </div>
            `;
        }).join('');

        const postScore = Math.round((correctCount / editableFields.length) * 100);
        totalPostScores[currentIndex] = postScore;

        const avgStageScore = Math.round(totalPostScores.reduce((a, b) => a + b, 0) / posts.length);
        window.MiniGame.saveStageScore(3, avgStageScore);

        if (currentIndex === posts.length - 1) {
            window.StageUI.reactMonster(avgStageScore / 100);
        } else if (correctCount === editableFields.length) {
            window.StageUI.setFace('11_lega', 'Postingan ini bersih dari celah oversharing.');
        } else {
            window.StageUI.setFace('04_cemas', 'Masih ada celah di postingan ini. Aku periksa berikutnya lebih teliti.');
        }

        const fb = document.getElementById('feedbackBox');
        fb.hidden = false;
        fb.innerHTML = `
            <p class="${correctCount === editableFields.length ? 'ok' : 'bad'}">
                <strong>${correctCount} dari ${editableFields.length} bagian tepat (Skor Postingan ${currentIndex + 1}: ${postScore}/100)</strong>
            </p>
            ${rowsHtml}
        `;

        document.getElementById('confirmBtn').hidden = true;
        if (currentIndex < posts.length - 1) {
            document.getElementById('nextPostBtn').hidden = false;
            document.getElementById('nextPostBtn').textContent = `Postingan berikutnya (${currentIndex + 2}/${posts.length})`;
        } else {
            document.getElementById('retryBtn').hidden = false;
            document.getElementById('nextStageBtn').hidden = false;
        }
        renderTabs();
    }

    function goToNextPost() {
        if (currentIndex < posts.length - 1) {
            currentIndex++;
            postEvaluated = false;
            document.getElementById('feedbackBox').hidden = true;
            document.getElementById('confirmBtn').hidden = false;
            document.getElementById('nextPostBtn').hidden = true;
            window.StageUI.setFace('07_curiga', 'Sebelum kirim, aku periksa semuanya: foto, caption, sampai lokasinya.');
            renderCurrentPost();
        }
    }

    function resetStage3() {
        posts = initialPosts();
        currentIndex = 0;
        totalPostScores = [];
        postEvaluated = false;
        window.StageUI.resetMonster();
        window.StageUI.setFace('07_curiga', 'Sebelum kirim, aku periksa semuanya: foto, caption, sampai lokasinya.');
        document.getElementById('feedbackBox').hidden = true;
        document.getElementById('confirmBtn').hidden = false;
        document.getElementById('nextPostBtn').hidden = true;
        document.getElementById('retryBtn').hidden = true;
        document.getElementById('nextStageBtn').hidden = true;
        renderCurrentPost();
    }

    window.onStageReset = resetStage3;

    document.addEventListener('DOMContentLoaded', () => {
        document.getElementById('confirmBtn').onclick = confirmCurrentPost;
        document.getElementById('nextPostBtn').onclick = goToNextPost;
        document.getElementById('retryBtn').onclick = resetStage3;
        resetStage3();
    });
</script>
@endsection
