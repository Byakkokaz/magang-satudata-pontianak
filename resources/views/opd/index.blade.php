@extends('layouts.app')

@section('title', 'Perangkat Daerah')
@section('deskripsi', 'Daftar perangkat daerah Kota Pontianak beserta jumlah dataset yang dikelolanya.')

@section('content')

    <div class="bg-light border-bottom">
        <div class="container py-4">
            <h1 class="h3 mb-1 masuk">Perangkat Daerah</h1>
            <p class="text-body-secondary mb-0 masuk" style="--urutan: 1">
                Pilih perangkat daerah untuk melihat dataset yang dikelolanya.
            </p>
        </div>
    </div>

    <div class="container pt-4">

        @if ($apiGagal)
            <div class="alert alert-warning" role="alert">
                Data belum bisa diambil dari API. Pastikan server API sudah dijalankan
                di {{ config('satudata.api_url') }}.
            </div>
        @endif

        <div class="row g-3">
            @foreach ($opd as $o)
                <div class="col-md-6 col-lg-4 reveal" style="--urutan: {{ $loop->index }}">
                    <a href="{{ route('dataset.index', ['opd' => $o['slug']]) }}"
                       class="d-block h-100 p-3 border rounded text-decoration-none kartu-tema">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <i class="bi bi-building fs-3 text-primary"></i>
                            <span class="badge text-bg-secondary">{{ $o['short_name'] }}</span>
                        </div>
                        <span class="d-block fw-semibold text-body">{{ $o['name'] }}</span>
                        <span class="small text-body-secondary">{{ $o['datasets_count'] }} dataset</span>
                    </a>
                </div>
            @endforeach
        </div>

    </div>

@endsection
