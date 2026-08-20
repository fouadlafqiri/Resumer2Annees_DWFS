<?php
require_once 'connexion.php';
if(isset($_POST['btn'])){
        $numCompte = $_POST['numCompte1'];
        $nomClient = $_POST['numCompte2'];
        $soldeCompte = $_POST['soldeCompte'];
        if( !empty($_POST['numCompte1']) && !empty($_POST['numCompte2']) && !empty($_POST['soldeCompte'])){
        try{
            $con->beginTransaction();
            $stmt1 = $con->prepare("UPDATE comptes SET solde = solde - :soldeCompte WHERE numero = :numCompte1");
            $stmt1->execute(['soldeCompte' => $soldeCompte, 'numCompte1' => $numCompte]);
            if($stmt1->rowCount() == 0){
                throw new Exception("Le premier compte n'a pas etre debiter");
            }
            $stmt2 = $con->prepare("UPDATE comptes SET solde = solde + :soldeCompte WHERE numero = :numCompte2");
            $stmt2->execute(['soldeCompte' => $soldeCompte, 'numCompte2' => $nomClient]);
            if($stmt2->rowCount() == 0){
                throw new Exception("Le deuxieme compte n'a pas etre crediter");
            }
            echo "Le compte destination a ete crediter avec succes<br>";
            $con->commit();
        }catch(Exception $e){
            echo "Erreur lors du virement: " . $e->getMessage();
        }
        }
}
?>