<?php 


$invoiceId = $_GET['invoiceId'] ?? null;

if (!$invoiceId) {
    die("معرف الفاتورة غير موجود.");
}
include '../hmb/conn.php';
 
// جلب بيانات الفاتورة
$sql = "SELECT * FROM `invoices` WHERE `id` = $invoiceId";
$result = $conn->query($sql);
if ($result && $row = $result->fetch_assoc()) {
    $invoiceNumber = $row['invoiceNumber'];
    $invoiceType = $row['invoiceType'];
    $state = $row['state'];
    $customerName = $row['customerName'];
    $branch = $row['branch'];
    $footerText = $row['footerText'];
    $date = $row['date'];
    $totalPrice = $row['totalPrice'] - $row['totalVat']; // Assuming price and count are in the row
    $totalVat = $row['totalVat'];
    $finalPrice = $totalPrice + $totalVat;//$row['finalPrice'];
} else {
    die("الفاتورة غير موجودة.");
}


    // لا توجد رسوم توصيل في حالة الدفع عند الاست

// جلب بيانات المنتجات المرتبطة بالفاتورة
$sqlItems = "SELECT * FROM `invoice_items` WHERE `invoiceId` = $invoiceId";
$resultItems = $conn->query($sqlItems);
$invoiceItems = [];
if ($resultItems && $resultItems->num_rows > 0) {
    while ($itemRow = $resultItems->fetch_assoc()) {
        $invoiceItems[] = [
            'itemName' => $itemRow['itemName'],
            'count' => $itemRow['count'],
            'price' => $itemRow['price'],
            'vat' => $itemRow['vat'],
            'totalPrice' => $itemRow['totalPrice'],
            'sectionPrint' => $itemRow['sectionPrint'],
            'finalPrice' => $itemRow['finalPrice']
        ];
    }
} else {
    die("لا توجد منتجات مرتبطة بهذه الفاتورة.");
}

// طباعة الفاتورة

echo '<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=80mm, initial-scale=1.0">
    <title>طباعة الفاتورة</title>
    <style>
        body {
            font-family: Tahoma, Arial, sans-serif;
            width: 80mm;
            margin: 0;
            font-size: 13px;
            background: #fff;
        }
        .company-header { margin-bottom: 10px; }
        .invoice-info { margin-bottom: 10px; font-size: 12px; }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        th {
            background: #f2f2f2;
            font-size: 13px;
            padding: 4px 0;
            border: none;
        }
        td {
            padding: 2px 0;
            border: none;
            border-bottom: 1px dashed #888;
        }
        tr:last-child td {
            border-bottom: none;
        }
        hr {
            border: none;
            border-top: 1px dashed #888;
            margin: 8px 0;
        }
        .invoice-summary {
            margin-top: 10px;
            font-size: 13px;
        }
        @media print {
            body { width: 80mm; margin: 0; }
        }
    </style>
</head>
<body>
<div id="invoice-print">
  <div class="company-header" style="text-align:center;">
    <img src="assets\images\logo.jpg" style="max-width:60px;"><br>
    <strong>'.$branch.'</strong><br>
    رقم السجل: 
    '.$ceNumber.'<br>
    الرقم الضريبي: 
    '.$taxNumber.'<br>
    العنوان: مكة المكرمة - الجعرانة ...<br>
    الهاتف: 0538808408<br>
    <hr>

    '; 


    if (  $invoiceType == 'توصيل' ) {
  
$PriceDelivery = $PriceDelivery ?? 55; // إذا كانت هناك رسوم توصيل
//  SELECT `id`, `customerName`, `phone`, `address`, `qrAddress`, `priceDelivery`, `totapayment` FROM `customername`
$sqlCustomer = "SELECT * FROM `customername` WHERE `customerName` = '" . $conn->real_escape_string($customerName) . "'";
    $resultCustomer = $conn->query($sqlCustomer);
    if ($resultCustomer && $customerRow = $resultCustomer->fetch_assoc()) {
        $qrAddress =isset($customerRow['qrAddress']) ? $customerRow['qrAddress'] : 'العنوان غير مسجل';
        $PriceDelivery= isset($customerRow['priceDelivery']) ? $customerRow['priceDelivery'] : 0;
        $address = isset($customerRow['address']) ? $customerRow['address'] : 'العنوان غير مسجل';
      //creart QR code $qrAddress
        echo '
          <div class="qr-code" style="text-align:center;">
            <img src="https://api.qrserver.com/v1/create-qr-code/?data=' . urlencode($qrAddress) . '&size=100x100" alt="QR Code">
            <p>قم بمسح الرمز الضوئي للوصول إلى العنوان</p>
            <p>العنوان: ' . htmlspecialchars($address) . '</p>
            </div>
        ';
    } 
} 


    echo'
  </div>
  <div class="invoice-info">
    رقم الفاتورة: ' . htmlspecialchars($invoiceNumber) . '<br>
    نوع الفاتورة: ' . htmlspecialchars($invoiceType) . '<br>
    الفرع: ' . htmlspecialchars($branch) . '<br>
    التاريخ: ' . htmlspecialchars($date) . '<br>
    العميل: ' . htmlspecialchars($customerName) . '<br>
  </div>
  <div >
  <table>
    <thead>
      <tr>
        <th>المنتج</th>
        <th>الكمية</th>
        <th>السعر</th>
        <th>الإجمالي</th>
      </tr>
    </thead>
    <tbody >';
foreach($invoiceItems as $item) {
    echo '<tr>
        <td>' . htmlspecialchars($item['itemName']) . '</td>
        <td>' . $item['count'] . '</td>
        <td>' . number_format($item['price'],2) . '</td>
        <td>' . number_format($item['totalPrice'],2) . '</td>
      </tr>';
}
echo '
    </tbody>
  </table>
  </div>
  <hr>
  <div class="invoice-summary">
    الإجمالي: ' . number_format($totalPrice,2) . ' ر.س<br>
    الضريبة: ' . number_format($totalVat,2) . ' ر.س<br>
    <strong>المجموع النهائي: ' . number_format($finalPrice,2) . ' ر.س</strong>
  
  ';


if (  $invoiceType === 'توصيل' ) {
    $PriceDelivery = $row['PriceDelivery'] ?? 0; // إذا كانت هناك رسوم توصيل
//  SELECT `id`, `customerName`, `phone`, `address`, `qrAddress`, `priceDelivery`, `totapayment` FROM `customername`
$sqlCustomer = "SELECT * FROM `customername` WHERE `customerName` = '" . $conn->real_escape_string($customerName) . "'";
    $resultCustomer = $conn->query($sqlCustomer);
    if ($resultCustomer && $customerRow = $resultCustomer->fetch_assoc()) {
        $qrAddress =isset($customerRow['qrAddress']) ? $customerRow['qrAddress'] : 'العنوان غير مسجل';
        $PriceDelivery= isset($customerRow['priceDelivery']) ? $customerRow['priceDelivery'] : 0;
        echo '
    <br>
    <strong>
    رسوم التوصيل: ' . number_format($PriceDelivery,2) . ' ر.س<br>
    </strong>
    <strong>المجموع النهائي مع التوصيل: ' . number_format($finalPrice+ $PriceDelivery,2) . ' ر.س</strong>
          ';
      
    }
  }




  echo'
  
    </div>
  <div style="text-align:center;margin-top:10px;">
    ' . htmlspecialchars($footerText) . '
  </div>
</div>
<script>
  window.onload = function() {
    window.print();
  }
</script>
</body>
</html>';
?>

