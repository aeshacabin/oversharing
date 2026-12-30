@extends('layouts.game')

@section('title', 'Akhir Cerita — Pikir Sebelum Posting')

@section('styles')
<style>
    #page.screen {
        overflow: hidden;
        padding: 14px 24px;
    }

    .result-stage1-wrap {
        width: min(840px, 94vw);
        max-height: calc(100vh - 28px);
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        z-index: 5;
        animation: cardIn .24s cubic-bezier(.16, 1, .3, 1);
    }

    .result-stage1-wrap .omori-nameplate {
        flex: none;
        align-self: flex-start;
        position: relative;
        left: 50%;
        transform: translateX(-50%);
        max-width: calc(100% - 16px);
        text-align: center;
        margin-bottom: 8px;
        z-index: 8;
    }

    .result-stage1-box {
        width: 100%;
        flex: 0 1 auto;
        min-height: 0;
        background: rgba(8, 6, 14, 0.96);
        color: #ebe7f7;
        padding: 18px 22px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        overflow: visible;
        cursor: default;
        text-align: left;
    }

    .result-hero-body {
        display: grid;
        grid-template-columns: 184px minmax(0, 1fr);
        gap: 20px;
        align-items: center;
    }

    .result-portrait-frame {
        width: 100%;
        aspect-ratio: 1 / 1;
        background: radial-gradient(circle at 50% 50%, rgba(192, 64, 90, 0.18) 0%, #090710 75%);
        border: 2px solid #58507a;
        box-shadow: 0 0 0 2px #000, 0 8px 20px rgba(0, 0, 0, 0.85);
        overflow: hidden;
        display: grid;
        place-items: center;
    }

    .result-portrait-frame img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        image-rendering: pixelated;
    }

    .result-summary-col {
        display: flex;
        flex-direction: column;
        gap: 8px;
        min-width: 0;
    }

    .result-kicker {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: #ff9eb1;
    }

    .result-title {
        margin: 0;
        font-size: clamp(22px, 3.2vw, 30px);
        line-height: 1.1;
        color: #ffffff;
        text-shadow: 3px 3px 0 #000;
    }

    .result-quote {
        font-size: 15.5px;
        line-height: 1.5;
        color: #f0ebf9;
    }

    .result-score-note {
        font-size: 13px;
        line-height: 1.5;
        color: #aeb4cc;
    }

    .result-score-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 10px;
        width: 100%;
    }

    .result-score-cell {
        background: #141122;
        border: 2px solid #58507a;
        box-shadow: 0 0 0 2px #000;
        padding: 10px 12px;
        text-align: center;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .result-score-cell small {
        font-size: 11.5px;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #aeb4cc;
    }

    .result-score-cell .num {
        font-size: 24px;
        font-weight: 700;
        line-height: 1.1;
        color: #8fbfae;
        text-shadow: 2px 2px 0 #000;
    }

    .result-review-scroll {
        flex: 1 1 auto;
        min-height: 110px;
        max-height: clamp(135px, 28vh, 220px);
        overflow-y: auto;
        overflow-x: hidden;
        padding: 12px;
        gap: 12px;
        scrollbar-width: thin;
        scrollbar-color: #6b618f #0b0814;
    }

    .result-review-scroll::-webkit-scrollbar {
        width: 6px;
        height: 0;
    }

    .result-review-scroll::-webkit-scrollbar-button {
        display: none;
        width: 0;
        height: 0;
    }

    .result-review-scroll::-webkit-scrollbar-track {
        background: #0b0814;
    }

    .result-review-scroll::-webkit-scrollbar-thumb {
        background: #6b618f;
        border-radius: 3px;
    }

    .result-review-section {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .result-review-scroll .fb-item {
        word-break: break-word;
        overflow-wrap: anywhere;
    }

    .result-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding-top: 14px;
        border-top: 1px solid rgba(174, 180, 204, 0.22);
    }

    .result-back-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #0d0a16;
        color: #e2dcf0;
        border: 2px solid #7d7594;
        padding: 9px 15px;
        font: inherit;
        font-size: 14px;
        box-shadow: 0 0 0 2px #000;
        text-decoration: none;
        transition: background .15s ease, border-color .15s ease, color .15s ease, transform .12s ease;
    }

    .result-back-btn:hover,
    .result-back-btn:focus-visible {
        background: #231b38;
        border-color: #ffffff;
        color: #ffffff;
        transform: translateY(-1px);
        outline: none;
    }

    .result-replay-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #61192e;
        color: #ffffff;
        border: 2px solid #ff5c7c;
        padding: 10px 20px;
        font: inherit;
        font-size: 14.5px;
        font-weight: 700;
        letter-spacing: 0.04em;
        box-shadow: 0 0 0 2px #000, 0 0 14px rgba(255, 92, 124, 0.3);
        text-decoration: none;
        transition: background .15s ease, border-color .15s ease, transform .12s ease, box-shadow .15s ease;
    }

    .result-replay-btn:hover,
    .result-replay-btn:focus-visible {
        background: #872340;
        border-color: #ff9eb1;
        transform: translateY(-2px);
        box-shadow: 0 0 0 2px #000, 0 4px 0 #000, 0 0 22px rgba(255, 92, 124, 0.55);
        outline: none;
    }

    @media (max-width: 680px) {
        #page.screen {
            padding: 10px 12px;
        }

        .result-stage1-wrap {
            max-height: calc(100vh - 20px);
        }

        .result-stage1-box {
            padding: 14px;
            gap: 10px;
        }

        .result-hero-body {
            grid-template-columns: 1fr;
            gap: 10px;
            text-align: center;
        }

        .result-portrait-frame {
            width: min(128px, 40vw);
            margin: 0 auto;
        }

        .result-score-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .result-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .result-back-btn,
        .result-replay-btn {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endsection

@section('fullpage')
    <div class="result-stage1-wrap" role="region" aria-label="Akhir Cerita">
        <div class="omori-nameplate sketch-frame" id="resultNameplate">AKHIR CERITA</div>
        <div class="omori-chatbox sketch-frame result-stage1-box">
            <div class="result-hero-body">
                <div class="result-portrait-frame">
                    <img id="endingImg" src="{{ asset('assets/potret/13_tekad_tamat.png') }}" alt="Naya">
                </div>

                <div class="result-summary-col">
                    <span class="result-kicker">Hasil Perjalanan Labirin</span>
                    <h2 class="result-title" id="endingTitle">Naya menemukan jalan keluar</h2>
                    <p class="result-quote" id="endingQuote">Aku tidak harus diam. Aku cuma perlu berpikir sebelum posting.</p>
                    <p class="result-score-note" id="endingScoreText">
                        Skor akhir 0 dari 400. Sebelum posting, tanyakan: bisakah ini dipakai untuk menemukanku, menipuku, atau merugikan orang lain?
                    </p>
                    <div id="awarenessBadge" style="margin-top:4px;padding:8px 12px;border:2px solid #58507a;background:#141122;color:#ebe7f7;font-size:13.5px;box-shadow:0 0 0 2px #000">Menilai kategori awareness...</div>
                </div>
            </div>

            <div class="result-score-grid">
                <div class="result-score-cell">
                    <small>Stage 1</small>
                    <div class="num" id="scoreS1">0</div>
                </div>
                <div class="result-score-cell">
                    <small>Stage 2</small>
                    <div class="num" id="scoreS2">0</div>
                </div>
                <div class="result-score-cell">
                    <small>Stage 3</small>
                    <div class="num" id="scoreS3">0</div>
                </div>
                <div class="result-score-cell">
                    <small>Stage 4</small>
                    <div class="num" id="scoreS4">0</div>
                </div>
            </div>

            <div id="stageReviewsBox" class="result-review-wrap result-review-scroll" hidden></div>

            <div class="result-actions">
                <a class="result-back-btn" href="{{ route('welcome') }}">
                    <span aria-hidden="true">&larr;</span>
                    <span>Kembali ke menu</span>
                </a>
                <a class="result-replay-btn" href="{{ route('stage.show', 1) }}" onclick="window.MiniGame.resetProgress()">
                    <span>Main lagi dari Stage 1</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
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

        const plate = document.getElementById('resultNameplate');
        if (plate) {
            plate.textContent = win ? 'FAJAR MENYINGSING' : 'LUKA LAMA';
        }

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
        const entries = Object.keys(reviews)
            .filter((k) => reviews[k] && Array.isArray(reviews[k].items))
            .sort((a, b) => Number(a) - Number(b));
        if (reviewBox && entries.length > 0) {
            reviewBox.innerHTML = '';
            entries.forEach((key) => {
                const rev = reviews[key];
                const section = document.createElement('div');
                section.className = 'result-review-section';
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
