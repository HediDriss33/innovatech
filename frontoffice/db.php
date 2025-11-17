<?php
// db.php : Ce fichier est la clé pour entrer dans la base de données

$host = 'localhost';
$dbname = 'projet_web'; 
$username = 'root';
$password = ''; // Sur XAMPP, le mot de passe est vide par défaut

try {
    // C'est ici que la magie PDO opère
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    
    // On demande à PDO de nous prévenir si une requête échoue (très utile pour debug)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Si tu veux tester si ça marche, décommente la ligne ci-dessous :
    // echo "Connexion réussie !"; 
    
} catch(PDOException $e) {
    // Si la connexion échoue, on arrête tout et on affiche l'erreur
    die("Erreur de connexion : " . $e->getMessage());
}
?>