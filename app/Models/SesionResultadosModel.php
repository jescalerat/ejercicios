<?php

namespace App\Models;

use CodeIgniter\Model;

class SesionResultadosModel extends Model
{
    
    protected $table         = 'sesionresultados';
    protected $returnType    = 'object';
    protected $allowedFields = ['IdSesion', 'IdEjercicio', 'Repeticiones', 'Kilos'];
    
    
    public function actualizar($data, $idSesion, $idEjercicio){
        $db = \Config\Database::connect();
        $builder = $db->table('sesionresultados');

        $builder->where('IdSesion', $idSesion);
        $builder->where('IdEjercicio', $idEjercicio);
        $builder->update($data);

    }

    
    
}