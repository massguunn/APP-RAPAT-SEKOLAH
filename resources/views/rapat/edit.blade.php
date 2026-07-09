@extends('layouts.app')

@section('title','Edit Jadwal Rapat')

@section('content')

<div class="container-fluid">

    <div class="card shadow border-0">

        <div class="card-header bg-warning text-dark">

            <h4 class="mb-0">
                <i class="fa-solid fa-pen-to-square me-2"></i>
                Edit Jadwal Rapat
            </h4>

        </div>

        <div class="card-body">

            <form action="{{ route('rapat.update',$rapat->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Judul Rapat
                        </label>

                        <input
                            type="text"
                            name="judul"
                            class="form-control @error('judul') is-invalid @enderror"
                            value="{{ old('judul',$rapat->judul) }}">

                        @error('judul')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Tempat
                        </label>

                        <input
                            type="text"
                            name="tempat"
                            class="form-control"
                            value="{{ old('tempat',$rapat->tempat) }}">

                    </div>

                </div>

                <div class="mb-3">

                    <label>Agenda</label>

                    <textarea
                        name="agenda"
                        rows="5"
                        class="form-control">{{ old('agenda',$rapat->agenda) }}</textarea>

                </div>

                <div class="row">

                    <div class="col-md-4 mb-3">

                        <label>Tanggal</label>

                        <input
                            type="date"
                            name="tanggal"
                            class="form-control"
                            value="{{ old('tanggal',$rapat->tanggal) }}">

                    </div>

                    <div class="col-md-4 mb-3">

                        <label>Jam Mulai</label>

                        <input
                            type="time"
                            name="jam_mulai"
                            class="form-control"
                            value="{{ old('jam_mulai',$rapat->jam_mulai) }}">

                    </div>

                    <div class="col-md-4 mb-3">

                        <label>Jam Selesai</label>

                        <input
                            type="time"
                            name="jam_selesai"
                            class="form-control"
                            value="{{ old('jam_selesai',$rapat->jam_selesai) }}">

                    </div>

                </div>

                <div class="mb-4">

                    <label>Status</label>

                    <select
                        name="status"
                        class="form-select">

                        <option value="draft"
                            {{ $rapat->status=='draft'?'selected':'' }}>
                            Draft
                        </option>

                        <option value="terjadwal"
                            {{ $rapat->status=='terjadwal'?'selected':'' }}>
                            Terjadwal
                        </option>

                        <option value="selesai"
                            {{ $rapat->status=='selesai'?'selected':'' }}>
                            Selesai
                        </option>

                        <option value="dibatalkan"
                            {{ $rapat->status=='dibatalkan'?'selected':'' }}>
                            Dibatalkan
                        </option>

                    </select>

                </div>

                <div class="d-flex justify-content-end">

                    <a href="{{ route('rapat.index') }}"
                       class="btn btn-secondary me-2">

                        Kembali

                    </a>

                    <button class="btn btn-warning">

                        <i class="fa-solid fa-floppy-disk me-2"></i>

                        Update Jadwal

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection