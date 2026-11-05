<?php


// state
// 1 open
// 2cash
// 3close

// 6 Delete

// in update 4 end
// in ubdate 5 void


$invoiceId =  intval($_REQUEST['invoiceId']);
$state = intval($_REQUEST['state']);

if (!$invoiceId) {
    die("معرف الفاتورة غير موجود.");
}

include '../hmb/conn.php';

$sql = "UPDATE `invoices` SET `state`=? WHERE `id`=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $state, $invoiceId);

if ($stmt->execute()) {
    echo "تم تحديث حالة الفاتورة رقم $invoiceId بنجاح!";
} else {
    echo "حدث خطأ أثناء التحديث: " . $conn->error;
}
$stmt->close();