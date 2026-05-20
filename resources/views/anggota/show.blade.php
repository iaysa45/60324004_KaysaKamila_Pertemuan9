@extends('layouts.app')

@section('title', 'Detail Anggota — ' . $anggota['nama'])

@section('page-title', 'Detail Anggota')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('anggota.index') }}">Anggota</a></li>
    <li class="breadcrumb-item active">{{ $anggota['nama'] }}</li>
@endsection

@push('styles')
<style>
    .profile-avatar {
        width: 90px; height: 90px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--clr-primary), #2a5f96);
        color: #fff;
        font-size: 2.2rem;
        font-family: var(--font-display);
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 1rem;
        box-shadow: 0 4px 16px rgba(26,60,94,.25);
    }
    .info-row {
        display: flex; align-items: flex-start;
        padding: .7rem 0;
        border-bottom: 1px solid var(--clr-border);
    }
    .info-row:last-child { border-bottom: none; }
    .info-label {
        width: 160px; flex-shrink: 0;
        font-size: .82rem; font-weight: 600;
        color: #6b7280; text-transform: uppercase; letter-spacing: .5px;
    }
    .info-label i { margin-right: 6px; font-size: .9rem; }
    .info-value { font-size: .95rem; color: #1f2937; font-weight: 500; }
    .kode-display {
        font-family: monospace; font-size: 1rem;
        background: #eff6ff; color: var(--clr-primary);
        border: 1px solid #bfdbfe; padding: 2px 10px; border-radius: 6px;
    }
    .membership-card {
        background: linear-gradient(135deg, var(--clr-primary) 0%, #2a5f96 100%);
        border-radius: 16px; color: #fff; padding: 1.5rem;
        position: relative; overflow: hidden;
    }
    .membership-card::before {
        content: '';
        position: absolute; top: -30px; right: -30px;
        width: 120px; height: 120px;
        border-radius: 50%;
        background: rgba(255,255,255,.08);
    }
    .membership-card::after {
        content: '';
        position: absolute; bottom: -20px; right: 30px;
        width: 80px; height: 80px;
        border-radius: 50%;
        background: rgba(255,255,255,.05);
    }
    .membership-card .card-kode { font-family: monospace; font-size: 1.1rem; letter-spacing: 2px; opacity: .85; }
    .membership-card .card-nama { font-family: var(--font-display); font-size: 1.4rem; margin: .3rem 0 .1rem; }
    .membership-card .card-status { font-size: .8rem; opacity: .75; }
</style>
@endpush

@section('content')
<div class="row g-4">

    {{-- ── Left Column: Profile ── --}}
    <div class="col-lg-4">

        {{-- Membership Card Visual --}}
        <div class="membership-card mb-3">
            <div style="font-size:.75rem; opacity:.6; text-transform:uppercase; letter-spacing:1px;">SiPustaka</div>
            <div class="card-nama">{{ $anggota['nama'] }}</div>
            <div class="card-kode">{{ $anggota['kode'] }}</div>
            <div class="card-status mt-2">
                @if ($anggota['status'] === 'Aktif')
                    <i class="bi bi-patch-check-fill text-warning"></i> Anggota Aktif
                @else
                    <i class="bi bi-patch-exclamation-fill"></i> Anggota Non-Aktif
                @endif
            </div>
        </div>

        {{-- Back Button --}}
        <a href="{{ route('anggota.index') }}" class="btn btn-outline-secondary w-100">
            <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar Anggota
        </a>
    </div>

    {{-- ── Right Column: Detail Info ── --}}
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header">
                <i class="bi bi-person-badge me-2"></i>Informasi Lengkap Anggota
            </div>
            <div class="card-body px-4 py-3">

                <div class="info-row">
                    <div class="info-label"><i class="bi bi-qr-code"></i>Kode Anggota</div>
                    <div class="info-value"><span class="kode-display">{{ $anggota['kode'] }}</span></div>
                </div>

                <div class="info-row">
                    <div class="info-label"><i class="bi bi-person"></i>Nama Lengkap</div>
                    <div class="info-value">{{ $anggota['nama'] }}</div>
                </div>

                <div class="info-row">
                    <div class="info-label"><i class="bi bi-envelope"></i>Email</div>
                    <div class="info-value">
                        <a href="mailto:{{ $anggota['email'] }}" class="text-decoration-none" style="color:var(--clr-primary)">
                            {{ $anggota['email'] }}
                        </a>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-label"><i class="bi bi-telephone"></i>Telepon</div>
                    <div class="info-value">{{ $anggota['telepon'] }}</div>
                </div>

                <div class="info-row">
                    <div class="info-label"><i class="bi bi-geo-alt"></i>Alamat</div>
                    <div class="info-value">{{ $anggota['alamat'] }}</div>
                </div>

                <div class="info-row">
                    <div class="info-label"><i class="bi bi-toggles"></i>Status</div>
                    <div class="info-value">
                        @if ($anggota['status'] === 'Aktif')
                            <span class="badge badge-aktif px-3 py-2 rounded-pill fw-semibold fs-6">
                                <i class="bi bi-circle-fill me-1" style="font-size:.45rem;vertical-align:middle"></i>Aktif
                            </span>
                        @else
                            <span class="badge badge-nonaktif px-3 py-2 rounded-pill fw-semibold fs-6">
                                <i class="bi bi-circle-fill me-1" style="font-size:.45rem;vertical-align:middle"></i>Non-Aktif
                            </span>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>
@endsection
