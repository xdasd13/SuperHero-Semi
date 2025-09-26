<?php

namespace App\Models;

use CodeIgniter\Model;

class Superhero extends Model{
  
  protected $table = 'superhero SH';
  protected $allowedFields = ['id', 'superhero_name', 'full_name', 'race', 'alignment'];

  //Definimos el metodo de acceso a datos 
  public function getSuperHeroByPublisher($publisher_id){
    return $this->select('SH.id, SH.superhero_name, SH.full_name, RC.race, AL.alignment')
      ->join('race RC', 'RC.id = SH.race_id', 'left')
      ->orderBy('SH.superhero_name', 'ASC')
      ->join('alignment AL', 'AL.id = SH.alignment_id', 'left')
      ->where('SH.publisher_id', $publisher_id)
      ->findAll();
  }

  
  public function getSuperHeroByFilters($publisher_id = null, $race_id = null, $alignment_id = null){
    $builder = $this->select('SH.id, SH.superhero_name, SH.full_name, RC.race, AL.alignment')
      ->join('race RC', 'RC.id = SH.race_id', 'left')
      ->join('alignment AL', 'AL.id = SH.alignment_id', 'left')
      ->orderBy('SH.superhero_name', 'ASC');

    if (!empty($publisher_id)) {
      $builder = $builder->where('SH.publisher_id', intval($publisher_id));
    }

    if (!empty($race_id)) {
      $builder = $builder->where('SH.race_id', intval($race_id));
    }

    if (!empty($alignment_id)) {
      $builder = $builder->where('SH.alignment_id', intval($alignment_id));
    }

    return $builder->findAll();
  }

}