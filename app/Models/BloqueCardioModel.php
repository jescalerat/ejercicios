<?php

namespace App\Models;

use CodeIgniter\Model;

class BloqueCardioModel extends Model
{
    
    protected $table         = 'bloquecardio';
    protected $returnType    = 'object';
    protected $allowedFields = ['IdBloque', 'IdCardio', 'Orden'];
    

}