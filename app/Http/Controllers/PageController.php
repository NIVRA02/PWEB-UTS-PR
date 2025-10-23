<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; 

class PageController extends Controller
{

    public function login()
    {
        return view('login');
    }


    public function dashboard(Request $request)
    {

        $username = $request->session()->get('username', 'Guest'); 
        return view('dashboard', ['username' => $username]);
    }


    public function pengelolaan()
    {

        $data_buku = [
            ['id' => 1, 'judul' => 'Dasar Pemrograman Web', 'penulis' => 'Ahmad', 'tahun' => 2024],
            ['id' => 2, 'judul' => 'Belajar Laravel 11', 'penulis' => 'Budi', 'tahun' => 2025],
            ['id' => 3, 'judul' => 'Struktur Data & Algoritma', 'penulis' => 'Citra', 'tahun' => 2023]
        ];


        return view('pengelolaan', ['daftar_buku' => $data_buku]);
    }


    public function profile(Request $request)
    {

        $username = $request->session()->get('username', 'Guest');
        $umur     = $request->session()->get('umur', 'tidak diketahui');
        $status   = $request->session()->get('status', 'non aktif');


        return view('profile', [
            'username' => $username,
            'umur'     => $umur,
            'status'   => $status
        ]);
    }


    public function handleLogin(Request $request)
    {
        $username = $request->input('username');
        $password = $request->input('password'); 


        $request->session()->put('username', $username);


        if ($username == 'arvin' && $password == '123') {
            $request->session()->put('umur', 19);
            $request->session()->put('status', 'aktif');
        } else {

            $request->session()->put('umur', 'tidak diketahui');
            $request->session()->put('status', 'non aktif');
        }


        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {

        $request->session()->forget('username');

        return redirect()->route('login');
    }
}