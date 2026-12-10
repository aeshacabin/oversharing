@extends('layouts.game')

@section('title', 'Hasil Permainan — Oversharing Filter')

@section('content')
<div class="max-w-2xl mx-auto animate-pop">
    <div class="bg-white border-2 border-slate-200 rounded-3xl p-6 sm:p-10 shadow-lg text-center space-y-6">

        <div class="w-20 h-20 mx-auto rounded-2xl bg-gradient-to-br from-amber-400 to-orange-500 text-white flex items-center justify-center shadow-lg shadow-amber-500/25">
            <i class="bi bi-trophy-fill text-4xl"></i>
        </div>

        <div>
            <span class="text-xs font-extrabold uppercase tracking-wider px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 border border-emerald-300">
                Semua Stage Selesai!
            </span>
            <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 mt-3" id="rankTitle">Penjaga Privasi Digital</h1>
            <p class="text-sm text-slate-600 mt-1" id="rankDesc">Kamu telah menyelesaikan seluruh tantangan anti-oversharing.</p>
        </div>

        <!-- Total Score Box -->
        <div class="bg-slate-900 text-white rounded-2xl p-6 border-2 border-slate-700">
            <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Skor Akhir</div>
            <div class="text-5xl font-extrabold text-emerald-400 mt-1">
                <span id="finalTotalScore">0</span>
                <span class="text-lg text-slate-400 font-bold">/ 400</span>
            </div>
        </div>

        <!-- Per-Stage Breakdown -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-left">
            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                <div class="text-[11px] font-bold text-slate-500">Stage 1</div>
                <div class="text-xs font-bold text-slate-800">Coret Sensitif</div>
                <div class="text-xl font-extrabold text-indigo-600 mt-1" id="scoreS1">0</div>
            </div>
            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                <div class="text-[11px] font-bold text-slate-500">Stage 2</div>
                <div class="text-xs font-bold text-slate-800">Pilih Kata</div>
                <div class="text-xl font-extrabold text-indigo-600 mt-1" id="scoreS2">0</div>
            </div>
            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                <div class="text-[11px] font-bold text-slate-500">Stage 3</div>
                <div class="text-xs font-bold text-slate-800">Periksa Post</div>
                <div class="text-xl font-extrabold text-indigo-600 mt-1" id="scoreS3">0</div>
            </div>
            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                <div class="text-[11px] font-bold text-slate-500">Stage 4</div>
                <div class="text-xs font-bold text-slate-800">Suaramu Ceritamu</div>
                <div class="text-xl font-extrabold text-indigo-600 mt-1" id="scoreS4">0</div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-2">
            <a href="{{ route('stage.show', 1) }}"
               onclick="window.MiniGame.resetProgress()"
               class="game-btn-3d w-full sm:w-auto inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-extrabold text-sm sm:text-base border-b-4 border-emerald-700">
                <i class="bi bi-arrow-clockwise text-lg"></i>
                <span>Main Lagi dari Stage 1</span>
            </a>

            <a href="{{ route('welcome') }}"
               class="game-btn-3d w-full sm:w-auto inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-sm sm:text-base border-2 border-slate-300">
                <i class="bi bi-house-door-fill"></i>
                <span>Kembali ke Start Menu</span>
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

        document.getElementById('scoreS1').textContent = scores[1] ?? 0;
        document.getElementById('scoreS2').textContent = scores[2] ?? 0;
        document.getElementById('scoreS3').textContent = scores[3] ?? 0;
        document.getElementById('scoreS4').textContent = scores[4] ?? 0;
        document.getElementById('finalTotalScore').textContent = total;

        const rankTitle = document.getElementById('rankTitle');
        const rankDesc = document.getElementById('rankDesc');

        if (total >= 340) {
            rankTitle.textContent = 'Master Penjaga Privasi!';
            rankDesc.textContent = 'Luar biasa! Kamu sangat teliti menyaring informasi sensitif di berbagai media.';
        } else if (total >= 220) {
            rankTitle.textContent = 'Pengguna Media Sosial Cerdas';
            rankDesc.textContent = 'Bagus! Kamu sudah cukup paham cara menghindari oversharing, tetap waspada ya.';
        } else {
            rankTitle.textContent = 'Perlu Lebih Waspada';
            rankDesc.textContent = 'Masih ada beberapa data sensitif yang lolos. Coba ulangi agar makin jago menjaga privasi!';
        }
    });
</script>
@endsection
