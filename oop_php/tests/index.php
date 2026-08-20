<?php

// use App\client\Compte as ClientCompte;
// use App\banque\Compte as CompteBanque;
// use App\Autoloader;
// require_once 'classes/Autoloader.php';

// Autoloader::register();

// $client1 = new ClientCompte("Fouad", "LAFQIRI");
// $compte1 = new CompteBanque(1000, $client1);

// echo $compte1;
// $compte1->desposer(500);
// echo "<br>"  . $compte1->getSold();

// $compte1->retirer(300);
// echo "<br>" . $compte1->getSold();
// echo "<br>";
// $compte1->retirer(5000);
// echo "<br> Solde final : " . $compte1->getSold(); -->
// require_once "SystemService/service/Messagerie.php";
// require_once "SystemService/system/Admin.php";
// require_once "SystemService/system/Client.php";
// require_once "SystemService/system/Utilisateur.php";
use App\Autoloader;
use App\service\Messagerie;
use App\system\Client;
use App\system\Admin;

require_once "classes/Autoloader.php";
Autoloader::register();

$client1 = new Client("fouad", "fouad@gmail.com", "sidi Kacem");

$message1 = new Messagerie($client1);

$message1->envoyerMessage("Salut monsieur");
