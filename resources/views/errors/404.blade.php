@extends('layouts.app')

@section('title', 'Halaman tidak ditemukan')

@section('content')
    <div class="container py-5 text-center">
        <p class="display-1 fw-bold text-primary mb-0 masuk">404</p>
        <h1 class="h3 masuk" style="--urutan: 1">Halaman tidak ditemukan</h1>
        <p class="text-body-secondary masuk" style="--urutan: 2">
            Alamat yang dibuka tidak ada atau sudah dipindahkan.
        </p>
        <div class="d-flex justify-content-center gap-2 masuk" style="--urutan: 3">
            <a href="{{ route('beranda') }}" class="btn btn-primary">Ke beranda</a>
            <a href="{{ route('dataset.index') }}" class="btn btn-outline-primary">Lihat dataset</a>
        </div>
    </div>
@endsection
