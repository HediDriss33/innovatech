<?php
require_once "../control/fpdf/fpdf.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once "../control/PHPMailer/src/PHPMailer.php";
require_once "../control/PHPMailer/src/Exception.php";
require_once "../control/PHPMailer/src/SMTP.php";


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
