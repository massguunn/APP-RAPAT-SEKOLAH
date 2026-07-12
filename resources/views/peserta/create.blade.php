@extends('layouts.app')

@section('title','Tambah Peserta')

@section('content')

<div class="container-fluid">

    <div class="card shadow border-0">

        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">
                <i class="fa-solid fa-user-plus me-2"></i>
                Tambah Peserta
            </h4>
            <small>{{ $rapat->judul }}</small>
        </div>

        <div class="card-body">

            <form action="{{ route('peserta.store', $rapat->id) }}" method="POST">

                @csrf

                <div class="mb-4">
                    <input
                        type="text"
                        id="searchUser"
                        class="form-control"
                        placeholder="🔍 Cari nama peserta...">
                </div>

                <div class="row" id="userList">

                    @forelse($users as $user)

                    <div class="col-md-6 mb-3 user-card">

                        <div class="card border h-100">

                            <div class="card-body">

                                <div class="form-check">

                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        name="user_id[]"
                                        value="{{ $user->id }}"
                                        id="user{{ $user->id }}">

                                    <label class="form-check-label w-100" for="user{{ $user->id }}">

                                        <h6 class="mb-1">
                                            {{ $user->nama }}
                                        </h6>

                                        <small class="text-primary">
                                            {{ ucwords(str_replace('_',' ', $user->role)) }}
                                        </small>

                                        <br>

                                        <small class="text-muted">
                                            {{ $user->email }}
                                        </small>

                                    </label>

                                </div>

                            </div>

                        </div>

                    </div>

                    @empty

                    <div class="col-12">

                        <div class="alert alert-info text-center mb-0">

                            <i class="fa-solid fa-circle-info me-2"></i>

                            Semua pengguna sudah menjadi peserta rapat.

                        </div>

                    </div>

                    @endforelse

                </div>

                <div class="mt-4 d-flex justify-content-end">

                    <a href="{{ route('peserta.index', $rapat->id) }}"
                        class="btn btn-secondary me-2">

                        <i class="fa-solid fa-arrow-left me-2"></i>

                        Kembali

                    </a>

                    <button type="submit" class="btn btn-success">

                        <i class="fa-solid fa-check me-2"></i>

                        Simpan Peserta

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script>
document.getElementById('searchUser').addEventListener('keyup', function () {

    let keyword = this.value.toLowerCase();

    document.querySelectorAll('.user-card').forEach(function(card){

        if(card.innerText.toLowerCase().includes(keyword)){
            card.style.display = "";
        }else{
            card.style.display = "none";
        }

    });

});
</script>

@endsection