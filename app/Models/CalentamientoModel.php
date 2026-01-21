<?php

namespace App\Models;

use CodeIgniter\Model;

class CalentamientoModel extends Model
{
    
    protected $table         = 'calentamiento';
    protected $primaryKey    = 'IdCalentamiento';
    protected $returnType    = 'object';
    protected $allowedFields = ['Nombre', 'Descripcion', 'Series', 'Repeticiones', 'Video'];
    

}