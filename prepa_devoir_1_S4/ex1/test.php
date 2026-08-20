<?php


use ex1\Medecin;
use ex1\Patient;

$medecin = new Medecin("yasmine","Medecin","fouad","22/22/22","user","33","33");
$pp = new Patient("1","f","f","33","r","e","3");

$utilisateurs = [$medecin,$pp];

$utilisateurs[0]->afficherProfile();
$utilisateurs[1]->afficherProfile();
?>