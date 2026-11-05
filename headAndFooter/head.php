<?php
session_start();
if (!isset($_SESSION['userName']) || $_SESSION['userName'] == "") {
  header("Location: signIn.php");
  exit;
}

$userName = $_SESSION['userName'];
$userId = isset($_SESSION['userId']) ? $_SESSION['userId'] : 0;
$Permission = isset($_SESSION['Permission']) ? $_SESSION['Permission'] : '';
$userImage = isset($_SESSION['userImage']) ? $_SESSION['userImage'] : 'default_user.png';
$branch = isset($_SESSION['branch']) ? $_SESSION['branch'] : ' مدى الشام';
$ceNumber = isset($_SESSION['ceNumber']) ? $_SESSION['ceNumber'] : '310483256200003';
$taxNumber = isset($_SESSION['taxNumber']) ? $_SESSION['taxNumber'] : '4031269136';
?>

<?php include('hmb/conn.php'); ?>

<!DOCTYPE html>
<html lang="ar" dir="ltr">

<title>Point</title>

<head>
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <link rel="stylesheet" href="css/materialize.min.css">
  <script src="js/jquery-3.1.1.min.js"></script>
  <script src="js/materialize.min.js"></script>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="css/w3pro.css">
  <!-- <link rel="stylesheet" href="css/hmb_style.css"> -->
  <link rel="stylesheet" href="css/w3-theme-teal.css">

  <link rel="stylesheet" href="css/looding.css">
  <link rel="stylesheet" href="css/bootstrap.min.css">

  <link rel="stylesheet" href="css/w3.css">
  <link rel="icon" type="image/x-icon" href="assets/images/logoMada.PNG">


  <link rel="stylesheet" href="customer-table.css?v=<?php echo time(); ?>">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <script type="text/javascript" src="js/xlsx.full.min.js"></script>

  <link rel="stylesheet" href="css/style_salse.css?v=<?php echo time(); ?>">
  <link rel="stylesheet" href="css/unified.css?v=2">
</head>

<body ondblclick="w3_close()">

  <div class="w3-sidebar w3-bar-block w3-card w3-animate-left"
    style="display:none;" id="mySidebar" onmouseleave="w3_close()">
    <button class="w3-bar-item w3-button w3-large " onclick="w3_close()">Close &times;</button>
    <header>

      <div class="user-info">
        <img src="assets/images/<?php echo $userImage ?> " alt="صورة الموظف">
        <div>
          <div><?php echo $userName ?> </div>
          <div><?php echo $Permission ?> </div>
        </div>
      </div>
    </header>
    <?php if ($Permission == 'user') {
      echo
        '
    <a class="action-btn" href="index.php">نقطة البيع</a>
    <a class="action-btn"    href="#">مصاريف من الدرج</a>
        <a href="user_guide.html" class="action-btn"  target="_blank">
         دليل المستخدم
        </a>
    <a class="action-btn"  "  href="magic.php"> طباعة الفواتير </a>
    <a class="action-btn"  "  href="signIn.php">تسجيل خروج</a>
    ';
    }
    ?>

    <?php if ($Permission == 'admin') {
      echo
        '
      <a class="w3-bar-item w3-button " href="invoices.php">جميع الفواتير</a>
      <a class="w3-bar-item w3-button " href="report.php">تقريرر المبيعات بمده محدده</a>
      <a class="w3-bar-item w3-button " href="reportPro.php?idShift=30">تقرير المبيعات</a>
      <a class="w3-bar-item w3-button " href="invoices.php"> الفواتير</a>
      <a class="w3-bar-item w3-button " href="dashboard.php">التحكم فى النظام</a>
       <a class="w3-bar-item w3-button " href="invoiceEdit.php">تعديل الفواتير</a>
      <a class="w3-bar-item w3-button " href="signIn.php">تسجيل خروج</a>
      ';
    }
    ?>

  </div>

  <div id="main">
    <!-- w3-teal w3-theme -->
    <div class="logo" >
      <button id="openNav" class="w3-button w3-xlarge" onclick="w3_open()">&#9776;</button>
      <a href="index.php">
        <img class="w3-circle" src="assets/images/logoMada.png" alt="avatar" style="width:3%">
      </a>
    </div>

    <script>
      function w3_open() {
        document.getElementById("main").style.marginLeft = "25%";
        document.getElementById("mySidebar").style.width = "25%";
        document.getElementById("mySidebar").style.display = "block";
        document.getElementById("openNav").style.display = 'none';
      }
      function w3_close() {
        document.getElementById("main").style.marginLeft = "0%";
        document.getElementById("mySidebar").style.display = "none";
        document.getElementById("openNav").style.display = "inline-block";
      }
    </script>
