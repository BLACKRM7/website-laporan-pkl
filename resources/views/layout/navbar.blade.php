<!-- NAVBAR -->
<nav class="navbar">
    <a class="navbar-brand" href="{{ route('beranda') }}" aria-label="Kembali ke beranda">
        <span class="navbar-logo-box">
            <img src="{{ asset('sources/logo/logo-hummatech.png') }}" alt="Logo HUMMATECH">
        </span>
        <span class="logo">HUMMATECH</span>
    </a>

    <div class="menu">
        <a href="{{ route('beranda') }}" class="{{ request()->routeIs('beranda') ? 'active' : '' }}">Beranda</a>
        <a href="{{ route('profil') }}" class="{{ request()->routeIs('profil') ? 'active' : '' }}">Profil DUDI</a>
        <a href="{{ route('pm') }}" class="{{ request()->routeIs('pm') ? 'active' : '' }}">Project Manager</a>
        <a href="{{ route('uiux') }}" class="{{ request()->routeIs('uiux') ? 'active' : '' }}">UI/UX Designer</a>
        <a href="{{ route('digmar') }}" class="{{ request()->routeIs('digmar') ? 'active' : '' }}">Digital Marketing</a>
        <a href="{{ route('backend') }}" class="{{ request()->routeIs('backend') ? 'active' : '' }}">Back End Developer</a>
    </div>
</nav>