window.GAME_ASSETS = {
    ch: {
        "01_trauma_awal": "/assets/potret/01_trauma_awal.png",
        "02_menangis_kilas_balik": "/assets/potret/02_menangis_kilas_balik.png",
        "03_takut_panik": "/assets/potret/03_takut_panik.png",
        "04_cemas": "/assets/potret/04_cemas.png",
        "05_datar": "/assets/potret/05_datar.png",
        "06_pegang_ponsel": "/assets/potret/06_pegang_ponsel.png",
        "07_curiga": "/assets/potret/07_curiga.png",
        "08_kaget_peringatan": "/assets/potret/08_kaget_peringatan.png",
        "09_mendengarkan": "/assets/potret/09_mendengarkan.png",
        "10_terganggu_audio": "/assets/potret/10_terganggu_audio.png",
        "11_lega": "/assets/potret/11_lega.png",
        "12_melawan": "/assets/potret/12_melawan.png",
        "13_tekad_tamat": "/assets/potret/13_tekad_tamat.png"
    },
    body: {
        "berdiri": "/assets/tubuh/berdiri.png",
        "lentera": "/assets/tubuh/lentera.png",
        "ponsel": "/assets/tubuh/ponsel.png",
        "terpuruk": "/assets/tubuh/terpuruk.png",
        "tudung": "/assets/tubuh/tudung.png"
    },
    mon: {
        "1_lidah_tinta": "/assets/monster/1_lidah_tinta.png",
        "2_si_dua_mulut": "/assets/monster/2_si_dua_mulut.png",
        "3_mata_pengintai": "/assets/monster/3_mata_pengintai.png",
        "4_gema": "/assets/monster/4_gema.png"
    },
    bg: {
        "fajar": "/assets/latar/fajar.png",
        "gema": "/assets/latar/gema.png",
        "judul": "/assets/latar/judul.png",
        "luka": "/assets/latar/luka.png",
        "mata": "/assets/latar/mata.png",
        "tinta": "/assets/latar/tinta.png",
        "topeng": "/assets/latar/topeng.png"
    }
};

window.STAGE_MONSTERS = {
    1: {
        key: '1_lidah_tinta',
        name: 'Lidah Tinta',
        bg: 'tinta',
        tagline: 'Ia ingin kamu menumpahkan semuanya.',
        title: 'Coret Kata Yang Sensitif'
    },
    2: {
        key: '2_si_dua_mulut',
        name: 'Si Dua Mulut',
        bg: 'topeng',
        tagline: 'Wajah ramahnya menyembunyikan kata yang berbahaya.',
        title: 'Pilih Kata Yang Aman'
    },
    3: {
        key: '3_mata_pengintai',
        name: 'Mata Pengintai',
        bg: 'mata',
        tagline: 'Ia membaca foto, lokasi, dan jammu.',
        title: 'Periksa Ulang Postingan'
    },
    4: {
        key: '4_gema',
        name: 'Gema',
        bg: 'gema',
        tagline: 'Sekali terdengar, tidak bisa ditarik lagi.',
        title: 'Suaramu Ceritamu'
    }
};

window.NayaPoseMap = {
    '01': 'tudung',
    '02': 'terpuruk',
    '03': 'terpuruk',
    '06': 'ponsel',
    '13': 'lentera'
};

window.MiniGame = {
    STORAGE_KEY: 'minipbl_game_scores_v1',
    DONE_KEY: 'minipbl_game_done_v1',

    getScores() {
        try {
            const raw = localStorage.getItem(this.STORAGE_KEY);
            return raw ? JSON.parse(raw) : { 1: 0, 2: 0, 3: 0, 4: 0 };
        } catch (e) {
            return { 1: 0, 2: 0, 3: 0, 4: 0 };
        }
    },

    getDoneMap() {
        try {
            const raw = localStorage.getItem(this.DONE_KEY);
            return raw ? JSON.parse(raw) : {};
        } catch (e) {
            return {};
        }
    },

    saveStageScore(stage, score) {
        const scores = this.getScores();
        const done = this.getDoneMap();
        scores[stage] = Math.max(0, Math.min(100, Math.round(score)));
        done[stage] = true;
        localStorage.setItem(this.STORAGE_KEY, JSON.stringify(scores));
        localStorage.setItem(this.DONE_KEY, JSON.stringify(done));
        this.renderHud();
    },

    getTotalScore() {
        const scores = this.getScores();
        return Object.values(scores).reduce((sum, val) => sum + (Number(val) || 0), 0);
    },

    resetProgress() {
        localStorage.removeItem(this.STORAGE_KEY);
        localStorage.removeItem(this.DONE_KEY);
        this.renderHud();
    },

    renderHud(currentStage) {
        const scores = this.getScores();
        const done = this.getDoneMap();

        const scoreEl = document.getElementById('hudTotalScore');
        if (scoreEl) {
            scoreEl.textContent = this.getTotalScore();
        }

        const slotsEl = document.getElementById('slots');
        if (slotsEl && currentStage) {
            slotsEl.querySelectorAll('.slot').forEach((el) => {
                const st = Number(el.dataset.stage);
                el.classList.remove('now', 'done');
                if (done[st]) {
                    el.classList.add('done');
                } else if (st === currentStage) {
                    el.classList.add('now');
                }
            });
        }

        const lukaEl = document.getElementById('luka');
        if (lukaEl) {
            let miss = 0;
            [1, 2, 3, 4].forEach((st) => {
                if (done[st]) {
                    miss += Math.max(0, 1 - (Number(scores[st] || 0) / 100));
                }
            });
            const n = Math.min(10, Math.ceil(miss * 8));
            lukaEl.innerHTML = Array.from({ length: 10 }, (_, i) => `<i class="${i < n ? 'f' : ''}"></i>`).join('');
            lukaEl.setAttribute('aria-label', `${n} dari 10`);
        }
    }
};

window.initPixelFx = function (initialScene) {
    const canvas = document.getElementById('fx');
    if (!canvas) return () => {};
    const cx = canvas.getContext('2d');
    const COL = {
        tinta: '#9fb4dc',
        topeng: '#a8d0b8',
        mata: '#eef6ff',
        gema: '#b49cf0',
        luka: '#ff8098',
        fajar: '#ffd8a0',
        judul: '#b8c8f0'
    };
    let scene = initialScene || 'judul';
    const pts = Array.from({ length: 60 }, () => [Math.random() * 240, Math.random() * 135, Math.random() * 6]);
    let t = 0;

    function tick() {
        t += 0.05;
        cx.clearRect(0, 0, 240, 135);
        cx.fillStyle = COL[scene] || COL.judul;
        for (const p of pts) {
            p[1] += scene === 'mata' ? 0.5 : -0.08;
            p[0] += Math.sin(t + p[2]) * 0.12;
            if (p[1] > 135) p[1] = 0;
            if (p[1] < 0) p[1] = 135;
            cx.globalAlpha = 0.25 + 0.5 * Math.abs(Math.sin(t * 0.7 + p[2]));
            cx.fillRect(p[0] | 0, p[1] | 0, 1, 1);
        }
    }

    tick();
    if (!window.matchMedia('(prefers-reduced-motion:reduce)').matches) {
        setInterval(tick, 60);
    }

    return function setScene(nextScene) {
        scene = nextScene || 'judul';
        const bgEl = document.getElementById('bg');
        if (bgEl && window.GAME_ASSETS.bg[scene]) {
            bgEl.src = window.GAME_ASSETS.bg[scene];
        }
    };
};
