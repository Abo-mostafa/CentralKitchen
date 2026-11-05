<?php
session_start();
$branch=$_SESSION['branch'];
include_once('../hmb/conn.php');

if (isset($_REQUEST['userName']) && isset($_REQUEST['price'])) {
    $userName = $_REQUEST['userName'];
    $price = $_REQUEST['price'];
    // get serialShift from count off shiftes in same userName from database
    $sql = "SELECT COUNT(*) AS count FROM `serialshift` WHERE `userName` = '" . $userName . "'";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $serialShift = $row['count'] + 1;
        $_SESSION['serialShift'] = $serialShift; // Store the serial shift in the session
    } else {
        echo "خطأ في استعلام قاعدة البيانات: " . mysqli_error($conn);
        exit;
    }
echo $serialShift;
    // Insert the new shift into the database
    $sql = "INSERT INTO `serialshift` (`userName`,`serial`, `startCash`, `state`,`date`,`branch`) VALUES ('$userName','$serialShift', '$price', 1, NOW(),'$branch')";
    if (mysqli_query($conn, $sql)) {
        echo "تم فتح الدوام بنجاح";
        $_SESSION['idShift'] = mysqli_insert_id($conn); // Store the shift ID in the session
    } else {
        echo "خطأ: " . mysqli_error($conn);
    }
} else {
    echo "الرجاء إدخال جميع البيانات المطلوبة";
}