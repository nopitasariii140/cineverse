@extends('layouts.app')
@section('title', 'Jelajahi Serial')
@section('content')
    <section class="hero mb-4 mb-lg-5">
        <div class="hero-content">
            <p class="eyebrow mb-3"><span class="live-dot"></span> KATALOG SERIAL TV</p>
            <h1 class="display-5 fw-bold mb-3">Temukan cerita<br> <span class="accent">favoritmu.</span></h1>
            <p class="hero-copy mb-4">Jelajahi dunia serial televisi, dari komedi hingga misteri. Cari judul dan kenali ceritanya dalam satu tempat.</p>
            <form method="GET" action="{{ route('serial.index') }}" class="search-form">
                <label for="q" class="form-label small fw-semibold">Judul serial</label>
                <div class="input-group input-group-lg">
                    <input id="q" name="q" type="text" value="{{ $query }}" maxlength="60" class="form-control @error('q') is-invalid @enderror" placeholder="Contoh: The Office" @error('q') aria-describedby="q-error" aria-invalid="true" @enderror>
                    <button type="submit" class="btn btn-accent px-3 px-md-4">Cari</button>
                </div>
                @error('q') <p class="text-danger small mt-2 mb-0" id="q-error">{{ $message }}</p> @enderror
                <div class="small text-secondary mt-3">Minimal 2 karakter · Didukung oleh TVmaze API</div>
            </form>
        </div>
        <div class="hero-art" aria-hidden="true"><div class="orbit orbit-one"></div><div class="orbit orbit-two"></div><div class="art-tile tile-one">TV</div><div class="art-tile tile-two">▶</div><div class="art-tile tile-three">✦</div></div>
    </section>

    @if ($errors->any())
        @error('genre') <div class="alert alert-danger" role="alert">{{ $message }}</div> @enderror
    @elseif ($error)
        <div class="alert alert-warning" role="alert"><strong>Permintaan belum berhasil.</strong> {{ $error }}</div>
    @elseif ($query === '')
        <section class="empty-state text-center py-5 px-3">
            <span class="empty-icon" aria-hidden="true">⌕</span>
            <h2 class="h4 mt-3">Mulai petualanganmu</h2>
            <p class="text-secondary mb-4">Masukkan judul serial atau coba salah satu pencarian berikut.</p>
            <div class="d-flex justify-content-center gap-2 flex-wrap">
                @foreach (['The Office', 'Friends', 'Sherlock', 'Stranger Things'] as $example)
                    <a class="btn btn-outline-secondary rounded-pill" href="{{ route('serial.index', ['q' => $example]) }}">{{ $example }}</a>
                @endforeach
            </div>
        </section>
    @else
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
            <div>
                <p class="eyebrow mb-1">HASIL PENCARIAN</p>
                <h2 class="h3 mb-1">“{{ $query }}”</h2>
                <p class="text-secondary mb-0">{{ count($results) }} dari {{ $total }} serial ditampilkan.</p>
            </div>
            @if ($total > 0)
                <form method="GET" action="{{ route('serial.index') }}" class="filter-form d-flex gap-2 align-items-end">
                    <input type="hidden" name="q" value="{{ $query }}">
                    <div class="flex-grow-1">
                        <label for="genre" class="form-label small">Filter genre</label>
                        <select id="genre" name="genre" class="form-select">
                            <option value="">Semua genre</option>
                            @foreach ($genres as $option)
                                <option value="{{ $option }}" @selected($genre === $option)>{{ $option }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="btn btn-outline-light" type="submit">Terapkan</button>
                    @if ($genre !== '')<a class="btn btn-outline-secondary" href="{{ route('serial.index', ['q' => $query]) }}">Reset</a>@endif
                </form>
            @endif
        </div>
        <div class="row g-3 g-lg-4">
            @forelse ($results as $show)
                <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                    <article class="card series-card h-100">
                        <div class="poster-wrap">
                            @if (!empty($show['image']['medium']))
                                <img src="{{ $show['image']['medium'] }}" alt="Poster {{ $show['name'] }}" class="card-img-top poster" loading="lazy" onerror="this.hidden=true;this.nextElementSibling.hidden=false;">
                                <div class="poster-placeholder" hidden>Poster belum tersedia</div>
                            @else
                                <div class="poster-placeholder">Poster belum tersedia</div>
                            @endif
                            <span class="rating-pill">★ {{ $show['rating']['average'] ?? '–' }}</span>
                        </div>
                        <div class="card-body d-flex flex-column p-3 p-lg-4">
                            <h3 class="h5 fw-semibold mb-2">{{ $show['name'] }}</h3>
                            <p class="small text-secondary mb-3">{{ $show['language'] ?? 'Bahasa belum tersedia' }} · {{ $show['status'] ?? '–' }}</p>
                            <div class="d-flex flex-wrap gap-1 mb-3">
                                @foreach (array_slice(is_array($show['genres'] ?? null) ? $show['genres'] : [], 0, 3) as $tag)
                                    @if (is_string($tag))<span class="genre-tag">{{ $tag }}</span>@endif
                                @endforeach
                            </div>
                            <a href="{{ route('serial.show', ['id' => $show['id'], 'q' => $query, 'genre' => $genre]) }}" class="btn btn-outline-accent mt-auto">Lihat detail <span aria-hidden="true">→</span></a>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state text-center py-5 px-3">
                        <h3 class="h4">Serial tidak ditemukan</h3>
                        <p class="text-secondary mb-0">{{ $total > 0 ? 'Tidak ada hasil yang cocok dengan filter genre.' : 'Coba kata kunci lain atau periksa ejaan judul.' }}</p>
                        @if ($total > 0)<a class="btn btn-outline-accent mt-3" href="{{ route('serial.index', ['q' => $query]) }}">Hapus filter</a>@endif
                    </div>
                </div>
            @endforelse
        </div>
    @endif
@endsection
