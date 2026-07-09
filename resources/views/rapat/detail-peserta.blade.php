<div class="card border-0 shadow rounded-4">

    <div class="card-body">

        <h5 class="fw-bold mb-4">
            <i class="fa-solid fa-users me-2 text-primary"></i>
            Peserta ({{ $totalPeserta }})
        </h5>

        <!-- Hadir -->
        <div class="alert alert-success d-flex justify-content-between align-items-center">

            <strong>

                <i class="fa-solid fa-circle-check me-2"></i>

                Hadir

            </strong>

            <span class="fw-bold fs-5">

                {{ $hadir }}

            </span>

        </div>

        <!-- Tidak Hadir -->

        <div class="alert alert-danger d-flex justify-content-between align-items-center">

            <strong>

                <i class="fa-solid fa-circle-xmark me-2"></i>

                Tidak Hadir

            </strong>

            <span class="fw-bold fs-5">

                {{ $tidakHadir }}

            </span>

        </div>

        <!-- Belum -->

        <div class="alert alert-warning d-flex justify-content-between align-items-center">

            <strong>

                <i class="fa-solid fa-clock me-2"></i>

                Belum Konfirmasi

            </strong>

            <span class="fw-bold fs-5">

                {{ $belumKonfirmasi }}

            </span>

        </div>

        <hr>

        <h5 class="fw-bold">

            <i class="fa-solid fa-file-lines me-2"></i>

            Deskripsi

        </h5>

        <p class="text-muted mb-0">

            {{ $rapat->agenda }}

        </p>

    </div>

</div>