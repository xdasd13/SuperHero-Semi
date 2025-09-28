<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Alignment;
use App\Models\Publisher;
use App\Models\Race;
use App\Models\Superhero;
use Spipu\Html2Pdf\Html2Pdf;
use Spipu\Html2Pdf\Exception\Html2PdfException;
use Spipu\Html2Pdf\Exception\ExceptionFormatter;

class ReporteController extends BaseController
{
  protected $db;

  public function __construct(){
    $this->db = \Config\Database::connect(); //Acceso BD
  }

  public function showUIReporte(){
    $publisher = new Publisher();
    $race = new Race();
    $alignment = new Alignment();

    $datos['publishers'] = $publisher->findAll();
    $datos['races'] = $race->findAll();
    $datos['alignments'] = $alignment->findAll();

    return view("reportes/rpt-ui", $datos); // Devuelve la interfaz grafica
  }

  public function showUIReporte1(){
    $alignment = new Alignment();
    $datos ['alignments'] = $alignment->findAll();
    return view("reportes/rpt-ui", $datos); // Devuelve la interfaz grafica (Alineaciones)
  }

  public function showUIReporte2(){
    $race = new Race();
    $datos ['races'] = $race->findAll();
    return view("reportes/rpt-ui", $datos); // Devuelve la interfaz grafica (Raza)
  }

  public function getReportByPublisher(){
    $superhero = new Superhero();

    //Obtenemos el valor del <select> con name "publisher_id"
    $publisher_id = intval($this->request->getVar('publisher_id'));

    $race = $this->request->getVar('race');


    $data = [
      'estilos'    => view('reportes/estilos'),
      'superheros' => $superhero->getSuperHeroByPublisher( $publisher_id )
    ];

    $html = view('reportes/rpt-superhero', $data);

    try {
      $html2PDF = new Html2Pdf('L', 'A4', 'es', true, 'UTF-8', [20, 10, 10, 10]);
      $html2PDF->writeHTML($html);

      $this->response->setHeader('Content-Type', 'application/pdf');
      $html2PDF->output('Reporte-superhero-publisher.pdf');
      exit(); //Opcional
    } catch (Html2PdfException $e) {
      $html2PDF->clean();
      $formatter = new ExceptionFormatter($e);
      echo $formatter->getMessage();
    }
  }

  public function getReportByFiltro(){
    $superhero = new Superhero();

    // Leer filtros enviados desde el formulario
    $publisher_id = intval($this->request->getVar('publisher_id')) ?: null;
    $race_id = intval($this->request->getVar('race')) ?: null; // select name="race"
    $alignment_id = intval($this->request->getVar('alignment')) ?: null; // select name="alignment"

    // Obtener héroes aplicando filtros opcionales
    $superheros = $superhero->getSuperHeroByFilters($publisher_id, $race_id, $alignment_id);

    $data = [
      'estilos'    => view('reportes/estilos'),
      'superheros' => $superheros
    ];

    $html = view('reportes/rpt-superhero', $data);

    try {
      $html2PDF = new Html2Pdf('L', 'A4', 'es', true, 'UTF-8', [20, 10, 10, 10]);
      $html2PDF->writeHTML($html);

      $this->response->setHeader('Content-Type', 'application/pdf');
      $html2PDF->output('Reporte-superhero-filtro.pdf');
      exit(); //Opcional
    } catch (Html2PdfException $e) {
      $html2PDF->clean();
      $formatter = new ExceptionFormatter($e);
      echo $formatter->getMessage();
    }
  }
  public function getReport1()
  {
    $html = view('reportes/reporte1'); //Datos convertir en PDF

    $html2PDF = new Html2Pdf(); //Librería
    $html2PDF->writeHTML($html); //Contenido

    //Definir el tipo de archivo que deberá renderizar la vista (navegador)
    $this->response->setHeader('Content-Type', 'application/pdf');

    $html2PDF->output(); //Generación
  }

  public function getReport2()
  {
    $data = [
      "area" => "Sistemas",
      "autor" => "Jhon Francia Minaya",
      "productos" => [
        ["id" => 1, "descripcion" => "Monitor", "precio" => 750],
        ["id" => 2, "descripcion" => "Impresora", "precio" => 500],
        ["id" => 3, "descripcion" => "WebCam", "precio" => 220]
      ],
      "estilos" => view('reportes/estilos')
    ];

    $html = view('reportes/reporte2', $data);

    try {
      $html2PDF = new Html2Pdf('P', 'A4', 'es', true, 'UTF-8', [20, 10, 10, 10]);
      $html2PDF->writeHTML($html);

      $this->response->setHeader('Content-Type', 'application/pdf');
      $html2PDF->output('Reporte-Finanzas.pdf');
      //exit(); //Opcional
    } catch (Html2PdfException $e) {
      $html2PDF->clean();
      $formatter = new ExceptionFormatter($e);
      echo $formatter->getMessage();
    }
  }

