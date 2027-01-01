<?php

namespace App\Http\Controllers;

class PublicPageController extends Controller
{
    public function home()
    {
        return view('landing');
    }

    public function masalahSolusi()
    {
        return view('pages.masalah-solusi');
    }

    public function fitur()
    {
        return view('pages.fitur');
    }

    public function alurKerja()
    {
        return view('pages.alur-kerja');
    }

    public function harga()
    {
        return view('pages.harga');
    }

    public function faq()
    {
        return view('pages.faq');
    }
}