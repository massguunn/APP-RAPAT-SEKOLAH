<div class="sidebar">

    <div class="logo-section">

        <img src="{{ asset('assets/images/logo.jpeg') }}" alt="Logo">

        <h3>SMAN 1 KERUAK</h3>

    </div>

    <ul>

        <li class="active">
            <a href="dashboard">
                <i class="fa-solid fa-house"></i>
                Dashboard
            </a>
        </li>

        <li>
            <a href="{{ route('rapat.index') }}">
                <i class="fa-solid fa-calendar-days"></i>
                Jadwal Rapat
            </a>
        </li>

        {{-- <li>
            <a href="#">
                <i class="fa-solid fa-clipboard"></i>
                Rapat Saya
            </a>
        </li> --}}

        <li>
            <a href="notulen">
                <i class="fa-solid fa-file-lines"></i>
                Notulen
            </a>
        </li>

        {{-- <li>
            <a href="peserta">
                <i class="fa-solid fa-users"></i>
                Peserta Rapat
            </a>
        </li> --}}

        <li>
            <a href="#">
                <i class="fa-solid fa-user-tie"></i>
                Komite Sekolah
            </a>
        </li>

        <li>
            <a href="#">
                <i class="fa-solid fa-user-group"></i>
                Wali Murid
            </a>
        </li>

        <li>
            <a href="pengaturan">
                <i class="fa-solid fa-gear"></i>
                Pengaturan
            </a>
        </li>

    </ul>

</div>