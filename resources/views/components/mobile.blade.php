<div class="mobile-menu">
    <div class="menu-backdrop"></div>
    <div class="close-btn"><i class="fas fa-times"></i></div>

    <nav class="menu-box">
        <div class="nav-logo"><a href="{{ route('rumahgue') }}"><img src="{{ asset('assets/images/logo.svg') }}" alt="Rumahgue" title=""></a></div>
        <div class="menu-outer"></div>
        <div class="contact-info">
            <h4>Hubungi Kami</h4>
            <ul>
                <li>{{ config('rumahgue.kontak.alamat') }}</li>
                <li><a href="tel:{{ config('rumahgue.kontak.telepon') }}">{{ config('rumahgue.kontak.telepon') }}</a></li>
                <li><a href="mailto:{{ config('rumahgue.kontak.email') }}">{{ config('rumahgue.kontak.email') }}</a></li>
            </ul>
        </div>
        <div class="social-links">
            <ul class="clearfix">
                @foreach (['twitter' => 'fa-twitter', 'facebook' => 'fa-facebook-square', 'pinterest' => 'fa-pinterest-p', 'instagram' => 'fa-instagram', 'youtube' => 'fa-youtube'] as $nama => $ikon)
                    @if (config("rumahgue.sosial.$nama"))
                        <li><a href="{{ config("rumahgue.sosial.$nama") }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($nama) }}"><span class="fab {{ $ikon }}"></span></a></li>
                    @endif
                @endforeach
            </ul>
        </div>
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
    </nav>
</div>
