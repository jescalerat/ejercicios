<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class Home extends BaseController
{
    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);

        helper('funciones');
        
    }

    public function index(): string
    {
        $session = session();
       
        $idUsuario = 1;
        $mes=date("m");
        $ano=date("Y");
        $sesionesModel = model('SesionesModel');
        $sesiones = $sesionesModel->getSesionesParams($idUsuario, null, $mes, $ano);
        
        //Inicializar array para saber los dias de fiesta
        for ($x=1;$x<=31;$x++)
        {
            $fechassesionmes[$x][0]=0;
            $idsesionmes[$x][0]=0;
        }
        
        foreach ($sesiones as $row){
            $sesionesDia = date('j', strtotime($row->Fecha));
            $fechassesionmes[$sesionesDia][0]=1;
            $idsesionmes[$sesionesDia][0].=$row->IdSesion.", ";
	    }

        $dia = "";
        $mes = "";
        $ano = "";

        $data = [
            'idUsuario'   => $idUsuario,
            'dia'   => $dia,
            'mes'   => $mes,
            'ano'   => $ano,
            'fechassesionmes'   => $fechassesionmes,
        ];
        
		return view('paginas/home', $data);
    }

}
