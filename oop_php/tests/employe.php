<?php
require_once('../class/Employe.php');

$employe1 = new Employe('Fouad' ,30,'developer',3002.2,0);
echo $employe1;
$employe1->afficherInfos();