@extends('layouts.onboarding')

@section('title', 'Pilih Kategori — Oversharing Detective')

@section('content')
    <section class="box card onboarding-card">
        <p class="muted">Sebelum memasuki labirin</p>
        <h1 style="font-size:clamp(28px,5vw,48px)">Siapa kamu?</h1>
        <p class="muted">Pilih kategori pengunjung untuk melanjutkan.</p>

        <div class="category-grid">
            @foreach ($categories as $value => $label)
                <a class="category-option" href="{{ route('onboarding.form', $value) }}">
                    <strong>{{ $label }}</strong>
                    <span class="muted">Pilih untuk mengisi identitas</span>
                </a>
            @endforeach
        </div>

        <a class="btn" href="{{ route('welcome') }}">Kembali ke menu</a>
    </section>
@endsection