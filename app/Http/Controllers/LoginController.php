<?php

namespace App\Http\Controllers;

use App\Models\Mitra;
use App\Models\User;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Session;

class LoginController
{
    public function login(Request $request){
        $email = $request->input('email');
        $password = $request->input('password');

        $user = User::where('email', $email)->first();

        if($user && Hash::check($password, $user->katasandi)){
            Auth::login($user);
            return redirect()->route('rumahgue');
        }else{
            return redirect()->back()->withInput()->withErrors(['email' => 'Email atau password salah']);
        }
    }

    public function requestOTP(Request $request){
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email',
            'telepon' => 'required|numeric',
            'password' => 'required',
            'is_mitra' => 'boolean',
            'alamat' => 'required'
        ]);

        if(User::where('email', $request->email)->first()){
            return response()->json([
                'success' => false,
                'message' => 'Email sudah terdaftar'
            ]);
        }

        $otp = rand(100000, 999999);

        $sessionData = [
            'nama'       => $request->nama,
            'email'      => $request->email,
            'telepon'    => $request->telepon,
            'password'   => $request->password,
            'alamat'     => $request->alamat,
            'is_mitra'   => $request->is_mitra ? 1 : 0,
            'otp'        => $otp,
            'created_at' => now()
        ];

        // SIMPAN SESSION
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
            'logo_url' => 'required',
            'jangkauanProvinsi' => 'required',
            'lok_provinsi' => 'required',
            'lok_kab' => 'required',
            'lok_kec' => 'required',
            'desk_layanan' => 'required'
        ]);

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
            $filename = 'logo_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public/assets/images/profil/mitra', $filename);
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
            return response()->json([
                'success' => false,
                'message' => 'email_failed',
                'error' => $e->getMessage()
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
        if (now()->diffInMinutes($sessionData['created_at']) > 10) {
            Session::forget('pending_user');
            Session::forget('pending_mitra');
            return response()->json([
                'success' => false,
                'message' => 'OTP sudah kadaluarsa. Silakan daftar ulang!'
            ]);
        }

        // cek OTP
        if ($request->otp != $sessionData['otp']) {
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
            'katasandi' => Hash::make($sessionData['password']),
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
        return redirect()->route('rumahgue');
    }
}
