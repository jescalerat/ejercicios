<?php

namespace App\Models;

use CodeIgniter\Model;

class AmrapModel extends Model
{
    
    protected $table         = 'amprap';
    protected $primaryKey    = 'IdEjercicio';
    protected $returnType    = 'object';
    protected $allowedFields = ['Ejercicio', 'Descripcion', 'Series', 'RepeticionesDe', 'RepeticionesA', 'Video'];
    

}