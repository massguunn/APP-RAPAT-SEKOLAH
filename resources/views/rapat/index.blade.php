@extends('layouts.app')

@section('title','Jadwal Rapat')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold mb-0">Jadwal Rapat</h2>
        <small class="text-muted">
            Kelola seluruh jadwal rapat sekolah
        </small>
    </div>

    <a href="{{ route('rapat.create') }}" class="btn btn-primary rounded-3">
        <i class="fa-solid fa-plus me-2"></i>
        Tambah Jadwal
    </a>

</div>

<div class="card border-0 shadow-sm rounded-4">

    <div class="card-body">

        <form method="GET">

            <div class="row">

                <div class="col-md-6">

                    <input
                        type="text"
                        class="form-control"
                        placeholder="Cari Judul Rapat..."
                        name="search"
                        value="{{ request('search') }}">

                </div>

                <div class="col-md-3">

                    <select
                        class="form-select"
                        name="status">

                        <option value="">Semua Status</option>

                        <option value="Terjadwal"
                            {{ request('status')=='Terjadwal'?'selected':'' }}>
                            Terjadwal
                        </option>

                        <option value="Selesai"
                            {{ request('status')=='Selesai'?'selected':'' }}>
                            Selesai
                        </option>

                        <option value="Dibatalkan"
                            {{ request('status')=='Dibatalkan'?'selected':'' }}>
                            Dibatalkan
                        </option>

                    </select>

                </div>

                <div class="col-md-3">

                    <button class="btn btn-primary w-100">

                        <i class="fa-solid fa-search"></i>

                        Cari

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

<div class="card border-0 shadow-sm rounded-4 mt-4">

    <div class="table-responsive">

        <table class="table align-middle mb-0">

            <thead class="table-light">

                <tr>

                    <th>No</th>

                    <th>Judul</th>

                    <th>Tanggal</th>

                    <th>Waktu</th>

                    <th>Tempat</th>

                    <th>Status</th>

                    <th width="180">Aksi</th>

                </tr>

            </thead>

            <tbody>

                @forelse($rapat as $item)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td class="fw-semibold">
                        {{ $item->judul }}
                    </td>

                    <td>
                        {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}
                    </td>

                    <td>{{ $item->jam_mulai }}</td>

                    <td>{{ $item->tempat }}</td>

                    <td>
                        @php
                        $status = strtolower(trim($item->status));
                    @endphp
                    
                    @if($status == 'terjadwal')
                        <span class="badge bg-primary">Terjadwal</span>
                    
                    @elseif($status == 'selesai')
                        <span class="badge bg-success">Selesai</span>
                    
                    @elseif($status == 'dibatalkan')
                        <span class="badge bg-danger">Dibatalkan</span>
                    
                    @else
                        <span class="badge bg-secondary">
                            {{ $item->status }}
                        </span>
                    @endif

                    </td>

                    <td>

                        <a href="{{ route('rapat.show', $item->id) }}"
                            class="btn btn-sm btn-info text-white"
                            title="Lihat Detail">
                             <i class="fa-solid fa-eye"></i>
                         </a>

                         <a href="{{ route('rapat.edit', $item->id) }}"
                            class="btn btn-sm btn-warning text-white"
                            title="edit">
                             <i class="fa-solid fa-pen"></i>
                         </a>

                         <form action="{{ route('rapat.destroy', $item->id) }}"
                            method="POST"
                            class="d-inline">
                      
                          @csrf
                          @method('DELETE')
                      
                          <button type="submit"
                                  class="btn btn-sm btn-danger btn-delete">
                      
                              <i class="fa-solid fa-trash"></i>
                      
                          </button>
                      
                      </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="7" class="text-center py-5">

                        <i class="fa-solid fa-calendar-xmark fs-1 text-secondary"></i>

                        <br><br>

                        Belum ada jadwal rapat.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

<div class="mt-4">

    {{ $rapat->withQueryString()->links() }}

</div>

<script>

    document.querySelectorAll('.btn-delete').forEach(button => {
    
        button.addEventListener('click', function(e){
    
            e.preventDefault();
    
            const form = this.closest('form');
    
            Swal.fire({
    
                title: 'Hapus Jadwal?',
    
                text: 'Data yang dihapus tidak dapat dikembalikan.',
    
                icon: 'warning',
    
                showCancelButton: true,
    
                confirmButtonColor: '#dc3545',
    
                cancelButtonColor: '#6c757d',
    
                confirmButtonText: 'Ya, Hapus',
    
                cancelButtonText: 'Batal'
    
            }).then((result) => {
    
                if(result.isConfirmed){
    
                    form.submit();
    
                }
    
            });
    
        });
    
    });
    
    </script>

@endsection