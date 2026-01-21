<?php

namespace App\Models;

use CodeIgniter\Model;

class MetricasModel extends Model
{
    
    protected $table         = 'metricas';
    protected $primaryKey    = 'IdMetrica';
    protected $returnType    = 'object';
    protected $allowedFields = ['IdUsuario', 'Fecha', 'Peso', 'Pecho', 'Cintura', 'Cadera'];
    
    public function getMetricasParams($idUsuario){
        
        $db = \Config\Database::connect();
        $builder = $db->table('metricas');
        $builder->select('*');
        $builder->where('IdUSuario = '.$idUsuario);
        $builder->orderBy('Fecha', 'DESC');

        $query = $builder->get()->getResult();

        return $query;
    }
}