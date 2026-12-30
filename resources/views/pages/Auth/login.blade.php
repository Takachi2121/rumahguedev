<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Rumahgue</title>

    <link href="{{ asset('assets/css/font-awesome-all.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/flaticon.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/additional.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/bootstrap.css') }}" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link rel="icon" href="{{ asset('assets/images/icons/map-marker-2.svg') }}" type="image/svg+xml">
</head>
<body>
    @error ('session')
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '{{ $message }}',
            })
        </script>
    @enderror

    @error('email')
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '{{ $message }}',
            })
        </script>
    @enderror

    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '{{ session('success') }}',
            })
        </script>
    @endif

    <div class="login-container">
        <div class="row">
            <div class="col-md-6 form-login">
                <form action="{{ route('loginVerify') }}" method="POST">
                    @csrf
                    <h3>Login ke Rumahgue</h3>
                    <div class="form-group">
                        <input type="email" class="form-control" name="email" id="InputEmail1" placeholder="Email" value="{{ old('email') }}" required>
                    </div>
                    <div class="form-group pass-eye">
                        <input type="password" class="form-control" name="password" id="InputPass1" placeholder="Password">
                        <span class="toggle-password" onclick="togglePassword('InputPass1', this)"><i class="fa fa-regular fa-eye"></i></span>
                    </div>
                    <a href="{{ route('password.request') }}" class="lupa-password">Lupa password?</a>
                    <button type="submit" class="submit-login">Masuk</button>
                </form>
                <div class="social-account">
                    <p>Atau Login Dengan</p>
                    <a href="{{ route('redirect') }}" class="social-btn">
                        <button class="social">
                            <img src="{{ asset('assets/images/icons/google.png') }}" width="28" height="28" alt="Google">
                            <p>Google</p>
                        </button>
                    </a>
                    <div class="register">
                        <p>Tidak punya akun?</p>
                        <a href="javascript:void(0)" onclick="registerAnimate()" class="register">
                            Daftar Sekarang
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 bg-slideshow login-image" style="background-image: url('/assets/images/gallery/Login-View.jpg');">
                <div class="bg-layer bg-1"></div>
                <div class="bg-layer bg-2"></div>
                <img src="{{ asset('assets/images/logo.svg') }}" alt="Logo Rumahgue" class="login-logo">
            </div>

            <div class="col-md-6 form-register">
                <form action="#">
                    <h3>Daftar ke Rumahgue</h3>
                    <div class="form-group">
                        <input type="text" class="form-control" id="InputUsername" name="nama" placeholder="Username" required>
                    </div>
                    <div class="form-group">
                        <input type="email" class="form-control" id="InputEmail" name="email" placeholder="Email" required>
                    </div>
                    <div class="form-group">
                        <input type="tel" class="form-control" maxlength="14" id="InputTelpon" name="telepon" placeholder="Telp" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');" placeholder="Nomor Telepon" required>
                    </div>
                    <div class="form-group">
                        <input type="text" class="form-control" id="InputAlamat" name="alamat" placeholder="Alamat" required>
                    </div>
                    <div class="form-group pass-eye">
                        <input type="password" class="form-control" id="InputPass" name="password" placeholder="Password (minimal 8 karakter)" minlength="8" required>
                        <span class="toggle-password" onclick="togglePassword('InputPass', this)"><i class="fa fa-regular fa-eye"></i></span>
                    </div>
                    <div class="form-group pass-eye">
                        <input type="password" class="form-control" id="ConfirmPass" name="confirm_password" placeholder="Confirm Password" required>
                        <span class="toggle-password" onclick="togglePassword('ConfirmPass', this)"><i class="fa fa-regular fa-eye"></i></span>
                    </div>

                    <div class="form-group forget-check">
                        <label class="form-check-label">Daftar sebagai mitra Rumahgue</label>
                        <div class="check">
                            <input type="checkbox" class="form-check-input" name="is_mitra" id="mitraCheck" style="border-radius: 30%;">
                            &nbsp;
                        </div>
                    </div>
                    <button type="button" onclick="PopupOTP()" id="daftar-user" class="submit-login">Daftar sebagai Pengguna</button>
                </form>
                <div class="register">
                    <p>Sudah punya akun?</p>
                    <a href="javascript:void(0)" onclick="loginAnimate()" class="register">
                        Login Sekarang
                    </a>
                </div>

                <div class="loading-screen" id="loading-screen">
                    <div class="loading-content">
                        <div class="spinner"></div>
                        <p>Loading...</p>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script src="{{ asset('assets/js/login.js') }}"></script>
</body>
</html>

