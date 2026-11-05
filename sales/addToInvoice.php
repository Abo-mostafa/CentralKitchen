<?php

  ////////////////////////////////////////////////////////////////////////////////////////
    // xhr.open("GET", "sales/addToInvoice.php?itemName=" + (itemName)
    //   + "&idi=" + (idi)
    //   + "&invoiceType=" + (invoiceType)
    //   + "&customerName=" + (customerName)
    //   + "&customerId=" + (customerId)
    //   + "&serialDate=" + (serialDate)
    //   + "&PriceDelivery=" + (PriceDelivery)
  ///////////////////////////////////////////////////////////////////////////////////////////
$itemName = isset($_REQUEST['itemName']) ? $_REQUEST['itemName'] : '';
$idi = isset($_REQUEST['idi']) ? $_REQUEST['idi'] : '1000';
$invoiceType = isset($_REQUEST['invoiceType']) ? $_REQUEST['invoiceType'] : '';
$customerName = isset($_REQUEST['customerName']) ? $_REQUEST['customerName'] : '';
$customerId = isset($_REQUEST['customerId']) ? $_REQUEST['customerId'] : '-5';
$serialDate = isset($_REQUEST['serialDate']) ? $_REQUEST['serialDate'] : '';
$PriceDelivery = isset($_REQUEST['PriceDelivery']) ? $_REQUEST['PriceDelivery'] : 0;
$invoiceId =  isset($_REQUEST['invoiceId']) ? $_REQUEST['invoiceId'] : 0;
$quantity = isset($_REQUEST['quantity']) ? $_REQUEST['quantity'] :100;
session_start();

  
$userName = isset($_SESSION['userName']) ? $_SESSION['userName'] : '';
$userId = isset($_SESSION['userId']) ? $_SESSION['userId'] : 0;
$branch = isset($_SESSION['branch']) ? $_SESSION['branch'] : '';
$idUser = isset($_SESSION['userId']) ? $_SESSION['userId'] : 0;
$serialShift = isset($_SESSION['serialShift']) ? $_SESSION['serialShift'] : 25;
$idShift = isset($_SESSION['idShift']) ? $_SESSION['idShift'] : 100;
// $invoiceId=isset($_SESSION['invoiceId']) ? $_SESSION['invoiceId'] : $invoiceId;

  $footerText = "شكرا زيارتكم";
  // تعيين المنطقة الزمنية لتجنب فرق الساعة
  date_default_timezone_set('Asia/Riyadh');
  $date = date('Y-m-d H:i:s', strtotime('+5 minutes'));

 // إضافة 5 دقائق إلى الوقت الحالي
  $state = 1;
  $invoiceNumber = 'INV-'. date('YmdHis') . '--'. $idShift . '-' . $serialShift . $invoiceId ; 



include '../hmb/conn.php';

// دالة التقريب لأقرب ربع (0.25)
function roundToQuarter($value) {
    return round($value * 4) / 4;
}

//get item details
$sql2 = "SELECT * FROM `items` WHERE `idi` = $idi";
$result2 = $conn->query($sql2);
$sectionPrint = 5; // افتراضياً، لا يوجد قسم للطباعة
if ($result2 && $row2 = $result2->fetch_assoc()) {
    $sectionPrint = intval($row2['sectionPrint']);
    $price = $row2['price'];
    $finalPrice = $row2['finalPrice'];
    $vat = $row2['vat'];
}

// يمكن تحديه فيما بعد
$count = $quantity; // 3/12/2026


// ابحث عن آخر فاتورة مفتوحة
// لنفس المستخدم و نفس الوردية
// $sql = "SELECT * FROM `invoices` WHERE `state` = 1 AND 
//         `shiftId` = $idShift AND 
//         `shiftSerial` = $serialShift AND
//         `userId` = $idUser AND
//         `customerId` = $customerId
//           ORDER BY id DESC LIMIT 1";
$sql = "SELECT * FROM `invoices` WHERE `id` = $invoiceId";
$result = $conn->query($sql);


///11111111111111111111111111111111111111111111111111111111111111111الاحتمال
// إذا كانت هناك فاتورة مفتوحة، عدّل الإجماليات
// إذا لم تكن هناك فاتورة مفتوحة، أنشئ فاتورة جديدة

