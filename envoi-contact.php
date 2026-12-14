<?php
// Envoi du formulaire de contact FFE, sans quitter le site.
// Appelé en arrière-plan par assets/site.js (fetch), répond en JSON.

header('Content-Type: application/json; charset=utf-8');
header('X-Robots-Tag: noindex');

$DEST = 'ffexpert16@gmail.com';
$EXPEDITEUR = 'contact@francois-frigoriste.fr';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  echo json_encode(['ok' => true, 'pret' => true]);
  exit;
}

function champ($k, $max = 2000) {
  $v = isset($_POST[$k]) ? trim((string)$_POST[$k]) : '';
  $v = str_replace(["\r", "\0"], '', $v);
  return mb_substr($v, 0, $max, 'UTF-8');
}
function ligne($v) { return str_replace("\n", ' ', $v); }

// Piège à robots : champ caché qui doit rester vide
if (champ('site_web') !== '') { echo json_encode(['ok' => true]); exit; }

$nom   = ligne(champ('nom', 120));
$tel   = ligne(champ('tel', 40));
$email = ligne(champ('email', 160));
$sujet = ligne(champ('sujet', 120));
$msg   = champ('msg', 5000);

if ($nom === '' || $tel === '') {
  http_response_code(400);
  echo json_encode(['ok' => false, 'erreur' => 'Merci d\'indiquer au moins votre nom et votre téléphone.']);
  exit;
}
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
  http_response_code(400);
  echo json_encode(['ok' => false, 'erreur' => 'L\'adresse email ne semble pas valide.']);
  exit;
}

$objet = 'Demande de contact : ' . ($sujet !== '' ? $sujet : 'Site FFE') . ' (' . $nom . ')';
$corps = "Nouvelle demande envoyée depuis le site francois-frigoriste.fr\n\n"
       . "Nom : $nom\n"
       . "Téléphone : $tel\n"
       . "Email : " . ($email !== '' ? $email : 'non renseigné') . "\n"
       . "Type de demande : " . ($sujet !== '' ? $sujet : 'non précisé') . "\n\n"
       . "Message :\n" . ($msg !== '' ? $msg : '(aucun message)') . "\n";

$entetes  = "From: Site FFE <$EXPEDITEUR>\r\n";
if ($email !== '') { $entetes .= "Reply-To: $nom <$email>\r\n"; }
$entetes .= "MIME-Version: 1.0\r\n";
$entetes .= "Content-Type: text/plain; charset=UTF-8\r\n";
$entetes .= "Content-Transfer-Encoding: 8bit\r\n";

$objetEncode = '=?UTF-8?B?' . base64_encode($objet) . '?=';
$envoye = @mail($DEST, $objetEncode, $corps, $entetes, '-f' . $EXPEDITEUR);

if ($envoye) {
  echo json_encode(['ok' => true]);
} else {
  http_response_code(500);
  echo json_encode(['ok' => false, 'erreur' => 'L\'envoi a échoué. Appelez-nous au 06 63 46 73 65.']);
}
