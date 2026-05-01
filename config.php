<?php
$hote   = "localhost";
$bd_nom = "panier_db";
$bd_user = "postgres";
$bd_pass = "000000";

try {
    $pdo = new PDO("pgsql:host=$hote;port=5433;dbname=$bd_nom", $bd_user, $bd_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (Exception $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>
