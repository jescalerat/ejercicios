<?php

namespace App\Models;

use CodeIgniter\Model;

class SesionesModel extends Model
{
    
    protected $table         = 'sesiones';
    protected $primaryKey    = 'IdSesion';
    protected $returnType    = 'object';
    protected $allowedFields = ['IdUsuario', 'IdBloque', 'Fecha'];
    
    public function getSesionesParams($idUsuario, $dia, $mes, $ano){
        $builder = $this->query($idUsuario, $dia, $mes, $ano);
        $query = $builder->get()->getResult();

        return $query;
    }

    public function countSesionesParams($idUsuario, $dia, $mes, $ano){
        $builder = $this->query($idUsuario, $dia, $mes, $ano);
        $query = $builder->countAllResults();

        return $query;
    }

    public function query($idUsuario, $dia, $mes, $ano){
        $db = \Config\Database::connect();
        $builder = $db->table('sesiones');
        $builder->select('*');

        $builder->where('IdUSuario = '.$idUsuario);
        if ($dia != null){
            $builder->where('DAY(Fecha) = '. $dia);
        }
        $builder->where('MONTH(Fecha) = '.$mes);
        $builder->where('YEAR(Fecha) = '. $ano);

        return $builder;
    }

    public function getSesionesByIdSesion($idSesion){
        $db = \Config\Database::connect();
        $builder = $db->table('sesiones');
        $builder->select('"Calentamiento" as Tipo');
        $builder->select('sesiones.IdSesion as IdSesion');
        $builder->select('null as IdEjercicio');
        $builder->select('bloque.Descripcion as DescripcionBloque');
        $builder->select('bloquecalentamiento.IdBloque');
        $builder->select('calentamiento.Video');
        $builder->select('calentamiento.Nombre as Ejercicio');
        $builder->select('calentamiento.Series as Series');
        $builder->select('calentamiento.Repeticiones as RepeticionesDe');
        $builder->select('calentamiento.Repeticiones as RepeticionesA');
        $builder->select('null as Segundos');
        $builder->select('null as DescansoSegundos');
        $builder->select('instrucciones.Instruccion as Instrucciones');
        $builder->select('null as Repeticiones');
        $builder->select('null as Kilos');
        $builder->join('bloque', 'bloque.IdBloque = sesiones.IdBloque', 'left');
        $builder->join('bloquecalentamiento', 'bloquecalentamiento.IdBloque = bloque.IdBloque', 'left');
        $builder->join('calentamiento', 'calentamiento.IdCalentamiento = bloquecalentamiento.IdCalentamiento', 'left');
        $builder->join('instrucciones', 'instrucciones.IdBloque = bloque.IdBloque', 'left');
        $builder->where('IdSesion = '.$idSesion);
        $builder->orderBy('bloquecalentamiento.Orden', 'ASC');
        
        $union = $db->table('sesiones');
        $union->distinct();
        $union->select('"Ejercicio" as Tipo');
        $union->select('sesiones.IdSesion as IdSesion');
        $union->select('bloqueejercicio.IdEjercicio as IdEjercicio');
        $union->select('bloque.Descripcion as DescripcionBloque');
        $union->select('bloqueejercicio.IdBloque');
        $union->select('ejercicio.Video');
        $union->select('ejercicio.Ejercicio as Ejercicio');
        $union->select('ejercicio.Series as Series');
        $union->select('ejercicio.RepeticionesDe as RepeticionesDe');
        $union->select('ejercicio.RepeticionesA as RepeticionesA');
        $union->select('ejercicio.Segundos as Segundos');
        $union->select('ejercicio.DescansoSegundos as DescansoSegundos');
        $union->select('instrucciones.Instruccion as Instrucciones');
        $union->select('sesionresultados.Repeticiones as Repeticiones');
        $union->select('sesionresultados.Kilos as Kilos');
        $union->join('sesionresultados', 'sesionresultados.IdSesion = sesiones.IdSesion', 'left');
        $union->join('ejercicio', 'ejercicio.IdEjercicio = sesionresultados.IdEjercicio', 'left');
        $union->join('bloque', 'bloque.IdBloque = sesiones.IdBloque', 'left');
        $union->join('bloqueejercicio', 'bloqueejercicio.IdBloque = bloque.IdBloque and bloqueejercicio.IdEjercicio=ejercicio.IdEjercicio', 'left');
        $union->join('instrucciones', 'instrucciones.IdBloque = bloque.IdBloque', 'left');
        $union->where('sesiones.IdSesion = '.$idSesion);
        $union->orderBy('bloqueejercicio.Orden', 'ASC');

        $union2 = $db->table('sesiones');
        $union2->select('"Cardio" as Tipo');
        $union2->select('sesiones.IdSesion as IdSesion');
        $union2->select('null as IdEjercicio');
        $union2->select('bloque.Descripcion as DescripcionBloque');
        $union2->select('bloquecardio.IdBloque');
        $union2->select('cardio.Video');
        $union2->select('cardio.Cardio as Ejercicio');
        $union2->select('null as Series');
        $union2->select('cardio.RepeticionesDe as RepeticionesDe');
        $union2->select('cardio.RepeticionesA as RepeticionesA');
        $union2->select('cardio.Segundos as Segundos');
        $union2->select('null as DescansoSegundos');
        $union2->select('instrucciones.Instruccion as Instrucciones');
        $union2->select('null as Repeticiones');
        $union2->select('null as Kilos');
        $union2->join('bloque', 'bloque.IdBloque = sesiones.IdBloque', 'left');
        $union2->join('bloquecardio', 'bloquecardio.IdBloque = bloque.IdBloque', 'left');
        $union2->join('cardio', 'cardio.IdCardio = bloquecardio.IdCardio', 'left');
        $union2->join('instrucciones', 'instrucciones.IdBloque = bloque.IdBloque', 'left');
        $union2->where('IdSesion = '.$idSesion);
        $union2->orderBy('bloquecardio.Orden', 'ASC');

        $union3 = $db->table('sesiones');
        $union3->select('"Amrap" as Tipo');
        $union3->select('sesiones.IdSesion as IdSesion');
        $union3->select('null as IdEjercicio');
        $union3->select('bloque.Descripcion as DescripcionBloque');
        $union3->select('bloqueamrap.IdBloque');
        $union3->select('amrap.Video');
        $union3->select('amrap.Ejercicio as Ejercicio');
        $union3->select('amrap.Series as Series');
        $union3->select('amrap.RepeticionesDe as RepeticionesDe');
        $union3->select('amrap.RepeticionesA as RepeticionesA');
        $union3->select('null as Segundos');
        $union3->select('null as DescansoSegundos');
        $union3->select('instrucciones.Instruccion as Instrucciones');
        $union3->select('null as Repeticiones');
        $union3->select('null as Kilos');
        $union3->join('bloque', 'bloque.IdBloque = sesiones.IdBloque', 'left');
        $union3->join('bloqueamrap', 'bloqueamrap.IdBloque = bloque.IdBloque', 'left');
        $union3->join('amrap', 'amrap.IdEjercicio = bloqueamrap.IdEjercicio', 'left');
        $union3->join('instrucciones', 'instrucciones.IdBloque = bloque.IdBloque', 'left');
        $union3->where('IdSesion = '.$idSesion);
        $union3->orderBy('bloqueamrap.Orden', 'ASC');

        $query = $builder->union($union)->union($union2)->union($union3)->get()->getResult();

        return $query;
    }

