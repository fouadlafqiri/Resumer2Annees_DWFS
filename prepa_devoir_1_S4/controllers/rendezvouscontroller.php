<?php

use Controller;
use models\RendezVousModel;


class RendezVousController 
{
    private $model;
    public function __construct()
    {
        $this->model = new RendezVousModel();
    }

    public function listeJour(): void
    {
        $rendezVous = [];
        if(isset($_GET)){
            $idMedecin = isset($_GET['idMedecin']);
            $date      = isset($_GET['date']);
            $rendezVous = $this->model->getRendezVousParMedecin($idMedecin, $date);
            require __DIR__ . '/listeRendezVous.php';
        }
        
    }
}