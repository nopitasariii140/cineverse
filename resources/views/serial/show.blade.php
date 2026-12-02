@extends('layouts.app')
@section('title', $show['name'] ?? 'Detail Serial')
@section('content')
    <a href="{{ route('serial.index', $backQuery) }}" class="btn btn-outline-secondary mb-4">← Kembali ke pencarian</a>
    @if ($error)
        <div class="alert alert-warning" role="alert">{{ $error }}</div>
    @elseif ($show)
        <article class="detail-panel p-3 p-md-4 p-lg-5">
            <div class="row g-4 g-lg-5">
                <div class="col-md-4 col-lg-4">
                    <div class="detail-poster">
                        @if (!empty($show['image']['original']) || !empty($show['image']['medium']))
                            <img src="{{ $show['image']['original'] ?? $show['image']['medium'] }}" alt="Poster {{ $show['name'] }}" class="img-fluid rounded-3 w-100" onerror="this.hidden=true;this.nextElementSibling.hidden=false;">
                            <div class="poster-placeholder" hidden>Poster belum tersedia</div>
                        @else
                            <div class="poster-placeholder">Poster belum tersedia</div>
                        @endif
                    </div>
                </div>
                <div class="col-md-8 col-lg-8">
                    <p class="eyebrow mb-2">DETAIL SERIAL · TVMAZE</p>
                    <h1 class="display-5 fw-bold mb-3">{{ $show['name'] }}</h1>
                    <div class="d-flex gap-2 flex-wrap mb-4">
                        <span class="genre-tag rating-inline">★ {{ $show['rating']['average'] ?? 'Belum tersedia' }}</span>
                        @foreach (is_array($show['genres'] ?? null) ? $show['genres'] : [] as $tag)
                            @if (is_string($tag))<span class="genre-tag">{{ $tag }}</span>@endif
                        @endforeach
                    </div>
                    <dl class="row metadata g-2 mb-4">
                        <dt class="col-5 col-sm-4">Bahasa</dt><dd class="col-7 col-sm-8">{{ $show['language'] ?? '–' }}</dd>
                        <dt class="col-5 col-sm-4">Genre</dt><dd class="col-7 col-sm-8">{{ implode(', ', array_filter(is_array($show['genres'] ?? null) ? $show['genres'] : [], 'is_string')) ?: '–' }}</dd>
                        <dt class="col-5 col-sm-4">Status</dt><dd class="col-7 col-sm-8">{{ $show['status'] ?? '–' }}</dd>
                        <dt class="col-5 col-sm-4">Rating</dt><dd class="col-7 col-sm-8">{{ $show['rating']['average'] ?? '–' }}</dd>
                        <dt class="col-5 col-sm-4">Tayang perdana</dt><dd class="col-7 col-sm-8">{{ $show['premiered'] ?? '–' }}</dd>
                        <dt class="col-5 col-sm-4">ID TVmaze</dt><dd class="col-7 col-sm-8">{{ $show['id'] }}</dd>
                    </dl>
                    <h2 class="h4">Ringkasan</h2>
                    <p class="summary-text">{{ is_string($show['summary'] ?? null) ? strip_tags($show['summary']) : 'Ringkasan belum tersedia.' }}</p>
                    <a class="btn btn-accent mt-2" href="https://www.tvmaze.com/shows/{{ $show['id'] }}" target="_blank" rel="noopener noreferrer">Sumber data di TVmaze ↗</a>
                </div>
            </div>
        </article>
    @endif
@endsection
