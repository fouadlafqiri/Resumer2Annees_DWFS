<?php
require_once 'connexion.php';

$resultats = [];
$erreur = null;

try {
    // Requête pour récupérer les vaccinateurs ayant fait plus de 10000 injections
    $sql = "SELECT v.cnieVaccinateur, va.nomVacc, va.prenomVacc, COUNT(*) AS totalVaccinations
    FROM vaccination v
    JOIN vaccinateurs va ON v.cnieVaccinateur = va.cnieVaccinateur
    HAVING COUNT(*) > 10000
    ORDER BY totalVaccinations DESC";
    
    $req = $conn->query($sql);
    $resultats = $req->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    $erreur = "Erreur lors de la récupération des données : " . $e->getMessage();
}
?>
<!-- -->









































