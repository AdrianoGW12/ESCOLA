<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardAdminController extends Controller
{
    public function index()
    {
        return view('dashAdmin');
    }

    public function avisosAdmin()
    {
        return view('avisosAdmin');
    }
}
