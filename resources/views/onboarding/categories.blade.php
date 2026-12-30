@extends('layouts.onboarding')

@section('title', 'Pilih Kategori — Oversharing Detective')

@section('styles')
<style>
    .cat-stage {
        width: min(860px, 92vw);
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 22px;
        z-index: 5;
    }

    .cat-header {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 10px;
        animation: catDropIn 0.55s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    @keyframes catDropIn {
        from { opacity: 0; transform: translateY(-12px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .cat-eyebrow {
        display: inline-block;
        font-size: 11.5px;
        letter-spacing: 0.22em;
        text-transform: uppercase;
        color: #ff7a95;
        font-weight: 700;
        background: rgba(8, 6, 14, 0.88);
        padding: 4px 12px;
        border: 1px solid rgba(255, 86, 120, 0.55);
        text-shadow: 2px 2px 0 #000;
        animation: catEyebrowPulse 3.2s ease-in-out infinite;
    }

    @keyframes catEyebrowPulse {
        0%, 100% { border-color: rgba(255, 86, 120, 0.45); box-shadow: 0 0 0 rgba(255, 86, 120, 0); }
        50%      { border-color: rgba(255, 122, 149, 0.9); box-shadow: 0 0 12px rgba(255, 86, 120, 0.28); }
    }

    .cat-title {
        font-size: clamp(34px, 5.5vw, 56px);
        line-height: 1;
        letter-spacing: 0.04em;
        color: #ffffff;
        margin: 2px 0 0;
        text-shadow:
            -3px -3px 0 #05040a,
             3px -3px 0 #05040a,
            -3px  3px 0 #05040a,
             3px  3px 0 #05040a,
             0px  5px 0 #05040a,
             5px  5px 0 #05040a,
             0 0 24px rgba(0, 0, 0, 0.95);
        animation: catTitleFloat 5.5s ease-in-out infinite;
    }

    @keyframes catTitleFloat {
        0%, 100% { transform: translateY(0px); }
        50%      { transform: translateY(-3px); }
    }

    .cat-subtitle {
        font-size: 14.5px;
        color: #e6e0f5;
        line-height: 1.5;
        max-width: 520px;
        text-shadow: 1px 2px 6px #000;
    }

    /* Panel utama bergaya .classic-menu-bar di Start Page */
    .cat-panel {
        width: 100%;
        padding: 22px 24px;
        background: rgba(10, 8, 18, 0.92);
        border: 2px solid #e8e2f5;
        box-shadow: 0 0 0 2px #000, 0 14px 34px rgba(0, 0, 0, 0.94);
        display: flex;
        flex-direction: column;
        gap: 18px;
        animation: catPanelRise 0.55s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    @keyframes catPanelRise {
        from { opacity: 0; transform: translateY(14px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .cat-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        width: 100%;
    }

    .cat-option-card {
        position: relative;
        overflow: hidden;
        width: 100%;
        min-height: 182px;
        display: flex;
        flex-direction: column;
        align-items: stretch;
        justify-content: space-between;
        gap: 14px;
        padding: 18px 18px 16px;
        text-align: left;
        font: inherit;
        cursor: pointer;
        background: rgba(24, 19, 40, 0.95);
        border: 2px solid #58507a;
        color: #ebe7f7;
        box-shadow: 0 0 0 2px #000;
        text-decoration: none;
        transition: transform 0.18s cubic-bezier(0.22, 1, 0.36, 1),
                    background-color 0.2s ease,
                    border-color 0.2s ease,
                    box-shadow 0.2s ease,
                    color 0.2s ease;
    }

    .cat-option-card::after {
        content: '';
        position: absolute;
        top: 0;
        left: -120%;
        width: 55%;
        height: 100%;
        background: linear-gradient(105deg, transparent, rgba(255, 255, 255, 0.14), transparent);
        transition: left 0.48s ease;
        pointer-events: none;
    }

    .cat-option-card:hover::after,
    .cat-option-card:focus-visible::after {
        left: 140%;
    }

    .cat-option-card:hover,
    .cat-option-card:focus-visible {
        background: #3a1424;
        border-color: #ff7a95;
        color: #ffffff;
        transform: translateY(-3px);
        box-shadow: 0 0 0 2px #000, 0 5px 0 #000, 0 0 22px rgba(255, 92, 124, 0.35);
        outline: none;
    }

    .cat-option-card:active {
        transform: translateY(1px) scale(0.98);
        box-shadow: 0 0 0 2px #000, 0 1px 0 #000;
    }

    .cat-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .cat-icon {
        width: 38px;
        height: 38px;
        display: grid;
        place-items: center;
        background: #120e1e;
        border: 2px solid #58507a;
        color: #ff9eb1;
        box-shadow: 0 0 0 2px #000;
        transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease, transform 0.2s ease;
    }

    .cat-option-card:hover .cat-icon,
    .cat-option-card:focus-visible .cat-icon {
        background: #61192e;
        border-color: #ff9eb1;
        color: #ffffff;
        transform: scale(1.06);
    }

    .cat-icon svg {
        width: 20px;
        height: 20px;
        fill: currentColor;
    }

    .cat-tag {
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: #aeb4cc;
        background: rgba(8, 6, 14, 0.85);
        padding: 3px 8px;
        border: 1px solid #4a4468;
        transition: border-color 0.2s ease, color 0.2s ease;
    }

    .cat-option-card:hover .cat-tag,
    .cat-option-card:focus-visible .cat-tag {
        color: #ffe6ec;
        border-color: rgba(255, 122, 149, 0.7);
    }

    .cat-card-body {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .cat-card-title {
        font-size: 20px;
        font-weight: 700;
        line-height: 1.15;
        color: #ffffff;
        text-shadow: 2px 2px 0 #000;
    }

    .cat-card-desc {
        font-size: 13px;
        line-height: 1.45;
        color: #b7b1cc;
    }

    .cat-option-card:hover .cat-card-desc,
    .cat-option-card:focus-visible .cat-card-desc {
        color: #f0ebf9;
    }

    .cat-card-action {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 10px;
        border-top: 1px solid rgba(174, 180, 204, 0.2);
        font-size: 12.5px;
        font-weight: 700;
        letter-spacing: 0.05em;
        color: #ff7a95;
    }

    .cat-arrow {
        display: inline-block;
        transition: transform 0.2s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .cat-option-card:hover .cat-arrow,
    .cat-option-card:focus-visible .cat-arrow {
        transform: translateX(5px);
        color: #ffffff;
    }

    .cat-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding-top: 14px;
        border-top: 1px solid rgba(174, 180, 204, 0.2);
    }

    .cat-back-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: rgba(24, 19, 40, 0.95);
        border: 2px solid #58507a;
        padding: 9px 15px;
        font-size: 14px;
        color: #ebe7f7;
        box-shadow: 0 0 0 2px #000;
        text-decoration: none;
        transition: transform 0.18s cubic-bezier(0.22, 1, 0.36, 1),
                    background-color 0.2s ease,
                    border-color 0.2s ease,
                    box-shadow 0.2s ease,
                    color 0.2s ease;
    }

    .cat-back-btn:hover,
    .cat-back-btn:focus-visible {
        border-color: #ffffff;
        color: #ffffff;
        background: #2f2752;
        transform: translateY(-2px);
        box-shadow: 0 0 0 2px #000, 0 4px 0 #000;
        outline: none;
    }

    .cat-back-btn:active {
        transform: translateY(1px);
        box-shadow: 0 0 0 2px #000, 0 1px 0 #000;
    }

    .cat-step-note {
        font-size: 12.5px;
        color: #9e97b8;
        letter-spacing: 0.04em;
    }

    @media (max-width: 740px) {
        .cat-panel {
            padding: 14px;
        }

        .cat-grid {
            grid-template-columns: 1fr;
        }

        .cat-footer {
            flex-direction: column-reverse;
            align-items: stretch;
            text-align: center;
        }
    }
</style>
@endsection

@section('content')
    @php
        $categoryMeta = [
            'mahasiswa' => [
                'tag' => 'AKADEMIK',
                'desc' => 'Masuk secara anonim sebagai Mahasiswa (ID otomatis: M1, M2, dst.).',
            ],
            'dosen' => [
                'tag' => 'PENGAJAR',
                'desc' => 'Masuk secara anonim sebagai Dosen (ID otomatis: D1, D2, dst.).',
            ],
            'staf' => [
                'tag' => 'KAMPUS',
                'desc' => 'Masuk secara anonim sebagai Staf (ID otomatis: S1, S2, dst.).',
            ],
        ];
    @endphp

    <section class="cat-stage" aria-labelledby="catHeading">
        <header class="cat-header">
            <span class="cat-eyebrow">Sebelum memasuki labirin</span>
            <h1 class="cat-title" id="catHeading">Siapa kamu?</h1>
            <p class="cat-subtitle" id="catSubtitle" style="min-height:1.5em"></p>
        </header>

        <div class="cat-panel">
            <div class="cat-grid">
                @foreach ($categories as $value => $label)
                    @php
                        $meta = $categoryMeta[$value] ?? ['tag' => 'PENGUNJUNG', 'desc' => 'Pilih kategori untuk masuk secara anonim.'];
                    @endphp
                    <form method="POST" action="{{ route('onboarding.store') }}" class="cat-anon-form" style="display:contents">
                        @csrf
                        <input type="hidden" name="category" value="{{ $value }}">
                        <button type="submit" class="cat-option-card" data-sfx-click>
                            <div class="cat-card-top">
                                <span class="cat-icon" aria-hidden="true">
                                    @if ($value === 'mahasiswa')
                                        <svg viewBox="0 0 24 24"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zm-7 9.18V16c0 2.21 3.13 4 7 4s7-1.79 7-4v-3.82l-7 3.82-7-3.82z"/></svg>
                                    @elseif ($value === 'dosen')
                                        <svg viewBox="0 0 24 24"><path d="M4 4h7a3 3 0 0 1 3 3v12a2 2 0 0 0-2-2H4V4zm16 0h-7a3 3 0 0 0-3 3v12a2 2 0 0 1 2-2h8V4z"/></svg>
                                    @else
                                        <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zm-2 8a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zm4 9H8v-1c0-1.33 2.67-2 4-2s4 .67 4 2v1zm-2-9V3.5L18.5 8H14z"/></svg>
                                    @endif
                                </span>
                                <span class="cat-tag">{{ $meta['tag'] }}</span>
                            </div>

                            <div class="cat-card-body">
                                <strong class="cat-card-title">{{ $label }}</strong>
                                <span class="cat-card-desc">{{ $meta['desc'] }}</span>
                            </div>

                            <div class="cat-card-action">
                                <span>Mulai anonim</span>
                                <span class="cat-arrow" aria-hidden="true">&rarr;</span>
                            </div>
                        </button>
                    </form>
                @endforeach
            </div>

            @error('category')
                <p class="form-error">Kategori tidak valid. Silakan pilih ulang.</p>
            @enderror

            <div class="cat-footer">
                <a class="cat-back-btn" href="{{ route('welcome') }}" data-sfx-click>
                    <span aria-hidden="true">&larr;</span>
                    <span>Kembali ke menu</span>
                </a>
                <span class="cat-step-note">Langkah 1 / 1 &bull; Pilih kategori (Anonim)</span>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
<script>
    document.querySelectorAll('[data-sfx-click]').forEach(function (el) {
        el.addEventListener('click', function () {
            if (window.Sfx && window.Sfx.click) {
                window.Sfx.click();
            }
        });
    });

    document.querySelectorAll('.cat-anon-form').forEach(function (form) {
        form.addEventListener('submit', function () {
            try {
                localStorage.removeItem('minipbl_game_scores_v1');
                localStorage.removeItem('minipbl_game_done_v1');
                localStorage.removeItem('minipbl_game_reviews_v1');
            } catch (e) {}
        });
    });

    if (window.typeOnboardingText) {
        window.typeOnboardingText(
            document.getElementById('catSubtitle'),
            'Pilih kategori pengunjung untuk masuk secara anonim tanpa nama.'
        );
    }
</script>
@endsection