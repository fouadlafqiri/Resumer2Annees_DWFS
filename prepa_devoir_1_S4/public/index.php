<?php

use App\Autoloader;

Autoloader::register();
$rendezVous = new RendezVousController();
$rendezVous->listeJour();
