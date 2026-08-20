
<?php

    // require_once '../classInterface/Abonne.php';
    // require_once '../classInterface/Admin.php';
    
    // $abbone1 = new Abonne("LAFQIRI", "Nord", 0);
    // echo "Nom : " . $abbone1->getNom() . "<br>";
    // $prix = $abbone1->setPrixAbo();
    // echo "Prix abonnement : " . $prix . "<br>";



    // //////////////////////////////////////////////////////////////////////////////
    // $abonne3 = new Abonne("Ahmed", "Sud", 0);
    // echo "Nom : " . $abonne3->getNom() . "<br>";
    // $prix = $abonne3->setPrixAbo();
    // echo "Prix abonnement : " . $prix . "<br>";


    // //////////////////////////////////////////////////////////////////


    // $abonne2 = new Admin("Fouad", "Nord", 0,"123");
    // echo "Nom : " . $abonne2->getNom() . "<br>";
    // $prix = $abonne2->setPrixAbo();
    // echo "Prix abonnement : " . $prix . "<br>";
    //////////////////////////////////////////////////////////////////////////////////

    require_once '../classInterface/Poisson.php';
    require_once '../classInterface/Lion.php';
    require_once '../classInterface/Oiseau.php';
    $lion1 = new Lion("Simba",10,250);
    $oiseau1 = new Oiseau("oiseau" , 2,3.5,5.3);
    $Poisson1 = new Poisson("Poisson1" , 2 , 2);
    $tableAnnimeaux = [$lion1,$oiseau1,$Poisson1];
    ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Document</title>
        </head>
        <body>
                <?php 
                foreach ($tableAnnimeaux as $annimal){ ?>
                    <?= $annimal?>
        </body>
        </html>
    <?php } ?>


?>