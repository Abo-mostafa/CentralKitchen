<?php
session_start();
$userName = isset($_SESSION['userName']) ? $_SESSION['userName'] : '';
$userId = isset($_SESSION['userId']) ? $_SESSION['userId'] : 0;
$branch = isset($_SESSION['branch']) ? $_SESSION['branch'] : '';
$idUser = isset($_SESSION['userId']) ? $_SESSION['userId'] : 0;
$serialShift = isset($_SESSION['serialShift']) ? $_SESSION['serialShift'] : 25;
$idShift = isset($_SESSION['idShift']) ? $_SESSION['idShift'] : 100;

$invoiceType = isset($_REQUEST['type']) ? $_REQUEST['type'] : '';
    
unset($_SESSION['invoiceId']);
 
        include 'conn.php';
        // ابحث عن آخر فاتورة مفتوحة
        $sql = "SELECT * FROM `invoices` WHERE `state` = 1 AND 
        `shiftId` = $idShift AND 
        `shiftSerial` = $serialShift AND
        `userId` = $idUser 
          ORDER BY id DESC LIMIT 1";
        $result = $conn->query($sql);
        if ($result && $result->num_rows > 0) {
          // هناك فاتورة مفتوحة: احصل على معرف الفاتورة
          $lastRow = $result->fetch_assoc();
          $invoiceId = $lastRow['id'];

          $discount = $lastRow['discount'];
          $_SESSION['invoiceId'] = $invoiceId;
        
          echo json_encode(array('success' => true, 'invoiceId' => $invoiceId));
        
        } else {
          // لا توجد فاتورة مفتوحة - احصل على آخر ID واضف عليه 1
          $sql = "SELECT MAX(id) as maxId FROM `invoices`";
          $result = $conn->query($sql);
          
          if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $newInvoiceId = $row['maxId'] + 1;
          } else {
            $newInvoiceId = 1; // إذا لم توجد فواتير، ابدأ من 1
          }
          
          $_SESSION['invoiceId'] = $newInvoiceId;
          echo json_encode(array('success' => true, 'invoiceId' => $newInvoiceId));
        }
        
        $conn->close();
        ?> 
