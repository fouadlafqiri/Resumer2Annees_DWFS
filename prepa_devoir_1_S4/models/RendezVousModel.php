<?php
namespace models;
use config\Database;
use PDO;
class RendezVousModel{
    private $db;
    private $table;
    public function __construct()
    {
        $this->db = Database::getConnection();
        $this->table = "rendezvous";
    }
    public function ajouterRendezVous($date, $etat, $idPatient, $idMedecin, $idService){
        $sql = "INSERT INTO $this->table (date,etat,idPatient,idMedecin,idService) VALUES (:datee,:etat,:idPatient,:idMedecin,:idService)";
        $query = $this->db->prepare($sql);
        $query->bindParam(":datee" ,$date, PDO::PARAM_STR);
        $query->bindParam(":etat" ,$etat, PDO::PARAM_STR);
        $query->bindParam(":idPatient" ,$idPatient, PDO::PARAM_INT);
        $query->bindParam(":idMedecin" ,$idMedecin, PDO::PARAM_INT);
        $query->bindParam(":idService" ,$idService, PDO::PARAM_INT);
        $query->execute();
        return $query;
        
    }
    public function getRendezVousParMedecin($idMedecin, $date){
        $sql = "SELECT * FROM $this->table WHERE idMedecin = :idMedecin AND date = :datee";
        $query = $this->db->prepare($sql);
        $query->bindPram(":idMedcin",$idMedecin,PDO::PARAM_INT);
        $query->bindPram(":datee",$date,PDO::PARAM_STR);
        $query->execute();
        $results = $query->fetchAll();
        return $results;
    }
}

?>