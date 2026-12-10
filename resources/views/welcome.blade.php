<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Start Menu — Oversharing Filter (Mini PBL)</title>

    <!-- Tailwind CSS CDN & Bootstrap Icons -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: #0f172a;
            background-image:
                radial-gradient(at 15% 15%, rgba(99, 102, 241, 0.25) 0px, transparent 50%),
                radial-gradient(at 85% 80%, rgba(16, 185, 129, 0.2) 0px, transparent 50%),
                radial-gradient(#334155 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 26px 26px;
        }
        .start-btn-3d {
            transition: transform 0.12s ease, box-shadow 0.12s ease;
        }
        .start-btn-3d:active {
            transform: translateY(3px);
        }
    </style>
</head>
<body class="min-h-screen text-slate-100 flex items-center justify-center p-4 sm:p-6">

    <div class="w-full max-w-2xl">
        <!-- Main Start Menu Card -->
        <div class="bg-slate-900/90 backdrop-blur-xl border-2 border-slate-700/80 rounded-3xl p-6 sm:p-10 shadow-2xl text-center">

            <!-- Game Badge -->
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-indigo-500/15 border border-indigo-400/30 text-indigo-300 text-xs font-bold tracking-wider uppercase mb-5">
                <i class="bi bi-controller"></i>
                <span>Mini PBL • Game Edukasi Digital</span>
            </div>

            <!-- Title & Logo Icon -->
            <div class="w-20 h-20 mx-auto mb-5 rounded-2xl bg-gradient-to-br from-indigo-500 to-emerald-500 flex items-center justify-center shadow-lg shadow-indigo-500/30 border-2 border-white/20">
                <i class="bi bi-shield-check text-4xl text-white"></i>
            </div>

            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-white mb-3">
                Oversharing Filter
            </h1>
            <p class="text-slate-300 text-sm sm:text-base max-w-lg mx-auto leading-relaxed mb-8">
                Uji kepekaanmu menjaga privasi di media sosial! Selesaikan 4 stage untuk menyaring informasi sensitif sebelum dibagikan ke publik.
            </p>

            <!-- Primary START Button (Redirects to Stage 1) -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3 mb-8">
                <a href="{{ route('stage.show', 1) }}"
                   onclick="localStorage.removeItem('minipbl_game_scores_v1');"
                   class="start-btn-3d w-full sm:w-auto inline-flex items-center justify-center gap-3 px-10 py-4 rounded-2xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-extrabold text-lg border-b-4 border-emerald-700 shadow-lg shadow-emerald-500/25">
                    <i class="bi bi-play-fill text-2xl"></i>
                    <span>START GAME</span>
                </a>

                <button type="button"
                        onclick="toggleStageSelector()"
                        class="start-btn-3d w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-4 rounded-2xl bg-slate-800 hover:bg-slate-700 text-slate-200 font-bold text-base border border-slate-600 border-b-4 border-b-slate-950">
                    <i class="bi bi-map"></i>
                    <span>Daftar Stage</span>
                </button>
            </div>

            <!-- Stage Overview / Quick Preview Panel (Collapsible) -->
            <div id="stageListPanel" class="hidden text-left border-t border-slate-800 pt-6 mt-2">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400">
                        4 Stage Tersedia
                    </h2>
                    <span class="text-xs text-slate-500">Klik stage untuk langsung mencoba</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <a href="{{ route('stage.show', 1) }}"
                       class="group flex items-start gap-3 p-3.5 rounded-2xl bg-slate-800/70 hover:bg-slate-800 border border-slate-700 hover:border-indigo-400 transition">
                        <span class="w-9 h-9 rounded-xl bg-rose-500/20 text-rose-400 border border-rose-500/30 flex items-center justify-center font-extrabold shrink-0">1</span>
                        <div>
                            <div class="font-bold text-sm text-white group-hover:text-indigo-300">Coret Kata Sensitif</div>
                            <div class="text-xs text-slate-400 mt-0.5">Coret kalimat sensitif pada text box caption.</div>
                        </div>
                    </a>

                    <a href="{{ route('stage.show', 2) }}"
                       class="group flex items-start gap-3 p-3.5 rounded-2xl bg-slate-800/70 hover:bg-slate-800 border border-slate-700 hover:border-indigo-400 transition">
                        <span class="w-9 h-9 rounded-xl bg-amber-500/20 text-amber-400 border border-amber-500/30 flex items-center justify-center font-extrabold shrink-0">2</span>
                        <div>
                            <div class="font-bold text-sm text-white group-hover:text-indigo-300">Pilih Kata Yang Aman</div>
                            <div class="text-xs text-slate-400 mt-0.5">Pilih kata aman lewat 2 pop-up opsi.</div>
                        </div>
                    </a>

                    <a href="{{ route('stage.show', 3) }}"
                       class="group flex items-start gap-3 p-3.5 rounded-2xl bg-slate-800/70 hover:bg-slate-800 border border-slate-700 hover:border-indigo-400 transition">
                        <span class="w-9 h-9 rounded-xl bg-sky-500/20 text-sky-400 border border-sky-500/30 flex items-center justify-center font-extrabold shrink-0">3</span>
                        <div>
                            <div class="font-bold text-sm text-white group-hover:text-indigo-300">Periksa Ulang Postingan</div>
                            <div class="text-xs text-slate-400 mt-0.5">Cek foto, caption, info tambahan &amp; metadata.</div>
                        </div>
                    </a>

                    <a href="{{ route('stage.show', 4) }}"
                       class="group flex items-start gap-3 p-3.5 rounded-2xl bg-slate-800/70 hover:bg-slate-800 border border-slate-700 hover:border-indigo-400 transition">
                        <span class="w-9 h-9 rounded-xl bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 flex items-center justify-center font-extrabold shrink-0">4</span>
                        <div>
                            <div class="font-bold text-sm text-white group-hover:text-indigo-300">Suaramu Ceritamu</div>
                            <div class="text-xs text-slate-400 mt-0.5">Dengar 3 audio &amp; bungkam yang oversharing.</div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Simple How-To Hint -->
            <div class="mt-6 pt-5 border-t border-slate-800/80 flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-xs text-slate-400">
                <span><i class="bi bi-check-circle-fill text-emerald-400 mr-1"></i> 4 Stage Interaktif</span>
                <span><i class="bi bi-clock-fill text-indigo-400 mr-1"></i> Tanpa Batas Waktu</span>
                <span><i class="bi bi-trophy-fill text-amber-400 mr-1"></i> Skor &amp; Evaluasi Langsung</span>
            </div>
        </div>
    </div>

    <script>
        function toggleStageSelector() {
            const panel = document.getElementById('stageListPanel');
            if (panel) {
                panel.classList.toggle('hidden');
            }
        }
    </script>
</body>
</html>
