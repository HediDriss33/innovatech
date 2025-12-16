<?php
// ✅ Trouver automatiquement la racine "InnovaTech"
$ROOT = realpath(__DIR__ . '/../../'); // BackOffice -> view -> InnovaTech
if ($ROOT === false) {
    die("Erreur: racine InnovaTech introuvable.");
}

// ✅ Chercher FPDF et PHPMailer dans plusieurs emplacements possibles
$fpdfCandidates = [
    $ROOT . '/lib/fpdf/fpdf.php',
    $ROOT . '/control/fpdf/fpdf.php',
    $ROOT . '/controller/fpdf/fpdf.php',
    $ROOT . '/quiz_web/control/fpdf/fpdf.php',
];

$fpdfPath = null;
foreach ($fpdfCandidates as $p) {
    if (file_exists($p)) { $fpdfPath = $p; break; }
}
if (!$fpdfPath) {
    die("Erreur: fpdf.php introuvable. Cherché dans: <pre>" . htmlspecialchars(implode("\n", $fpdfCandidates)) . "</pre>");
}
require_once $fpdfPath;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$phpmailerCandidates = [
    $ROOT . '/lib/PHPMailer/src/PHPMailer.php',
    $ROOT . '/control/PHPMailer/src/PHPMailer.php',
    $ROOT . '/controller/PHPMailer/src/PHPMailer.php',
    $ROOT . '/quiz_web/control/PHPMailer/src/PHPMailer.php',
];

$PHPMailer = $Exception = $SMTP = null;
foreach ($phpmailerCandidates as $base) {
    if (file_exists($base)) {
        $PHPMailer = $base;
        $Exception = dirname($base) . '/Exception.php';
        $SMTP      = dirname($base) . '/SMTP.php';
        break;
    }
}
if (!$PHPMailer || !file_exists($Exception) || !file_exists($SMTP)) {
    die("Erreur: PHPMailer src introuvable. Vérifie lib/PHPMailer/src/. Chemins testés: <pre>" . htmlspecialchars(implode("\n", $phpmailerCandidates)) . "</pre>");
}

require_once $PHPMailer;
require_once $Exception;
require_once $SMTP;


// ======= ICI TON CODE ORIGINAL NE CHANGE PAS =======

function genererCertificat($nom, $score, $odd) {

    $pdf = new FPDF('L', 'mm', 'A4');
    $pdf->AddPage();

    $pdf->SetFillColor(230, 242, 255);
    $pdf->Rect(0, 0, 297, 210, 'F');

    $pdf->SetFont('Arial', 'B', 32);
    $pdf->SetTextColor(0, 102, 204);
    $pdf->Cell(0, 30, "CERTIFICAT DE REUSSITE", 0, 1, 'C');

    $pdf->SetFont('Arial', '', 18);
    $pdf->SetTextColor(0, 0, 0);
    $pdf->Ln(10);

    $texte = utf8_decode("Ce certificat est décerné à :\n\n$nom\n\nPour avoir réussi le Quiz avec un score de $score%.");
    $pdf->MultiCell(0, 12, $texte, 0, 'C');

    $pdf->Ln(20);
    $pdf->SetFont('Arial', 'I', 14);
    $pdf->Cell(0, 10, "Innovatech – " . date('Y'), 0, 1, 'C');

    if (!file_exists("certificats")) {
        mkdir("certificats", 0777, true);
    }

    $file = "certificats/Certificat_" . time() . ".pdf";
    $pdf->Output("F", $file);

    return $file;
}

function envoyerCertificatEmail($email, $nom, $file) {

    $mail = new PHPMailer(true);

    try {

        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;

        $mail->Username = 'ahmedbakini500@gmail.com';
        $mail->Password = 'vkxm vexf tkmw fqyt';

        $mail->SMTPSecure = 'ssl';
        $mail->Port = 465;

        $mail->setFrom('ahmedbakini500@gmail.com', 'Innovatech');
        $mail->addAddress($email, $nom);

        $mail->Subject = "Votre Certificat Innovatech";
        $mail->Body = "Bonjour,\n\nVotre certificat PDF est en pièce jointe.\n\nFélicitations !";

        $mail->addAttachment($file);
        $mail->send();

    } catch (Exception $e) {
        echo "Erreur d’envoi : " . $mail->ErrorInfo;
    }
}
