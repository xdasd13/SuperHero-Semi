<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

//Reportes
$routes->get('/reportes/r1', 'ReporteController::getReport1');
$routes->get('/reportes/r2', 'ReporteController::getReport2');
$routes->get('/reportes/r3', 'ReporteController::getReport3');

//Muestra una interfaz web (from) para que el USUARIO seleccione un "tipo de reporte" a generar
$routes->get('/reportes/showui', 'ReporteController::showUIReporte');

// El formulario <select> enviará los datos
$routes->post('/reportes/publisher', 'ReporteController::getReportByPublisher');

// Ruta para filtros combinados (raza + alineación + publisher)
$routes->post('/reportes/filtro', 'ReporteController::getReportByFiltro');


//Dashborad
$routes->get('/dashboard/informe1', 'DashboardController::getInforme1');
$routes->get('/dashboard/informe2', 'DashboardController::getInforme2');
$routes->get('/dashboard/informe3', 'DashboardController::getInforme3');
$routes->get('/dashboard/informe4', 'DashboardController::getInforme4');


//Nuevas vistas
$routes->get('/reportes/pdf', 'ReporteController::showReportePdf');
$routes->get('/dashboard/seleccion-editorial', 'DashboardController::getSeleccionEditorial');
$routes->get('/dashboard/analisis-peso', 'DashboardController::getAnalisisPeso');

//Generar PDF
$routes->post('/reportes/generatePdf', 'ReporteController::generatePdf');
$routes->post('/reportes/getPreviewData', 'ReporteController::getPreviewData');

//API
$routes->get('/public/api/getdatainforme2', 'DashboardController::getDataInforme2');
$routes->get('/public/api/getdatainforme3', 'DashboardController::getDataInforme3');
$routes->get('/public/api/getdatainforme4', 'DashboardController::getDataInforme4');
$routes->get('/public/api/getdatainforme3cache', 'DashboardController::getDataInforme3Cache');
$routes->get('/public/api/getdatainforme4cache', 'DashboardController::getDataInforme4Cache');

//Nuevas APIs
$routes->get('/api/publishers/list', 'PublisherController::getPublishersList');
$routes->post('/api/publishers/chart-data', 'PublisherController::getChartData');
$routes->get('/api/publishers/weights', 'PublisherController::getPublishersWeights');