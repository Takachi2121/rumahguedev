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

    public function loginView(){
        $title = "Login ke Rumahgue";

        return view('pages.Auth.login', compact('title'));
    }

    public function registerMitra(){
        $title = "Daftar Mitra Rumahgue";

        return view('pages.Auth.register', compact('title'));
    }
}
