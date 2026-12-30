document.getElementById('inputGambar').addEventListener('change', function (e) {
    const preview = document.getElementById('previewImage');
    const file = e.target.files[0];

    if (file) {
        preview.src = URL.createObjectURL(file);
    }
});


$(document).ready(function () {
    $('.form-lokasi .form-group select').select2({
        width: '100%',
        dropdownAutoWidth: true,
        dropdownCssClass: 'limit-height'
    });

    $('.form-lokasi .form-group #jangkauanProv').select2({
        placeholder: 'Pilih Provinsi',
        width: '100%',
    })

    $('.form-lokasi .form-group #lokProv').select2({
        placeholder: 'Pilih Provinsi',
        width: '100%',
    })

    $('.form-lokasi .form-group #lokKab').select2({
        placeholder: 'Pilih Provinsi Terlebih Dahulu',
        width: '100%',
    })

    $('.form-lokasi .form-group #lokKecamatan').select2({
        placeholder: 'Pilih Kabupaten Terlebih Dahulu',
        width: '100%',
    })
});

document.addEventListener('DOMContentLoaded', function(){
    const steps = document.querySelectorAll('.stepper .step');
    const formImage = document.getElementById('formImage');
    const formData = document.getElementById('formData');
    const formLokasi = document.getElementById('formLokasi')

    const btnBack = document.querySelector('.btn-back');
    const btnLanjut = document.querySelector('.btn-lanjut');
    const btnCancel = document.querySelector('.btn-cancel');

    let currentStep = 0;

    function setStep(index){
        steps.forEach((step, i) => {
            step.classList.toggle("active", i === index);
        });

        btnBack.classList.toggle('d-none', index === 0);
        btnCancel.classList.toggle('d-none', index !== 0);

        if(index === 2){
            btnLanjut.innerHTML = 'Selesai<i class="far fa-save"></i>';
            btnLanjut.onclick = () => PopupOTP();
        }else{
            btnLanjut.innerHTML = 'Lanjutkan<i class="fas fa-angle-right"></i>';
            btnLanjut.onclick = () => {};
        }

        currentStep = index;
    }

    setStep(currentStep);

    btnLanjut.addEventListener("click", function(){
        if(currentStep === 0){
            // Pindah dari formData ke formLokasi
            formData.classList.add("slide-out");
            formData.classList.remove("slide-in-reverse");
            formData.style.zIndex = '3';
            formData.classList.add("d-none");

            formLokasi.classList.remove("d-none");
            formLokasi.style.display = 'block';
            formLokasi.classList.remove("slide-out-reverse");
            formLokasi.classList.remove("slide-in-reverse");
            formLokasi.classList.add("slide-in");
            formLokasi.style.zIndex = '50';
        }

        if(currentStep === 1){
            // Pindah dari formLokasi ke formImage
            formLokasi.classList.add("slide-out");
            formLokasi.classList.remove("slide-in-reverse");
            formLokasi.style.zIndex = '3';
            formLokasi.classList.add("d-none");

            formImage.classList.remove("d-none");
            formImage.style.display = 'block';
            formImage.classList.remove("slide-out-reverse");
            formImage.classList.add("slide-in");
            formImage.style.zIndex = '50';
        }

        if(currentStep < steps.length - 1){
            setStep(currentStep + 1);
        }
    });

    btnBack.addEventListener("click", function(){
        if(currentStep === 1){
            // Pindah dari formLokasi ke formData
            formLokasi.classList.add("slide-out-reverse");
            formLokasi.classList.remove("slide-in");
            formLokasi.style.zIndex = '3';
            formLokasi.classList.add("d-none");

            formData.classList.remove("d-none");
            formData.style.display = 'block';
            formData.classList.remove("slide-out");
            formData.classList.add("slide-in-reverse");
            formData.style.zIndex = '50';
        }

        if(currentStep === 2){
            // Pindah dari formImage ke formLokasi
            formImage.classList.add("slide-out-reverse");
            formImage.classList.remove("slide-in");
            formImage.style.zIndex = '3';
            formImage.classList.add("d-none");

            formLokasi.classList.remove("d-none");
            formLokasi.style.display = 'block';
            formLokasi.classList.remove("slide-out");
            formLokasi.classList.add("slide-in-reverse");
            formLokasi.style.zIndex = '50';
        }

        if(currentStep > 0){
            setStep(currentStep - 1);
        }
    });

    ClassicEditor
        .create(document.querySelector('#deskripsiPerusahaan'),{
            toolbar: [
                'bold', 'italic', 'bulletedList', 'numberedList', 'undo', 'redo'
            ],
            removePlugins: [
                'MediaEmbed', // video
                'BlockQuote', // quote
                'Indent', 'IndentBlock', // indent fitur
                'Table', 'TableToolbar', // kalau mau matikan tabel juga
                'ImageUpload', // matikan upload gambar (opsional)
                'EasyImage', // matikan image dari cloud (opsional)
                'LinkImage', // image dengan link
                'ImageToolbar', 'ImageCaption', 'ImageStyle' // image tools
            ]
        }).then(editor => {
            const el = editor.ui.view.editable.element;
            el.style.width = '340px';
            el.style.height = '172px';
            el.style.whiteSpace = 'normal';
            el.style.resize = 'none';
            el.style.boxSizing = 'border-box';
            window.myEditor = editor;
        })
        .catch(error => {
            console.error(error);
        });
});

