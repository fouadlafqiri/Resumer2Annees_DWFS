
<?php
function verifNum($nombre) {
    if ($nombre < 0) {
        throw new Exception("Le nombre ne peut pas être négatif.");
    }
    return true;

}
try {
    verifNum(-5);
} catch (Exception $e) {
    echo "Message : " . $e->getMessage();
}




?>