@extends('layouts.app')

@section('title','Tambah Notulen')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="fw-bold mb-0">

            Edit Notulen

        </h2>

        <small class="text-muted">

            Buat notulen rapat baru

        </small>

    </div>

    <a href="{{ route('notulen.index') }}"
       class="btn btn-secondary">

        <i class="fa-solid fa-arrow-left me-2"></i>

        Kembali

    </a>

</div>

<div class="card shadow border-0 rounded-4">

    <div class="card-body p-4">

        <form action="{{ route('notulen.update', $notulen->id) }}" method="POST">
            @csrf
            @method('PUT')

            @csrf

            <div class="mb-3">

                <label class="form-label">

                    Pilih Rapat

                </label>

                <select name="rapat_id" class="form-select">
                    @foreach($rapat as $item)
                        <option value="{{ $item->id }}"
                            {{ $item->id == $notulen->rapat_id ? 'selected' : '' }}>
                            {{ $item->judul }}
                        </option>
                    @endforeach
                </select>

                @error('rapat_id')

                <small class="text-danger">

                    {{ $message }}

                </small>

                @enderror

            </div>

            <div class="mb-3">

                <label class="form-label">

                    Judul Notulen

                </label>

                <input
                type="text"
                name="judul"
                class="form-control"
                value="{{ old('judul', $notulen->judul) }}">

                @error('judul')

                <small class="text-danger">

                    {{ $message }}

                </small>

                @enderror

            </div>

            <div class="mb-3">

                <label class="form-label">

                    Isi Notulen

                </label>

                <textarea
    name="isi"
    class="form-control"
    rows="8">{{ old('isi', $notulen->isi) }}</textarea>

                @error('isi')

                <small class="text-danger">

                    {{ $message }}

                </small>

                @enderror

            </div>

            <div class="mb-3">

                <label class="form-label">

                    Keputusan Rapat

                </label>

                <textarea
    name="keputusan"
    class="form-control"
    rows="5">{{ old('keputusan', $notulen->keputusan) }}</textarea>
            </div>
            <div class="mb-4">
                <label class="form-label">
                    Lampiran
                </label>
                <input
                    type="file"
                    name="lampiran"
                    class="form-control">
            </div>
            <button class="btn btn-primary">
                <i class="fa-solid fa-floppy-disk me-2"></i>
                Update Notulen
            </button>
        </form>
    </div>
</div>

@endsection