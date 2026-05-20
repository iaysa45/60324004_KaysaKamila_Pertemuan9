@extends('layouts.app')

@section('title', 'Kategori Buku')

@section('page-title', 'Kategori Buku')

@section('breadcrumb')
    <li class="breadcrumb-item active">Kategori</li>
@endsection

@push('styles')
<style>
    .kategori-card {
        border: 1px solid var(--clr-border);
        border-radius: 14px;
        background: #fff;
        padding: 1.5rem;
        height: 100%;
        transition: transform .2s, box-shadow .2s;
        position: relative;
        overflow: hidden;
    }
    .kategori-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 28px rgba(26,60,94,.12);
    }
    .kategori-card::before {
        content: '';
        position: absolute; top: 0; left: 0; right: 0; height: 4px;
        background: linear-gradient(90deg, var(--clr-primary), var(--clr-accent));
    }
    .cat-icon {
        width: 56px; height: 56px; border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.5rem; margin-bottom: .9rem;
    }
    .cat-name {
        font-family: var(--font-display);
        font-size: 1.15rem;
        color: var(--clr-primary);
        margin-bottom: .3rem;
    }
    .cat-desc { font-size: .85rem; color: #6b7280; margin-bottom: .9rem; }
    .cat-count {
        font-size: .8rem; font-weight: 600;
        color: var(--clr-primary);
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        padding: 3px 10px; border-radius: 20px;
        display: inline-block;
    }

    /* Icon color schemes */
    .ic-blue   { background:#dbeafe; color:#1d4ed8; }
    .ic-green  { background:#d1fae5; color:#065f46; }
    .ic-purple { background:#ede9fe; color:#5b21b6; }
    .ic-orange { background:#ffedd5; color:#9a3412; }
    .ic-rose   { background:#ffe4e6; color:#9f1239; }

    .search-row { margin-bottom: 1.5rem; }
    .search-row form { display: flex; gap: .5rem; max-width: 400px; }
</style>
@endpush

@section('content')

{{-- ── Search Bar ── --}}
<div class="search-row">
    <form action="{{ route('kategori.search', '') }}" method="GET" id="searchForm">
        <input type="text" name="keyword" id="kwInput" class="form-control"
               placeholder="Cari kategori buku…" value="{{ request('keyword') }}">
        <button type="submit" class="btn btn-primary-custom px-4">
            <i class="bi bi-search"></i>
        </button>
    </form>
</div>

{{-- ── Cards Grid ── --}}
@php
    $icons = [
        ['class' => 'ic-blue',   'icon' => 'bi-code-slash'],
        ['class' => 'ic-green',  'icon' => 'bi-heart-pulse'],
        ['class' => 'ic-purple', 'icon' => 'bi-lightbulb'],
        ['class' => 'ic-orange', 'icon' => 'bi-briefcase'],
        ['class' => 'ic-rose',   'icon' => 'bi-palette'],
    ];
@endphp

<div class="row g-4">
    @foreach ($kategori_list as $i => $kategori)
    @php $style = $icons[$i % count($icons)]; @endphp
    <div class="col-md-6 col-lg-4">
        <div class="kategori-card">
            <div class="cat-icon {{ $style['class'] }}">
                <i class="bi {{ $style['icon'] }}"></i>
            </div>
            <div class="cat-name">{{ $kategori['nama'] }}</div>
            <p class="cat-desc">{{ $kategori['deskripsi'] }}</p>
            <div class="d-flex align-items-center justify-content-between mt-auto">
                <span class="cat-count"><i class="bi bi-book me-1"></i>{{ $kategori['jumlah_buku'] }} Buku</span>
                <a href="{{ route('kategori.show', $kategori['id']) }}"
                   class="btn btn-sm btn-primary-custom rounded-pill px-3">
                    Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>

@endsection

@push('scripts')
<script>
    // Redirect search form to named route correctly
    document.getElementById('searchForm').addEventListener('submit', function (e) {
        e.preventDefault();
        const kw = document.getElementById('kwInput').value.trim();
        if (kw) {
            window.location.href = '/kategori/search/' + encodeURIComponent(kw);
        }
    });
</script>
@endpush