if ($result && $result->num_rows > 0) {
    // هناك فاتورة مفتوحة: عدّل الإجماليات فقط
    $lastRow = $result->fetch_assoc();
    // $invoiceId = $lastRow['id'];

    // حدّث الإجماليات
    $newTotalPrice = $lastRow['totalPrice'] + $price;
    $newTotalVat = $lastRow['totalVat'] + $vat;
    $newFinalPrice = $lastRow['totalFinalPrice'] + $finalPrice;
    
    // تقريب الإجماليات الجديدة لأقرب ربع
    $newTotalPrice = roundToQuarter($newTotalPrice);
    $newTotalVat = roundToQuarter($newTotalVat);
    $newFinalPrice = roundToQuarter($newFinalPrice);

    $sqlUpdate = "UPDATE `invoices` SET
        `totalPrice` = $newTotalPrice,
        `totalVat` = $newTotalVat,
        `totalFinalPrice` = $newFinalPrice
        WHERE `id` = $invoiceId";
    $conn->query($sqlUpdate);

} else {
  //222222222222222222222222222222222222222222222222222222222222222222الاحتمال
  // لا توجد فاتورة مفتوحة: أنشئ فاتورة جديدة
    
    $sqlInsert = "INSERT INTO `invoices`
        ( `shiftId`, `shiftSerial`, `userId`,
         `userName`, `invoiceNumber`, `invoiceType`,
          `state`, `customerName`,
          `customerId`,
          `branch`, `footerText`,
           `date`, `totalPrice`, 
           `totalVat`, `totalFinalPrice`)
        VALUES (
            $idShift,$serialShift,$idUser,
            '$userName','$invoiceNumber','$invoiceType',
            $state,'$customerName',
            $customerId,
            '$branch','$footerText',
            '$date',$price,
            $vat,  $finalPrice)";
    $conn->query($sqlInsert);
    $invoiceId = $conn->insert_id;
}

//////////////////////////////////////////////////29-6
// أضف المنتج للفاتورة (invoice_items)
$sqlii = $conn->prepare("SELECT * FROM invoice_items WHERE `invoiceId`=? AND `itemId`=? AND itemName=?");
$sqlii->bind_param("iis", $invoiceId, $idi, $itemName);
$sqlii->execute();
$resultii = $sqlii->get_result();

if ($resultii->num_rows > 0) {
    $rowii = $resultii->fetch_assoc();
    $price = $rowii['price'];
    $vat = $rowii['vat'];
    $finalPrice = $rowii['finalPrice'];
    $newCount = $rowii['count'] + $count; 
    $itemRowId = $rowii['id'];

    $newPrice  = $price * $newCount;
    $newVat =$newPrice  * 0.15;
    $newFinalPrice =$newPrice + $newVat;
    
    
    // // تقريب القيم الجديدة لأقرب ربع
    // $newPrice = roundToQuarter($newPrice);
    // $newVat = roundToQuarter($newVat);
    // $newFinalPrice = roundToQuarter($newFinalPrice);


    $newPrice= number_format($newPrice, 2);
    $newVat= number_format($newVat, 2);
    $newFinalPrice =  number_format($newFinalPrice, 2);


    $sqlUpdate = "UPDATE `invoice_items` SET
        `count` = ?,
        `vat` = ?,
        `finalPrice` = ?
        WHERE `id` = ?";
    $stmtUpdate = $conn->prepare($sqlUpdate);
    $stmtUpdate->bind_param("iddi", $newCount, $newVat, $newFinalPrice, $itemRowId);
    $stmtUpdate->execute();
    $stmtUpdate->close();
} else {
    // $count=1;
    $sql2 = "INSERT INTO `invoice_items` (`invoiceId`, `itemId`, `count`, `itemName`, `price`,`vat`, `finalPrice`, `sectionPrint`) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql2);
    $stmt->bind_param("iidsdddi", $invoiceId, $idi, $count, $itemName, $price,  $vat, $finalPrice, $sectionPrint);
    $stmt->execute();
    $stmt->close();
}
///***********************************************************29-6   */
///***********************************************************5-7   */



// استرجع تفاصيل الفاتورة لعرضها
if (!$invoiceId) {
    echo 'Error: Invoice ID not found.';
    exit;
}

$conn->close();