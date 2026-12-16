@extends('layouts.game')

@section('title', 'Akhir Cerita — Pikir Sebelum Posting')

@section('fullpage')
    <div class="box card">
        <img id="endingImg" src="{{ asset('assets/potret/13_tekad_tamat.png') }}" alt="Naya" style="width:min(256px,56vw)">
        <h2 id="endingTitle">Naya menemukan jalan keluar</h2>
        <p id="endingQuote">Aku tidak harus diam. Aku cuma perlu berpikir sebelum posting.</p>
        <p class="muted" id="endingScoreText">
            Skor akhir 0 dari 400. Sebelum posting, tanyakan: bisakah ini dipakai untuk menemukanku, menipuku, atau merugikan orang lain?
        </p>
        <div id="awarenessBadge" style="margin:8px auto 12px;padding:8px 14px;border-radius:8px;border:2px solid #7d7594;background:rgba(13,10,22,.85);font-size:14px;max-width:540px">Menilai kategori awareness...</div>

        <div class="score-grid">
            <div class="score-cell">
                <small class="muted">Stage 1</small>
                <div class="num" id="scoreS1">0</div>
            </div>
            <div class="score-cell">
                <small class="muted">Stage 2</small>
                <div class="num" id="scoreS2">0</div>
            </div>
            <div class="score-cell">
                <small class="muted">Stage 3</small>
                <div class="num" id="scoreS3">0</div>
            </div>
            <div class="score-cell">
                <small class="muted">Stage 4</small>
                <div class="num" id="scoreS4">0</div>
            </div>
        </div>

        <div id="stageReviewsBox" class="result-review-wrap" hidden></div>

        <div class="row">
            <a class="btn main" href="{{ route('stage.show', 1) }}" onclick="window.MiniGame.resetProgress()">Main lagi dari Stage 1</a>
            <a class="btn" href="{{ route('welcome') }}">Kembali ke menu</a>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const scores = window.MiniGame.getScores();
        const total = window.MiniGame.getTotalScore();
        const avg = total / 4;
        const win = avg >= 75;

        window.setScene(win ? 'fajar' : 'luka');

        document.getElementById('scoreS1').textContent = scores[1] ?? 0;
        document.getElementById('scoreS2').textContent = scores[2] ?? 0;
        document.getElementById('scoreS3').textContent = scores[3] ?? 0;
        document.getElementById('scoreS4').textContent = scores[4] ?? 0;

        document.getElementById('endingImg').src = window.GAME_ASSETS.ch[win ? '13_tekad_tamat' : '02_menangis_kilas_balik'];
        document.getElementById('endingTitle').textContent = win
            ? 'Naya menemukan jalan keluar'
            : 'Luka lama terbuka kembali';
        document.getElementById('endingQuote').textContent = win
            ? 'Aku tidak harus diam. Aku cuma perlu berpikir sebelum posting.'
            : 'Aku masih tersesat. Tapi sekarang aku tahu jalan mana yang melukaiku.';
        document.getElementById('endingScoreText').textContent =
            `Skor akhir ${total} dari 400 (rata-rata ${Math.round(avg)}). Sebelum posting, tanyakan: bisakah ini dipakai untuk menemukanku, menipuku, atau merugikan orang lain?`;

        window.Sfx.play(win ? 'win' : 'lose');
        window.spawnFxBurst(win ? '#ffd8a0' : '#ff8098', 30, 0.5, 0.38);

        const badgeEl = document.getElementById('awarenessBadge');
        if (badgeEl) {
            badgeEl.innerHTML = win
                ? '<strong class="ok">Kategori: Aware terhadap Oversharing</strong>'
                : '<strong class="bad">Kategori: Tidak Aware terhadap Oversharing</strong>';
        }
        window.MiniGame.syncToServer(true).then((res) => {
            if (!badgeEl || !res || !res.ok) return;
            const cls = res.is_aware ? 'ok' : 'bad';
            const levelText = res.awareness_level ? ` — ${res.awareness_level}` : '';
            const logText = res.log_id ? ` (Tercatat ke database #${res.log_id})` : '';
            badgeEl.innerHTML = `<strong class="${cls}">Kategori: ${res.awareness_category}</strong><span>${levelText}${logText}</span>`;
        });

        const reviews = window.MiniGame.getStageReviews();
        const reviewBox = document.getElementById('stageReviewsBox');
        const entries = Object.keys(reviews).sort((a, b) => Number(a) - Number(b));
        if (reviewBox && entries.length > 0) {
            reviewBox.innerHTML = '';
            entries.forEach((key) => {
                const rev = reviews[key];
                if (!rev || !Array.isArray(rev.items)) return;

                const section = document.createElement('div');
                const head = document.createElement('div');
                head.className = 'result-review-head';

                const titleEl = document.createElement('strong');
                titleEl.textContent = rev.stageTitle || `Stage ${key}`;
                const scoreEl = document.createElement('span');
                scoreEl.className = rev.score >= 75 ? 'ok' : 'bad';
                scoreEl.textContent = `Skor: ${rev.score}/100`;
                head.append(titleEl, scoreEl);
                section.appendChild(head);

                if (rev.summary) {
                    const sumEl = document.createElement('p');
                    sumEl.className = 'muted';
                    sumEl.style.fontSize = '13px';
                    sumEl.style.marginBottom = '6px';
                    sumEl.textContent = rev.summary;
                    section.appendChild(sumEl);
                }

                rev.items.forEach((item) => {
                    const row = document.createElement('div');
                    row.className = 'fb-item';
                    const st = document.createElement('strong');
                    st.className = item.ok ? 'ok' : 'bad';
                    st.textContent = item.title;
                    const dt = document.createElement('div');
                    dt.textContent = item.detail;
                    row.append(st, dt);
                    section.appendChild(row);
                });

                reviewBox.appendChild(section);
            });
            if (reviewBox.children.length > 0) {
                reviewBox.hidden = false;
            }
        }
    });
</script>
@endsection
