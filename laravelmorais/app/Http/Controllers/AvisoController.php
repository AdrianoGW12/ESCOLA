<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aviso;

class AvisoController extends Controller
{
    public function index()
    {
        $avisos = Aviso::latest()->get();

        return view('avisosAdmin', compact('avisos'));
    }

    public function store(Request $request)
    {
        $request->validate([

            'titulo' => 'required',

            'descricao' => 'required'

        ]);

        Aviso::create([

            'titulo' => $request->titulo,

            'descricao' => $request->descricao

        ]);

        return redirect()->back();
    }

    public function destroy($id)
    {
        $aviso = Aviso::findOrFail($id);

        $aviso->delete();

        return redirect()->back();
    }

    public function responsavel()
    {
        $avisos = Aviso::latest()->get();

        return view('avisosResponsaveis', compact('avisos'));
        // return view('avisosResponsaveis');
    }

    public function edit($id)
    {
        $aviso = Aviso::findOrFail($id);

        return view('editarAviso', compact('aviso'));
    }

    public function update(Request $request, $id)
    {
        $aviso = Aviso::findOrFail($id);

        $aviso->update([
            'titulo' => $request->titulo,
            'descricao' => $request->descricao
        ]);

        return redirect()->route('avisos.admin');
    }
}
