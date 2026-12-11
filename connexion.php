<?php
$serveur = '127.0.0.1';
$port = '3306';
$utilisateur = 'root';
$motDePasse = '';

try {
    $pdo = new PDO("mysql:host=$serveur;port=$port;dbname=tp01_crud;charset=utf8mb4", $utilisateur, $motDePasse);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $exception) {
    die('Connexion à la base impossible. Vérifiez connexion.php et démarrez MySQL.');
}
