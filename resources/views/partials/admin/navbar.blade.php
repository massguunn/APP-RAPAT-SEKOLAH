<nav class="navbar-custom">
    <div class="navbar-left">
       <button id="toggleSidebar" class="menu-btn">
        <i class="fa-solid fa-bars"></i>
       </button>
    </div>
    <div class="navbar-right">

        <button class="icon-btn">
            <i class="fa-solid fa-bell"></i>
        </button>

        <div class="user-info">

            <img src="{{ asset('assets/images/user.png') }}" alt="User">

            <div>

                <h6>@if(auth()->check())
                    {{ auth()->user()->nama }}
                @endif</h6>

            </div>

            <i class="fa-solid fa-chevron-down"></i>

        </div>

    </div>


</nav>
