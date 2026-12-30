<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PageController
{
    public function home(){
        $user = Auth::user();
        return view('home', compact('user'));
    }

    public function properti(Request $request){
        $kategori = $request->query('kategori');
        $kategori = in_array($kategori, config('rumahgue.kategori_properti'), true) ? $kategori : null;
        $daftar = collect(config('rumahgue.properti'))->when($kategori, fn ($semua) => $semua->where('kategori', $kategori));

        return view('pages.properti', compact('kategori', 'daftar'));
    }

    public function detailProperti(string $slug){
        $p = config('rumahgue.properti')[$slug] ?? abort(404);
        return view('pages.properti-detail', compact('p'));
    }

    public function berita(){
        return view('pages.berita');
    }

    public function detailBerita(string $slug){
        $b = config('rumahgue.berita')[$slug] ?? abort(404);
        return view('pages.berita-detail', compact('b'));
    }

    public function loginView(){
        $title = "Login ke Rumahgue";

        return view('pages.Auth.login', compact('title'));
    }

    public function registerMitra(){
        $title = "Daftar Mitra Rumahgue";

        return view('pages.Auth.register', compact('title'));
    }
}
