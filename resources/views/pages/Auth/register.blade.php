<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pendaftaran Mitra Rumahgue</title>

    <link href="{{ asset('assets/css/flaticon.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/font-awesome-all.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/bootstrap.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/register.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://unpkg.com/axios/dist/axios.min.js"></script>

    <link rel="icon" href="{{ asset('assets/images/icons/map-marker-2.svg') }}" type="image/svg+xml">
</head>
<body>

    <div class="container">
        <div class="stepper">
            <div class="step active">
                <div class="circle">1</div>
                <div>Data Mitra</div>
            </div>
            <div class="step">
                <div class="circle">2</div>
                <div>Data Lokasi</div>
            </div>
            <div class="step">
                <div class="circle">3</div>
                <div>Upload Foto</div>
            </div>
        </div>

        <form action="#" enctype="multipart/form-data">
            <div class="form-wrapper">
                <div class="col-md-12 mt-1" id="formData">
                    <div class="mb-3">
                        <h4>Data Perusahaan</h4>
                        <label for="namaPerusahaan">Nama Perusahaan</label>
                        <input type="text" class="form-control" value="{{ old('namaPerusahaan') }}" placeholder="Nama Perusahaan" nama="namaPerusahaan" id="namaPerusahaan">
                    </div>

                    <div class="mb-3">
                        <label for="deskripsiPerusahaan">Deskripsi Perusahaan</label>
                        <textarea name="deskPerusahaan" type="hidden" id="deskripsiPerusahaan" value="{{ old('deskPerusahaan') }}"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="deskLayanan">Jenis Layanan</label>
                        <select type="text" class="form-control" name="deskLayanan" id="deskLayanan">
                            <option value="Tidak Ada" class="d-none" {{ old('deskLayanan') == 'Tidak Ada' ? 'selected' : '' }}>Jenis Layanan</option>
                            <option value="Pembangunan" {{ old('deskLayanan') == 'Pembangunan' ? 'selected' : '' }}>Pembangunan</option>
                            <option value="Interior" {{ old('deskLayanan') == 'Interior' ? 'selected' : '' }}>Interior</option>
                            <option value="Arsitek" {{ old('deskLayanan') == 'Arsitek' ? 'selected' : '' }}>Arsitek</option>
                            <option value="Perizinan" {{ old('deskLayanan') == 'Perizinan' ? 'selected' : '' }}>Perizinan</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-12 mb-5 me-3 " id="formLokasi">
                    <div class="form-group mb-3 mt-3">
                        <h4 class="mb-3">Lokasi Perusahaan</h4>
                        <label for="lokasiProv">Lokasi Provinsi Perusahaan</label>
                        <select type="text" class="form-control" name="lokasiProv" id="lokProv">
                            <option class="d-none" value="{{ old('lokasiProv') }}" selected></option>
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label for="lokKab">Lokasi Kabupaten Perusahaan</label>
                        <select type="text" class="form-control" name="lokKab" id="lokKab">
                            <option class="d-none" value="{{ old('lokKab') }}" selected></option>
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label for="lokKota">Lokasi Kecamatan Perusahaan</label>
                        <select type="text" class="form-control" name="lokKecamatan" id="lokKecamatan">
                            <option class="d-none" value="{{ old('lokKecamatan') }}" selected></option>
                        </select>
                    </div>
                    <div class="form-group">
                        <hr>
                        <label for="jangkauanProv">Provinsi yang Dilayani</label>
                        <select type="text" class="form-control" name="jangkauanProv" id="jangkauanProv">
                            <option class="d-none" value="{{ old('jangkauanProv') }}" selected></option>
                        </select>
                    </div>
                </div>

                <div class="form-image" id="formImage">
                    <div class="image-show">
                        <img src="" alt="" id="previewImage">
                    </div>
                    <input type="file" class="object-fit-contain" accept="image/jpeg, image/jpg, image/png" id="inputGambar" name="logoUsaha">
                    <a href="javascript:void(0)" class="btn-ubah" onclick="document.getElementById('inputGambar').click()">
                        <i class="far fa-edit"></i>Upload Gambar
                    </a>
                </div>
            </div>
        </form>

        <div class="button-action">
            <a href="{{ route('login') }}" class="btn-cancel">
                <i class="fas fa-angle-left"></i>Batalkan
            </a>
            <button type="button" class="btn-back">
                <i class="fas fa-angle-left"></i>Kembali
            </button>
            <button type="button" class="btn-lanjut">
                Lanjutkan<i class="fas fa-angle-right"></i>
            </button>
        </div>

        <div class="loading-screen d-none" id="loading-screen">
            <div class="loading-content">
                <div class="spinner"></div>
                <p>Loading...</p>
            </div>
        </div>

    </div>
    <script src="{{ asset('assets/js/register.js') }}"></script>
</body>
</html>
