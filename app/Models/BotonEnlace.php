<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Un botón de la app "Botón enlace personalizado": nombre y enlace del dueño, con su dirección corta que cuenta clics. */
class BotonEnlace extends Model
{
    protected $table = 'botones_enlace';

    protected $fillable = ['user_id', 'nombre', 'url', 'codigo', 'mostrar', 'orden'];

    protected $casts = ['mostrar' => 'boolean', 'clics' => 'integer'];

    public function clicsPorDia(): HasMany
    {
        return $this->hasMany(BotonClic::class, 'boton_id');
    }

    /** La dirección corta que se comparte: dauntoque.com/b/CODIGO */
    public function corta(): string
    {
        return url('/b/' . $this->codigo);
    }
}
