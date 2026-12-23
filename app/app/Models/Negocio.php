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
}