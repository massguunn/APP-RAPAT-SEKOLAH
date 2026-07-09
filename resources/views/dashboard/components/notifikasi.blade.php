<div class="card shadow-sm">

    <div class="card-header">
        Notifikasi
    </div>

    <div class="card-body">

        @forelse($notifikasi as $rapat)

            <div class="alert alert-warning">

                <strong>{{ $rapat->judul }}</strong>

                <br>

                {{ \Carbon\Carbon::parse($rapat->tanggal)->translatedFormat('d F Y') }}

            </div>

        @empty

            <div class="alert alert-success">

                Tidak ada rapat dalam 7 hari ke depan.

            </div>

        @endforelse

    </div>

</div>