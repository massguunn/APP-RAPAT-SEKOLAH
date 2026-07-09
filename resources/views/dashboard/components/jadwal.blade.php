<div class="card shadow-sm border-0 rounded-4">

    <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center py-3">

        <h5 class="fw-bold mb-0">
            Jadwal Rapat Terdekat
        </h5>

        <a href="{{ route('rapat.index') }}"
            class="btn btn-outline-secondary btn-sm rounded-3">

            Lihat Semua

        </a>

    </div>

    <div class="card-body">

        @forelse($jadwalTerdekat as $rapat)

        <div class="d-flex justify-content-between align-items-start py-3 border-bottom">

            <!-- Kiri -->
            <div class="d-flex">

                <div class="me-3">

                    <div class="bg-light rounded-3 p-3">

                        <i class="fa-solid fa-calendar-days fs-3 text-dark"></i>

                    </div>

                </div>

                <div>

                    <h5 class="fw-bold mb-1">

                        {{ $rapat->judul }}

                    </h5>

                    <div class="text-secondary">

                        <i class="fa-regular fa-clock"></i>

                        {{ \Carbon\Carbon::parse($rapat->tanggal)->translatedFormat('d F Y') }}

                        •

                        {{ $rapat->waktu }}

                    </div>

                    <div class="mt-2">

                        <i class="fa-solid fa-location-dot text-secondary"></i>

                        {{ $rapat->tempat }}

                    </div>

                </div>

            </div>

            <!-- Kanan -->
            <div class="text-end">

                @if($rapat->status=='terjadwal')

                    <span class="badge bg-primary-subtle text-primary px-4 py-2 rounded-pill">

                        Terjadwal

                    </span>

                @elseif($rapat->status=='selesai')

                    <span class="badge bg-success-subtle text-success px-4 py-2 rounded-pill">

                        Selesai

                    </span>

                @else

                    <span class="badge bg-warning-subtle text-warning px-4 py-2 rounded-pill">

                        {{ ucfirst($rapat->status) }}

                    </span>

                @endif

                <br>

                <a href="{{ route('rapat.show',$rapat->id) }}"
                    class="btn btn-link text-decoration-none mt-3">

                    Lihat Detail

                    <i class="fa-solid fa-arrow-right ms-1"></i>

                </a>

            </div>

        </div>

        @empty

        <div class="text-center py-5">

            <i class="fa-solid fa-calendar-xmark fa-3x text-secondary mb-3"></i>

            <h5>Belum ada jadwal rapat</h5>

        </div>

        @endforelse

    </div>

</div>