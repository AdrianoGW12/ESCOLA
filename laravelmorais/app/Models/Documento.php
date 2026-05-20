<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Documento extends Model
{
    public $table = 'documentos_pre_matricula';

    public $fillable = [
        'pre_matricula_id',
        'tipo',
        'caminho_arquivo'
    ];

    public function preMatricula()
    {
        return $this->belongsTo(PreMatricula::class);
    }

    public $timestamps = false;
}
