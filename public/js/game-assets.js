window.GAME_ASSETS = {
    ch: {
        "01_trauma_awal": "/assets/potret/01_trauma_awal_v3.png",
        "02_menangis_kilas_balik": "/assets/potret/02_menangis_kilas_balik_v3.png",
        "03_takut_panik": "/assets/potret/03_takut_panik_v3.png",
        "04_cemas": "/assets/potret/04_cemas_v3.png",
        "05_datar": "/assets/potret/01_trauma_awal_v3.png",
        "06_pegang_ponsel": "/assets/potret/01_trauma_awal_v3.png",
        "07_curiga": "/assets/potret/04_cemas_v3.png",
        "08_kaget_peringatan": "/assets/potret/03_takut_panik_v3.png",
        "09_mendengarkan": "/assets/potret/01_trauma_awal_v3.png",
        "10_terganggu_audio": "/assets/potret/03_takut_panik_v3.png",
        "11_lega": "/assets/potret/11_lega_v3.png",
        "12_melawan": "/assets/potret/12_melawan_v3.png",
        "13_tekad_tamat": "/assets/potret/11_lega_v3.png"
    },
    body: {
        "berdiri": "/assets/tubuh/berdiri.png",
        "lentera": "/assets/tubuh/lentera_v2.png",
        "ponsel": "/assets/tubuh/ponsel_v2.png",
        "terpuruk": "/assets/tubuh/terpuruk_v2.png",
        "tudung": "/assets/tubuh/tudung_v2.png"
    },
    mon: {
        "1_lidah_tinta": "/assets/monster/1_lidah_tinta_v2.png",
        "1_lidah_tinta_v1": "/assets/monster/1_lidah_tinta_v1.png",
        "1_lidah_tinta_v2": "/assets/monster/1_lidah_tinta_v2.png",
        "2_si_dua_mulut": "/assets/monster/2_si_dua_mulut_v2.png",
        "2_si_dua_mulut_v1": "/assets/monster/2_si_dua_mulut_v1.png",
        "2_si_dua_mulut_v2": "/assets/monster/2_si_dua_mulut_v2.png",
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
    let lastTalkTime = 0;
    let lastMonsterTalkTime = 0;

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

    function glideTone(startFreq, endFreq, dur, type, gainVal, delay) {
        if (isMuted()) return;
        const c = getCtx();
        if (!c) return;
        const now = c.currentTime + (delay || 0);
        const osc = c.createOscillator();
        const gain = c.createGain();
        osc.type = type || 'sine';
        osc.frequency.setValueAtTime(startFreq, now);
        osc.frequency.exponentialRampToValueAtTime(Math.max(20, endFreq), now + dur);
        gain.gain.setValueAtTime(gainVal || 0.02, now);
        gain.gain.exponentialRampToValueAtTime(0.0008, now + dur);
        osc.connect(gain);
        gain.connect(c.destination);
        osc.start(now);
        osc.stop(now + dur + 0.02);
    }

    function noiseBurst(dur, filterFreq, gainVal, delay, q) {
        if (isMuted()) return;
        const c = getCtx();
        if (!c) return;
        const start = c.currentTime + (delay || 0);
        const length = Math.max(1, Math.floor(c.sampleRate * dur));
        const buffer = c.createBuffer(1, length, c.sampleRate);
        const data = buffer.getChannelData(0);
        for (let i = 0; i < length; i++) {
            data[i] = Math.random() * 2 - 1;
        }

        const src = c.createBufferSource();
        src.buffer = buffer;

        const filter = c.createBiquadFilter();
        filter.type = 'bandpass';
        filter.frequency.setValueAtTime(filterFreq || 1600, start);
        filter.Q.setValueAtTime(q || 1.8, start);

        const gain = c.createGain();
        gain.gain.setValueAtTime(gainVal || 0.04, start);
        gain.gain.exponentialRampToValueAtTime(0.001, start + dur);

        src.connect(filter);
        filter.connect(gain);
        gain.connect(c.destination);
        src.start(start);
        src.stop(start + dur + 0.01);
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
                } else if (name === 'talk') {
                    const now = performance.now();
                    if (now - lastTalkTime < 36) return;
                    lastTalkTime = now;
                    tone(510 + Math.random() * 75, 0.032, 'triangle', 0.024, 0);
                } else if (name === 'talkMonster') {
                    const now = performance.now();
                    if (now - lastMonsterTalkTime < 48) return;
                    lastMonsterTalkTime = now;
                    tone(175 + Math.random() * 45, 0.045, 'sawtooth', 0.024, 0);
                } else if (name === 'storyVoice') {
                    const now = performance.now();
                    if (now - lastTalkTime < 38) return;
                    lastTalkTime = now;
                    tone(196 + Math.random() * 14, 0.034, 'square', 0.022, 0);
                    tone(147, 0.028, 'triangle', 0.018, 0);
                } else if (name === 'titleSlam') {
                    tone(110, 0.42, 'square', 0.05, 0);
                    tone(220, 0.42, 'triangle', 0.045, 0);
                    tone(164.81, 0.46, 'triangle', 0.035, 0.03);
                } else if (name === 'scribble') {
                    noiseBurst(0.075, 1900, 0.055, 0, 2.2);
                    noiseBurst(0.075, 2400, 0.055, 0.085, 2.2);
                    noiseBurst(0.075, 1650, 0.055, 0.17, 2.2);
                } else if (name === 'erase') {
                    noiseBurst(0.11, 950, 0.035, 0, 1.4);
                } else if (name === 'curtain') {
                    noiseBurst(0.36, 480, 0.04, 0, 0.9);
                    noiseBurst(0.28, 320, 0.03, 0.14, 1.1);
                } else if (name === 'ambientWhisper') {
                    noiseBurst(0.55, 920, 0.022, 0, 3.2);
                    noiseBurst(0.48, 640, 0.018, 0.22, 2.8);
                    glideTone(340, 210, 0.65, 'sine', 0.014, 0.05);
                } else if (name === 'ambientCreak') {
                    glideTone(165, 92, 0.34, 'sawtooth', 0.014, 0);
                    glideTone(124, 78, 0.26, 'triangle', 0.018, 0.14);
                    noiseBurst(0.08, 420, 0.016, 0.04, 2.5);
                } else if (name === 'ambientDrip') {
                    glideTone(760, 1240, 0.08, 'sine', 0.026, 0);
                    glideTone(720, 1120, 0.07, 'sine', 0.012, 0.24);
                    glideTone(680, 1020, 0.06, 'sine', 0.006, 0.46);
                } else if (name === 'lantern') {
                    tone(523, 0.12, 'triangle', 0.045, 0);
                    tone(659, 0.14, 'triangle', 0.045, 0.07);
                    tone(784, 0.16, 'triangle', 0.045, 0.14);
                    tone(1046, 0.28, 'sine', 0.04, 0.21);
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

window.OmoriChat = (function () {
    let activeTimer = null;
    let activeChars = [];
    let activeCursorEl = null;

    function clearTimer() {
        if (activeTimer) {
            clearTimeout(activeTimer);
            activeTimer = null;
        }
    }

    function getAmplitude(mood) {
        if (mood === 'afraid') return { px: 1.6, deg: 2.2 };
        if (mood === 'tense') return { px: 1.2, deg: 1.5 };
        return { px: 0.75, deg: 0.9 };
    }

    return {
        isTyping() {
            return activeTimer !== null;
        },

        complete() {
            clearTimer();
            activeChars.forEach((span) => span.classList.add('is-shown'));
            if (activeCursorEl) activeCursorEl.hidden = false;
        },

        speak(el, speakerEl, cursorEl, speaker, text, opts = {}) {
            clearTimer();
            if (!el) return;

            const voice = opts.voice || 'talk';
            const mood = opts.mood || 'normal';
            const speed = opts.speed || 24;
            const amp = getAmplitude(mood);

            if (speakerEl) speakerEl.textContent = speaker || 'NAYA';
            el.dataset.mood = mood;
            activeCursorEl = cursorEl || null;
            if (activeCursorEl) activeCursorEl.hidden = true;

            el.innerHTML = '';
            activeChars = [];

            const tokens = String(text || '').trim().split(/\s+/).filter(Boolean);
            tokens.forEach((word) => {
                const wordEl = document.createElement('span');
                wordEl.className = 'omori-word';
                for (const ch of word) {
                    const chEl = document.createElement('span');
                    chEl.className = 'omori-char';
                    chEl.textContent = ch;
                    const jx = ((Math.random() * 2 - 1) * amp.px).toFixed(2);
                    const jy = ((Math.random() * 2 - 1) * amp.px).toFixed(2);
                    const jr = ((Math.random() * 2 - 1) * amp.deg).toFixed(2);
                    const jd = (-(0.05 + Math.random() * 0.4)).toFixed(2);
                    chEl.style.setProperty('--jx', `${jx}px`);
                    chEl.style.setProperty('--jy', `${jy}px`);
                    chEl.style.setProperty('--jr', `${jr}deg`);
                    chEl.style.setProperty('--jd', `${jd}s`);
                    wordEl.appendChild(chEl);
                    activeChars.push(chEl);
                }
                el.appendChild(wordEl);
            });

            if (window.matchMedia('(prefers-reduced-motion:reduce)').matches || activeChars.length === 0) {
                activeChars.forEach((span) => span.classList.add('is-shown'));
                if (activeCursorEl) activeCursorEl.hidden = false;
                return;
            }

            let index = 0;
            function revealNext() {
                if (index >= activeChars.length) {
                    activeTimer = null;
                    if (activeCursorEl) activeCursorEl.hidden = false;
                    return;
                }
                const chEl = activeChars[index++];
                chEl.classList.add('is-shown');
                const ch = chEl.textContent;
                if (ch && ch.trim()) {
                    window.Sfx.play(voice);
                }
                let delay = speed;
                if (ch === '.' || ch === '!' || ch === '?') delay += 110;
                else if (ch === ',') delay += 55;

                activeTimer = setTimeout(revealNext, delay);
            }

            revealNext();
        }
    };
})();

window.MiniGame = {
    STORAGE_KEY: 'minipbl_game_scores_v1',
    DONE_KEY: 'minipbl_game_done_v1',
    REVIEW_KEY: 'minipbl_game_reviews_v1',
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

    getStageReviews() {
        try {
            const raw = localStorage.getItem(this.REVIEW_KEY);
            return raw ? JSON.parse(raw) : {};
        } catch (e) {
            return {};
        }
    },

    saveStageReview(stage, reviewObj) {
        const reviews = this.getStageReviews();
        reviews[stage] = reviewObj;
        localStorage.setItem(this.REVIEW_KEY, JSON.stringify(reviews));
    },

    saveStageScore(stage, score) {
        const scores = this.getScores();
        const done = this.getDoneMap();
        scores[stage] = Math.max(0, Math.min(100, Math.round(score)));
        done[stage] = true;
        localStorage.setItem(this.STORAGE_KEY, JSON.stringify(scores));
        localStorage.setItem(this.DONE_KEY, JSON.stringify(done));
        this.renderHud(window.CURRENT_STAGE);
        this.syncToServer(false);
    },

    async syncToServer(isFinal = false) {
        if (!window.GAME_LOG_ENDPOINT) return null;
        const tokenEl = document.querySelector('meta[name="csrf-token"]');
        const csrf = tokenEl ? tokenEl.getAttribute('content') : '';
        try {
            const res = await fetch(window.GAME_LOG_ENDPOINT, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf || ''
                },
                credentials: 'same-origin',
                body: JSON.stringify({
                    scores: this.getScores(),
                    done: this.getDoneMap(),
                    reviews: this.getStageReviews(),
                    is_final: Boolean(isFinal)
                })
            });
            if (!res.ok) return null;
            return await res.json();
        } catch (e) {
            return null;
        }
    },

    getTotalScore() {
        const scores = this.getScores();
        return Object.values(scores).reduce((sum, val) => sum + (Number(val) || 0), 0);
    },

    resetProgress() {
        localStorage.removeItem(this.STORAGE_KEY);
        localStorage.removeItem(this.DONE_KEY);
        localStorage.removeItem(this.REVIEW_KEY);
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
