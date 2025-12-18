<?php
session_start();

// 1. Générer un code aléatoire de 6 caractères
$code = substr(str_shuffle("0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 6);

// 2. Stocker le code en session pour la vérification plus tard
$_SESSION['captcha'] = $code;

// 3. Créer l'image (Largeur: 120, Hauteur: 40)
$image = imagecreatetruecolor(120, 40);

// 4. Définir les couleurs (Thème Sombre/Néon)
$background = imagecolorallocate($image, 20, 20, 30); // Fond sombre
$text_color = imagecolorallocate($image, 0, 255, 157); // Vert Néon (Ton thème)
$line_color = imagecolorallocate($image, 60, 60, 80); // Lignes de bruit

// 5. Remplir le fond
imagefilledrectangle($image, 0, 0, 120, 40, $background);

// 6. Ajouter des lignes de "bruit" pour gêner les robots
for($i=0; $i<5; $i++) {
    imageline($image, rand(0, 120), rand(0, 40), rand(0, 120), rand(0, 40), $line_color);
}

// 7. Écrire le code sur l'image
imagestring($image, 5, 30, 12, $code, $text_color);

// 8. Afficher l'image
header('Content-Type: image/png');
imagepng($image);
imagedestroy($image);
?>