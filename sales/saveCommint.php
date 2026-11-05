<?php
// filepath: d:\xampp\htdocs\point-v4\sales\saveCommint.php
include '../hmb/conn.php';
$itemId = intval($_POST['itemId'] ?? 0);
$commint = trim($_POST['commint'] ?? '');
if ($itemId && $commint) {
    $stmt = $conn->prepare("UPDATE invoice_items SET commint=? WHERE id=?");
    $stmt->bind_param("si", $commint, $itemId);
    $stmt->execute();
    echo "تم الحفظ";
} else {
    echo "بيانات غير مكتملة";
}