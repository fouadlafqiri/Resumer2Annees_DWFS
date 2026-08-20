<?php

namespace Views;
use Controller\rendezvouscotroller;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
        <table>
            <tr>
                <th>Etat</th>
                <th>Date</th>
            </tr>
            <?php foreach($rendezVousdez as $rendez){?>
                    <tr>
                        <td><?php $rendez['etat']?></td>
                        <td><?php $rendez['date']?></td>
                    </tr>
                    <?php
                }?>
        </table>
    </div>
</body>
</html>


