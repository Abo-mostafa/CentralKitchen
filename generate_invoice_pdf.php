<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/libs/fpdf.php';

if (!class_exists('FPDF')) {
    echo json_encode(['success'=>false, 'msg'=>'FPDF library not loaded']);
    exit;
}

// استقبل بيانات الفاتورة من POST
$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['success'=>false, 'msg'=>'No data received']);
    exit;
}

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'فاتورة البيع',0,1,'C');
$pdf->SetFont('Arial','',12);

foreach($data['items'] as $item) {
    $pdf->Cell(0,10, $item['name'].' - الكمية: '.$item['quantity'].' - السعر: '.$item['price'],0,1);
}

$pdf->Cell(0,10,'المجموع: '.$data['total'].' ر.س',0,1);

$dir = __DIR__ . '/invoices';
if (!is_dir($dir)) {
    mkdir($dir, 0777, true);
}

$filePath = $dir . '/invoicePrint.pdf';
$pdf->Output('F', $filePath);

echo json_encode(['success'=>true, 'file'=>'invoices/invoicePrint.pdf']);