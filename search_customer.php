<?php
session_start();
$userName = isset($_SESSION['userName']) ? $_SESSION['userName'] : '';
$userId = isset($_SESSION['userId']) ? $_SESSION['userId'] : 0;
$branch = isset($_SESSION['branch']) ? $_SESSION['branch'] : '';
$idUser = isset($_SESSION['userId']) ? $_SESSION['userId'] : 0;
$serialShift = isset($_SESSION['serialShift']) ? $_SESSION['serialShift'] : 25;
$idShift = isset($_SESSION['idShift']) ? $_SESSION['idShift'] : 100;


  include 'hmb/conn.php';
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
        
          
        
        } else {
          // لا توجد فاتورة مفتوحة - احصل على آخر ID واضف عليه 1
          $sql = "SELECT MAX(id) as maxId FROM `invoices`";
          $result = $conn->query($sql);
          
          if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $newInvoiceId = $row['maxId'] + 1;
          } else {
            $newInvoiceId = 5; // إذا لم توجد فواتير، ابدأ من 1
          }
          
          $_SESSION['invoiceId'] = $newInvoiceId;
          $invoiceId=$newInvoiceId;
        }
        
        $conn->close();




        
include "hmb/conn.php";
$search = $_POST['search'] ?? '';

// تنظيف البيانات
$search = trim($search);
// استخدام prepared statement لتجنب SQL injection
$search_param = '%' . $search . '%';
$sql = "SELECT * FROM customerName WHERE customerName LIKE ? OR phone LIKE ? ";
$stmt = $conn->prepare($sql);
$stmt->bind_param('ss', $search_param, $search_param);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "
        <tr > 
                <td class='id-column'>{$row['id']}</td>
                <td class='name-column' id='{$row['id']}'>{$row['customerName']}</td>
                <td class='phone-column'>{$row['phone']}</td>
                <td>{$row['address']}</td>
                <td class='price-column'>{$row['priceDelivery']} ج.م</td>
                <td>{$row['qrAddress']}</td>
                <td> {$invoiceId}</td>
                
              </tr>";
    }
} else {
    echo "<tr><td colspan='6' class='no-results'>لا يوجد نتائج للبحث</td></tr>";
}
?>
