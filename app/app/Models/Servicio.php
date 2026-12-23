<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Table('servicios')]
#[Fillable(['negocio_id', 'nombre', 'descripcion', 'precio', 'duracion_minutos', 'activo'])]
class Servicio extends Model
{
    use SoftDeletes;

    public function negocio(): BelongsTo
    {
        return $this->belongsTo(Negocio::class);
    }

    public function reservas(): HasMany
    {
        return $this->hasMany(Reserva::class);
    }

    public function listasEspera(): HasMany
    {
        return $this->hasMany(ListaEspera::class);
    }
}