function PopupOTP() {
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

    // ============================
    // 1. TAMPILKAN LOADING
    // ============================
    document.getElementById('loading-screen').style.display = 'flex';
    document.getElementById('loading-screen').style.zIndex = '99999';
    document.querySelector('.container').style.zIndex = '1';

    let formDataToSend = new FormData();
    formDataToSend.append('nama_perusahaan', document.getElementById('namaPerusahaan').value);
    formDataToSend.append('desk_perusahaan', window.myEditor.getData());
    formDataToSend.append('logo_url', document.getElementById('inputGambar').files[0]);
    formDataToSend.append('jangkauanProvinsi', document.getElementById('jangkauanProv').value);
    formDataToSend.append('lok_provinsi', document.getElementById('lokProv').value);
    formDataToSend.append('lok_kab', document.getElementById('lokKab').value);
    formDataToSend.append('lok_kec', document.getElementById('lokKecamatan').value);
    formDataToSend.append('desk_layanan', document.getElementById('deskLayanan').value);

    axios.post('/login/otp/verify-mitra', formDataToSend, {
        headers: {
            'X-CSRF-TOKEN': document.querySelector("meta[name='csrf-token']").content,
            'Accept': 'application/json',
            'Content-Type': 'multipart/form-data'
        }
    })
    .then(response => {
        const data = response.data;

        // ============================
        // 2. SEMBUNYIKAN LOADING
        // ============================
        document.getElementById('loading-screen').style.display = 'none';

        if (data.success) {
            Swal.fire({
                title: 'Masukkan OTP',
                input: 'text',
                text: 'Masukkan OTP yang dikirim melalui email',
                confirmButtonText: 'Submit',
                showDenyButton: true,
            }).then((result) => {

                if (result.isConfirmed) {

                    // tampilkan loading
                    document.getElementById('loading-screen').style.display = 'flex';

                    axios.post('/login/otp/verify-final', {
                        otp: result.value
                    })
                    .then(response => {
                        const data = response.data;

                        document.getElementById('loading-screen').style.display = 'none';

                        if (data.success) {
                            Swal.fire({
                                title: 'Berhasil',
                                text: 'Registrasi berhasil dilakukan!',
                                icon: 'success'
                            }).then(() => {
                                window.location.href = data.redirect;
                            });
                        } else {
                            Swal.fire('Gagal', data.message, 'error');
                        }
                    })
                    .catch(err => {
                        console.error("ERROR VERIFIKASI FINAL:", err);
                        Swal.fire('Terjadi kesalahan', 'Silakan coba lagi', 'error');
                    });
                }

            });
        } else {
            Swal.fire('Gagal', data.message || 'Terjadi kesalahan', 'error');
        }
    })
    .catch(error => {
        document.getElementById('loading-screen').style.display = 'none';
        console.error("Status:", error.response?.status);
        console.error("Response:", error.response?.data);

        const pesan = error.response?.data?.message;
        if (pesan === 'session_expired') {
            Swal.fire('Data pendaftaran tidak ditemukan', 'Isi dulu data akunmu di halaman daftar.', 'info')
                .then(() => window.location.href = '/login');
            return;
        }
        Swal.fire('Belum bisa dikirim', pesan || 'Silakan coba lagi', 'error');
    });
}



function capitalizeWords(text) {
    return text
        .toLowerCase()
        .split(' ')
        .map(word => word.charAt(0).toUpperCase() + word.slice(1))
        .join(' ');
}

document.addEventListener('DOMContentLoaded', function(){
    const jangkauanProvinsi = document.getElementById('jangkauanProv');

    axios.get('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json')
    .then(response => {
        const provinces = response.data;
        provinces.forEach(provinsi => {
            const option = document.createElement('option');
            option.value = provinsi.id;
            option.textContent = capitalizeWords(provinsi.name);
            jangkauanProvinsi.appendChild(option);
        });
    });
});

document.addEventListener('DOMContentLoaded', function(){
    const lokasiProv = document.getElementById('lokProv');
    const lokasiKab = document.getElementById('lokKab');
    const lokasiKecamatan = document.getElementById('lokKecamatan');

    lokasiProv.innerHTML = '<option value="" class="d-none">Pilih Provinsi</option>';

    // Ambil Provinsi
    axios.get(`https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json`)
        .then(response => {
            const provinsi = response.data;

            provinsi.forEach(prov => {
                const option = document.createElement('option');
                option.value = prov.id;
                option.textContent = capitalizeWords(prov.name);
                lokasiProv.appendChild(option);
            });
        });

    // Event Listener untuk Lokasi Provinsi
    $('#lokProv').on('change', function() {
        const provinsi = $(this).val();

        if (!provinsi) return;

        // Reset Kab/Kota ketika Provinsi berubah
        lokasiKab.innerHTML = '<option value="">Pilih Kabupaten</option>';

        // Ambil Kabupaten berdasarkan Provinsi
        axios.get(`https://www.emsifa.com/api-wilayah-indonesia/api/regencies/${provinsi}.json`)
        .then(response => {
            const kabupaten = response.data;

            kabupaten.forEach(kab => {
                const option = document.createElement('option');
                option.value = kab.id;
                option.textContent = capitalizeWords(kab.name);
                lokasiKab.appendChild(option);
            });
        })
        .catch(error => {
            console.error('Error fetching kabupaten data:', error);
        });
    });

    $('#lokKab').on('change', function() {
        const kecamatan = $(this).val();

        if (!kecamatan) return;

        lokasiKecamatan.innerHTML = '<option value="">Pilih Kecamatan</option>';

        axios.get(`https://www.emsifa.com/api-wilayah-indonesia/api/districts/${kecamatan}.json`)
        .then(response => {
            const kecamatanData = response.data;

            kecamatanData.forEach(kota => {
                const option = document.createElement('option');
                option.value = kota.id;
                option.textContent = capitalizeWords(kota.name);
                lokasiKecamatan.appendChild(option);
            });
        })
        .catch(error => {
            console.error('Error fetching kota data:', error);
        });
    });
});
