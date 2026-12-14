@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

    {{-- Bagian atas: pencarian dataset --}}
    <section class="hero py-5">
        <div class="container py-lg-4">
            <div class="col-lg-8">
                <h1 class="display-6 fw-semibold mb-2">Cari data Kota Pontianak</h1>
                <p class="teks-pendukung mb-4">
                    Telusuri dataset dari perangkat daerah berdasarkan tema dan tahun.
                </p>

                {{-- Aksi form diarahkan ke halaman Dataset setelah halamannya dibuat --}}
                <form action="#" method="GET" role="search">
                    <label for="kataKunci" class="visually-hidden">Kata kunci dataset</label>
                    <div class="input-group input-group-lg">
                        <input type="search" name="q" id="kataKunci" class="form-control"
                               placeholder="Contoh: jumlah penduduk">
                        <button type="submit" class="btn btn-aksen">
                            <i class="bi bi-search me-1"></i> Cari
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    @if ($apiGagal)
        <div class="container pt-4">
            <div class="alert alert-warning mb-0" role="alert">
                Data belum bisa diambil dari API. Pastikan server API sudah dijalankan
                di {{ config('satudata.api_url') }}.
            </div>
        </div>
    @endif

    {{-- Ringkasan jumlah data --}}
    <section class="border-bottom">
        <div class="container py-3">
            <dl class="row text-center mb-0">
                <div class="col-4">
                    <dt class="fw-normal text-body-secondary">Dataset</dt>
                    <dd class="fs-4 fw-semibold mb-0">{{ $jumlahDataset }}</dd>
                </div>
                <div class="col-4">
                    <dt class="fw-normal text-body-secondary">Perangkat daerah</dt>
                    <dd class="fs-4 fw-semibold mb-0">{{ $jumlahOpd }}</dd>
                </div>
                <div class="col-4">
                    <dt class="fw-normal text-body-secondary">Tema</dt>
                    <dd class="fs-4 fw-semibold mb-0">{{ $jumlahTema }}</dd>
                </div>
            </dl>
        </div>
    </section>

    <div class="container">

        {{-- Daftar tema --}}
        <section class="pt-5">
            <h2 class="h4 mb-3">Jelajahi berdasarkan tema</h2>
            <div class="row g-3">
                @foreach ($tema as $t)
                    <div class="col-sm-6 col-lg-4">
                        <a href="#" class="d-flex align-items-center gap-3 p-3 border rounded text-decoration-none item-dataset">
                            <i class="bi {{ $ikonTema[$t['slug']] ?? 'bi-folder' }} fs-3 text-primary"></i>
                            <span>
                                <span class="d-block fw-semibold text-body">{{ $t['name'] }}</span>
                                <span class="small text-body-secondary">{{ $t['datasets_count'] }} dataset</span>
                            </span>
                        </a>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Daftar dataset --}}
        <section class="pt-5">
            <div class="d-flex justify-content-between align-items-end mb-3">
                <h2 class="h4 mb-0">Daftar dataset</h2>
                <a href="#">Lihat semua dataset</a>
            </div>

            <div class="list-group">
                @foreach ($dataset as $d)
                    <a href="#" class="list-group-item list-group-item-action item-dataset py-3">
                        <span class="d-block fw-semibold">{{ $d['title'] }}</span>
                        <span class="small text-body-secondary">
                            {{ $d['opd']['name'] }} &middot; {{ $d['theme']['name'] }} &middot; {{ $d['release_year'] }}
                        </span>
                    </a>
                @endforeach
            </div>
        </section>

    </div>

@endsection
