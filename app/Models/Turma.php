<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Turma extends Model
{
    use HasFactory;

    protected $table = "turmas";
    protected $primaryKey = "id";
    protected $fillable = ["name","codigo","curso"];

    public function turmaSalas()
    {
        return $this->hasMany(TurmaSala::class, 'turma_id');
    }

    public function salas()
    {
        return $this->belongsToMany(Sala::class, 'turma_salas', 'turma_id', 'sala_id')
                    ->withPivot(['seg','ter','quar','quin','sex','professor','materia']);
    }
}
