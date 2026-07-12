<?php

namespace App\Http\Controllers;

use App\Models\pengaturan;
use Illuminate\Http\Request;


class PengaturanController extends Controller
{
    public function index(Request $request)
    {
        return view('pengaturan.index');
    }
}
