<?php

namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\ReporteAlignment;
use App\Models\ReporteGender;
use App\Models\ReportePublisher;

class DashboardController extends BaseController{

  //Muestra una vista
  public function getInforme1(){
    return view('dashboard/informe1');
  }

  //Mostrar una vista
  public function getInforme2(){
    return view('dashboard/informe2');
  }

  public function getInforme3(){
    return view('dashboard/informe3');
  }

  public function getInforme4(){
    return view('dashboard/informe4');
  }

  public function getSeleccionEditorial(){
    return view('dashboard/seleccionEditorial');
  }

  public function getAnalisisPeso(){
    return view('dashboard/analisisPeso');
  }

  //Retorna JSON que requiere la vista
  public function getDataInforme2() {
    $this->response->setContentType('application/json');

    $data = [
      ['superhero' => "Batman",     'popularidad' => 50],
      ['superhero' => "Ben10",      'popularidad' => 10],
      ['superhero' => "Goku",       'popularidad' => 60],
      ['superhero' => "Spiderman",  'popularidad' => 15],
      ['superhero' => "Puka",       'popularidad' => 5]
    ];
    
    //En caso no encontramos datos
    if (!$data){
      return $this->response->setJSON([
        'success' => false,
        'message' => 'No encontramos super héroes',
        'resumen' => []
      ]);
    }

    sleep(3);

    //Datos encontrados, enviando JSON..
    return $this->response->setJSON( [
      'success'=> true,
      'message'=> 'Popularidad',
      'resumen' => $data
    ]);

  }

  public function getDataInforme3() {
    $this->response->setContentType('application/json');

    $reporteAlignmet = new ReporteAlignment(); //MODELO
    $data = $reporteAlignmet->findAll(); //SELELCT * FROM vista
    
    //En caso no encontramos datos...
    if (!$data){
      return $this->response->setJSON([
        'success' => false,
        'message' => 'No encontramos super héroes',
        'resumen' => []
      ]);
    }

    //Datos encontrados, enviando JSON..
    return $this->response->setJSON( [
      'success'=> true,
      'message'=> 'Alineaciones',
      'resumen' => $data
    ]);
  }

  public function getDataInforme3Cache(){
    $this->response->setContentType('application/json');

    $cacheKey = 'resumenAlignment';

    $data = cache($cacheKey); 

    if($data == null){
      $reporteAlignmet = new ReporteAlignment(); //MODELO
      $data = $reporteAlignmet->findAll(); //SELELCT * FROM vista

      cache()->save($cacheKey, $data, 3600);
    }

    
    //En caso no encontramos datos...
    if (!$data){
      return $this->response->setJSON([
        'success' => false,
        'message' => 'No encontramos super héroes',
        'resumen' => []
      ]);
    }

    //Datos encontrados, enviando JSON..
    return $this->response->setJSON( [
      'success'=> true,
      'message'=> 'Alineaciones',
      'resumen' => $data
    ]);
  }


  public function getDataInforme4() {
    $this->response->setContentType('application/json');

    $reporteGender = new ReporteGender();
    $reportePublisher = new ReportePublisher();

    $data = $reportePublisher->findAll();
    $data2 = $reporteGender->findAll();

    if (empty($data) && empty($data2)) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'No encontramos casa editorial ni géneros',
            'resumen' => []
        ]);
    }

    return $this->response->setJSON([
        'success' => true,
        'message' => 'Datos cargados correctamente',
        'resumen' => [
            'publishers' => $data,
            'genders' => $data2
        ]
    ]);
  }

  public function getDataInforme4Cache() {
    $this->response->setContentType('application/json');

    $cacheKeyPublishers = 'resumenPublisher';
    $cacheKeyGenders = 'resumenGender';

    $dataPublishers = cache($cacheKeyPublishers);
    $dataGenders = cache($cacheKeyGenders);

    if ($dataPublishers === null) {
        $reportePublisher = new ReportePublisher();  // Supongo que querías publishers aquí, no alignments
        $dataPublishers = $reportePublisher->findAll();
        cache()->save($cacheKeyPublishers, $dataPublishers, 3600);
    }

    if ($dataGenders === null) {
        $reporteGender = new ReporteGender();
        $dataGenders = $reporteGender->findAll();
        cache()->save($cacheKeyGenders, $dataGenders, 3600);
    }

    if (empty($dataPublishers) && empty($dataGenders)) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'No encontramos datos de casa editorial ni géneros',
            'resumen' => []
        ]);
    }

    return $this->response->setJSON([
        'success' => true,
        'message' => 'Datos cargados correctamente',
        'resumen' => [
            'publishers' => $dataPublishers,
            'genders' => $dataGenders
        ]
    ]);
  }
}