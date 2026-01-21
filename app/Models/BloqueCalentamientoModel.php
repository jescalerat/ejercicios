<?php

namespace App\Models;

use CodeIgniter\Model;

class BloqueModel extends Model
{
    
    protected $table         = 'bloquecalentamiento';
    protected $returnType    = 'object';
    protected $allowedFields = ['IdBloque', 'IdCalentamiento', 'Orden'];
    

}