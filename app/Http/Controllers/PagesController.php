<?php

namespace App\Http\Controllers;

class PagesController extends Controller
{
    public function about()
    {
        return view('public.about');
    }

    public function governance()
    {
        return view('public.governance');
    }

    public function legal()
    {
        return view('public.legal');
    }

    public function privacy()
    {
        return view('public.privacy');
    }

    public function accessibility()
    {
        return view('public.accessibility');
    }
}
