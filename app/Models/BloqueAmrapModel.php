<?php

namespace App\Models;

use CodeIgniter\Model;

class BloqueAmrapModel extends Model
{
    
    protected $table         = 'bloqueamrap';
    protected $returnType    = 'object';
    protected $allowedFields = ['IdBloque', 'IdEjercicio', 'Orden'];
    

}