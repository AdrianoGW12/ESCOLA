<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PreMatricula;
use App\Models\Documento;

class PreMatriculaController extends Controller
{
    public function index()
    {
        return view('prematricula');
    }

    public function create()
    {
        return view('novamatricula');
    }

    public function store(Request $request)
    {

        // SALVA PRÉ-MATRÍCULA

        $preMatricula = PreMatricula::create([

            'nome_aluno' => $request->nome_aluno,
            'data_nascimento' => $request->data_nascimento,
            'sexo' => $request->sexo,
            'cpf_aluno' => $request->cpf_aluno,
            'rg_aluno' => $request->rg_aluno,
            'serie' => $request->serie,

            'nome_responsavel' => $request->nome_responsavel,
            'cpf_responsavel' => $request->cpf_responsavel,
            'telefone' => $request->telefone,
            'email' => $request->email,
            'endereco' => $request->endereco,

            'escola_anterior' => $request->escola_anterior,
            'turno' => $request->turno,

            'observacoes' => $request->observacoes,

            'usuario_id' => session('usuario.id')
        ]);

        // DOCUMENTOS

        $documentos = [
            'certidao',
            'historico',
            'comprovante',
            'vacinacao'
        ];

        foreach ($documentos as $tipo) {

            if ($request->hasFile($tipo)) {

                $arquivo = $request->file($tipo);

                $path = $arquivo->store('documentos');

                Documento::create([
                    'pre_matricula_id' => $preMatricula->id,
                    'tipo' => $tipo,
                    'caminho_arquivo' => $path
                ]);
            }
        }

        return redirect()->back()->with('success', 'Pré-matrícula enviada com sucesso!');
    }
}
