<?php
// $_REQUEST['customerName']
$id_invoice_items= $_REQUEST['id_invoice_items'];
$id_invoice_items = intval($id_invoice_items); // تأكد من تحويل المعرف إلى عدد صحيح

include '../hmb/conn.php';
// حذف المنتج من جدول invoice_items
$sql = "DELETE FROM `invoice_items` WHERE `id` = $id_invoice_items";
if ($conn->query($sql) === TRUE) {
  // طباعة فى الكونسول
  print_r( "تم حذف المنتج بنجاح!" . $id_invoice_items);
} else {
    // إذا حدث خطأ أثناء الحذف، يمكنك إظهار رسالة خطأ
    echo "خطأ في حذف المنتج: " . $conn->error;
}

// إغلاق الاتصال
$conn->close();