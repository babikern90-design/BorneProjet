<?php
require __DIR__ . '/phpqrcode/qrlib.php';
header('Content-Type: image/png');

// On récupère le BTS cliqué
$bts = $_GET['bts'] ?? 'CRSA';

// On génère le bon lien pour chaque dossier de BTS
switch ($bts) {
case 'ELECT':
$texte_a_encoder = "https://www.btsorient.fr/Siteorientelect/";
break;
case 'ATI':
$texte_a_encoder = "https://www.btsorient.fr/Siteorientati/";
break;
case 'CIEL':
$texte_a_encoder = "https://www.btsorient.fr/Siteorientciel/";
break;
case 'CRSA':
default:
$texte_a_encoder = "https://www.btsorient.fr/Siteorientcrsa/";
break;
}

// Génération du QR Code
QRcode::png($texte_a_encoder);
exit;
