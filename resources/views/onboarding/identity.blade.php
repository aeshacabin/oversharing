@extends('layouts.onboarding')

@section('title', 'Identitas ' . $categoryLabel . ' — Oversharing Detective')

@section('content')
    <section class="box card onboarding-card">
        <p class="muted">Kategori pengunjung</p>
        <h2>Identitas {{ $categoryLabel }}</h2>
        <p class="muted">Isi data berikut untuk melanjutkan ke cerita.</p>

        <form class="identity-form" method="POST" action="{{ route('onboarding.store') }}">
            @csrf
            <input type="hidden" name="category" value="{{ $category }}">

            <label for="name">
                <span>Nama lengkap</span>
                <input id="name" name="name" type="text" value="{{ old('name') }}" maxlength="150" required autocomplete="name">
                @error('name')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </label>

            @if ($category === 'mahasiswa')
                <label for="jurusan">
                    <span>Jurusan</span>
                    <input id="jurusan" name="jurusan" type="text" value="{{ old('jurusan') }}" maxlength="150" required>
                    @error('jurusan')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </label>

                <label for="program_studi">
                    <span>Program Studi</span>
                    <input id="program_studi" name="program_studi" type="text" value="{{ old('program_studi') }}" maxlength="150" required>
                    @error('program_studi')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </label>
            @endif

            @error('category')
                <p class="form-error">Kategori tidak valid. Silakan pilih ulang.</p>
            @enderror

            <div class="row">
                <a class="btn" href="{{ route('onboarding.category') }}">Ganti kategori</a>
                <button class="main" type="submit">Lanjut ke labirin</button>
            </div>
        </form>
    </section>

    <script>
        document.querySelector('.identity-form')?.addEventListener('submit', () => {
            try {
                localStorage.removeItem('minipbl_game_scores_v1');
                localStorage.removeItem('minipbl_game_done_v1');
                localStorage.removeItem('minipbl_game_reviews_v1');
            } catch (e) {}
        });
    </script>
@endsection