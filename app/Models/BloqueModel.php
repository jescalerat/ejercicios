<?php

namespace App\Models;

use CodeIgniter\Model;

class BloqueModel extends Model
{
    
    protected $table         = 'bloque';
    protected $primaryKey    = 'IdBloque';
    protected $returnType    = 'object';
    protected $allowedFields = ['Descripcion'];
    

}