<header class="main-header style-one">
    <!-- header-lower -->
    <div class="header-lower">
        <div class="outer-box">
            <div class="logo-box">
                <figure class="logo"><a href="{{ route('rumahgue') }}"><img src="{{ asset('assets/images/logo.svg') }}" alt="Rumahgue"></a></figure>
            </div>
            <div class="menu-area">
                <!--Mobile Navigation Toggler-->
                <div class="mobile-nav-toggler">
                    <i class="icon-bar"></i>
                    <i class="icon-bar"></i>
                    <i class="icon-bar"></i>
                </div>
                <nav class="main-menu navbar-expand-md navbar-light">
                    <div class="collapse navbar-collapse show clearfix" id="navbarSupportedContent">
                        <ul class="navigation clearfix">
                            <li><a href="#beranda">Beranda</a></li>
                            <li><a href="#properti">Properti</a></li>
                            <li><a href="#referensi">Referensi</a></li>
                            <li><a href="#berita">Berita</a></li>
                            <li><a href="#contact">Hubungi Kami</a></li>
                            <li>
                                <div class="header__right">
                                    <div class="header__right__button">
                                        <div class="header__submit__btn">
                                            @if ($user)
                                                <div class="user-dropdown">
                                                    <a href="javascript:void(0)" class="btn-1 dropdown-toggle" onclick="toggleDropdown(this)">
                                                        <i class="fa fa-user" style="margin-right: 6px;"></i>
                                                        {{ $user->nama }}
                                                        <span></span>
                                                    </a>
                                                    <ul class="dropdown-menu">
                                                        <li>
                                                            <a href="{{ route('profil') }}" class="profilLink">
                                                                <i class="fa fa-id-badge" style="margin-right: 8px;"></i> Profil
                                                            </a>
                                                        </li>
                                                        @if ($user->is_mitra)
                                                        <li>
                                                            <a href="{{ route('mitra') }}" class="profilLink">
                                                                <i class="fa fa-briefcase" style="margin-right: 8px;"></i> Dashboard Mitra
                                                            </a>
                                                        </li>
                                                        @endif
                                                        <li>
                                                            <form action="{{ route('rumahgue-logout') }}" method="POST" style="display: inline;">
                                                                @csrf
                                                                <button type="submit" class="logout-btn">
                                                                    <i class="fa fa-sign-out-alt" style="margin-right: 8px;"></i> Logout
                                                                </button>
                                                            </form>
                                                        </li>
                                                    </ul>
                                                </div>
                                            @else
                                                <a href="{{ route('login') }}" class="btn-1">
                                                    Masuk/Daftar
                                                    <span></span>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>
        </div>
    </div>

    <!--sticky Header-->
    <div class="sticky-header">
        <div class="container">
            <div class="outer-box">
                <div class="logo-box">
                    <figure class="logo"><a href="{{ route('rumahgue') }}"><img src="{{ asset('assets/images/logo.svg') }}" alt="Rumahgue"></a></figure>
                </div>
                <div class="menu-area">
                    <nav class="main-menu clearfix">
                        <!--Keep This Empty / Menu will come through Javascript-->
                    </nav>
                    <li>
                        <div class="header__right">
                            <div class="header__right__button">
                                <div class="header__submit__btn">
                                    @if ($user)
                                        <div class="user-dropdown">
                                            <a href="javascript:void(0)" class="btn-1 dropdown-toggle" onclick="toggleDropdown(this)">
                                                <i class="fa fa-user" style="margin-right: 6px;"></i>
                                                {{ $user->nama }}
                                                <span></span>
                                            </a>
                                            <ul class="dropdown-menu">
                                                <li>
                                                    <a href="{{ route('profil') }}" class="profilLink">
                                                        <i class="fa fa-id-badge" style="margin-right: 8px;"></i> Profil
                                                    </a>
                                                </li>
                                                @if ($user->is_mitra)
                                                <li>
                                                    <a href="{{ route('mitra') }}" class="profilLink">
                                                        <i class="fa fa-briefcase" style="margin-right: 8px;"></i> Dashboard Mitra
                                                    </a>
                                                </li>
                                                @endif
                                                <li>
                                                    <form action="{{ route('rumahgue-logout') }}" method="POST" style="display: inline;">
                                                        @csrf
                                                        <button type="submit" class="logout-btn">
                                                            <i class="fa fa-sign-out-alt" style="margin-right: 8px;"></i> Logout
                                                        </button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    @else
                                        <a href="{{ route('login') }}" class="btn-1">
                                            Masuk/Daftar
                                            <span></span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </li>
                </div>
            </div>
        </div>
    </div>
</header>
