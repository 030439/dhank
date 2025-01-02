<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KarahiController extends Controller
{
    public function index()
    {
        return view('karahi.index');
    }
    public function designReceive()
    {
        return view('karahi.design-receive');
    }
}
