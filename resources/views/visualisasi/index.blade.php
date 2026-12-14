@extends('layouts.app')

@section('title', 'Visualisasi')
@section('deskripsi', 'Visualisasi data Kota Pontianak dalam grafik batang, garis, dan donat.')

@section('content')

    <div class="bg-light border-bottom">
        <div class="container py-4">
            <h1 class="h3 mb-1 masuk">Visualisasi</h1>
            <p class="text-body-secondary mb-0 masuk" style="--urutan: 1">
                Pilih dataset, lalu lihat datanya dalam bentuk grafik.
            </p>
        </div>
    </div>

    <div class="container pt-4">

        @if ($apiGagal)

            <div class="alert alert-warning" role="alert">
                Data belum bisa diambil dari API. Pastikan server API sudah dijalankan
                di {{ config('satudata.api_url') }}.
            </div>

        @else

            <form action="{{ route('visualisasi') }}" method="GET" class="mb-3 masuk" style="--urutan: 2">
                <label for="dataset" class="form-label fw-semibold">Dataset</label>
                <select name="dataset" id="dataset" class="form-select" onchange="this.form.submit()">
                    @foreach ($dataset as $d)
                        <option value="{{ $d['slug'] }}" @selected($slug === $d['slug'])>{{ $d['title'] }}</option>
                    @endforeach
                </select>
                <noscript>
                    <button type="submit" class="btn btn-primary mt-2">Tampilkan</button>
                </noscript>
            </form>

            @if ($detail === null)

                <div class="alert alert-warning" role="alert">Dataset tidak ditemukan.</div>

            @elseif (count($tahun) == 0)

                <div class="alert alert-info" role="alert">Dataset ini belum memiliki data nilai.</div>

            @else

                <div class="row g-3 align-items-end mb-3 masuk" style="--urutan: 3">
                    <div class="col-sm-6 col-lg-4">
                        <label for="pilihTahun" class="form-label fw-semibold">Tahun</label>
                        <select id="pilihTahun" class="form-select">
                            <option value="semua">Semua tahun</option>
                            @foreach ($tahun as $th)
                                <option value="{{ $th }}">{{ $th }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 col-lg-8">
                        <span class="form-label fw-semibold d-block">Jenis grafik</span>
                        <div class="btn-group" role="group" aria-label="Jenis grafik">
                            <input type="radio" class="btn-check" name="jenis" id="jenisBatang" value="batang" checked>
                            <label class="btn btn-outline-primary" for="jenisBatang">
                                <i class="bi bi-bar-chart me-1"></i>Batang
                            </label>

                            <input type="radio" class="btn-check" name="jenis" id="jenisGaris" value="garis">
                            <label class="btn btn-outline-primary" for="jenisGaris">
                                <i class="bi bi-graph-up me-1"></i>Garis
                            </label>

                            <input type="radio" class="btn-check" name="jenis" id="jenisDonat" value="donat">
                            <label class="btn btn-outline-primary" for="jenisDonat">
                                <i class="bi bi-pie-chart me-1"></i>Donat
                            </label>
                        </div>
                    </div>
                </div>

                <div class="border rounded p-3 masuk" style="height: 400px; --urutan: 4">
                    <canvas id="grafikVisual" role="img"
                            aria-label="Grafik {{ $detail['title'] }}"></canvas>
                </div>

                <p class="mt-3 small text-body-secondary masuk" style="--urutan: 5">
                    Satuan: {{ $detail['unit'] }}.
                    Grafik donat hanya menampilkan satu tahun.
                    <a href="{{ route('dataset.show', $detail['slug']) }}">Lihat tabel data dan detail dataset</a>
                </p>

                @push('scripts')
                    <script src="{{ asset('vendor/chartjs/chart.umd.js') }}"></script>
                    <script>
                        const grafik = @json($grafik);
                        const satuan = @json($detail['unit']);

                        // tahun yang lebih baru memakai warna yang lebih gelap
                        const warnaTahun = ['#a9cfd3', '#5aa0a8', '#1f6f78', '#12343b'];
                        const warnaDonat = ['#12343b', '#1f6f78', '#5aa0a8', '#a9cfd3', '#e0a526', '#c98f14'];

                        const pilihTahun = document.getElementById('pilihTahun');
                        let grafikSekarang = null;

                        function gambar() {
                            const jenis = document.querySelector('input[name="jenis"]:checked').value;
                            let tahun = pilihTahun.value;

                            // grafik donat hanya bisa satu tahun, jadi dipakai tahun terbaru
                            if (jenis === 'donat' && tahun === 'semua') {
                                tahun = grafik.datasets[grafik.datasets.length - 1].label;
                                pilihTahun.value = tahun;
                            }

                            const terpilih = grafik.datasets.filter(function (d) {
                                return tahun === 'semua' || d.label === tahun;
                            });

                            let tipe;
                            let data;
                            let opsi;

                            if (jenis === 'donat') {
                                tipe = 'doughnut';
                                data = {
                                    labels: grafik.labels,
                                    datasets: [{
                                        data: terpilih[0].data,
                                        backgroundColor: warnaDonat,
                                        borderColor: '#fff',
                                        borderWidth: 2
                                    }]
                                };
                                opsi = {
                                    maintainAspectRatio: false,
                                    cutout: '55%',
                                    plugins: { legend: { position: 'right' } }
                                };
                            } else {
                                tipe = (jenis === 'garis') ? 'line' : 'bar';
                                data = {
                                    labels: grafik.labels,
                                    datasets: terpilih.map(function (d) {
                                        const warna = warnaTahun[grafik.datasets.indexOf(d) % warnaTahun.length];
                                        return {
                                            label: d.label,
                                            data: d.data,
                                            backgroundColor: warna,
                                            borderColor: warna,
                                            tension: 0.3,
                                            pointRadius: 4
                                        };
                                    })
                                };
                                opsi = {
                                    maintainAspectRatio: false,
                                    scales: {
                                        y: {
                                            beginAtZero: true,
                                            grace: '10%',
                                            title: { display: true, text: satuan }
                                        }
                                    }
                                };
                            }

                            if (grafikSekarang) {
                                grafikSekarang.destroy();
                            }
                            grafikSekarang = new Chart(document.getElementById('grafikVisual'), {
                                type: tipe,
                                data: data,
                                options: opsi
                            });
                        }

                        pilihTahun.addEventListener('change', gambar);
                        document.querySelectorAll('input[name="jenis"]').forEach(function (radio) {
                            radio.addEventListener('change', gambar);
                        });
                        gambar();
                    </script>
                @endpush

            @endif

        @endif

    </div>

@endsection
