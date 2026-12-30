document.addEventListener("DOMContentLoaded", function() {
    const bg1 = document.querySelector('.bg-1');
    const bg2 = document.querySelector('.bg-2');

    let current = 1;
    let nextImage = 2;
    const totalImages = 3; // Login-View.jpg, Login-View2.jpg, Login-View3.jpg

    setInterval(() => {
        const active = current === 1 ? bg1 : bg2;
        const next = current === 1 ? bg2 : bg1;

        next.style.backgroundImage = `url('/assets/images/gallery/Login-View${nextImage === 1 ? '' : nextImage}.jpg')`;

        next.style.opacity = 1;
        active.style.opacity = 0;

        const duration = nextImage === 3 ? 2000 : 2000;

        setTimeout(() => {
            current = current === 1 ? 2 : 1;
            nextImage = nextImage === totalImages ? 1 : nextImage + 1;
        }, duration);
    }, 2000);

    document.getElementById('mitraCheck').addEventListener('change', function() {
        const mitraLabel = document.getElementById('daftar-user');
        if (this.checked) {
            mitraLabel.textContent = "Daftar sebagai Mitra";
            mitraLabel.onclick = function() {
                const inputs = document.querySelectorAll('.form-register input');
                const isEmpty = [...inputs].some(input => input.value.trim() === '');

                if (isEmpty) {
                    Swal.fire({
                        icon: 'error',
                        text: 'Pastikan semua field terisi',
                        showConfirmButton: false,
                        timer: 1500
                    });
                    return;
                }

                const formData = {
                    nama: document.getElementById('InputUsername').value,
                    email: document.getElementById('InputEmail').value,
                    telepon: document.getElementById('InputTelpon').value,
                    alamat: document.getElementById('InputAlamat').value,
                    is_mitra: 1,
                    password: document.getElementById('InputPass').value,
                    confirm_password: document.getElementById('ConfirmPass').value,
                    saldo: 0
                }

                if (formData.password !== formData.confirm_password) {
                    return Swal.fire({
                        icon: 'error',
                        text: 'Pastikan password dan konfirmasi password sama',
                        showConfirmButton: false,
                        timer: 1500
                    });
                }

                axios.post('/login/otp/request', formData, {
                    withCredentials: true,
                }).then(res => {
                    if(!res.data.success){
                        Swal.fire({
                            title: 'Kesalahan!',
                            text: res.data.message,
                            icon: 'error'
                        })
                    }

                    if(res.data.redirect){
                        window.location.href = res.data.redirect;
                    }
                }).catch(error => {
                    Swal.fire('Mohon Maaf', error.response?.data?.message || 'Terjadi kesalahan', 'error');
                });
            };
        } else {
            mitraLabel.textContent = "Daftar sebagai Pengguna";
            mitraLabel.onclick = function() {
                PopupOTP();
            };
        }
    });
});

function registerAnimate() {
    if (window.innerWidth >= 1088) {
        const loginImage = document.querySelector('.login-image');
        loginImage.style.transition = 'all .7 ease-in';
        loginImage.style.transform = 'translateX(-100%)';
        loginImage.style.borderTopLeftRadius = '0px';
        loginImage.style.borderBottomLeftRadius = '0px';
        loginImage.style.borderTopRightRadius = '50px';
        loginImage.style.borderBottomRightRadius = '50px';

        const imageLogo = document.querySelector('.login-logo');
        imageLogo.style.right = '720px';

        const formLogin = document.querySelector('.form-login');
        formLogin.style.zIndex = '1';
    }

    if (window.innerWidth <= 1088) {
        const formLogin = document.querySelector('.form-login');
        const formRegister = document.querySelector('.form-register');

        formLogin.style.animation = 'rotateLogin 1s ease-in';
        formRegister.style.animation = 'rotateRegister 1s ease-in';
        formLogin.style.zIndex = '1';
        formRegister.style.zIndex = '1001';
    }

    if (window.innerWidth <= 1476){
        const imageLogo = document.querySelector('.login-logo');
        imageLogo.style.left = '30px';
    }
}

function loginAnimate() {
    if (window.innerWidth >= 1088) {
        const loginImage = document.querySelector('.login-image');
        loginImage.style.transition = 'all .7 ease-in';
        loginImage.style.borderTopLeftRadius = '50px';
        loginImage.style.borderBottomLeftRadius = '50px';
        loginImage.style.borderTopRightRadius = '0px';
        loginImage.style.borderBottomRightRadius = '0px';

        const formLogin = document.querySelector('.form-register');
        formLogin.style.zIndex = '1';

        const imageLogo = document.querySelector('.login-logo');
        imageLogo.style.right = '30px';

        loginImage.style.transform = 'translateX(0%)';
    }

    if (window.innerWidth <= 1088) {
        const formLogin = document.querySelector('.form-login');
        const formRegister = document.querySelector('.form-register');

        formLogin.style.animation = 'rotateRegister 1s ease-in';
        formRegister.style.animation = 'rotateLogin 1s ease-in';
        formLogin.style.zIndex = '1001';
        formRegister.style.zIndex = '1';
    }
}

