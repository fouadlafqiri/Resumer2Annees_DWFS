<?php 

require_once 'connexion.php';


$sql = "SELECT * FROM carnet";
$data = $con->query($sql);
$contact = array();
while ($pers = $data->fetch()) {
    $contact[] = array(
        'NOM ' => $pers['nom'],
        'PRENOM' => $pers['prenom'],
        'DATENAISSANCE' => $pers['dateNaissance']
    );
}
// print 
$json = json_encode($contact, JSON_PRETTY_PRINT );

// echo 'json : <br>' . PHP_EOL;
print($json);
?>