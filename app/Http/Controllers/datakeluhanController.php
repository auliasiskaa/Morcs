<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class datakeluhanController extends Controller
{
    public function index()
    {
        return view('dashboard.datakeluhan');
    }
}
