@extends('layouts.app')

@section('title','Detail Notulen')

@section('content')

<div class="mb-4">

    <h2 class="fw-bold">

        Detail Notulen

    </h2>

    <small class="text-muted">

        Informasi lengkap hasil rapat

    </small>

</div>

<div class="row">

    <div class="col-lg-4">

        <div class="card shadow-sm border-0 rounded-4">

            <div class="card-header bg-primary text-white">

                Informasi Notulen

            </div>

            <div class="card-body">

                <table class="table table-borderless">

                    <tr>

                        <th width="120">Judul</th>

                        <td>{{ $notulen->judul }}</td>

                    </tr>

                    <tr>

                        <th>Rapat</th>

                        <td>{{ $notulen->rapat->judul }}</td>

                    </tr>

                    <tr>

                        <th>Tanggal</th>

                        <td>

                            {{ \Carbon\Carbon::parse($notulen->rapat->tanggal)->format('d F Y') }}

                        </td>

                    </tr>

                    <tr>

                        <th>Pembuat</th>

                        <td>{{ $notulen->pembuat->nama }}</td>

                    </tr>

                    <tr>

                        <th>Status</th>

                        <td>

                            <span class="badge bg-success">

                                {{ ucfirst($notulen->rapat->status) }}

                            </span>

                        </td>

                    </tr>

                </table>

            </div>

        </div>

    </div>

    <div class="col-lg-8">

        <div class="card shadow-sm border-0 rounded-4 mb-4">

            <div class="card-header">

                Isi Notulen

            </div>

            <div class="card-body">

                {!! nl2br(e($notulen->isi)) !!}

            </div>

        </div>

        <div class="card shadow-sm border-0 rounded-4 mb-4">

            <div class="card-header">

                Keputusan Rapat

            </div>

            <div class="card-body">

                {!! nl2br(e($notulen->keputusan)) !!}

            </div>

        </div>

        <div class="card shadow-sm border-0 rounded-4">

            <div class="card-header">

                Lampiran

            </div>

            <div class="card-body">

                @if($notulen->lampiran)

                    <a href="{{ asset('storage/'.$notulen->lampiran) }}"
                       target="_blank"
                       class="btn btn-danger">

                        <i class="fa-solid fa-file-pdf me-2"></i>

                        Download Lampiran

                    </a>

                @else

                    <span class="text-muted">

                        Tidak ada lampiran.

                    </span>

                @endif

            </div>

        </div>

    </div>

</div>

<div class="text-center mt-4">

    <a href="{{ route('notulen.edit',$notulen->id) }}"
       class="btn btn-warning">

        <i class="fa-solid fa-pen me-2"></i>

        Edit

    </a>

    <a href="{{ route('notulen.index') }}"
       class="btn btn-secondary">

        <i class="fa-solid fa-arrow-left me-2"></i>

        Kembali

    </a>

    <a href="{{ route('notulen.cetak',$notulen->id) }}"
        target="_blank"
        class="btn btn-danger">
     
         <i class="fa-solid fa-file-pdf me-2"></i>
     
         Cetak PDF
     
     </a>

</div>

@endsection