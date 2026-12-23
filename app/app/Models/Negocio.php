<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Table('negocios')]
#[Fillable(['usuario_id', 'categoria_id', 'nombre', 'descripcion','direccion', 'ciudad',
 'codigo_postal', 'telefono','email_contacto', 'imagen', 'acepta_reservas', 'activo',])]
class Negocio extends Model
{
    use SoftDeletes;

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class);
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function horarios(): HasMany
    {
        return $this->hasMany(HorarioNegocio::class);
    }

    public function bloqueos(): HasMany
    {
        return $this->hasMany(BloqueoHorario::class);
    }

    public function servicios(): HasMany
    {
        return $this->hasMany(Servicio::class);
    }

    public function reservas(): HasMany
    {
        return $this->hasMany(Reserva::class);
    }

    public function valoraciones(): HasMany
    {
        return $this->hasMany(Valoracion::class);
    }

    public function favoritos(): HasMany
    {
        return $this->hasMany(Favorito::class);
    }

    public function listasEspera(): HasMany
    {
        return $this->hasMany(ListaEspera::class);
    }
}