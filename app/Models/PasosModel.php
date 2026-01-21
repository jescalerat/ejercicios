<?php

namespace App\Models;

use CodeIgniter\Model;

class PasosModel extends Model
{
    
    protected $table         = 'pasos';
    protected $primaryKey    = 'IdPaso';
    protected $returnType    = 'object';
    protected $allowedFields = ['IdUsuario', 'Fecha', 'Pasos', 'Kilometros'];
    
    public function getPasosParams($idUsuario){
        
        $db = \Config\Database::connect();
        $builder = $db->table('pasos');
        $builder->select('*');
        $builder->where('IdUSuario = '.$idUsuario);
        $builder->orderBy('Fecha', 'DESC');

        $query = $builder->get()->getResult();

        return $query;
    }
}