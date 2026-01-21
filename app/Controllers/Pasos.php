<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class Pasos extends BaseController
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

    public function index(): string
    {
        $idUsuario = 1;
        
        $pasosModel = model('PasosModel');
        $listaPasos = $pasosModel->getPasosParams($idUsuario);

        $pasosCorrecto = "";

        $data = [
            'listaPasos'   => $listaPasos,
            'pasosCorrecto'   => $pasosCorrecto,
        ];
        
		return view('paginas/pasos', $data);
    }

    public function actualizar(): string
    {
        $idUsuario = 1;

        $fecha = $this->request->getPost('fecha');
        $pasos = $this->request->getPost('pasos');
        $kilometros = $this->request->getPost('kilometros');

        $pasosCorrecto = "OK";

        $pasosModel = model('PasosModel');
        $dataInsert = array(
            'IdUsuario' => $idUsuario,
            'Fecha' => $fecha,
            'Pasos'  => $pasos,
            'Kilometros'  => $kilometros
        );
        $pasosModel->insert($dataInsert);

        $listaPasos = $pasosModel->getPasosParams($idUsuario);

        $data = [
            'listaPasos'   => $listaPasos,
            'pasosCorrecto'   => $pasosCorrecto,
        ];
        
		return view('paginas/pasos', $data);

    }

    public function eliminar($idPaso)
    {
        $idUsuario = 1;

        $pasosModel = model('PasosModel');
        $pasosModel->delete($idPaso);

        $listaPasos = $pasosModel->getPasosParams($idUsuario);

        $pasosCorrecto = "Eliminación correcta";
        $data = [
            'listaPasos'   => $listaPasos,
            'pasosCorrecto'   => $pasosCorrecto,
        ];
        
        
		return view('paginas/pasos', $data);
    }
    

}
