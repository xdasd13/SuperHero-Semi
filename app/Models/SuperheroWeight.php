<?php

namespace App\Models;
use CodeIgniter\Model;

class SuperheroWeight extends Model{
   
  protected $table = 'superhero';
  protected $primaryKey = 'id';
  protected $returnType = 'array';
  protected $allowedFields = ['superhero_name', 'weight_kg', 'publisher_id'];

  public function getPublishersWithWeights() {
    $db = \Config\Database::connect();
    
    $query = $db->query("
      SELECT 
        p.publisher_name,
        AVG(CAST(s.weight_kg AS DECIMAL(10,2))) as avg_weight,
        COUNT(s.id) as superhero_count
      FROM publisher p
      INNER JOIN superhero s ON p.id = s.publisher_id
      WHERE s.weight_kg IS NOT NULL 
        AND s.weight_kg != '' 
        AND s.weight_kg != '0'
        AND s.weight_kg != 'null'
        AND CAST(s.weight_kg AS DECIMAL(10,2)) > 0
      GROUP BY p.id, p.publisher_name
      HAVING superhero_count >= 2
      ORDER BY avg_weight ASC
    ");
    
    return $query->getResultArray();
  }
}
