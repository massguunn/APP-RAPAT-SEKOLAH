@extends('layouts.app')

@section('title','Kelola Peserta')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1">
                Kelola Peserta Rapat
            </h2>

            <small class="text-muted">
                {{ $rapat->judul }}
            </small>
        </div>

        <a href="{{ route('peserta.create',$rapat->id) }}"
            class="btn btn-primary">

            <i class="fa-solid fa-user-plus me-2"></i>

            Tambah Peserta

        </a>

    </div>

    {{-- Alert --}}
    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show">

            {{ session('success') }}

            <button class="btn-close"
                data-bs-dismiss="alert"></button>

        </div>

    @endif

    {{-- Statistik --}}
    <div class="row mb-4">

        <div class="col-lg col-md-6 mb-3">

            <div class="card border-0 shadow-sm">

                <div class="card-body text-center">

                    <i class="fa-solid fa-users text-primary fs-2 mb-2"></i>

                    <h3>{{ $totalPeserta }}</h3>

                    <small>Total Peserta</small>

                </div>

            </div>

        </div>

        <div class="col-lg col-md-6 mb-3">

            <div class="card border-0 shadow-sm">

                <div class="card-body text-center">

                    <i class="fa-solid fa-circle-check text-success fs-2 mb-2"></i>

                    <h3>{{ $hadir }}</h3>

                    <small>Hadir</small>

                </div>

            </div>

        </div>

        <div class="col-lg col-md-6 mb-3">

            <div class="card border-0 shadow-sm">

                <div class="card-body text-center">

                    <i class="fa-solid fa-envelope text-primary fs-2 mb-2"></i>

                    <h3>{{ $diundang }}</h3>

                    <small>Diundang</small>

                </div>

            </div>

        </div>

        <div class="col-lg col-md-6 mb-3">

            <div class="card border-0 shadow-sm">

                <div class="card-body text-center">

                    <i class="fa-solid fa-file-circle-check text-warning fs-2 mb-2"></i>

                    <h3>{{ $izin }}</h3>

                    <small>Izin</small>

                </div>

            </div>

        </div>

        <div class="col-lg col-md-6 mb-3">

            <div class="card border-0 shadow-sm">

                <div class="card-body text-center">

                    <i class="fa-solid fa-circle-xmark text-danger fs-2 mb-2"></i>

                    <h3>{{ $tidakHadir }}</h3>

                    <small>Tidak Hadir</small>

                </div>

            </div>

        </div>

    </div>

    {{-- Filter --}}
    <div class="card shadow-sm border-0 mb-4">

        <div class="card-body">

            <form method="GET">

                <div class="row">

                    <div class="col-md-5">

                        <input
                            type="text"
                            class="form-control"
                            name="search"
                            placeholder="Cari Nama Peserta..."
                            value="{{ request('search') }}">

                    </div>

                    <div class="col-md-4">

                        <select
                            class="form-select"
                            name="status">

                            <option value="">Semua Status</option>

                            <option value="diundang"
                                {{ request('status')=='diundang'?'selected':'' }}>
                                Diundang
                            </option>

                            <option value="hadir"
                                {{ request('status')=='hadir'?'selected':'' }}>
                                Hadir
                            </option>

                            <option value="izin"
                                {{ request('status')=='izin'?'selected':'' }}>
                                Izin
                            </option>

                            <option value="tidak_hadir"
                                {{ request('status')=='tidak_hadir'?'selected':'' }}>
                                Tidak Hadir
                            </option>

                        </select>

                    </div>

                    <div class="col-md-3">

                        <button class="btn btn-primary w-100">

                            <i class="fa-solid fa-search me-2"></i>

                            Cari

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

    {{-- Tabel --}}
    <div class="card shadow-sm border-0">

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">

                        <tr>

                            <th width="60">No</th>

                            <th>Nama</th>

                            <th>Role</th>

                            <th>Email</th>

                            <th>Status</th>

                            <th width="170">Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($peserta as $item)

                        <tr>

                            <td>

                                {{ $peserta->firstItem()+$loop->index }}

                            </td>

                            <td>

                                <strong>{{ $item->user->nama }}</strong>

                            </td>

                            <td>

                                {{ ucwords(str_replace('_',' ',$item->user->role)) }}

                            </td>

                            <td>

                                {{ $item->user->email }}

                            </td>

                            <td>

                                @if($item->status_undangan=='diundang')

                                    <span class="badge bg-primary">

                                        Diundang

                                    </span>

                                @elseif($item->status_undangan=='hadir')

                                    <span class="badge bg-success">

                                        Hadir

                                    </span>

                                @elseif($item->status_undangan=='izin')

                                    <span class="badge bg-warning text-dark">

                                        Izin

                                    </span>

                                @else

                                    <span class="badge bg-danger">

                                        Tidak Hadir

                                    </span>

                                @endif

                            </td>

                            <td>

                                <button
    class="btn btn-warning btn-sm"
    data-bs-toggle="modal"
    data-bs-target="#editStatus{{ $item->id }}">

    <i class="fa-solid fa-pen"></i>

</button>

<form
action="{{ route('peserta.destroy',$item->id) }}"
method="POST"
class="d-inline form-delete">

@csrf
@method('DELETE')

<button
    type="submit"
    class="btn btn-danger btn-sm">

    <i class="fa-solid fa-trash"></i>

</button>

</form>

                            </td>

                            <div class="modal fade"
     id="editStatus{{ $item->id }}"
     tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content">

            <form action="{{ route('peserta.update',$item->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="modal-header">

                    <h5 class="modal-title">

                        Ubah Status Peserta

                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <div class="mb-3">

                        <label class="form-label">

                            Nama Peserta

                        </label>

                        <input
                            type="text"
                            class="form-control"
                            value="{{ $item->user->nama }}"
                            readonly>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">

                            Status

                        </label>

                        <select
                            name="status_undangan"
                            class="form-select">

                            <option value="diundang"
                                {{ $item->status_undangan=='diundang' ? 'selected' : '' }}>
                                Diundang
                            </option>

                            <option value="hadir"
                                {{ $item->status_undangan=='hadir' ? 'selected' : '' }}>
                                Hadir
                            </option>

                            <option value="izin"
                                {{ $item->status_undangan=='izin' ? 'selected' : '' }}>
                                Izin
                            </option>

                            <option value="tidak_hadir"
                                {{ $item->status_undangan=='tidak_hadir' ? 'selected' : '' }}>
                                Tidak Hadir
                            </option>

                        </select>

                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                        Batal

                    </button>

                    <button class="btn btn-primary">

                        <i class="fa-solid fa-floppy-disk me-2"></i>

                        Simpan

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="6"
                                class="text-center py-5">

                                <i class="fa-solid fa-users-slash fs-1 text-secondary"></i>

                                <br><br>

                                Belum ada peserta rapat.

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <div class="mt-3">

        {{ $peserta->withQueryString()->links() }}

    </div>

</div>

<script>

    document.querySelectorAll('.form-delete').forEach(form => {
    
        form.addEventListener('submit', function(e){
    
            e.preventDefault();
    
            Swal.fire({
    
                title: 'Hapus Peserta?',
    
                text: 'Data peserta akan dihapus dari rapat ini.',
    
                icon: 'warning',
    
                showCancelButton: true,
    
                confirmButtonColor: '#d33',
    
                cancelButtonColor: '#6c757d',
    
                confirmButtonText: 'Ya, Hapus',
    
                cancelButtonText: 'Batal'
    
            }).then((result)=>{
    
                if(result.isConfirmed){
    
                    form.submit();
    
                }
    
            });
    
        });
    
    });
    
    </script>

@endsection