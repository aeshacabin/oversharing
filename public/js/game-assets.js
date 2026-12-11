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

window.Sfx = (function () {
    const MUTE_KEY = 'minipbl_sfx_muted_v1';
    let ctx = null;
    let lastTypeTime = 0;

    function getCtx() {
        if (!ctx && (window.AudioContext || window.webkitAudioContext)) {
            const AC = window.AudioContext || window.webkitAudioContext;
            ctx = new AC();
        }
        if (ctx && ctx.state === 'suspended') {
            ctx.resume().catch(() => {});
        }
        return ctx;
    }

    function isMuted() {
        try {
            return localStorage.getItem(MUTE_KEY) === '1';
        } catch (e) {
            return false;
        }
    }

    function setMuted(val) {
        try {
            localStorage.setItem(MUTE_KEY, val ? '1' : '0');
        } catch (e) {}
    }

    function tone(freq, dur, type, gainVal, delay) {
        if (isMuted()) return;
        const c = getCtx();
        if (!c) return;
        const now = c.currentTime + (delay || 0);
        const osc = c.createOscillator();
        const gain = c.createGain();
        osc.type = type || 'square';
        osc.frequency.setValueAtTime(freq, now);
        gain.gain.setValueAtTime(gainVal || 0.04, now);
        gain.gain.exponentialRampToValueAtTime(0.001, now + dur);
        osc.connect(gain);
        gain.connect(c.destination);
        osc.start(now);
        osc.stop(now + dur + 0.01);
    }

    return {
        isMuted,
        toggle() {
            const next = !isMuted();
            setMuted(next);
            if (!next) this.play('click');
            return next;
        },
        play(name) {
            if (isMuted()) return;
            try {
                if (name === 'click') {
                    tone(520, 0.05, 'square', 0.03, 0);
                } else if (name === 'type') {
                    const now = performance.now();
                    if (now - lastTypeTime < 55) return;
                    lastTypeTime = now;
                    tone(420 + Math.random() * 90, 0.025, 'triangle', 0.015, 0);
                } else if (name === 'good') {
                    tone(523.25, 0.08, 'square', 0.035, 0);
                    tone(659.25, 0.12, 'square', 0.035, 0.07);
                } else if (name === 'bad') {
                    tone(220, 0.1, 'sawtooth', 0.035, 0);
                    tone(174.61, 0.16, 'sawtooth', 0.035, 0.09);
                } else if (name === 'win') {
                    [523.25, 659.25, 783.99, 1046.5].forEach((f, idx) => {
                        tone(f, 0.13, 'square', 0.04, idx * 0.08);
                    });
                } else if (name === 'lose') {
                    [311.13, 277.18, 246.94, 196.0].forEach((f, idx) => {
                        tone(f, 0.16, 'sawtooth', 0.035, idx * 0.1);
                    });
                }
            } catch (e) {}
        }
    };
})();

