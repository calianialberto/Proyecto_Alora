<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('horarios_negocio')]
#[Fillable(['negocio_id', 'dia_semana', 'hora_apertura', 'hora_cierre'])]
class HorarioNegocio extends Model
{
    public function negocio(): BelongsTo
    {
        return $this->belongsTo(Negocio::class);
    }
}