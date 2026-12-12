<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Identitas Pengunjung — Oversharing Detective')</title>
    <link rel="stylesheet" href="{{ asset('css/game.css') }}">
</head>
<body>
<div id="game">
    <img id="bg" src="{{ asset('assets/latar/judul.png') }}" alt="">
    <canvas id="fx" width="240" height="135"></canvas>

    <div id="menus">
        <img id="shade" src="{{ asset('assets/monster/1_lidah_tinta.png') }}" alt="">
        <img id="hero" src="{{ asset('assets/tubuh/tudung.png') }}" alt="Naya">
    </div>

    <main class="screen">
        @yield('content')
    </main>
</div>

<script src="{{ asset('js/game-assets.js') }}"></script>
<script>
    window.initPixelFx('judul');
    window.initParallax();
</script>
</body>
</html>