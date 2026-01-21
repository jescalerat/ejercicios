<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class Sesion extends BaseController
{
    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);

        helper('funciones');

        $session = session();
        $idiom = $session->get('language');

        $lang = service('language');
        $lang->setLocale($idiom); 
        
    }

    public function index($dia, $mes, $anyo, $idUsuario): string
    {
        $idUsuario = 1;
        
        $mDate = $anyo."-".$mes."-".$dia;
        $date = date_create($mDate);
        $fecha = date_format($date, 'd-m-Y');

        $listaSesiones = null;

        $sesionModel = model('SesionesModel');
        $countSesiones = $sesionModel->countSesionesParams($idUsuario, $dia, $mes, $anyo);
        if ($countSesiones == 1){
            $sesionDia = $sesionModel->getSesionesParams($idUsuario, $dia, $mes, $anyo);
            $listaSesiones = $sesionModel->getSesionesByIdSesion($sesionDia[0]->IdSesion);
        } else {
            $sesionDia = $sesionModel->getSesionesParams($idUsuario, $dia, $mes, $anyo);
            foreach ($sesionDia as $row){
                $listaSesiones_temp = $sesionModel->getSesionesByIdSesion($row->IdSesion);
                if ($listaSesiones == null){
                    $listaSesiones = $listaSesiones_temp;
                } else {
                    $listaSesiones = array_merge($listaSesiones, $listaSesiones_temp);
                }
            }
            
        }

        $sesionCorrecto = "";

        $data = [
            'fechasesion'   => $fecha,
            'listaSesiones'   => $listaSesiones,
            'sesionCorrecto'   => $sesionCorrecto,
        ];
        
		return view('paginas/sesion', $data);
    }

    public function actualizar(): string
    {

        $idUsuario = 1;

        $fecha = $this->request->getPost('fecha');
        $peso = $this->request->getPost('peso');
        $pecho = $this->request->getPost('pecho');
        $cintura = $this->request->getPost('cintura');
        $cadera = $this->request->getPost('cadera');

        $metricasCorrecto = "OK";

        $idUsuario = 1;
        
        
        $nuevaFecha = explode("-", $fecha);
        $dia = $nuevaFecha[0];
        $mes = $nuevaFecha[1];
        $anyo = $nuevaFecha[2];

        $listaSesiones = null;

        $sesionModel = model('SesionesModel');
        $countSesiones = $sesionModel->countSesionesParams($idUsuario, $dia, $mes, $anyo);
        if ($countSesiones == 1){
            $sesionDia = $sesionModel->getSesionesParams($idUsuario, $dia, $mes, $anyo);
            $listaSesiones = $sesionModel->getSesionesByIdSesion($sesionDia[0]->IdSesion);
        } else {
            $sesionDia = $sesionModel->getSesionesParams($idUsuario, $dia, $mes, $anyo);
            foreach ($sesionDia as $row){
                $listaSesiones_temp = $sesionModel->getSesionesByIdSesion($row->IdSesion);
                if ($listaSesiones == null){
                    $listaSesiones = $listaSesiones_temp;
                } else {
                    $listaSesiones = array_merge($listaSesiones, $listaSesiones_temp);
                }
            }
            
        }

        $sesionResultadosModel = model('SesionResultadosModel');
        foreach ($listaSesiones as $row){
            $idSesionEjercicioRepe = "idRepe".$row->IdSesion."-".$row->IdEjercicio;
            $repeticiones = $this->request->getPost($idSesionEjercicioRepe);
            $idSesionEjercicioKil = "idKilo".$row->IdSesion."-".$row->IdEjercicio;
            $kilos = $this->request->getPost($idSesionEjercicioKil);

            if ($repeticiones != null){
                $dataUpdate = [ 
                    'Repeticiones'    => $repeticiones,
                    'Kilos'    => $kilos,
                ];
                
                $sesionResultadosModel->actualizar($dataUpdate, $row->IdSesion, $row->IdEjercicio);
            }

        }

        $listaSesiones = null;

        $countSesiones = $sesionModel->countSesionesParams($idUsuario, $dia, $mes, $anyo);
        if ($countSesiones == 1){
            $sesionDia = $sesionModel->getSesionesParams($idUsuario, $dia, $mes, $anyo);
            $listaSesiones = $sesionModel->getSesionesByIdSesion($sesionDia[0]->IdSesion);
        } else {
            $sesionDia = $sesionModel->getSesionesParams($idUsuario, $dia, $mes, $anyo);
            foreach ($sesionDia as $row){
                $listaSesiones_temp = $sesionModel->getSesionesByIdSesion($row->IdSesion);
                if ($listaSesiones == null){
                    $listaSesiones = $listaSesiones_temp;
                } else {
                    $listaSesiones = array_merge($listaSesiones, $listaSesiones_temp);
                }
            }
            
        }

        $sesionCorrecto = "Ok";

        $data = [
            'fechasesion'   => $fecha,
            'listaSesiones'   => $listaSesiones,
            'sesionCorrecto'   => $sesionCorrecto,
        ];
        
		return view('paginas/sesion', $data);

    }

}
