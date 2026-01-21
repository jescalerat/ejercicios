<?php

namespace App\Models;

use CodeIgniter\Model;

class NutricionModel extends Model
{
    
    protected $table         = 'nutricion';
    protected $primaryKey    = 'IdNutricion';
    protected $returnType    = 'object';
    protected $allowedFields = ['IdTipoNutricion', 'Opcion', 'Nutricion', 'Gramos'];
    
    public function getNutricionParams($idTipoNutricion){
        
        $db = \Config\Database::connect();
        $builder = $db->table('nutricion');
        $builder->select('*');
        $builder->where('IdTipoNutricion = '.$idTipoNutricion);
        $builder->orderBy('IdNutricion', 'ASC');

        $query = $builder->get()->getResult();

        return $query;
    }

    public function countNutricionParams($idTipoNutricion){
        
        $db = \Config\Database::connect();
        $builder = $db->table('nutricion');
        $builder->select('Opcion');
        $builder->distinct();
        $builder->where('IdTipoNutricion = '.$idTipoNutricion);
        $builder->orderBy('IdNutricion', 'ASC');

        $query = $builder->countAllResults();

        return $query;
    }
}