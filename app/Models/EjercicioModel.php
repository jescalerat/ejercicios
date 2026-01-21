<?php

namespace App\Models;

use CodeIgniter\Model;

class EjercicioModel extends Model
{
    
    protected $table         = 'ejercicio';
    protected $primaryKey    = 'IdEjercicio';
    protected $returnType    = 'object';
    protected $allowedFields = ['Ejercicio', 'Descripcion', 'Series', 'RepeticionesDe', 'RepeticionesA', 'Segundos', 'DescansoSegundos', 'Video'];
    

}