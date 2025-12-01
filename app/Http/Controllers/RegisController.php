<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class RegisController
{
    public function RegisterMitra(Request $request){
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email',
            'telepon' => 'required|numeric',
            'password' => 'required',
            'is_mitra' => 'boolean',
            'alamat' => 'required',
            'method' => 'required|in:email'
        ]);

        Session::put('pending_mitra', [
            'nama' => $request->nama,
            'email' => $request->email,
            'telepon' => $request->telepon,
            'password' => $request->password,
            'alamat' => $request->alamat
        ]);

        if($request->is_mitra){
            return redirect()->route('daftarMitra');
        }

        return response()->json(['success' => true]);
    }
}
