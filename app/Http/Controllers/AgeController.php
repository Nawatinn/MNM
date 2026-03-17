<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AgeController extends Controller
{
    function showformtinhtuoi()
    {
        return view('age');
    }

    function tinhtuoi(Request $request)
    {
        $namsinh = $request->namsinh;
        $tuoi = date('Y') - $namsinh;

        return view('age', compact('tuoi'));
    }
}