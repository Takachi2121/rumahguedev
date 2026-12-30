<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Mail\SendRABMail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class EmailController
{
    public function send(Request $request){
        $request->validate([
            'rab' => 'required|array|max:500'
        ]);

        // Hanya ke email pemilik akun, supaya tidak bisa dipakai mengirim spam
        Mail::to($request->user()->email)->send(new SendRABMail($request->rab));

        return response()->json(['message' => 'Email terkirim']);
    }

    public function previewPDF(Request $request){
        $request->validate(['rab' => 'required|array|max:500']);
        $rab = $request->input('rab');
        $user = Auth::user();

        $pdf = PDF::loadView('PDF.rab', compact('rab', 'user'));
        $pdf->getDomPDF()->render();
        $jumlah_halaman = $pdf->getDomPDF()->get_canvas()->get_page_count();

        return view('PDF.rab', [
            'rab' => $rab,
            'user' => $user,
            'jumlah_halaman' => $jumlah_halaman
        ]);
    }
}
