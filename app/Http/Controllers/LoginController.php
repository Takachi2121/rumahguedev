<?php

namespace App\Http\Controllers;

use App\Models\Mitra;
use App\Models\User;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Session;

class LoginController
{
    public function login(Request $request){
        $email = $request->input('email');
        $password = $request->input('password');

        // Maksimal 5 kali salah per menit
        $kunci = 'login:' . Str::lower((string) $email) . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($kunci, 5)) {
            return redirect()->back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Terlalu banyak percobaan. Coba lagi dalam ' . RateLimiter::availableIn($kunci) . ' detik.']);
        }

        $user = User::where('email', $email)->first();

        if($user && Hash::check((string) $password, $user->katasandi)){
            RateLimiter::clear($kunci);
            Auth::login($user);
            return redirect()->intended(route('rumahgue'));
        }else{
            RateLimiter::hit($kunci);
            return redirect()->back()->withInput($request->only('email'))->withErrors(['email' => 'Email atau password salah']);
        }
    }

    public function requestOTP(Request $request){
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email',
            'telepon' => 'required|digits_between:1,15',
            'password' => 'required|min:8',
            'is_mitra' => 'boolean',
            'alamat' => 'required'
        ], [
            'required' => 'Pastikan semua field terisi.',
            'email' => 'Isi alamat email yang benar.',
            'telepon.digits_between' => 'Nomor telepon hanya boleh berisi angka.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        if(User::where('email', $request->email)->first()){
            return response()->json([
                'success' => false,
                'message' => 'Email sudah terdaftar'
            ]);
        }

        if ($pesan = $this->batasiOtp($request)) {
            return response()->json(['success' => false, 'message' => $pesan]);
        }

        $otp = random_int(100000, 999999);

        $sessionData = [
            'nama'       => $request->nama,
            'email'      => $request->email,
            'telepon'    => $request->telepon,
            'password'   => Hash::make($request->password),
            'alamat'     => $request->alamat,
            'is_mitra'   => $request->is_mitra ? 1 : 0,
            'otp'        => $otp,
            'created_at' => now()
        ];

        // SIMPAN SESSION (hanya satu pendaftaran yang aktif)
        Session::forget(['pending_user', 'pending_mitra']);
        if ($request->input('is_mitra')) {
            Session::put('pending_mitra', $sessionData);
        } else {
            Session::put('pending_user', $sessionData);
        }

        // USER BIASA → kirim OTP SEKARANG
        if ($request->is_mitra == 0) {
            Mail::send('emails.verify-email', [
                'user_name' => $sessionData['nama'],
                'otp' => $otp
            ], function($msg) use ($request) {
                $msg->to($request->email)->subject('Verifikasi Akun Rumahgue');
            });
        }

        return response()->json([
            'success' => true,
            'message' => 'Mitra Status: ' . ($request->is_mitra ? '1' : '0'),
            'redirect' => $request->is_mitra ? route('daftarMitra') : null
        ]);
    }

    // ===========================
    //   SUBMIT FORM MITRA
    // ===========================
    public function submitMitraForm(Request $request)
    {
        $sessionData = Session::get('pending_mitra');

        if (!$sessionData) {
            return response()->json([
                'success' => false,
                'message' => 'session_expired'
            ], 400);
        }

        // Validasi form MITRA
        $request->validate([
            'nama_perusahaan' => 'required',
            'desk_perusahaan' => 'required',
            'logo_url' => 'required|file|mimes:jpg,jpeg,png|max:2048',
            'jangkauanProvinsi' => ['required', Rule::in(array_keys(config('rumahgue.provinsi')))],
            'lok_provinsi' => 'required',
            'lok_kab' => 'required',
            'lok_kec' => 'required',
            'desk_layanan' => ['required', Rule::in(config('rumahgue.layanan'))]
        ], [
            'logo_url.required' => 'Pilih gambar logo dulu.',
            'logo_url.*' => 'Logo harus berupa gambar JPG atau PNG, maksimal 2 MB.',
            'desk_layanan.*' => 'Pilih jenis layanan dulu.',
            'required' => 'Pastikan semua field terisi.',
        ]);

        if ($pesan = $this->batasiOtp($request)) {
            return response()->json(['success' => false, 'message' => $pesan]);
        }

        // Kode baru setiap kali dikirim, supaya 10 menitnya dihitung dari email ini
        $sessionData['otp'] = random_int(100000, 999999);
        $sessionData['created_at'] = now();
        $sessionData['salah'] = 0;

        // SIMPAN DATA FORM KE SESSION
        $sessionData['nama_usaha'] = $request->nama_perusahaan;
        $sessionData['desk_usaha'] = $request->desk_perusahaan;
        $sessionData['jangkauan_provinsi'] = $request->jangkauanProvinsi;
        $sessionData['lok_provinsi'] = $request->lok_provinsi;
        $sessionData['lok_kab'] = $request->lok_kab;
        $sessionData['lok_kec'] = $request->lok_kec;
        $sessionData['desk_layanan'] = $request->desk_layanan;

        // Upload logo
        if ($request->hasFile('logo_url')) {
            $file = $request->file('logo_url');
            $filename = 'logo_' . Str::random(10) . '.' . $file->extension();
            $file->storeAs('mitra', $filename, 'public');
            $sessionData['logo_url'] = $filename;
        }

        Session::put('pending_mitra', $sessionData);

        // 📌 PASTIKAN VIEW EMAIL ADA
        if (!view()->exists('emails.verify-email')) {
            return response()->json([
                'success' => false,
                'message' => 'email_view_missing'
            ], 500);
        }

        // 📌 KIRIM EMAIL OTP
        try {
            Mail::send('emails.verify-email', [
                'user_name' => $sessionData['nama'],
                'otp' => $sessionData['otp']
            ], function($msg) use ($sessionData) {
                $msg->to($sessionData['email'])->subject('Verifikasi Akun Rumahgue');
            });

        } catch (\Exception $e) {
            report($e);
            return response()->json([
                'success' => false,
                'message' => 'Email OTP gagal dikirim. Coba lagi sebentar lagi.'
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'otp_sent'
        ]);
    }


    // ===========================
    //   VERIFIKASI OTP
    // ===========================
    public function verifyRegister(Request $request) {
        $isMitra = Session::has('pending_mitra');
        $sessionData = $isMitra ? Session::get('pending_mitra') : Session::get('pending_user');

        if (!$sessionData) {
            return response()->json([
                'success' => false,
                'message' => 'Session tidak ditemukan. Silakan daftar ulang!'
            ]);
        }

        // cek expired
        if ($sessionData['created_at']->diffInMinutes(now()) > 10) {
            Session::forget('pending_user');
            Session::forget('pending_mitra');
            return response()->json([
                'success' => false,
                'message' => 'OTP sudah kadaluarsa. Silakan daftar ulang!'
            ]);
        }

        // cek OTP
        if ((string) $request->otp !== (string) $sessionData['otp']) {
            // 5 kali salah: kode hangus, supaya tidak bisa ditebak berulang-ulang
            $sessionData['salah'] = ($sessionData['salah'] ?? 0) + 1;
            if ($sessionData['salah'] >= 5) {
                Session::forget(['pending_user', 'pending_mitra']);
                return response()->json(['success' => false, 'message' => 'OTP salah 5 kali. Silakan daftar ulang!']);
            }
            Session::put($isMitra ? 'pending_mitra' : 'pending_user', $sessionData);

            return response()->json([
                'success' => false,
                'message' => 'OTP salah!'
            ]);
        }

        // INSERT USER
        $user = User::create([
            'nama'      => $sessionData['nama'],
            'email'     => $sessionData['email'],
            'telepon'   => $sessionData['telepon'],
            'alamat'    => $sessionData['alamat'],
            'is_mitra'  => $sessionData['is_mitra'],
            'katasandi' => $sessionData['password'],
            'active'    => 1,
            'fb_id'     => null,
            'g_id'      => null,
            'id_verify' => 1
        ]);

        // Jika mitra → insert data mitra
        if ($isMitra) {
            DB::table('mitra')->insert([
                'id_member' => $user->id,
                'nama_usaha' => $sessionData['nama_usaha'],
                'desk_usaha' => $sessionData['desk_usaha'],
                'logo_url' => $sessionData['logo_url'] ?? null,
                'telepon' => $user->telepon,
                'email' => $user->email,
                'jangkauan_provinsi' => $sessionData['jangkauan_provinsi'],
                'lok_provinsi' => $sessionData['lok_provinsi'],
                'lok_kab' => $sessionData['lok_kab'],
                'lok_kec' => $sessionData['lok_kec'],
                'lok_lengkap' =>  $user->alamat,
                'desk_layanan' => $sessionData['desk_layanan']
            ]);
        }

        // INSERT verify
        DB::table('verify')->insert([
            'id_user' => $user->id,
            'token' => md5($sessionData['otp']),
            'create_at' => $sessionData['created_at']->format('Ymd')
        ]);

        // Bersihkan session
        Session::forget('pending_user');
        Session::forget('pending_mitra');

        return response()->json([
            'success' => true,
            'redirect' => route('login')
        ]);
    }

    public function logout(){
        Auth::logout();
        Session::invalidate();
        Session::regenerateToken();
        return redirect()->route('rumahgue');
    }

    // Maksimal 5 email OTP per 10 menit dari satu alamat IP
    private function batasiOtp(Request $request): ?string
    {
        $kunci = 'otp:' . $request->ip();
        if (RateLimiter::tooManyAttempts($kunci, 5)) {
            return 'Terlalu banyak permintaan OTP. Coba lagi dalam ' . ceil(RateLimiter::availableIn($kunci) / 60) . ' menit.';
        }
        RateLimiter::hit($kunci, 600);
        return null;
    }
}
