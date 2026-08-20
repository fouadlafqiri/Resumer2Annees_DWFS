<?php 


$programer = array(
    array('nom' => 'nana' , 'chaine ' => 'Tele' , 'debut' => "21:00" , "debut " => "50" ),
    array("nom" => "koffi" , "chaine " => "A+" , "debut" => "20:00" , "duree " => "45"),
    array("nom" => "messi" , "chaine " => "canal+" , "debut" => "19:00" , "duree " => "60" )
);

print(json_encode($programer,JSON_PRETTY_PRINT));   

?>