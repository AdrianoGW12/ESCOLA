<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Aviso;

class DashboardResponsavelController extends Controller
{
    public function index()
    {
        $ultimoAviso = Aviso::latest()->first();

        return view('dashboardResponsavel', ['ultimoAviso' => $ultimoAviso]);
    }
}
