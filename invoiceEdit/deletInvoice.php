<?php

$id=intval($_REQUEST['id']);
include ("hmb/conn.php");
$sql="UPDATE `invoices` SET `state` = 4 WHERE `invoices`.`id` = ?";
$stmt=$conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result=$stmt->get_result();
if ($result) {
    echo "تم حذف الفاتورة بنجاح";
} else {
    echo "حدث خطأ أثناء حذف الفاتورة";
}