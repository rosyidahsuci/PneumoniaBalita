<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('admin.pemetaan.peta2016');
    }

    public function peta2017()
    {
        return view('admin.pemetaan.peta2017');
    }

    public function peta2018()
    {
        return view('admin.pemetaan.peta2018');
    }

    public function peta2019()
    {
        return view('admin.pemetaan.peta2019');
    }
}