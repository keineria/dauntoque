<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Clics de un botón en un día, separados por origen (desde el perfil o desde el enlace directo). */
class BotonClic extends Model
{
    protected $table = 'boton_clics';

    public $timestamps = false;

    protected $fillable = ['boton_id', 'dia', 'perfil', 'directo'];

    protected $casts = ['dia' => 'date', 'perfil' => 'integer', 'directo' => 'integer'];
}
