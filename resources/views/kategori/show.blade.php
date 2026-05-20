@extends('layouts.app')

@section('title', 'Kategori — ' . $kategori['nama'])

@section('page-title', $kategori['nama'])

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('kategori.index') }}">Kategori</a></li>
    <li class="breadcrumb-item active">{{ $kategori['nama'] }}</li>
@endsection

@push('styles')
<style>
    .info-pill {
        display: inline-flex; align-items: center; gap: 6px;
        background: #eff6ff; color: var(--clr-primary);
        border: 1px solid #bfdbfe;
        border-radius: 20px; padding: 4px 14px;
        font-size: .83rem; font-weight: 600;
    }
    .buku-table td { vertical-align: middle; }
    .buku-table .buku-cover {
        width: 38px; height: 50px; border-radius: 4px;
        background: linear-gradient(135deg, var(--clr-primary), #2a5f96);
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-size: .7rem; font-weight: 700;
        text-align: center; line-height: 1.1;
    }
    .stok-badge { font-size: .75rem; padding: 3px 10px; border-radius: 12px; font-weight: 600; }
    .stok-ok    { background: #d1fae5; color: #065f46; }
    .stok-low   { background: #fef3c7; color: #92400e; }
    .stok-empty { background: #fee2e2; color: #991b1b; }
</style>
@endpush

@section('content')
<div class="row g-4">

    {{-- ── Info Kategori ── --}}
    <div class="col-lg-4">
        <div class="card shadow-sm mb-3">
            <div class="card-header"><i class="bi bi-tag me-2"></i>Informasi Kategori</div>
            <div class="card-body">
                <h5 class="fw-bold mb-1" style="font-family:var(--font-display);color:var(--clr-primary)">
                    {{ $kategori['nama'] }}
                </h5>
                <p class="text-muted small mb-3">{{ $kategori['deskripsi'] }}</p>
                <div class="d-flex flex-wrap gap-2">
                    <span class="info-pill">
                        <i class="bi bi-book"></i>{{ $kategori['jumlah_buku'] }} Buku
                    </span>
                    <span class="info-pill">
                        <i class="bi bi-hash"></i>ID: {{ $kategori['id'] }}
                    </span>
                </div>
            </div>
        </div>
        <a href="{{ route('kategori.index') }}" class="btn btn-outline-secondary w-100">
            <i class="bi bi-arrow-left me-2"></i>Kembali ke Kategori
        </a>
    </div>

    {{-- ── Daftar Buku ── --}}
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-journals me-2"></i>Buku dalam Kategori Ini</span>
                <span class="badge bg-warning text-dark">{{ count($buku_list) }} judul</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover buku-table mb-0">
                        <thead>
                            <tr>
                                <th class="ps-3" style="width:46px">No</th>
                                <th style="width:50px"></th>
                                <th>Judul Buku</th>
                                <th>Penulis</th>
                                <th>Tahun</th>
                                <th class="text-center">Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($buku_list as $i => $buku)
                            <tr>
                                <td class="ps-3 text-muted fw-semibold">{{ $i + 1 }}</td>
                                <td>
                                    <div class="buku-cover">
                                        {{ strtoupper(substr($buku['judul'], 0, 2)) }}
                                    </div>
                                </td>
                                <td class="fw-semibold">{{ $buku['judul'] }}</td>
                                <td class="text-muted small">{{ $buku['penulis'] }}</td>
                                <td class="text-muted small">{{ $buku['tahun'] }}</td>
                                <td class="text-center">
                                    @php $stok = $buku['stok']; @endphp
                                    @if ($stok == 0)
                                        <span class="stok-badge stok-empty">Habis</span>
                                    @elseif ($stok <= 3)
                                        <span class="stok-badge stok-low">{{ $stok }} tersisa</span>
                                    @else
                                        <span class="stok-badge stok-ok">{{ $stok }} tersedia</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
