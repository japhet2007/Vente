<?php
    include "fpdf.php";

    require_once '../../Model/Vente.php';

    $venteModel = new Vente();
    if(isset($_GET['id'])){
        $id = $_GET['id'];
    }else {
        header("Location: index.php?page=index");
        exit;
    }

    $ventes= $venteModel->findByLigne($id);
    $client=$venteModel->findClientByVente($id);
    $size= count($ventes);

    $idinvoice= $venteModel->getLastInvoiceNumber();
    if($idinvoice){
        $idinvoice = $idinvoice->last_id + 1; // Increment the last ID to get the next invoice number
    } else {
        $idinvoice = 1; // If no previous ID exists, start with 1
    }

    // var_dump($id);
    // echo "<pre>";
    // print_r($ventes);
    // echo "</pre>";

    

//Define the header of the page
class PDF extends FPDF{
    function Header()
    {
        // Select Arial bold 15
        $this->SetFont('Arial', 'B', 15);

        // Move to the right
        $this->Image("img/internet.png", 5, 2, 25, 25, "png", "insam.php");

        $this->setX(40);

        // Framed title
        $this->SetFontSize(20);
        $this->SetTextColor(0, 0,0);
        $this->Cell(5, 10, 'FACTURE DE VENTE', 0, 1, 'L');
        
        // $this->Image("img/logo.png", 180, 5, 20, 20, "png", "toto.php");
        // Line break
        $this->Ln(20);
    }
    function Footer()
    {
        // Go to 1.5 cm from bottom
        $this->SetY(-15);
        // Select Arial italic 8
        $this->SetFont('Arial', 'I', 8);
        // Print centered page number
        $this->Cell(0, 10, 'Page '.$this->PageNo(), 0, 0, 'C');
    }
}

$pdf = new PDF();

$date = date("d-m-Y");
$numero=rand(0,1000);

//Positionnement de l'image
$pdf->AddPage("", "A5", 0);


//positionnement du nom et prenom

$pdf->SetFont('Arial', '', 10);
$pdf->SetTextColor(20, 20,20);
$pdf->setXY(6, 34);
$pdf->Cell(10, 1, '145, RUE DE LA GLOIRE', 0, 0, 'L');


//positionnement de la specialite
$pdf->setXY(6, 40);
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(10, 1, 'BAFOUSSAM CAMOCO', 0, 0, 'L');

//positionnement de la specialite
$pdf->setXY(6, 45);
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(10, 1, 'Email:'.$client->email, 0, 1, 'L');



// Ajoute 5 points d'espace avant le tableau
$pdf->setXY(6, 50);


$pdf->SetFillColor(0, 102, 204); // Bleu
$pdf->SetTextColor(255, 255, 255); // Blanc
$pdf->SetFont('Arial', '', 13);
// $pdf->Ln(20); 
$pdf->Cell(40, 10, 'Numero', 0, 0, 'L', true);
$pdf->setXY(30, 50);
$pdf->Cell(20, 10, 'Produit', 0, 0, 'L', true);
$pdf->setXY(50, 50);
$pdf->Cell(30, 10, 'Quantite', 0, 0, 'L', true);
$pdf->setXY(70, 50);
$pdf->Cell(30, 10, 'Prix Unitaire', 0, 0, 'L', true);
$pdf->setXY(100, 50);
$pdf->Cell(30, 10, 'Total', 0, 1, 'C', true);

$i=0;
$pdf->SetTextColor(10, 10, 10);
$pdf->SetFillColor(250, 250, 250); // Bleu
$total = 0;

foreach ($ventes as $vente) {
    $total += $vente->soustotal;
    ++$i;
    $pdf->setX(6);
    $pdf->Cell(40, 10, $i, 0, 0, 'L', true);
    $pdf->setX(30);
    $pdf->Cell(30, 10, $vente->produit, 0, 0, 'L', true);
    $pdf->setX(50);
    $pdf->Cell(30, 10, $vente->quantite, 0, 0, 'L', true);
    $pdf->setX(70);
    $pdf->Cell(30, 10, $vente->pu, 0, 0, 'L', true);
    $pdf->setX(100);
    $pdf->Cell(30, 10, number_format($vente->soustotal, 0, ',', ' ')." FCFA", 0, 1, 'C', true);
    $pdf->Ln(2);
}
//Affichage du total
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetTextColor(250, 250,250);
$pdf->SetFillColor(0, 102, 204); // Bleu

$pdf->setX(6);
$pdf->Cell(95, 10, 'Total', 0, 0, 'L', true);
// $pdf->setX(30);
$pdf->Cell(30, 10, number_format($total, 0, ',', ' ')." FCFA", 0, 1, 'C', true);

$pdf->SetFont('Arial', '', 10);
$pdf->SetTextColor(20, 20,20);
$pdf->setXY(113, 38);
$pdf->Cell(10, 1, 'Numero:  '.str_pad($idinvoice, 3, "0", STR_PAD_LEFT), 0, 0, 'R');

$pdf->SetFont('Arial', '', 10);
$pdf->SetTextColor(20, 20,20);
$pdf->setXY(120, 44);
$pdf->Cell(10, 1, "Date: $date", 0, 0, 'R');

$pdf->Ln(30);
//Signature du vendeur
$pdf->SetFont('Arial', 'I', 10);
$pdf->SetTextColor(20, 20, 20);
$pdf->setXY(90, 140);
$pdf->Cell(10, 1, 'Signature du vendeur', 0, 0, 'L');
$pdf->Ln(20);
$pdf->setXY(90, 150);
$pdf->Cell(10, 1, '_____________________', 0, 0, 'L');






$pdf->Output("D", "FactureN".rand(0, 1000).".pdf");


//add an invoice record in the database
// $numero = str_pad($idinvoice, 3, "0", STR_PAD_LEFT);
$idInvoice=$venteModel->addInvoice($id, $numero, $total, null);
// if($idInvoice){
$venteModel->setIsFactured($id);
    // echo "Facture ajoutée avec succès.";
// } 

?>