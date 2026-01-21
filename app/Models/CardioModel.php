<?php

namespace App\Models;

use CodeIgniter\Model;

class CardioModel extends Model
{
    
    protected $table         = 'cardio';
    protected $primaryKey    = 'IdCardio';
    protected $returnType    = 'object';
    protected $allowedFields = ['Cardio', 'Descripcion', 'RepeticionesDe', 'RepeticionesA', 'Segundos', 'Video'];
    

}