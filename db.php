<?php
    //connexion à la base de données
    $host = 'localhost';
    $dbname = 'process_contact';
    $username = 'root'; // à adapter
    $pass = '';

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $pass);
    }catch(PDOException $e) {
        die("Problèle de connexion: " .$e->getMessage());
    }
?>