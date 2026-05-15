<?php

namespace App\Http\Controllers;

use App\Services\FuzzyEngine;
use Illuminate\Http\Request;

class FireExpertController extends Controller
{
    public function index(Request $request, FuzzyEngine $engine)
    {
        // استقبال القيم من الواجهة
        $temp = $request->input('temp', 0);
        $wind = $request->input('wind', 0);
        $dry  = $request->input('dry', 0);

        $result = $engine->runInference($temp, $wind, $dry);

        return view('fire-expert', compact('result', 'temp', 'wind', 'dry'));
    }
}