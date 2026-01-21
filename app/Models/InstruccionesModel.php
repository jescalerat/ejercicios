<?php

namespace App\Models;

use CodeIgniter\Model;

class InstruccionesModel extends Model
{
    
    protected $table         = 'instrucciones';
    protected $primaryKey    = 'IdInstruccion';
    protected $returnType    = 'object';
    protected $allowedFields = ['IdBloque', 'Instruccion'];
    

}