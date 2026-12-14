<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') | Satu Data Kota Pontianak</title>
    <meta name="description" content="@yield('deskripsi', 'Portal data terbuka Pemerintah Kota Pontianak. Telusuri dataset dari perangkat daerah berdasarkan tema dan tahun.')">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Satu Data Kota Pontianak">
    <meta property="og:title" content="@yield('title', 'Beranda') | Satu Data Kota Pontianak">
    <meta property="og:description" content="@yield('deskripsi', 'Portal data terbuka Pemerintah Kota Pontianak. Telusuri dataset dari perangkat daerah berdasarkan tema dan tahun.')">
    <meta property="og:url" content="{{ url()->current() }}">

    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/satudata.css') }}" rel="stylesheet">

    <script>
        // "js" dipakai CSS untuk tahu bahwa animasi scroll boleh dijalankan
        document.documentElement.classList.add('js');
        window.addEventListener('load', function () {
            // kalau satudata.js gagal dimuat, elemen jangan dibiarkan tersembunyi
            if (!window.satudataSiap) {
                document.documentElement.classList.remove('js');
            }
        });
    </script>
    @stack('styles')
</head>
<body class="bg-white">

    <a href="#konten" class="lewati-konten btn btn-light">Lewati ke konten</a>

    @include('layouts.partials.navbar')

    <main id="konten">
        @yield('content')
    </main>

    @include('layouts.partials.footer')

    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/satudata.js') }}"></script>
    @stack('scripts')
</body>
</html>