  public function getReport3()
  {    
    //Consulta SQL
    $query = "
    SELECT
      SH.id,
      SH.superhero_name,
      SH.full_name,
      PB.publisher_name,
      AL.alignment
      FROM superhero SH 
      LEFT JOIN publisher PB ON SH.publisher_id = PB.id
      LEFT JOIN alignment AL ON SH.alignment_id = AL.id
      ORDER BY 4
      LIMIT 150;
    ";

    $rows = $this->db->query($query); //Ejecutar consulta
    $data = [
      "rows"    => $rows->getResultArray(), //Almacenr los datos en un arreglo 
      "estilos" => view('reportes/estilos')
    ]; 

    $html = view('reportes/reporte3', $data);

    try {
      $html2PDF = new Html2Pdf('L', 'A4', 'es', true, 'UTF-8', [20, 10, 10, 10]);
      $html2PDF->writeHTML($html);

      $this->response->setHeader('Content-Type', 'application/pdf');
      $html2PDF->output('Reporte-superhero.pdf');
      exit(); //Opcional
    } catch (Html2PdfException $e) {
      $html2PDF->clean();
      $formatter = new ExceptionFormatter($e);
      echo $formatter->getMessage();
    }
  }

  public function showReportePdf(){
    return view('reportes/reportePdf');
  }

  public function generatePdf(){
    try {
      // Obtener datos del formulario
      $titulo = $this->request->getPost('titulo') ?? 'Reporte SH 2025';
      $generos = $this->request->getPost('generos') ?? [];
      $limite = intval($this->request->getPost('limite')) ?? 50;

      // Validaciones
      if ($limite < 10) $limite = 10;
      if ($limite > 200) $limite = 200;
      if (empty($generos)) $generos = [1, 2];

      // Construir consulta SQL
      $placeholders = str_repeat('?,', count($generos) - 1) . '?';
      
      $query = $this->db->query("
        SELECT 
          s.superhero_name,
          g.gender,
          p.publisher_name,
          a.alignment,
          s.height_cm,
          s.weight_kg
        FROM superhero s
        LEFT JOIN gender g ON s.gender_id = g.id
        LEFT JOIN publisher p ON s.publisher_id = p.id
        LEFT JOIN alignment a ON s.alignment_id = a.id
        WHERE s.gender_id IN ($placeholders)
        ORDER BY s.superhero_name ASC
        LIMIT ?
      ", array_merge($generos, [$limite]));

      $superheroes = $query->getResultArray();

      if (empty($superheroes)) {
        return $this->response->setJSON([
          'success' => false,
          'message' => 'No se encontraron superhéroes con los criterios seleccionados'
        ]);
      }

      // Preparar datos para la vista
      $generosTexto = [];
      if (in_array('1', $generos)) $generosTexto[] = 'Masculino';
      if (in_array('2', $generos)) $generosTexto[] = 'Femenino';
      if (in_array('3', $generos)) $generosTexto[] = 'N/A';

      $data = [
        'titulo' => $titulo,
        'fechaGeneracion' => date('d/m/Y H:i:s'),
        'totalSuperheroes' => count($superheroes),
        'generosTexto' => implode(', ', $generosTexto),
        'superheroes' => $superheroes
      ];

      // Generar HTML usando la vista
      $htmlContent = view('reportes/pdfTemplate', $data);

      // Crear PDF
      $html2PDF = new Html2Pdf('P', 'A4', 'es', true, 'UTF-8', [10, 10, 10, 10]);
      $html2PDF->setDefaultFont('Arial');
      $html2PDF->writeHTML($htmlContent);
      
      // Configurar headers para descarga
      $filename = 'reporte_superheroes_' . date('Y-m-d_H-i-s') . '.pdf';
      
      $this->response->setHeader('Content-Type', 'application/pdf');
      $this->response->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"');
      
      return $this->response->setBody($html2PDF->output($filename, 'S'));

    } catch (Html2PdfException $e) {
      log_message('error', 'Error HTML2PDF: ' . $e->getMessage());
      return $this->response->setStatusCode(500)->setJSON([
        'success' => false,
        'message' => 'Error al generar el PDF: ' . $e->getMessage()
      ]);
    } catch (\Exception $e) {
      log_message('error', 'Error general en generatePdf: ' . $e->getMessage());
      return $this->response->setStatusCode(500)->setJSON([
        'success' => false,
        'message' => 'Error interno del servidor'
      ]);
    }
  }

  // Método para obtener vista previa de los datos
  public function getPreviewData(){
    $this->response->setContentType('application/json');
    
    try {
      $titulo = $this->request->getPost('titulo') ?? 'Reporte SH 2025';
      $generos = $this->request->getPost('generos') ?? [];
      $limite = intval($this->request->getPost('limite')) ?? 50;

      if ($limite < 10) $limite = 10;
      if ($limite > 200) $limite = 200;
      if (empty($generos)) $generos = [1, 2];

      $placeholders = str_repeat('?,', count($generos) - 1) . '?';
      
      $query = $this->db->query("
        SELECT 
          s.superhero_name,
          g.gender,
          p.publisher_name,
          a.alignment,
          s.height_cm,
          s.weight_kg
        FROM superhero s
        LEFT JOIN gender g ON s.gender_id = g.id
        LEFT JOIN publisher p ON s.publisher_id = p.id
        LEFT JOIN alignment a ON s.alignment_id = a.id
        WHERE s.gender_id IN ($placeholders)
        ORDER BY s.superhero_name ASC
        LIMIT ?
      ", array_merge($generos, [$limite]));

      $superheroes = $query->getResultArray();

      return $this->response->setJSON([
        'success' => true,
        'data' => $superheroes,
        'total' => count($superheroes)
      ]);

    } catch (\Exception $e) {
      return $this->response->setJSON([
        'success' => false,
        'message' => 'Error al obtener vista previa'
      ]);
    }
  }



}