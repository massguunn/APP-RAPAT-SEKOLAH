@extends('layouts.app')

@section('title', 'Presensi Rapat')

@section('content')
<div class="container-fluid">

    {{-- Alert --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <i class="fa-solid fa-circle-check me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Presensi Rapat</h2>
            <small class="text-muted">{{ $rapat->judul }}</small>
        </div>
        <div>
            <form action="{{ route('presensi.generate', $rapat->id) }}" method="POST">
                @csrf
                <button class="btn btn-primary shadow-sm">
                    <i class="fa-solid fa-users me-2"></i> Generate Presensi
                </button>
            </form>
        </div>
    </div>

    {{-- Statistik --}}
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h2 class="fw-bold text-primary">{{ $total }}</h2>
                    <small class="text-muted">Total Peserta</small>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h2 class="fw-bold text-success">{{ $hadir }}</h2>
                    <small class="text-muted">Hadir</small>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h2 class="fw-bold text-warning">{{ $izin }}</h2>
                    <small class="text-muted">Izin</small>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h2 class="fw-bold text-danger">{{ $tidakHadir }}</h2>
                    <small class="text-muted">Tidak Hadir</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET">
                <div class="row">
                    <div class="col-md-5">
                        <input type="text" name="search" class="form-control" placeholder="Cari nama peserta..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-4">
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="hadir" {{ request('status') == 'hadir' ? 'selected' : '' }}>Hadir</option>
                            <option value="izin" {{ request('status') == 'izin' ? 'selected' : '' }}>Izin</option>
                            <option value="tidak_hadir" {{ request('status') == 'tidak_hadir' ? 'selected' : '' }}>Tidak Hadir</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-primary w-100">
                            <i class="fa-solid fa-search me-2"></i> Cari
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Presensi --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">
                <i class="fa-solid fa-clipboard-check me-2 text-primary"></i> Daftar Presensi Peserta
            </h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="60">No</th>
                        <th>Nama</th>
                        <th>Role</th>
                        <th>Jam Datang</th>
                        <th>Jam Pulang</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                        <th width="90" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($presensi as $item)
                    <tr>
                        <td>{{ $presensi->firstItem() + $loop->index }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-primary text-white d-flex justify-content-center align-items-center me-3" style="width:45px; height:45px;">
                                    {{ strtoupper(substr($item->user->nama, 0, 1)) }}
                                </div>
                                <div>
                                    <strong>{{ $item->user->nama }}</strong><br>
                                    <small class="text-muted">{{ $item->user->email }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-secondary">
                                {{ ucwords(str_replace('_', ' ', $item->user->role)) }}
                            </span>
                        </td>
                        <td>{{ $item->jam_datang ? \Carbon\Carbon::parse($item->jam_datang)->format('H:i') : '-' }}</td>
                        <td>{{ $item->jam_pulang ? \Carbon\Carbon::parse($item->jam_pulang)->format('H:i') : '-' }}</td>
                        <td>
                            @switch($item->status)
                                @case('hadir')
                                    <span class="badge bg-success">Hadir</span>
                                    @break
                                @case('izin')
                                    <span class="badge bg-warning text-dark">Izin</span>
                                    @break
                                @case('tidak_hadir')
                                    <span class="badge bg-danger">Tidak Hadir</span>
                                    @break
                                @default
                                    <span class="badge bg-secondary">-</span>
                            @endswitch
                        </td>
                        <td>{{ $item->keterangan ?: '-' }}</td>
                        <td class="text-center">
                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#edit{{ $item->id }}" title="Edit">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <i class="fa-solid fa-calendar-xmark fs-1 text-secondary mb-3"></i>
                            <h5>Belum Ada Data Presensi</h5>
                            <small class="text-muted">Silakan klik tombol <b>Generate Presensi</b> terlebih dahulu.</small>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $presensi->withQueryString()->links() }}
    </div>
</div>

{{-- Modal Edit --}}
@foreach($presensi as $item)
<div class="modal fade" id="edit{{ $item->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('presensi.update', ['rapat' => $rapat->id, 'presensi' => $item->id]) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="fa-solid fa-user-check me-2"></i> Edit Presensi
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Peserta</label>
                            <input type="text" class="form-control" value="{{ $item->user->nama }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Role</label>
                            <input type="text" class="form-control" value="{{ ucwords(str_replace('_', ' ', $item->user->role)) }}" readonly>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Jam Datang</label>
                            <input type="time" name="jam_datang" value="{{ $item->jam_datang }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jam Pulang</label>
                            <input type="time" name="jam_pulang" value="{{ $item->jam_pulang }}" class="form-control">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status Kehadiran</label>
                        <select name="status" class="form-select">
                            <option value="hadir" {{ $item->status == 'hadir' ? 'selected' : '' }}>Hadir</option>
                            <option value="izin" {{ $item->status == 'izin' ? 'selected' : '' }}>Izin</option>
                            <option value="tidak_hadir" {{ $item->status == 'tidak_hadir' ? 'selected' : '' }}>Tidak Hadir</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" rows="4" class="form-control">{{ $item->keterangan }}</textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk me-2"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endsection

{{-- Script --}}
@push('scripts')
<script>
    setTimeout(function() {
        let alert = document.querySelector('.alert');
        if (alert) {
            let bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }
    }, 5000);
</script>
@endpush