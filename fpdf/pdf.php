<?php
require_once('fpdf186/fpdf.php');
require_once('connexion.php');

$sql ="SELECT * FROM societe";
$societe = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);


$pdf = new FPDF();
$pdf->AddPage('P', 'A4');
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(50, 20, 'CodeSocietes', 1);
$pdf->Cell(50, 20, 'NomSocietes', 1);
$pdf->Cell(50, 20, 'DateIntroduction', 1);
foreach ($societe as $row) {
    $pdf->Ln();
    $pdf->Cell(50, 20, $row['codeSociete'], 1);
    $pdf->Cell(50, 20, $row['nomSociete'], 1);
    $pdf->Cell(50, 20, $row['dateIntroduction'], 1);
}
$pdf->Output();


?>