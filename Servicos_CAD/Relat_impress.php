<?php 

# Incluindo a biblioteca
require_once("mpdf/mpdf.php");

# Criando a instancia do Objeto
$pdf = new Mpdf();

$html = "<h2>Usando a biblioteca MPDF.</h2>";

$pdf->SetDisplayMode('fullpage');
$pdf->SetFooter('EclipsePetShop.com.br');   
$pdf->WriteHTML("css/print.css",1);
$pdf->WriteHTML($html);

# Gerando o PDF direto no Navegador
$pdf->Output();

?>