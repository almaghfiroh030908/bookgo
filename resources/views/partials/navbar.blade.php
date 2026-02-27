<header class="navbar">

    <div class="logo">
        <img src="{{ asset('assets/logo buku.png') }}" alt="logo">
        <span class="logo-text">BOOKGO</span>
    </div>

    <nav style="margin-left: auto;">
        {{-- landing tidak menampilkan tombol apa pun; navigasi dan profil hanya untuk halaman lain --}}
        @unless(request()->routeIs('landing'))
            @auth
                <a href="{{ route('user.home') }}" class="{{ request()->routeIs('user.home') ? 'active' : '' }}">Home</a>
                <a href="{{ route('user.koleksi') }}" class="{{ request()->routeIs('user.koleksi') ? 'active' : '' }}">Koleksi</a>
                <a href="{{ route('user.riwayat') }}" class="{{ request()->routeIs('user.riwayat') ? 'active' : '' }}">Riwayat</a>
            @else
                <a href="{{ route('login') }}" class="nav-login">Login</a>
            @endauth
        @endunless
    </nav>

    @auth
        @unless(request()->routeIs('landing'))
            <a href="{{ route('user.profile.show') }}" style="color: inherit; text-decoration: none;">
                <i class="fa-solid fa-user profile"></i>
            </a>
        @endunless
    @endauth

</header>
