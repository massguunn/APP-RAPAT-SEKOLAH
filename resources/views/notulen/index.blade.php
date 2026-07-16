@extends('layouts.app')

@section('title','Notulen Rapat')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="fw-bold mb-0">

            Notulen Rapat

        </h2>

        <small class="text-muted">

            Kelola seluruh notulen rapat sekolah

        </small>

    </div>

    <a href="{{ route('notulen.create') }}"
       class="btn btn-primary">

        <i class="fa-solid fa-plus me-2"></i>

        Tambah Notulen

    </a>

</div>

@if(session('success'))

<div class="alert alert-success alert-dismissible fade show">

    {{ session('success') }}

    <button class="btn-close"
            data-bs-dismiss="alert">
    </button>

</div>

@endif

<div class="card shadow border-0">

    <div class="card-body">

        <form method="GET">

            <div class="row">

                <div class="col-md-9">

                    <input
                        type="text"
                        class="form-control"
                        placeholder="Cari Judul Notulen..."
                        name="search"
                        value="{{ request('search') }}">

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

<div class="card shadow border-0 mt-4">

    <div class="table-responsive">

        <table class="table table-hover align-middle mb-0">

            <thead class="table-light">

                <tr>

                    <th>No</th>

                    <th>Judul</th>

                    <th>Rapat</th>

                    <th>Tanggal</th>

                    <th>Pembuat</th>

                    <th width="180">Aksi</th>

                </tr>

            </thead>

            <tbody>

                @forelse($notulen as $item)

                <tr>

                    <td>

                        {{ $notulen->firstItem() + $loop->index }}

                    </td>

                    <td>

                        <strong>{{ $item->judul }}</strong>

                    </td>

                    <td>

                        {{ $item->rapat->judul }}

                    </td>

                    <td>

                        {{ \Carbon\Carbon::parse($item->rapat->tanggal)->format('d M Y') }}

                    </td>

                    <td>

                        {{ $item->pembuat->nama }}

                    </td>

                    <td>

                        <a href="{{ route('notulen.show',$item->id) }}"
                           class="btn btn-info btn-sm text-white">

                            <i class="fa-solid fa-eye"></i>

                        </a>

                        <a href="{{ route('notulen.edit', $item->id) }}"
                            class="btn btn-warning btn-sm">
                             <i class="fa-solid fa-pen"></i>
                         </a>

                        <form
                            action="{{ route('notulen.destroy',$item->id) }}"
                            method="POST"
                            class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Hapus notulen ini?')">

                                <i class="fa-solid fa-trash"></i>

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="6"
                        class="text-center py-5">

                        Belum ada data notulen.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

<div class="mt-3">

    {{ $notulen->withQueryString()->links() }}

</div>

@endsection