function togglePassword(inputId, iconSpan) {
    const input = document.getElementById(inputId);
    const icon = iconSpan.querySelector('i');

    const isPassword = input.type === "password";
    input.type = isPassword ? "text" : "password";

    if (isPassword) {
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');

    } else {
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

function PopupOTP(){
    const inputs = document.querySelectorAll('.form-register input');
    const isEmpty = [...inputs].some(input => input.value.trim() === '');

    if (isEmpty) {
        Swal.fire({
            icon: 'error',
            text: 'Pastikan semua field terisi',
            showConfirmButton: false,
            timer: 1500
        })
        return;
    }

    const formData = {
        nama: document.getElementById('InputUsername').value,
        email: document.getElementById('InputEmail').value,
        telepon: document.getElementById('InputTelpon').value,
        alamat: document.getElementById('InputAlamat').value,
        is_mitra: document.getElementById('mitraCheck').checked ? 1 : 0,
        password: document.getElementById('InputPass').value,
        confirm_password: document.getElementById('ConfirmPass').value,
        saldo: 0
    }

    if (formData.password !== formData.confirm_password) {
        return Swal.fire({
            icon: 'error',
            text: 'Pastikan password dan konfirmasi password sama',
            showConfirmButton: false,
            timer: 1500
        });
    }

    document.getElementById('loading-screen').style.display = 'flex';
    document.getElementById('loading-screen').style.zIndex = '99999';
    document.querySelector('.login-image').style.zIndex = '1';

    const payload = {
        nama: formData.nama,
        email: formData.email,
        telepon: formData.telepon,
        password: formData.password,
        alamat: formData.alamat,
        is_mitra: formData.is_mitra
    };

    fetch('/login/otp/request', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector("meta[name='csrf-token']").content
        },
        body: JSON.stringify(payload)
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById('loading-screen').style.display = 'none';
        document.getElementById('loading-screen').style.zIndex = '1';
        document.querySelector('.login-image').style.zIndex = '1000';

        if(!data.success){
            Swal.fire({
                icon: 'error',
                title: 'Mohon Maaf',
                text: data.message
            });
        }

        if(data.success){
            Swal.fire({
                title: 'Masukkan OTP',
                input: 'text',
                text: 'Masukkan OTP yang dikirim melalui email',
                imageUrl: 'https://cdn-icons-png.freepik.com/512/6711/6711567.png',
                imageAlt: 'Email OTP',
                imageWidth: 100,
                imageHeight: 100,
                inputAttributes: {
                    autocapitalize: 'off'
                },
                showDenyButton: true,
                confirmButtonText: 'Submit',
                denyButtonText: 'Kembali'
            }).then((result) => {
                if (result.isConfirmed) {
                    axios.post('/login/otp/verify-final', {
                        otp: result.value
                    })
                    .then(response => {
                        const data = response.data;
                        if (data.success) {
                            Swal.fire({
                                title: 'Berhasil',
                                text: 'Registrasi berhasil dilakukan!',
                                icon: 'success'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    document.getElementById('InputUsername').value = '';
                                    document.getElementById('InputEmail').value = '';
                                    document.getElementById('InputTelpon').value = '';
                                    document.getElementById('InputAlamat').value = '';
                                    document.getElementById('mitraCheck').checked = false;
                                    document.getElementById('InputPass').value = '';
                                    document.getElementById('ConfirmPass').value = '';
                                }

                                if (window.innerWidth >= 1088) {
                                    const loginImage = document.querySelector('.login-image');
                                    loginImage.style.transition = 'all .7 ease-in';
                                    loginImage.style.borderTopLeftRadius = '50px';
                                    loginImage.style.borderBottomLeftRadius = '50px';
                                    loginImage.style.borderTopRightRadius = '0px';
                                    loginImage.style.borderBottomRightRadius = '0px';

                                    const formLogin = document.querySelector('.form-register');
                                    formLogin.style.zIndex = '1';

                                    const imageLogo = document.querySelector('.login-logo');
                                    imageLogo.style.right = '30px';

                                    loginImage.style.transform = 'translateX(0%)';
                                }

                                if (window.innerWidth <= 1088) {
                                    const formLogin = document.querySelector('.form-login');
                                    const formRegister = document.querySelector('.form-register');

                                    formLogin.style.animation = 'rotateRegister 1s ease-in';
                                    formRegister.style.animation = 'rotateLogin 1s ease-in';
                                    formLogin.style.zIndex = '1001';
                                    formRegister.style.zIndex = '1';
                                }
                            });
                        } else {
                            Swal.fire('Gagal', data.message, 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error saat verifikasi OTP:', error);
                        Swal.fire('Error', 'Terjadi kesalahan saat verifikasi', 'error');
                    });
                }
            });
        } else {
            Swal.fire('', data.message, 'error');
            if (window.innerWidth <= 1088) {
                const formLogin = document.querySelector('.form-login');
                const formRegister = document.querySelector('.form-register');

                formLogin.style.zIndex = '1';
                formRegister.style.zIndex = '9999';
            }
        }
    }).catch(err => console.error(err));
}
