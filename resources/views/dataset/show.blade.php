@extends('layouts.app')

@section('title', $dataset['title'] ?? 'Dataset tidak ditemukan')
@section('deskripsi', $dataset['description'] ?? 'Dataset tidak ditemukan.')

@section('content')
    <div class="container pt-4">

        @if ($dataset === null)

            <div class="alert alert-warning" role="alert">
                Dataset tidak ditemukan, atau server API belum dijalankan.
            </div>
            <a href="{{ route('dataset.index') }}" class="btn btn-primary">Kembali ke daftar dataset</a>

        @else

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('dataset.index') }}">Dataset</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $dataset['title'] }}</li>
                </ol>
            </nav>

            <h1 class="h3 masuk">{{ $dataset['title'] }}</h1>
            <p class="mb-2 masuk" style="--urutan: 1">
                <a href="{{ route('dataset.index', ['theme' => $dataset['theme']['slug']]) }}"
                   class="badge text-bg-primary text-decoration-none">{{ $dataset['theme']['name'] }}</a>
                <a href="{{ route('dataset.index', ['opd' => $dataset['opd']['slug']]) }}"
                   class="badge text-bg-secondary text-decoration-none">{{ $dataset['opd']['name'] }}</a>
            </p>
            <p class="mb-4 masuk" style="--urutan: 2">{{ $dataset['description'] }}</p>

            <div class="row g-4">

                <div class="col-lg-8">
                    @if (count($baris) > 0)
                        <h2 class="h5">Grafik</h2>
                        <div class="border rounded p-3 mb-4 masuk" style="height: 340px; --urutan: 3">
                            <canvas id="grafikDataset" role="img"
                                    aria-label="Grafik batang {{ $dataset['title'] }} per tahun"></canvas>
                        </div>

                        <h2 class="h5">Tabel data ({{ $dataset['unit'] }})</h2>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th scope="col">Wilayah</th>
                                        @foreach ($tahun as $th)
                                            <th scope="col" class="text-end">{{ $th }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($baris as $wilayah => $data)
                                        <tr class="masuk" style="--tunda: 600ms; --urutan: {{ $loop->index }}">
                                            <th scope="row" class="fw-normal">{{ $wilayah }}</th>
                                            @foreach ($tahun as $th)
                                                <td class="text-end">{{ $data[$th] ?? '-' }}</td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info">Dataset ini belum memiliki data nilai.</div>
                    @endif
                </div>

                <div class="col-lg-4">
                    <div class="border rounded p-3 masuk-kanan" style="--tunda: 300ms">
                        <h2 class="h5">Informasi dataset</h2>
                        <dl class="small mb-3">
                            <dt>Satuan</dt>
                            <dd>{{ $dataset['unit'] }}</dd>
                            <dt>Cakupan</dt>
                            <dd>{{ $dataset['coverage'] }}</dd>
                            <dt>Pembaruan</dt>
                            <dd>{{ $dataset['update_frequency'] }}</dd>
                            <dt>Tahun rilis</dt>
                            <dd>{{ $dataset['release_year'] }}</dd>
                            <dt>Wali data</dt>
                            <dd class="mb-0">{{ $dataset['data_custodian'] }}</dd>
                        </dl>
                        <a href="{{ $urlCsv }}" class="btn btn-primary w-100">
                            <i class="bi bi-download me-1"></i> Unduh CSV
                        </a>
                    </div>
                </div>

            </div>

            @if (count($baris) > 0)
                @push('scripts')
                    <script src="{{ asset('vendor/chartjs/chart.umd.js') }}"></script>
                    <script>
                        const grafik = @json($grafik);
                        // tahun yang lebih baru memakai warna yang lebih gelap
                        const warna = ['#a9cfd3', '#5aa0a8', '#1f6f78', '#12343b'];

                        new Chart(document.getElementById('grafikDataset'), {
                            type: 'bar',
                            data: {
                                labels: grafik.labels,
                                datasets: grafik.datasets.map(function (d, i) {
                                    return {
                                        label: d.label,
                                        data: d.data,
                                        backgroundColor: warna[i % warna.length]
                                    };
                                })
                            },
                            options: {
                                maintainAspectRatio: false,
                                // batang tumbuh dari bawah satu per satu
                                animation: {
                                    duration: 900,
                                    easing: 'easeOutQuart',
                                    delay: function (konteks) {
                                        if (konteks.type === 'data' && konteks.mode === 'default') {
                                            return konteks.dataIndex * 90 + konteks.datasetIndex * 50;
                                        }
                                        return 0;
                                    }
                                },
                                scales: {
                                    y: {
                                        beginAtZero: true,
                                        grace: '10%',
                                        title: { display: true, text: @json($dataset['unit']) }
                                    }
                                }
                            }
                        });
                    </script>
                @endpush
            @endif

        @endif

    </div>
@endsection
