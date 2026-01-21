<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class Nutricion extends BaseController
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
        
        $nutricionModel = model('NutricionModel');
        $listaDesayunos = $nutricionModel->getNutricionParams(1);
        $cuentaDesayunos = $nutricionModel->countNutricionParams(1);
        $listaComidas = $nutricionModel->getNutricionParams(2);
        $cuentaComidas = $nutricionModel->countNutricionParams(2);
        $listaCenas = $nutricionModel->getNutricionParams(3);
        $cuentaCenas = $nutricionModel->countNutricionParams(3);

        $pasosCorrecto = "";

        $data = [
            'listaDesayunos'   => $listaDesayunos,
            'cuentaDesayunos'   => $cuentaDesayunos,
            'listaComidas'   => $listaComidas,
            'cuentaComidas'   => $cuentaComidas,
            'listaCenas'   => $listaCenas,
            'cuentaCenas'   => $cuentaCenas,
        ];
        
		return view('paginas/nutricion', $data);
    }

    
    

}
