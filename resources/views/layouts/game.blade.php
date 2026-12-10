<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Oversharing Filter — Mini PBL Game')</title>

    <!-- Tailwind CSS CDN & Bootstrap Icons -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: #f1f5f9;
            background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
            background-size: 22px 22px;
            color: #0f172a;
        }
        .game-btn-3d {
            transition: transform 0.1s ease, box-shadow 0.1s ease;
        }
        .game-btn-3d:active:not(:disabled) {
            transform: translateY(2px);
        }
        @keyframes popIn {
            0% { opacity: 0; transform: scale(0.95) translateY(8px); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }
        .animate-pop {
            animation: popIn 0.28s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    </style>
    @yield('styles')
</head>
<body class="min-h-screen flex flex-col">

    <!-- Top Game HUD -->
    <header class="bg-white/95 backdrop-blur border-b-2 border-slate-200 sticky top-0 z-40">
        <div class="max-w-5xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-3">
            <!-- Left: Back to Start Menu -->
            <div class="flex items-center gap-3">
                <a href="{{ route('welcome') }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs sm:text-sm border border-slate-300 transition">
                    <i class="bi bi-house-door-fill"></i>
                    <span>Menu</span>
                </a>
                <div class="hidden sm:flex items-center gap-2">
                    <span class="w-8 h-8 rounded-lg bg-indigo-600 text-white flex items-center justify-center font-extrabold shadow-sm">
                        <i class="bi bi-shield-lock-fill"></i>
                    </span>
                    <span class="font-extrabold text-slate-800 tracking-tight text-sm sm:text-base">
                        Oversharing Filter
                    </span>
                </div>
            </div>

            <!-- Center: 4 Stage Stepper -->
            @php
                $stageNum = $currentStage ?? 1;
                $stageNames = [
                    1 => 'Coret Sensitif',
                    2 => 'Pilih Kata',
                    3 => 'Periksa Post',
                    4 => 'Suaramu Ceritamu',
                ];
            @endphp
            <nav class="flex items-center gap-1.5 sm:gap-2" aria-label="Stage progress">
                @foreach ($stageNames as $num => $label)
                    @php
                        $isCurrent = ($stageNum === $num && !request()->routeIs('game.result'));
                        $isPast = ($stageNum > $num || request()->routeIs('game.result'));
                    @endphp
                    <a href="{{ route('stage.show', $num) }}"
                       title="Stage {{ $num }}: {{ $label }}"
                       class="flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold border transition
                       {{ $isCurrent ? 'bg-indigo-600 text-white border-indigo-700 shadow-sm' : ($isPast ? 'bg-emerald-100 text-emerald-800 border-emerald-300' : 'bg-slate-100 text-slate-500 border-slate-200 hover:bg-slate-200') }}">
                        <span>{{ $num }}</span>
                        <span class="hidden md:inline">{{ $label }}</span>
                    </a>
                    @if ($num < 4)
                        <span class="text-slate-300 text-xs font-bold">/</span>
                    @endif
                @endforeach
            </nav>

            <!-- Right: Score HUD -->
            <div class="flex items-center gap-2">
                <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-amber-50 border border-amber-300 text-amber-800 font-extrabold text-xs sm:text-sm shadow-xs">
                    <i class="bi bi-star-fill text-amber-500"></i>
                    <span>Skor: <span id="hudTotalScore">0</span></span>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Stage Content -->
    <main class="flex-1 w-full max-w-4xl mx-auto px-4 py-6 sm:py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="py-4 text-center text-xs text-slate-500 border-t border-slate-200 bg-white/70">
        Mini PBL &bull; Game Edukasi Keamanan Informasi &amp; Anti-Oversharing
    </footer>

    <!-- Shared Game State Script -->
    <script>
        window.MiniGame = {
            STORAGE_KEY: 'minipbl_game_scores_v1',

            getScores() {
                try {
                    const raw = localStorage.getItem(this.STORAGE_KEY);
                    return raw ? JSON.parse(raw) : { 1: 0, 2: 0, 3: 0, 4: 0 };
                } catch (e) {
                    return { 1: 0, 2: 0, 3: 0, 4: 0 };
                }
            },

            saveStageScore(stage, score) {
                const scores = this.getScores();
                scores[stage] = Math.max(0, Math.round(score));
                localStorage.setItem(this.STORAGE_KEY, JSON.stringify(scores));
                this.renderHudScore();
            },

            getTotalScore() {
                const scores = this.getScores();
                return Object.values(scores).reduce((sum, val) => sum + (Number(val) || 0), 0);
            },

            resetProgress() {
                localStorage.removeItem(this.STORAGE_KEY);
                this.renderHudScore();
            },

            renderHudScore() {
                const el = document.getElementById('hudTotalScore');
                if (el) {
                    el.textContent = this.getTotalScore();
                }
            }
        };

        document.addEventListener('DOMContentLoaded', () => {
            window.MiniGame.renderHudScore();
        });
    </script>

    @yield('scripts')
</body>
</html>
