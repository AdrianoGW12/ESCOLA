<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PreMatricula extends Model
{
    protected $table = 'pre_matriculas';

    protected $fillable = [

        // ALUNO
        'nome_aluno',
        'data_nascimento',
        'sexo',
        'cpf_aluno',
        'rg_aluno',
        'serie',

        // RESPONSÁVEL
        'nome_responsavel',
        'cpf_responsavel',
        'telefone',
        'email',
        'endereco',

        // ESCOLA
        'escola_anterior',
        'turno',

        // OBSERVAÇÕES
        'observacoes',

        // RELAÇÃO COM USUÁRIO
        'usuario_id',
    ];

    public function documentos()
    {
        return $this->hasMany(Documento::class);
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }

    public $timestamps = false;
}
