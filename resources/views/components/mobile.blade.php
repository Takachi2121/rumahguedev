<div class="mobile-menu">
    <div class="menu-backdrop"></div>
    <div class="close-btn"><i class="fas fa-times"></i></div>

    <nav class="menu-box">
        <div class="nav-logo"><a href="index.html"><img src="{{ asset('assets/images/logo.svg') }}" alt="" title=""></a></div>
        <div class="menu-outer"></div>
        <div class="contact-info">
            <h4>Hubungi Kami</h4>
            <ul>
                <li>4, Jl. Bhineka Blok Bhineka No.26, RT.4/RW.2, Cipedak, Kec. Jagakarsa, Kota Jakarta Selatan, Daerah Khusus Ibukota Jakarta 12630</li>
                <li><a href="tel:+62811132324">+62 811132324</a></li>
                <li><a href="mailto:official.rnbpro@gmail.com">official.rnbpro@gmail.com</a></li>
            </ul>
        </div>
        <div class="social-links">
            <ul class="clearfix">
                <li><a href="index.html"><span class="fab fa-twitter"></span></a></li>
                <li><a href="index.html"><span class="fab fa-facebook-square"></span></a></li>
                <li><a href="index.html"><span class="fab fa-pinterest-p"></span></a></li>
                <li><a href="index.html"><span class="fab fa-instagram"></span></a></li>
                <li><a href="index.html"><span class="fab fa-youtube"></span></a></li>
            </ul>
        </div>
        <div class="header__right">
            <div class="header__right__button">
                <div class="header__submit__btn">
                    @if ($user)
                        <div class="user-dropdown" id="userDropdown">
                            <a href="javascript:void(0)" class="btn-1 dropdown-toggle" onclick="toggleDropdown()">
                                <i class="fa fa-user" style="margin-right: 6px;"></i>
                                {{ $user->nama }}
                                <span></span>
                            </a>
                            <ul class="dropdown-menu" id="dropdownMenu">
                                <li>
                                    <a href="#" class="profilLink">
                                        <i class="fa fa-id-badge" style="margin-right: 8px;"></i> Profil
                                    </a>
                                </li>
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
    </nav>
</div>
