<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('categorias')]
#[Fillable(['nombre', 'alias', 'icono'])]
class Categoria extends Model
{
    public function negocios(): HasMany
    {
        return $this->hasMany(Negocio::class);
    }
}
