@extends('layouts.app')

@section('title','Presensi Rapat')

@section('content')

<div class="container-fluid">

    @if(session('success'))

<div class="alert alert-success alert-dismissible fade show">

    {{ session('success') }}

    <button
        class="btn-close"
        data-bs-dismiss="alert">
    </button>

</div>

@endif

    <div class="d-flex justify-content-between mb-4">

        <div>

            <h2 class="fw-bold">

                Presensi Rapat

            </h2>

            <small>

                {{ $rapat->judul }}

            </small>

        </div>

        <form
            action="{{ route('presensi.generate',$rapat->id) }}"
            method="POST">

            @csrf

            <button class="btn btn-primary">

                <i class="fa-solid fa-users"></i>

                Generate Presensi

            </button>

        </form>

    </div>

    <div class="card shadow">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead>

                    <tr>

                        <th>No</th>

                        <th>Nama</th>

                        <th>Role</th>

                        <th>Jam Datang</th>

                        <th>Status</th>

                        <th>Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($presensi as $item)

                    <tr>

                        <td>

                            {{ $presensi->firstItem()+$loop->index }}

                        </td>

                        <td>

                            {{ $item->user->nama }}

                        </td>

                        <td>

                            {{ ucwords(str_replace('_',' ',$item->user->role)) }}

                        </td>

                        <td>

                            {{ $item->jam_datang ?? '-' }}

                        </td>

                        <td>

                            @if($item->status=='hadir')
                        
                                <span class="badge bg-success">
                        
                                    Hadir
                        
                                </span>
                        
                            @elseif($item->status=='izin')
                        
                                <span class="badge bg-warning text-dark">
                        
                                    Izin
                        
                                </span>
                        
                            @elseif($item->status=='tidak_hadir')
                        
                                <span class="badge bg-danger">
                        
                                    Tidak Hadir
                        
                                </span>
                        
                            @else
                        
                                <span class="badge bg-secondary">
                        
                                    -
                        
                                </span>
                        
                            @endif
                        
                        </td>

                        <td>

                            <button class="btn btn-warning btn-sm">

                                <i class="fa-solid fa-pen"></i>

                            </button>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="6" class="text-center py-5">

                            Belum ada data presensi.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection