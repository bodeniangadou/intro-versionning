<?php
$host = 'localhost';
$dbname = 'mon_blog';
$user = 'root';
$pass = ''; // Sur Windows (XAMPP/WAMP) c'est vide par défaut. Sur Mac (MAMP) c'est 'root'.

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    // On active la gestion des erreurs pour voir ce qui cloche
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>