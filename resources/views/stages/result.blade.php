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
    });
</script>
@endsection
