@extends('layouts.app')
@section('title', 'Halaman Tidak Ditemukan')
@section('content')
    <section class="empty-state text-center py-5 px-3">
        <p class="display-1 accent fw-bold mb-0">404</p>
        <h1 class="h3">Halaman atau serial tidak ditemukan</h1>
        <p class="text-secondary">Periksa alamat atau cari judul serial lainnya.</p>
        <a class="btn btn-accent mt-2" href="{{ route('serial.index') }}">Kembali ke beranda</a>
    </section>
@endsection