window.MiniGame = {
    STORAGE_KEY: 'minipbl_game_scores_v1',
    DONE_KEY: 'minipbl_game_done_v1',
    _lastTotal: null,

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
        this.renderHud(window.CURRENT_STAGE);
    },

    getTotalScore() {
        const scores = this.getScores();
        return Object.values(scores).reduce((sum, val) => sum + (Number(val) || 0), 0);
    },

    resetProgress() {
        localStorage.removeItem(this.STORAGE_KEY);
        localStorage.removeItem(this.DONE_KEY);
        this._lastTotal = 0;
        this.renderHud(window.CURRENT_STAGE);
    },

    renderHud(currentStage) {
        const scores = this.getScores();
        const done = this.getDoneMap();
        const total = this.getTotalScore();

        const scoreEl = document.getElementById('hudTotalScore');
        if (scoreEl) {
            const prev = this._lastTotal === null ? Number(scoreEl.textContent || 0) : this._lastTotal;
            this._lastTotal = total;
            if (prev !== total && !window.matchMedia('(prefers-reduced-motion:reduce)').matches) {
                const start = performance.now();
                const dur = 420;
                scoreEl.classList.remove('bump');
                void scoreEl.offsetWidth;
                scoreEl.classList.add('bump');
                const step = (now) => {
                    const p = Math.min(1, (now - start) / dur);
                    scoreEl.textContent = Math.round(prev + (total - prev) * p);
                    if (p < 1) requestAnimationFrame(step);
                };
                requestAnimationFrame(step);
            } else {
                scoreEl.textContent = total;
            }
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
    const pts = Array.from({ length: 65 }, (_, idx) => [
        Math.random() * 240,
        Math.random() * 135,
        Math.random() * 6,
        idx % 7 === 0 ? 2 : 1
    ]);
    const bursts = [];
    const mouse = { x: -999, y: -999 };
    let t = 0;

    if (!window.matchMedia('(prefers-reduced-motion:reduce)').matches) {
        window.addEventListener('pointermove', (e) => {
            mouse.x = (e.clientX / Math.max(1, window.innerWidth)) * 240;
            mouse.y = (e.clientY / Math.max(1, window.innerHeight)) * 135;
        }, { passive: true });
    }

    window.spawnFxBurst = function (color, count, normX, normY) {
        if (window.matchMedia('(prefers-reduced-motion:reduce)').matches) return;
        const ox = (normX !== undefined ? normX : 0.5) * 240;
        const oy = (normY !== undefined ? normY : 0.45) * 135;
        const total = count || 18;
        for (let i = 0; i < total; i++) {
            const ang = (Math.PI * 2 * i) / total + (Math.random() - 0.5) * 0.4;
            const spd = 0.6 + Math.random() * 1.9;
            bursts.push({
                x: ox,
                y: oy,
                vx: Math.cos(ang) * spd,
                vy: Math.sin(ang) * spd - 0.4,
                life: 1,
                col: color || COL[scene] || '#fff',
                size: Math.random() > 0.5 ? 2 : 1
            });
        }
    };

    function tick() {
        t += 0.05;
        cx.clearRect(0, 0, 240, 135);
        cx.fillStyle = COL[scene] || COL.judul;

        for (const p of pts) {
            p[1] += scene === 'mata' ? 0.55 : -0.09;
            p[0] += Math.sin(t + p[2]) * 0.14;

            const dx = p[0] - mouse.x;
            const dy = p[1] - mouse.y;
            const distSq = dx * dx + dy * dy;
            if (distSq < 420 && distSq > 0.1) {
                const dist = Math.sqrt(distSq);
                p[0] += (dx / dist) * 0.45;
                p[1] += (dy / dist) * 0.45;
            }

            if (p[1] > 135) p[1] = 0;
            if (p[1] < 0) p[1] = 135;
            if (p[0] > 240) p[0] = 0;
            if (p[0] < 0) p[0] = 240;

            cx.globalAlpha = 0.22 + 0.52 * Math.abs(Math.sin(t * 0.7 + p[2]));
            cx.fillRect(p[0] | 0, p[1] | 0, p[3], p[3]);
        }

        for (let i = bursts.length - 1; i >= 0; i--) {
            const b = bursts[i];
            b.x += b.vx;
            b.y += b.vy;
            b.vy += 0.03;
            b.life -= 0.035;
            if (b.life <= 0) {
                bursts.splice(i, 1);
                continue;
            }
            cx.globalAlpha = Math.max(0, b.life);
            cx.fillStyle = b.col;
            cx.fillRect(b.x | 0, b.y | 0, b.size, b.size);
        }
        cx.globalAlpha = 1;
    }

    tick();
    if (!window.matchMedia('(prefers-reduced-motion:reduce)').matches) {
        setInterval(tick, 55);
    }

    return function setScene(nextScene) {
        scene = nextScene || 'judul';
        const bgEl = document.getElementById('bg');
        if (bgEl && window.GAME_ASSETS.bg[scene]) {
            bgEl.src = window.GAME_ASSETS.bg[scene];
        }
    };
};

window.initParallax = function () {
    if (window.matchMedia('(prefers-reduced-motion:reduce)').matches) return;
    const bgEl = document.getElementById('bg');
    const menusEl = document.getElementById('menus');
    window.addEventListener('pointermove', (e) => {
        const nx = (e.clientX / Math.max(1, window.innerWidth) - 0.5);
        const ny = (e.clientY / Math.max(1, window.innerHeight) - 0.5);
        if (bgEl) {
            bgEl.style.transform = `translate(${(-nx * 10).toFixed(1)}px, ${(-ny * 8).toFixed(1)}px)`;
        }
        if (menusEl && !menusEl.hidden) {
            menusEl.style.transform = `translate(${(nx * 12).toFixed(1)}px, ${(ny * 6).toFixed(1)}px)`;
        }
    }, { passive: true });
};
