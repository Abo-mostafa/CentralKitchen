<?php

include '../hmb/conn.php';
//  updateItemCount
$id_invoice_items = isset($_REQUEST['id_invoice_items']) ? intval($_REQUEST['id_invoice_items']) : 0;
$action =intval($_REQUEST['action']);
$newPrice =0;
$newVat =0;
$newFinalPrice=0;
// دالة التقريب لأقرب ربع (0.25)
function roundToQuarter($value) {
    return round($value * 4) / 4;
}

echo $id_invoice_items."<br>";
echo $action;

  
$sql = "SELECT * FROM `invoice_items` WHERE `id` = $id_invoice_items";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          $price = $row["price"];
          $vat = $row["vat"];
          $finalPrice= $row['finalPrice'];
          $count =$row['count'];
          
          
        }
      }else{die("Error: " . $sql . "<br>" . $conn->error);}

              $newCount =  $count + $action; // زيادة الكمية بمقدار 1  
              $newPrice  = $price * $newCount;
              $newVat =$newPrice  * 0.15;
              $newFinalPrice =$newPrice + $newVat;
              
      
          if ($newCount >= 1) {

              // $vat = $totalPrice * 0.15; // حساب الضريبة
                // $finalPrice= doubleval($totalPrice) + doubleval($vat);

              $newPrice = roundToQuarter($newPrice);
              $newVat = roundToQuarter($newVat);
              $newFinalPrice=roundToQuarter( $newFinalPrice );
                
              include '../hmb/conn.php';
              // تأكد من أن المعرف والكمية أكبر من 0
              if ($id_invoice_items > 0 && $count > 0) {
                // تحديث الكمية في جدول invoice_items
                $sql = "UPDATE `invoice_items` SET `count` = $newCount , `finalPrice` = $newFinalPrice ,`vat` = $newVat  WHERE `id` = $id_invoice_items";
                if ($conn->query($sql) === TRUE) {
                  // إذا تم التحديث بنجاح، يمكنك إعادة توجيه المستخدم أو إظهار رسالة
                  echo "تم تحديث الكمية بنجاح.";
                }
              } 
            }
