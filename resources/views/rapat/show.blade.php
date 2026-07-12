@extends('layouts.app')

@section('title','Detail Rapat')

@section('content')

<div class="container-fluid">

    <!-- Judul -->
    <div class="mb-4">

        <h2 class="fw-bold mb-2">
            DETAIL RAPAT
        </h2>

        <nav style="--bs-breadcrumb-divider: '→';">

            <ol class="breadcrumb">

                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                </li>

                <li class="breadcrumb-item">
                    <a href="{{ route('rapat.index') }}">
                        Jadwal Rapat
                    </a>
                </li>

                <li class="breadcrumb-item active">
                    Detail
                </li>

            </ol>

        </nav>

        <hr>

    </div>

    <!-- Judul rapat -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="fw-bold">

            {{ $rapat->judul }}

        </h3>

        @php

        $badge = [

        'draft'=>'secondary',

        'terjadwal'=>'primary',

        'selesai'=>'success',

        'dibatalkan'=>'danger'

        ];

        @endphp

        <span class="badge bg-{{ $badge[$rapat->status] ?? 'secondary' }} fs-6 px-4 py-2">

            {{ ucfirst($rapat->status) }}

        </span>

    </div>


    <div class="row">

        <!-- Informasi -->

        <div class="col-lg-7">

            @if(session('success'))

            <div class="alert alert-success alert-dismissible fade show" id="success-alert">
            
                <i class="fa-solid fa-circle-check me-2"></i>
            
                {{ session('success') }}
            
                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                </button>
            
            </div>
            
            @endif

            <div class="card shadow-sm border-0 rounded-4">

                <div class="card-body p-0">

                    @include('rapat.detail-info')

                </div>

            </div>



        </div>

        

        <!-- Statistik -->

        <div class="col-lg-5">

            @include('rapat.detail-peserta')

        </div>

        <a href="{{ route('peserta.index',$rapat->id) }}"
            class="btn btn-primary">
         
             <i class="fa-solid fa-users"></i>
         
             Kelola Peserta
         
         </a>

         <a href="{{ route('presensi.index',$rapat->id) }}"
            class="btn btn-success">
         
             <i class="fa-solid fa-user-check me-2"></i>
         
             Presensi
         
         </a>


    </div>

    <!-- Tombol -->

    <div class="text-center mt-5">

        <a href="{{ route('rapat.edit',$rapat->id) }}"
           class="btn btn-warning px-5">

            <i class="fa-solid fa-pen me-2"></i>

            Edit

        </a>

        <form action="{{ route('rapat.destroy',$rapat->id) }}"
              method="POST"
              class="d-inline">

            @csrf

            @method('DELETE')

            <button class="btn btn-danger px-5">

                <i class="fa-solid fa-trash me-2"></i>

                Hapus

            </button>

        </form>

        <a href="{{ route('rapat.index') }}"
           class="btn btn-secondary px-5">

            <i class="fa-solid fa-arrow-left me-2"></i>

            Kembali

        </a>

    </div>

</div>

@endsection

<script>
    document.addEventListener("DOMContentLoaded", function () {
    
        const alert = document.getElementById("success-alert");
    
        if (alert) {
            setTimeout(() => {
    
                alert.classList.remove("show");
    
                setTimeout(() => {
                    alert.remove();
                }, 300);
    
            }, 5000);
        }
    
    });
    </script>