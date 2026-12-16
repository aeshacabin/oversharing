@extends('layouts.onboarding')

@section('title', 'Identitas ' . $categoryLabel . ' — Oversharing Detective')

@section('styles')
<style>
    .id-stage {
        width: min(560px, 92vw);
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 20px;
        z-index: 5;
    }

    .id-header {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 10px;
        animation: idDropIn 0.55s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    @keyframes idDropIn {
        from { opacity: 0; transform: translateY(-12px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .id-eyebrow {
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
        animation: idEyebrowPulse 3.2s ease-in-out infinite;
    }

    @keyframes idEyebrowPulse {
        0%, 100% { border-color: rgba(255, 86, 120, 0.45); box-shadow: 0 0 0 rgba(255, 86, 120, 0); }
        50%      { border-color: rgba(255, 122, 149, 0.9); box-shadow: 0 0 12px rgba(255, 86, 120, 0.28); }
    }

    .id-title {
        font-size: clamp(28px, 4.8vw, 46px);
        line-height: 1.04;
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
        animation: idTitleFloat 5.5s ease-in-out infinite;
    }

    @keyframes idTitleFloat {
        0%, 100% { transform: translateY(0px); }
        50%      { transform: translateY(-3px); }
    }

    .id-subtitle {
        font-size: 14.5px;
        color: #e6e0f5;
        line-height: 1.5;
        max-width: 500px;
        text-shadow: 1px 2px 6px #000;
    }

    .id-panel {
        width: 100%;
        max-height: 74vh;
        overflow-y: auto;
        padding: 22px 24px;
        background: rgba(10, 8, 18, 0.92);
        border: 2px solid #e8e2f5;
        box-shadow: 0 0 0 2px #000, 0 14px 34px rgba(0, 0, 0, 0.94);
        display: flex;
        flex-direction: column;
        gap: 18px;
        text-align: left;
        animation: idPanelRise 0.55s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    @keyframes idPanelRise {
        from { opacity: 0; transform: translateY(14px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .id-panel-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding-bottom: 12px;
        border-bottom: 1px solid rgba(174, 180, 204, 0.2);
    }

    .id-role-badge {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        font-size: 13px;
        font-weight: 700;
        color: #ffffff;
    }

    .id-role-icon {
        width: 30px;
        height: 30px;
        display: grid;
        place-items: center;
        background: #61192e;
        border: 2px solid #ff9eb1;
        color: #ffffff;
        box-shadow: 0 0 0 2px #000;
    }

    .id-role-icon svg {
        width: 16px;
        height: 16px;
        fill: currentColor;
    }

    .id-step-note {
        font-size: 12px;
        color: #9e97b8;
        letter-spacing: 0.04em;
    }

    .id-form {
        display: grid;
        gap: 16px;
        width: 100%;
    }

    .id-field {
        display: grid;
        gap: 8px;
    }

    .id-label {
        font-size: 13.5px;
        font-weight: 700;
        letter-spacing: 0.04em;
        color: #ebe7f7;
    }

    .id-input {
        width: 100%;
        padding: 12px 14px;
        font: inherit;
        font-size: 15px;
        color: #ffffff;
        background: rgba(24, 19, 40, 0.95);
        border: 2px solid #58507a;
        box-shadow: 0 0 0 2px #000;
        transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
    }

    .id-input::placeholder {
        color: #7e7799;
    }

    .id-input:hover {
        border-color: #8f8aa6;
    }

    .id-input:focus {
        outline: none;
        background: #23172c;
        border-color: #ff7a95;
        box-shadow: 0 0 0 2px #000, 0 0 18px rgba(255, 92, 124, 0.28);
    }

    .id-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding-top: 16px;
        margin-top: 4px;
        border-top: 1px solid rgba(174, 180, 204, 0.2);
    }

    .id-back-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: rgba(24, 19, 40, 0.95);
        border: 2px solid #58507a;
        padding: 10px 15px;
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

    .id-back-btn:hover,
    .id-back-btn:focus-visible {
        border-color: #ffffff;
        color: #ffffff;
        background: #2f2752;
        transform: translateY(-2px);
        box-shadow: 0 0 0 2px #000, 0 4px 0 #000;
        outline: none;
    }

    .id-back-btn:active {
        transform: translateY(1px);
        box-shadow: 0 0 0 2px #000, 0 1px 0 #000;
    }

    .id-submit-btn {
        position: relative;
        overflow: hidden;
        padding: 11px 20px;
        font-size: 15px;
        font-weight: 700;
        background: #61192e;
        border: 2px solid #ff5c7c;
        color: #ffffff;
        letter-spacing: 0.04em;
        box-shadow: 0 0 0 2px #000, 0 0 14px rgba(255, 92, 124, 0.25);
        animation: idEnterPulse 2.6s ease-in-out infinite;
        transition: transform 0.18s cubic-bezier(0.22, 1, 0.36, 1),
                    background-color 0.2s ease,
                    border-color 0.2s ease,
                    box-shadow 0.2s ease;
    }

    @keyframes idEnterPulse {
        0%, 100% { box-shadow: 0 0 0 2px #000, 0 0 10px rgba(255, 92, 124, 0.22); }
        50%      { box-shadow: 0 0 0 2px #000, 0 0 22px rgba(255, 92, 124, 0.55); }
    }

    .id-submit-btn::after {
        content: '';
        position: absolute;
        top: 0;
        left: -120%;
        width: 55%;
        height: 100%;
        background: linear-gradient(105deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.45s ease;
        pointer-events: none;
    }

    .id-submit-btn:hover::after,
    .id-submit-btn:focus-visible::after {
        left: 140%;
    }

    .id-submit-btn:hover,
    .id-submit-btn:focus-visible {
        background: #872340;
        border-color: #ff9eb1;
        transform: translateY(-2px);
        box-shadow: 0 0 0 2px #000, 0 5px 0 #000, 0 0 24px rgba(255, 92, 124, 0.6);
        outline: none;
    }

    .id-submit-btn:active {
        transform: translateY(1px) scale(0.98);
        box-shadow: 0 0 0 2px #000, 0 1px 0 #000;
    }

    .id-submit-btn .btn-arrow {
        display: inline-block;
        transition: transform 0.2s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .id-submit-btn:hover .btn-arrow,
    .id-submit-btn:focus-visible .btn-arrow {
        transform: translateX(4px);
    }

    @media (max-width: 600px) {
        .id-panel {
            padding: 14px;
        }

        .id-panel-top {
            flex-direction: column;
            align-items: flex-start;
        }

        .id-footer {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .id-back-btn,
        .id-submit-btn {
            width: 100%;
        }
    }
</style>
@endsection

@section('content')
    <section class="id-stage" aria-labelledby="idHeading">
        <header class="id-header">
            <span class="id-eyebrow">Kategori &bull; {{ $categoryLabel }}</span>
            <h1 class="id-title" id="idHeading">Identitas {{ $categoryLabel }}</h1>
            <p class="id-subtitle" id="idSubtitle" style="min-height:1.5em"></p>
        </header>

        <div class="id-panel">
            <div class="id-panel-top">
                <span class="id-role-badge">
                    <span class="id-role-icon" aria-hidden="true">
                        @if ($category === 'mahasiswa')
                            <svg viewBox="0 0 24 24"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zm-7 9.18V16c0 2.21 3.13 4 7 4s7-1.79 7-4v-3.82l-7 3.82-7-3.82z"/></svg>
                        @elseif ($category === 'dosen')
                            <svg viewBox="0 0 24 24"><path d="M4 4h7a3 3 0 0 1 3 3v12a2 2 0 0 0-2-2H4V4zm16 0h-7a3 3 0 0 0-3 3v12a2 2 0 0 1 2-2h8V4z"/></svg>
                        @else
                            <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zm-2 8a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zm4 9H8v-1c0-1.33 2.67-2 4-2s4 .67 4 2v1zm-2-9V3.5L18.5 8H14z"/></svg>
                        @endif
                    </span>
                    <span>Data {{ $categoryLabel }}</span>
                </span>
                <span class="id-step-note">Langkah 2 / 2 &bull; Isi identitas</span>
            </div>

            <form class="id-form" method="POST" action="{{ route('onboarding.store') }}">
                @csrf
                <input type="hidden" name="category" value="{{ $category }}">

                <label class="id-field" for="name">
                    <span class="id-label">Nama lengkap</span>
                    <input class="id-input" id="name" name="name" type="text" value="{{ old('name') }}" maxlength="150" placeholder="Masukkan nama lengkapmu..." required autocomplete="name">
                    @error('name')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </label>

                @if ($category === 'mahasiswa')
                    <label class="id-field" for="jurusan">
                        <span class="id-label">Jurusan</span>
                        <input class="id-input" id="jurusan" name="jurusan" type="text" value="{{ old('jurusan') }}" maxlength="150" placeholder="Contoh: Teknologi Informasi" required>
                        @error('jurusan')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </label>

                    <label class="id-field" for="program_studi">
                        <span class="id-label">Program Studi</span>
                        <input class="id-input" id="program_studi" name="program_studi" type="text" value="{{ old('program_studi') }}" maxlength="150" placeholder="Contoh: D4 Teknik Informatika" required>
                        @error('program_studi')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </label>
                @endif

                @error('category')
                    <p class="form-error">Kategori tidak valid. Silakan pilih ulang.</p>
                @enderror

                <div class="id-footer">
                    <a class="id-back-btn" href="{{ route('onboarding.category') }}" data-sfx-click>
                        <span aria-hidden="true">&larr;</span>
                        <span>Ganti kategori</span>
                    </a>
                    <button class="id-submit-btn" type="submit" data-sfx-click>
                        <span>Lanjut ke labirin</span>
                        <span class="btn-arrow" aria-hidden="true">&rarr;</span>
                    </button>
                </div>
            </form>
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

    document.querySelector('.id-form')?.addEventListener('submit', () => {
        try {
            localStorage.removeItem('minipbl_game_scores_v1');
            localStorage.removeItem('minipbl_game_done_v1');
            localStorage.removeItem('minipbl_game_reviews_v1');
        } catch (e) {}
    });

    if (window.typeOnboardingText) {
        window.typeOnboardingText(
            document.getElementById('idSubtitle'),
            'Isi data berikut untuk melanjutkan ke cerita.'
        );
    }
</script>
@endsection