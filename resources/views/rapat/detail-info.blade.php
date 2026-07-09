<div class="list-group list-group-flush">

    <div class="list-group-item p-4">

        <div class="row align-items-center">

            <div class="col-1">

                <i class="fa-solid fa-calendar-days fa-2x"></i>

            </div>

            <div class="col-4 fw-bold">

                Tanggal

            </div>

            <div class="col">

                {{ \Carbon\Carbon::parse($rapat->tanggal)->translatedFormat('d F Y') }}

            </div>

        </div>

    </div>

    <div class="list-group-item p-4">

        <div class="row align-items-center">

            <div class="col-1">

                <i class="fa-solid fa-clock fa-2x"></i>

            </div>

            <div class="col-4 fw-bold">

                Waktu

            </div>

            <div class="col">

                {{ substr($rapat->jam_mulai,0,5) }}

                -

                {{ substr($rapat->jam_selesai,0,5) }} WIB

            </div>

        </div>

    </div>

    <div class="list-group-item p-4">

        <div class="row align-items-center">

            <div class="col-1">

                <i class="fa-solid fa-location-dot fa-2x"></i>

            </div>

            <div class="col-4 fw-bold">

                Tempat

            </div>

            <div class="col">

                {{ $rapat->tempat }}

            </div>

        </div>

    </div>

    <div class="list-group-item p-4">

        <div class="row align-items-center">

            <div class="col-1">

                <i class="fa-solid fa-file-lines fa-2x"></i>

            </div>

            <div class="col-4 fw-bold">

                Agenda

            </div>

            <div class="col">

                {{ $rapat->agenda }}

            </div>

        </div>

    </div>

    <div class="list-group-item p-4">

        <div class="row align-items-center">

            <div class="col-1">

                <i class="fa-solid fa-user fa-2x"></i>

            </div>

            <div class="col-4 fw-bold">

                Dibuat Oleh

            </div>

            <div class="col">

                {{ $rapat->creator->nama ?? '-' }}

            </div>

        </div>

    </div>

    <div class="list-group-item p-4">

        <div class="row align-items-center">

            <div class="col-1">

                <i class="fa-solid fa-calendar-plus fa-2x"></i>

            </div>

            <div class="col-4 fw-bold">

                Dibuat Pada

            </div>

            <div class="col">

                {{ $rapat->created_at->translatedFormat('d F Y H:i') }}

            </div>

        </div>

    </div>

</div>