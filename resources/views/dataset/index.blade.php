@extends('layouts.app')

@section('title', 'Dataset')
@section('deskripsi', 'Daftar dataset Kota Pontianak. Cari dan saring berdasarkan tema atau perangkat daerah.')

@section('content')

    <div class="bg-light border-bottom">
        <div class="container py-4">
            <h1 class="h3 mb-1 masuk">Dataset</h1>
            <p class="text-body-secondary mb-0 masuk" style="--urutan: 1">Cari dataset, lalu saring berdasarkan tema atau perangkat daerah.</p>
        </div>
    </div>

    <div class="container pt-4">

        @if ($apiGagal)
            <div class="alert alert-warning" role="alert">
                Data belum bisa diambil dari API. Pastikan server API sudah dijalankan
                di {{ config('satudata.api_url') }}.
            </div>
        @endif

        <form action="{{ route('dataset.index') }}" method="GET" class="row g-2 mb-3 masuk" style="--urutan: 2" role="search">
            <div class="col-lg-5">
                <label for="search" class="visually-hidden">Kata kunci</label>
                <input type="search" name="search" id="search" class="form-control"
                       value="{{ $filter['search'] ?? '' }}" placeholder="Cari judul atau deskripsi dataset">
            </div>
            <div class="col-sm-6 col-lg-3">
                <label for="theme" class="visually-hidden">Tema</label>
                <select name="theme" id="theme" class="form-select">
                    <option value="">Semua tema</option>
                    @foreach ($tema as $t)
                        <option value="{{ $t['slug'] }}" @selected(($filter['theme'] ?? '') === $t['slug'])>
                            {{ $t['name'] }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-lg-3">
                <label for="opd" class="visually-hidden">Perangkat daerah</label>
                <select name="opd" id="opd" class="form-select">
                    <option value="">Semua perangkat daerah</option>
                    @foreach ($opd as $o)
                        <option value="{{ $o['slug'] }}" @selected(($filter['opd'] ?? '') === $o['slug'])>
                            {{ $o['name'] }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-1 d-grid">
                <button type="submit" class="btn btn-primary">Cari</button>
            </div>
        </form>

        @if (count($filter) > 0)
            <p class="mb-3">
                <a href="{{ route('dataset.index') }}"><i class="bi bi-x-circle me-1"></i>Hapus semua filter</a>
            </p>
        @endif

        @if ($meta && $meta['total'] > 0)
            <p class="text-body-secondary">
                Menampilkan {{ $meta['from'] }}&ndash;{{ $meta['to'] }} dari {{ $meta['total'] }} dataset
            </p>
        @endif

        <div class="list-group">
            @forelse ($dataset as $d)
                <a href="{{ route('dataset.show', $d['slug']) }}"
                   class="list-group-item list-group-item-action item-dataset py-3 masuk"
                   style="--tunda: 250ms; --urutan: {{ $loop->index }}">
                    <span class="d-block fw-semibold">{{ $d['title'] }}</span>
                    <span class="d-block small text-body-secondary">
                        {{ $d['opd']['name'] }} &middot; {{ $d['theme']['name'] }} &middot; {{ $d['release_year'] }}
                    </span>
                    <span class="d-block small mt-1">{{ Str::limit($d['description'], 120) }}</span>
                </a>
            @empty
                <div class="list-group-item py-4 text-center text-body-secondary">
                    Tidak ada dataset yang cocok.
                </div>
            @endforelse
        </div>

        @if ($meta && $meta['last_page'] > 1)
            <nav class="mt-4" aria-label="Halaman dataset">
                <ul class="pagination justify-content-center">
                    <li class="page-item {{ $meta['current_page'] <= 1 ? 'disabled' : '' }}">
                        <a class="page-link"
                           href="{{ route('dataset.index', array_merge(request()->query(), ['page' => $meta['current_page'] - 1])) }}">Sebelumnya</a>
                    </li>
                    @for ($i = 1; $i <= $meta['last_page']; $i++)
                        <li class="page-item {{ $i == $meta['current_page'] ? 'active' : '' }}">
                            <a class="page-link"
                               href="{{ route('dataset.index', array_merge(request()->query(), ['page' => $i])) }}">{{ $i }}</a>
                        </li>
                    @endfor
                    <li class="page-item {{ $meta['current_page'] >= $meta['last_page'] ? 'disabled' : '' }}">
                        <a class="page-link"
                           href="{{ route('dataset.index', array_merge(request()->query(), ['page' => $meta['current_page'] + 1])) }}">Berikutnya</a>
                    </li>
                </ul>
            </nav>
        @endif

    </div>

@endsection
