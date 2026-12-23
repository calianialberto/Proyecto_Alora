<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('bloqueos_horario')]
#[Fillable(['negocio_id', 'inicio', 'fin', 'motivo'])]
class BloqueoHorario extends Model
{
    public function negocio(): BelongsTo
    {
        return $this->belongsTo(Negocio::class);
    }
}