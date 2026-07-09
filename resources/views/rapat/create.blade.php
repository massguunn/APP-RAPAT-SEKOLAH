@extends('layouts.app')

@section('title','Tambah Jadwal Rapat')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold">Tambah Jadwal Rapat</h2>
            <small class="text-muted">
                Silakan lengkapi data rapat.
            </small>
        </div>

        <a href="{{ route('rapat.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </div>

    <div class="card shadow border-0 rounded-4">

        <div class="card-body">

            <form action="{{ route('rapat.store') }}" method="POST">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Judul Rapat</label>
                    <input
                        type="text"
                        name="judul"
                        class="form-control @error('judul') is-invalid @enderror"
                        value="{{ old('judul') }}">

                    @error('judul')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Agenda</label>

                    <textarea
                        name="agenda"
                        rows="4"
                        class="form-control @error('agenda') is-invalid @enderror">{{ old('agenda') }}</textarea>

                    @error('agenda')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <div class="row">

                    <div class="col-md-4">

                        <label>Tanggal</label>

                        <input
                            type="date"
                            name="tanggal"
                            class="form-control"
                            value="{{ old('tanggal') }}">

                    </div>

                    <div class="col-md-4">

                        <label>Jam Mulai</label>

                        <input
                            type="time"
                            name="jam_mulai"
                            class="form-control"
                            value="{{ old('jam_mulai') }}">

                    </div>

                    <div class="col-md-4">

                        <label>Jam Selesai</label>

                        <input
                            type="time"
                            name="jam_selesai"
                            class="form-control"
                            value="{{ old('jam_selesai') }}">

                    </div>

                </div>

                <div class="mt-3">

                    <label>Tempat</label>

                    <input
                        type="text"
                        name="tempat"
                        class="form-control"
                        value="{{ old('tempat') }}">

                </div>

                <div class="mt-3">

                    <label>Status</label>

                    <select
                        name="status"
                        class="form-select">

                        <option value="draft">Draft</option>

                        <option value="terjadwal" selected>Terjadwal</option>

                        <option value="selesai">Selesai</option>

                        <option value="dibatalkan">Dibatalkan</option>

                    </select>

                </div>

                <div class="mt-4 text-end">

                    <button class="btn btn-primary">

                        Simpan Jadwal

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection