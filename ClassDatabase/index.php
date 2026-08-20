<?php
use App\DB\ClassDatabase\Models\UsersModel;
use App\Db\Db;
use App\Models\AnnoncesModel;
use App\Models\Model;  
use App\Autoloader;
require_once 'Autoloader.php';
Autoloader::register();

// $annoncesModel = new AnnoncesModel();
// $annonces = $annoncesModel->findAll();
// // print_r($annoncesModel->findAll());
// $annonce = $annoncesModel->findBy(['actif' => 1]);
// print_r($annonce);
// $annonce = $annoncesModel

//     ->setTitre('Titre dev l\'annonce')

//     ->setDescription('Description de l\'annonce');

// $annoncesModel->create($annonce);
// $donnees = [

//     'titre' => 'Mon autre titre',
//     'description' => 'Ma nouvelle description',

// ];

// $annonce = $annoncesModel->hydrate($donnees);


$user = new UsersModel();
$user->hydrate([
    'email' => 'fouad@example.com',
    'password' => 'password123'
]);