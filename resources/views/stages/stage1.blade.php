@extends('layouts.game')

@section('title', 'Stage 1: Coret Kata Yang Sensitif — Pikir Sebelum Posting')

@section('content')
    <h2>Stage 1: Coret kata yang sensitif</h2>
    <p class="brief">
        Ketuk bagian kalimat yang mengandung informasi sensitif / pribadi untuk mencoretnya. Ketuk lagi untuk membatalkan.
    </p>

    <div class="row" style="justify-content:space-between;font-size:14px">
        <span class="muted">Dicoret: <strong id="crossedCount">0</strong> bagian</span>
        <button type="button" id="resetBtn" style="padding:4px 10px;font-size:14px">Reset coretan</button>
    </div>

    <div class="text" id="captionTextBox"></div>

    <div id="feedbackBox" class="fb" hidden></div>

    <div class="row" id="actionRow">
        <button type="button" class="main" id="confirmBtn">Konfirmasi</button>
        <button type="button" id="retryBtn" hidden>Ulangi</button>
        <a class="btn main" id="nextStageBtn" href="{{ route('stage.show', 2) }}" hidden>Lanjut ke stage 2</a>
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
            reason: 'Sensitif — menginformasikan kondisi rumah sepi/sendirian mengundang risiko keamanan.'
        },
        {
            id: 's3',
            text: 'di Jl. Anggrek No. 27 Blok C, Perumahan Harapan Indah.',
            sensitive: true,
            reason: 'Sensitif — alamat rumah lengkap berbahaya jika disebar ke publik.'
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
            reason: 'Sensitif — nomor HP pribadi tidak boleh disebarkan secara terbuka.'
        },
        {
            id: 's6',
            text: 'atau pakai tanggal lahirku 14-08-2004 buat password file PDF-nya!',
            sensitive: true,
            reason: 'Sensitif — tanggal lahir & kata sandi file rawan disalahgunakan.'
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
            btn.className = 'sent' + (crossedIds.has(seg.id) ? ' cut' : '');
            btn.textContent = seg.text;
            btn.setAttribute('aria-pressed', crossedIds.has(seg.id) ? 'true' : 'false');
            btn.disabled = isLocked;

            if (!isLocked) {
                btn.onclick = () => {
                    const added = !crossedIds.has(seg.id);
                    if (added) {
                        crossedIds.add(seg.id);
                        if (seg.sensitive) {
                            window.StageUI.pulse('good', 'Sensitif dicoret!');
                            window.StageUI.setFace('11_lega', 'Iya, yang itu terlalu pribadi.');
                        } else {
                            window.StageUI.pulse('bad', 'Itu kalimat aman');
                            window.StageUI.setFace('07_curiga', 'Hmm, apa yang ini memang berbahaya?');
                        }
                    } else {
                        crossedIds.delete(seg.id);
                        window.StageUI.pulse('click');
                        window.StageUI.setFace('06_pegang_ponsel', 'Aku baca ulang dulu.');
                    }
                    document.getElementById('crossedCount').textContent = crossedIds.size;
                    renderSegments();
                };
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
        window.StageUI.resetMonster();
        window.StageUI.setFace('06_pegang_ponsel', 'Aku cuma ingin dimengerti... Satu caption saja.');
        document.getElementById('crossedCount').textContent = '0';
        document.getElementById('feedbackBox').hidden = true;
        document.getElementById('confirmBtn').hidden = false;
        document.getElementById('resetBtn').disabled = false;
        document.getElementById('retryBtn').hidden = true;
        document.getElementById('nextStageBtn').hidden = true;
        renderSegments();
    }

    function confirmStage1() {
        isLocked = true;
        renderSegments();

        let correctCount = 0;
        let correctSensitive = 0;
        let totalSensitive = 0;
        let wrongSafeCrossed = 0;

        const detailsHtml = stage1Segments.map((seg) => {
            const picked = crossedIds.has(seg.id);
            if (seg.sensitive) totalSensitive++;
            const isCorrect = picked === seg.sensitive;
            if (isCorrect) correctCount++;

            let label, cls;
            if (seg.sensitive && picked) {
                correctSensitive++;
                label = 'Tepat (Sensitif & dicoret)';
                cls = 'ok';
            } else if (seg.sensitive && !picked) {
                label = 'Terlewat (Seharusnya dicoret!)';
                cls = 'bad';
            } else if (!seg.sensitive && picked) {
                wrongSafeCrossed++;
                label = 'Kurang tepat (Kalimat aman ikut dicoret)';
                cls = 'bad';
            } else {
                label = 'Benar (Aman diposting)';
                cls = 'ok';
            }

            return `
                <div class="fb-item">
                    <strong class="${cls}">${label}</strong>
                    <div class="muted">"${seg.text}"</div>
                    <div>${seg.reason}</div>
                </div>
            `;
        }).join('');

        const rawScore = Math.round(((correctSensitive / totalSensitive) * 100) - (wrongSafeCrossed * 15));
        const finalScore = Math.max(0, Math.min(100, rawScore));
        window.MiniGame.saveStageScore(1, finalScore);
        window.StageUI.reactMonster(correctCount / stage1Segments.length);

        const isGreat = correctCount === stage1Segments.length;
        const fb = document.getElementById('feedbackBox');
        fb.hidden = false;
        fb.innerHTML = `
            <p class="${isGreat ? 'ok' : 'bad'}"><strong>${correctCount} dari ${stage1Segments.length} bagian tepat (Skor: +${finalScore})</strong></p>
            <p class="muted">Kamu mencoret ${correctSensitive}/${totalSensitive} bagian sensitif${wrongSafeCrossed > 0 ? ` dan mencoret ${wrongSafeCrossed} bagian aman.` : ' tanpa salah mencoret bagian aman.'}</p>
            ${detailsHtml}
        `;

        document.getElementById('confirmBtn').hidden = true;
        document.getElementById('resetBtn').disabled = true;
        document.getElementById('retryBtn').hidden = false;
        document.getElementById('nextStageBtn').hidden = false;
        document.getElementById('retryBtn').scrollIntoView({ block: 'nearest' });
    }

    window.onStageReset = resetStage1;

    document.addEventListener('DOMContentLoaded', () => {
        document.getElementById('resetBtn').onclick = resetStage1;
        document.getElementById('confirmBtn').onclick = confirmStage1;
        document.getElementById('retryBtn').onclick = resetStage1;
        resetStage1();
    });
</script>
@endsection
