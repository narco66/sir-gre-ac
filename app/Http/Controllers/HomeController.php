<?php

namespace App\Http\Controllers;

use App\Services\PublicData;

class HomeController extends Controller
{
    public function index()
    {
        return view('public.home', [
            'stats' => PublicData::stats(),
            'modules' => PublicData::modules(),
            'updates' => PublicData::updates(),
            'partners' => PublicData::partners(),
            'memberStates' => PublicData::memberStates(),
        ]);
    }
}
