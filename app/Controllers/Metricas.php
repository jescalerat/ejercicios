<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class Metricas extends BaseController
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
        
        $metricasModel = model('MetricasModel');
        $listaMetricas = $metricasModel->getMetricasParams($idUsuario);

        $metricasCorrecto = "";

        $data = [
            'listaMetricas'   => $listaMetricas,
            'metricasCorrecto'   => $metricasCorrecto,
        ];
        
		return view('paginas/metricas', $data);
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

        $metricasModel = model('MetricasModel');
        $dataInsert = array(
            'IdUsuario' => $idUsuario,
            'Fecha' => $fecha,
            'Peso'  => $peso,
            'Pecho'  => $pecho,
            'Cintura'  => $cintura,
            'Cadera'  => $cadera
        );
        $metricasModel->insert($dataInsert);

        $listaMetricas = $metricasModel->getMetricasParams($idUsuario);

        $data = [
            'listaMetricas'   => $listaMetricas,
            'metricasCorrecto'   => $metricasCorrecto,
        ];
        
		return view('paginas/metricas', $data);

    }

    public function eliminar($idMetrica)
    {
        $idUsuario = 1;

        $metricasModel = model('MetricasModel');
        $metricasModel->delete($idMetrica);

        $listaMetricas = $metricasModel->getMetricasParams($idUsuario);

        $metricasCorrecto = "Eliminación correcta";
        $data = [
            'listaMetricas'   => $listaMetricas,
            'metricasCorrecto'   => $metricasCorrecto,
        ];
        
        
		return view('paginas/metricas', $data);
    }
    

}
