<?php

namespace App\Models;

use CodeIgniter\Model;

class BloqueEjercicioModel extends Model
{
    
    protected $table         = 'bloqueejercicio';
    protected $returnType    = 'object';
    protected $allowedFields = ['IdBloque', 'IdEjercicio', 'Orden'];
    

}