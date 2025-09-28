<?php

namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\Publisher;
use App\Models\Superhero;

class PublisherController extends BaseController{

  public function getPublishersList() {
    $this->response->setContentType('application/json');

    try {
      $publisherModel = new Publisher();
      
      // Obtener publishers con conteo de superhéroes
      $db = \Config\Database::connect();
      $query = $db->query("
        SELECT 
          p.id,
          p.publisher_name,
          COUNT(s.id) as total
        FROM publisher p
        LEFT JOIN superhero s ON p.id = s.publisher_id
        WHERE p.id IS NOT NULL
        GROUP BY p.id, p.publisher_name
        ORDER BY p.publisher_name ASC
      ");
      
      $publishers = $query->getResultArray();
      
      if (empty($publishers)) {
        return $this->response->setJSON([
          'success' => false,
          'message' => 'No se encontraron publishers',
          'publishers' => []
        ]);
      }

      return $this->response->setJSON([
        'success' => true,
        'message' => 'Publishers cargados correctamente',
        'publishers' => $publishers
      ]);

    } catch (\Exception $e) {
      log_message('error', 'Error en getPublishersList: ' . $e->getMessage());
      
      return $this->response->setJSON([
        'success' => false,
        'message' => 'Error interno del servidor',
        'publishers' => []
      ]);
    }
  }

  public function getChartData() {
    $this->response->setContentType('application/json');

    try {
      $input = $this->request->getJSON(true);
      $publisherIds = $input['publisher_ids'] ?? [];

      if (empty($publisherIds)) {
        return $this->response->setJSON([
          'success' => false,
          'message' => 'No se proporcionaron IDs de publishers',
          'chartData' => []
        ]);
      }

      $db = \Config\Database::connect();
      $placeholders = str_repeat('?,', count($publisherIds) - 1) . '?';
      
      $query = $db->query("
        SELECT 
          p.publisher_name,
          COUNT(s.id) as total
        FROM publisher p
        LEFT JOIN superhero s ON p.id = s.publisher_id
        WHERE p.id IN ($placeholders)
        GROUP BY p.id, p.publisher_name
        ORDER BY total DESC
      ", $publisherIds);
      
      $data = $query->getResultArray();
      
      if (empty($data)) {
        return $this->response->setJSON([
          'success' => false,
          'message' => 'No se encontraron datos para los publishers seleccionados',
          'chartData' => []
        ]);
      }

      // Preparar datos para Chart.js
      $chartData = [
        'labels' => array_column($data, 'publisher_name'),
        'data' => array_map('intval', array_column($data, 'total'))
      ];

      return $this->response->setJSON([
        'success' => true,
        'message' => 'Datos del gráfico generados correctamente',
        'chartData' => $chartData
      ]);

    } catch (\Exception $e) {
      log_message('error', 'Error en getChartData: ' . $e->getMessage());
      
      return $this->response->setJSON([
        'success' => false,
        'message' => 'Error interno del servidor',
        'chartData' => []
      ]);
    }
  }

  public function getPublishersWeights() {
    $this->response->setContentType('application/json');

    try {
      $db = \Config\Database::connect();
      
      $query = $db->query("
        SELECT 
          p.publisher_name,
          COALESCE(AVG(CAST(s.weight_kg AS DECIMAL(10,2))), 0) as avg_weight,
          COUNT(CASE WHEN s.weight_kg IS NOT NULL 
                     AND s.weight_kg != '' 
                     AND s.weight_kg != '0'
                     AND s.weight_kg != 'null'
                     AND CAST(s.weight_kg AS DECIMAL(10,2)) > 0 
                THEN s.id END) as superhero_count
        FROM publisher p
        LEFT JOIN superhero s ON p.id = s.publisher_id
        WHERE s.weight_kg IS NOT NULL 
          AND s.weight_kg != '' 
          AND s.weight_kg != '0'
          AND s.weight_kg != 'null'
          AND CAST(s.weight_kg AS DECIMAL(10,2)) > 0
        GROUP BY p.id, p.publisher_name
        HAVING superhero_count >= 1
        ORDER BY avg_weight ASC
      ");
      
      $weights = $query->getResultArray();
      
      if (empty($weights)) {
        return $this->response->setJSON([
          'success' => false,
          'message' => 'No se encontraron datos de peso válidos',
          'weights' => []
        ]);
      }

      // Formatear los datos
      foreach ($weights as &$weight) {
        $weight['avg_weight'] = round(floatval($weight['avg_weight']), 1);
        $weight['superhero_count'] = intval($weight['superhero_count']);
      }

      // Obtener el total de publishers en la base de datos
      $totalPublishersQuery = $db->query("SELECT COUNT(*) as total FROM publisher");
      $totalPublishers = $totalPublishersQuery->getRow()->total;

      return $this->response->setJSON([
        'success' => true,
        'message' => 'Datos de peso cargados correctamente',
        'weights' => $weights,
        'total_publishers_analyzed' => count($weights),
        'total_publishers_in_db' => intval($totalPublishers)
      ]);

    } catch (\Exception $e) {
      log_message('error', 'Error en getPublishersWeights: ' . $e->getMessage());
      
      return $this->response->setJSON([
        'success' => false,
        'message' => 'Error interno del servidor',
        'weights' => []
      ]);
    }
  }
}
