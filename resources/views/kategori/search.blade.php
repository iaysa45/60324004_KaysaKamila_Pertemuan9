@extends('layouts.app')

@section('title', 'Hasil Pencarian — ' . $keyword)

@section('page-title', 'Hasil Pencarian')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('kategori.index') }}">Kategori</a></li>
    <li class="breadcrumb-item active">Cari: "{{ $keyword }}"</li>
@endsection

@push('styles')
<style>
    .highlight {
        background: #fef9c3;
        color: #78350f;
        padding: 0 3px;
        border-radius: 3px;
        font-weight: 700;
    }
    .result-card {
        border: 1px solid var(--clr-border);
        border-radius: 14px;
        background: #fff;
        padding: 1.3rem 1.5rem;
        transition: transform .2s, box-shadow .2s;
    }
    .result-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(26,60,94,.1);
    }
    .result-badge {
        font-size: .75rem; font-weight: 600;
        background: #eff6ff; color: var(--clr-primary);
        border: 1px solid #bfdbfe;
        padding: 3px 10px; border-radius: 20px;
    }
    .empty-state { text-align: center; padding: 4rem 0; }
    .empty-state i { font-size: 4rem; color: #d1d5db; }
    .empty-state h4 { color: #6b7280; margin: 1rem 0 .5rem; }
</style>
@endpush

@section('content')

{{-- ── Search Bar ── --}}
<div class="mb-4">
    <form id="searchForm" style="display:flex;gap:.5rem;max-width:420px">
        <input type="text" id="kwInput" class="form-control"
               placeholder="Cari kategori…" value="{{ $keyword }}">
        <button type="submit" class="btn btn-primary-custom px-4">
            <i class="bi bi-search"></i>
        </button>
    </form>
</div>

{{-- ── Result Count ── --}}
<div class="mb-3">
    @if (count($hasil) > 0)
        <p class="text-muted mb-0">
            Ditemukan <strong>{{ count($hasil) }}</strong> kategori untuk kata kunci
            <span class="highlight">{{ $keyword }}</span>
        </p>
    @endif
</div>

{{-- ── Results ── --}}
@if (count($hasil) > 0)
    <div class="row g-3">
        @foreach ($hasil as $kategori)
        <div class="col-md-6">
            <div class="result-card">
                <div class="d-flex align-items-start justify-content-between gap-3">
                    <div>
                        <h6 class="fw-bold mb-1" style="font-family:var(--font-display);color:var(--clr-primary);font-size:1.05rem">
                            {!! preg_replace('/(' . preg_quote($keyword, '/') . ')/i', '<span class="highlight">$1</span>', htmlspecialchars($kategori['nama'])) !!}
                        </h6>
                        <p class="text-muted small mb-2">
                            {!! preg_replace('/(' . preg_quote($keyword, '/') . ')/i', '<span class="highlight">$1</span>', htmlspecialchars($kategori['deskripsi'])) !!}
                        </p>
                        <span class="result-badge"><i class="bi bi-book me-1"></i>{{ $kategori['jumlah_buku'] }} Buku</span>
                    </div>
                    <a href="{{ route('kategori.show', $kategori['id']) }}"
                       class="btn btn-sm btn-primary-custom rounded-pill px-3 flex-shrink-0">
                        Detail <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

@else
    {{-- ── Empty State ── --}}
    <div class="empty-state">
        <i class="bi bi-search"></i>
        <h4>Kategori tidak ditemukan</h4>
        <p class="text-muted">Tidak ada kategori yang cocok dengan "<strong>{{ $keyword }}</strong>"</p>
        <a href="{{ route('kategori.index') }}" class="btn btn-primary-custom mt-2">
            <i class="bi bi-arrow-left me-2"></i>Lihat Semua Kategori
        </a>
    </div>
@endif

@endsection

@push('scripts')
<script>
    document.getElementById('searchForm').addEventListener('submit', function (e) {
        e.preventDefault();
        const kw = document.getElementById('kwInput').value.trim();
        if (kw) {
            window.location.href = '/kategori/search/' + encodeURIComponent(kw);
        } else {
            window.location.href = '/kategori';
        }
    });
</script>
@endpush
