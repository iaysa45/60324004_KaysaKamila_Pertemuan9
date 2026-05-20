@extends('layouts.app')

@section('title', 'Daftar Anggota Perpustakaan')

@section('page-title', 'Daftar Anggota Perpustakaan')

@section('breadcrumb')
    <li class="breadcrumb-item active">Anggota</li>
@endsection

@push('styles')
<style>
    .stat-card {
        border-radius: 12px;
        border: 1px solid var(--clr-border);
        background: #fff;
        padding: 1.2rem 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    .stat-icon {
        width: 52px; height: 52px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.4rem;
        flex-shrink: 0;
    }
    .stat-icon.blue  { background: #dbeafe; color: var(--clr-primary); }
    .stat-icon.green { background: #d1fae5; color: #065f46; }
    .stat-icon.red   { background: #fee2e2; color: #991b1b; }
    .stat-label { font-size: .78rem; color: #6b7280; font-weight: 500; }
    .stat-value { font-size: 1.6rem; font-weight: 700; color: var(--clr-primary); line-height: 1.1; }

    .search-bar { max-width: 300px; }
    .table-anggota td { vertical-align: middle; }
    .kode-badge {
        font-family: monospace;
        font-size: .8rem;
        background: #eff6ff;
        color: var(--clr-primary);
        border: 1px solid #bfdbfe;
        padding: 2px 8px;
        border-radius: 4px;
    }
    .btn-detail {
        font-size: .8rem; padding: 4px 12px;
        background: var(--clr-primary); color: #fff;
        border: none; border-radius: 6px;
        text-decoration: none; transition: background .2s;
    }
    .btn-detail:hover { background: #254f7a; color: #fff; }
</style>
@endpush

@section('content')

{{-- ── Stat Cards ── --}}
<div class="row g-3 mb-4">
    <div class="col-sm-4">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="bi bi-people-fill"></i></div>
            <div>
                <div class="stat-label">Total Anggota</div>
                <div class="stat-value">{{ count($anggota_list) }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-card">
            <div class="stat-icon green"><i class="bi bi-person-check-fill"></i></div>
            <div>
                <div class="stat-label">Anggota Aktif</div>
                <div class="stat-value">{{ count(array_filter($anggota_list, fn($a) => $a['status'] === 'Aktif')) }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-card">
            <div class="stat-icon red"><i class="bi bi-person-x-fill"></i></div>
            <div>
                <div class="stat-label">Anggota Non-Aktif</div>
                <div class="stat-value">{{ count(array_filter($anggota_list, fn($a) => $a['status'] !== 'Aktif')) }}</div>
            </div>
        </div>
    </div>
</div>

{{-- ── Table Card ── --}}
<div class="card shadow-sm">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span><i class="bi bi-table me-2"></i>Data Anggota</span>
        <div class="search-bar">
            <input type="text" id="searchInput" class="form-control form-control-sm"
                   placeholder="Cari nama / kode…" style="background:#fff1; color:#fff; border-color:rgba(255,255,255,.3);">
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-anggota mb-0" id="anggotaTable">
                <thead>
                    <tr>
                        <th class="ps-3" style="width:50px">No</th>
                        <th>Kode Anggota</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($anggota_list as $index => $anggota)
                    <tr>
                        <td class="ps-3 text-muted fw-semibold">{{ $index + 1 }}</td>
                        <td><span class="kode-badge">{{ $anggota['kode'] }}</span></td>
                        <td class="fw-semibold">{{ $anggota['nama'] }}</td>
                        <td class="text-muted small">{{ $anggota['email'] }}</td>
                        <td>
                            @if ($anggota['status'] === 'Aktif')
                                <span class="badge badge-aktif px-3 py-2 rounded-pill fw-semibold">
                                    <i class="bi bi-circle-fill me-1" style="font-size:.5rem;vertical-align:middle"></i>Aktif
                                </span>
                            @else
                                <span class="badge badge-nonaktif px-3 py-2 rounded-pill fw-semibold">
                                    <i class="bi bi-circle-fill me-1" style="font-size:.5rem;vertical-align:middle"></i>Non-Aktif
                                </span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('anggota.show', $anggota['id']) }}" class="btn-detail">
                                <i class="bi bi-eye me-1"></i>Detail
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer text-muted small bg-white">
        Menampilkan <strong>{{ count($anggota_list) }}</strong> anggota
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Simple client-side search
    document.getElementById('searchInput').addEventListener('input', function () {
        const q = this.value.toLowerCase();
        document.querySelectorAll('#anggotaTable tbody tr').forEach(tr => {
            const text = tr.textContent.toLowerCase();
            tr.style.display = text.includes(q) ? '' : 'none';
        });
    });
</script>
@endpush