     public function getSesionesDia2($idUsuario, $dia, $mes, $ano){
       /* $db = \Config\Database::connect();
        $builder = $db->table('sesiones');
        $builder->select('*');
        $builder->join('bloque', 'bloque.IdBloque = sesiones.IdBloque', 'left');
        $builder->join('bloquecalentamiento', 'bloquecalentamiento.IdBloque = bloque.IdBloque', 'left');
        $builder->join('bloqueejercicio', 'bloqueejercicio.IdBloque = bloque.IdBloque', 'left');
        $builder->join('calentamiento', 'calentamiento.IdCalentamiento = bloquecalentamiento.IdCalentamiento', 'left');
        $builder->join('ejercicio', 'ejercicio.IdEjercicio = bloqueejercicio.IdEjercicio', 'left');

        $builder->where('IdUSuario = '.$idUsuario);
        $builder->where('DAY(Fecha) = '. $dia);
        $builder->where('MONTH(Fecha) = '.$mes);
        $builder->where('YEAR(Fecha) = '. $ano);

        $builder->orderBy('sesiones.IdSesion', 'ASC');
        $builder->orderBy('bloquecalentamiento.Orden', 'ASC');
        $builder->orderBy('bloqueejercicio.Orden', 'ASC');

        $query = $builder->get()->getResult();

        return $query;*/
    }


    
}