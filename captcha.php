<?php
require 'includes/fonctions.php';

// Chaque affichage de l'image crée un nouveau défi :
// « rafraîchir » revient donc à recharger cette image (voir assets/script.js)
$type  = ($_GET['type'] ?? '') === 'calcul' ? 'calcul' : 'code';
$texte = nouveau_defi($type);

$largeur = 240;
$hauteur = 80;
$image = imagecreatetruecolor($largeur, $hauteur);
imagefill($image, 0, 0, imagecolorallocate($image, 238, 242, 255));

// Bruit de fond (lignes + points) pour gêner la lecture par un programme (OCR)
for ($i = 0; $i < 8; $i++) {
    $couleur = imagecolorallocate($image, random_int(150, 200), random_int(150, 200), random_int(180, 230));
    imageline($image, random_int(0, $largeur), random_int(0, $hauteur), random_int(0, $largeur), random_int(0, $hauteur), $couleur);
}
for ($i = 0; $i < 500; $i++) {
    $couleur = imagecolorallocate($image, random_int(120, 200), random_int(120, 200), random_int(150, 230));
    imagesetpixel($image, random_int(0, $largeur - 1), random_int(0, $hauteur - 1), $couleur);
}

// Le texte morceau par morceau (un caractère du code, ou un élément du calcul),
// chacun avec une taille, un angle, une hauteur et une couleur aléatoires
$police   = __DIR__ . '/assets/police/DejaVuSans-Bold.ttf';
$morceaux = $type === 'calcul' ? explode(' ', $texte) : str_split($texte);
$places   = array_map(fn($m) => mb_strlen($m) + 1, $morceaux);   // « 12 » prend plus de place que « + »
$unite    = ($largeur - 30) / array_sum($places);
$angleMax = $type === 'calcul' ? 10 : 22;   // un « × » trop penché ressemblerait à un « + »
$x        = 14;

foreach ($morceaux as $i => $morceau) {
    $couleur = imagecolorallocate($image, random_int(20, 80), random_int(30, 90), random_int(110, 170));
    imagettftext($image, random_int(22, 27), random_int(-$angleMax, $angleMax),
                 (int) $x, random_int(50, 60), $couleur, $police, $morceau);
    $x += $places[$i] * $unite;
}

// Deux traits par-dessus le texte
for ($i = 0; $i < 2; $i++) {
    $couleur = imagecolorallocate($image, random_int(60, 120), random_int(70, 130), random_int(140, 200));
    imageline($image, 0, random_int(20, 60), $largeur, random_int(20, 60), $couleur);
}

// Envoi de l'image, jamais mise en cache (sinon un ancien code pourrait rester affiché)
header('Content-Type: image/png');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
imagepng($image);
