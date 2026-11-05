<?php

include '../hmb/conn.php';

// استلام البيانات من JavaScript
$discountPer = floatval($_POST['discountPer'] ?? 0);
$discountRS = floatval($_POST['discountRS'] ?? 0);
$invoiceId = intval($_POST['invoiceId']);
$finalPrice = floatval($_POST['totalFinalPrice'] ?? 0);

$discount = 0;

// حساب الخصم
if($discountPer > 0){
  $discount = $finalPrice * $discountPer / 100;
} else if($discountRS > 0){
  $discount = $discountRS;
}

// التحقق من صحة البيانات
if($invoiceId > 0 && $discount > 0){
  try {
    $stmt = $conn->prepare("UPDATE `invoices` SET discount=? WHERE id=?");
    $stmt->bind_param("di", $discount, $invoiceId);
    
    if($stmt->execute()){
      echo "تم حفظ الخصم بنجاح - قيمة الخصم: " . number_format($discount, 2) . " ر.س";
    } else {
      echo "فشل في حفظ الخصم";
    }
    
    $stmt->close();
  } catch(Exception $e) {
    echo "خطأ في قاعدة البيانات: " . $e->getMessage();
  }
} else {
  echo "بيانات غير صحيحة - invoiceId: " . $invoiceId . " - discount: " . $discount;
}

$conn->close();
?>
