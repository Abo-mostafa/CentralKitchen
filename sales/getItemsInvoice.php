<?php

$customerId = isset($_REQUEST['customerId']) ? $_REQUEST['customerId'] : '';
$invoiceType = isset($_REQUEST['invoiceType']) ? $_REQUEST['invoiceType'] : '';
$PriceDelivery = isset($_REQUEST['PriceDelivery']) ? $_REQUEST['PriceDelivery'] : 0;

session_start();
$userName = isset($_SESSION['userName']) ? $_SESSION['userName'] : '';
$userId = isset($_SESSION['userId']) ? $_SESSION['userId'] : 0;
$branch = isset($_SESSION['branch']) ? $_SESSION['branch'] : '';
$idUser = isset($_SESSION['userId']) ? $_SESSION['userId'] : 0;
$serialShift = isset($_SESSION['serialShift']) ? $_SESSION['serialShift'] : 25;
$idShift = isset($_SESSION['idShift']) ? $_SESSION['idShift'] : 100;
$invoiceId = isset($_SESSION['invoiceId']) ? $_SESSION['invoiceId'] : 0;
// ************************************************************************************29-6-2025



$price = 0;
$vat = 0;
$totalPrice = 0;
$discount = 0;
$count = 0;
$newTotalPrice = 0;
$id_invoice_items = 0;
$newVat = 0;
$finalTotal = 0;
$newTotalVat = 0;
$newFinalPrice = 0;
$newTotalFinalPrice = 0;
$countItemsInInvoice = 0;
$newFinalTotal = 0;
$footerText = "  :) شكرا لتعاملكم معنا";


// دالة التقريب لأقرب ربع (0.25)
function roundToQuarter($value)
{
  return round($value * 2) / 2;
}



?>


<div class="invoice-items-container" dir="rtl">
  <table class="invoice-table1">
    <thead>
      <tr>

        <th  style='width:50%'>المنتج</th>
        <th style=' width:20%'>الكمية </th>
        <th  style='width:30%'>مجموع</th>
        <th></th>
        
      </tr>
    </thead>
    <tbody>
      <?php

    include '../hmb/conn.php';
    if(isset($invoiceId)){
      $sql = "SELECT * FROM `invoices` WHERE `id` = $invoiceId";
      $result = $conn->query($sql);
      if ($result && $result->num_rows > 0) {
        // يوجد سجل واحد ينطبق على الشرط
        $row = $result->fetch_assoc();
        $discount = $row['discount'];
      }

      echo "<input type='text' id='invoiceId' value='$invoiceId'  style='display:none;' >";
      

    }else{
            include '../hmb/conn.php';
        // ابحث عن آخر فاتورة مفتوحة
        $sql = "SELECT * FROM `invoices` WHERE `state` = 1 AND 
        `shiftId` = $idShift AND 
        `shiftSerial` = $serialShift AND
        `userId` = $idUser AND
        `customerId` = $customerId
          ORDER BY id DESC LIMIT 1";
        $result = $conn->query($sql);
        if ($result && $result->num_rows > 0) {
          // هناك فاتورة مفتوحة: احصل على معرف الفاتورة
          $lastRow = $result->fetch_assoc();
          $invoiceId = $lastRow['id'];

          $discount = $lastRow['discount'];
          $_SESSION['invoiceId'] = $invoiceId;
          echo "<input type='text' id='invoiceId' value='$invoiceId'  style='display:none;' >";
          // فى حالة الفاتورة المفتوحة
        } else {
          // لا توجد فاتورة مفتوحة: أعد توجيه المستخدم أو أظهر رسالة
          echo '<div class="alert alert-warning"> لا توجد فاتورة مفتوحة لهذا العميل. </div>';
          $conn->close();
          die();
        }
    }



    

      include '../hmb/conn.php';
      $date = date('Y-m-d H:i:s');


      // جلب كل المنتجات المرتبطة بالفاتورة
      $sql = "SELECT * FROM `invoice_items` WHERE `invoiceId` = $invoiceId";
      $result = $conn->query($sql);

      if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          echo '
          <tr id="row'.$row['id'] .'"  class="trMain" onclick="showBTNs(' . $row['id'] . ');" >

            <td style="width:70%" ><strong>' . htmlspecialchars($row['itemName'], ENT_QUOTES) . '</strong></td>
            <td style="width:10%">'. htmlspecialchars($row['count']) . ' </td>
            <td style="width:10%">' . htmlspecialchars($row['finalPrice'], ENT_QUOTES) . '</td>
            <td> </td>
          </tr>

          <tr class="action-buttons" id="divBTN'.$row['id'] .'" > 
                  <td style="width:25%">
                      <button class="remove-btn" onClick="removeItemFromInvoice(' . $row['id'] . ');" title="حذف">
                          <i>🗑</i>
                      </button>
                  </td>
                  <td style="width:25%">
                      <button class="comment-btn" onClick="openCommintModal(' . $row['id'] . ');" title="تعليق">
                          <i >📃</i>
                        
                      </button>
                  </td>
                  <td style="width:50%">
                      <button class="quantity-btn plus-btn" onclick="updateItemCount(' . $row['id'] . ', 0.1)" title="زيادة">
                          <i >➕</i>
                      </button>
                  </td>
                  <td style="width:50%">
                      <button class="quantity-btn minus-btn" onclick="updateItemCount(' . $row['id'] . ', -0.1)" title="تقليل">
                          <i >➖</i>
                      </button>        
                  </td> 
            
          </tr>

           
            ';
            
          $newTotalPrice += $row['price'] * $row['count'];

          $id_invoice_items = $row['invoiceId'];
          $invoiceId = $id_invoice_items;
          // add discount to invoice hear  ******* update >>>don in 9-7-2025
        }
        $newTotalVat = $newTotalPrice * 0.15;
        $newTotalFinalPrice = $newTotalPrice + $newTotalVat;
        $newFinalTotal = $newTotalFinalPrice + $PriceDelivery - $discount;
        $countItemsInInvoice = count($result->fetch_all(MYSQLI_ASSOC));



        $newTotalPrice = roundToQuarter($newTotalPrice);
        $newTotalVat = roundToQuarter($newTotalVat);
        $newTotalFinalPrice = roundToQuarter($newTotalFinalPrice);
        $newFinalTotal = roundToQuarter($newFinalTotal);


      } else {
        // إذا لم توجد عناصر في الفاتورة
        echo '<tr class="trMain"> 
              <td colspan="4">
                <i > ✨ </i>
                <br>
                الفاتورة فارغة، اضغط على المنتجات لإضافتها
              </td>
            </tr>';
      }

      // حساب الفاتورة
// $newTotalPrice = $price * $count;
// $newVat = $price * 0.15;
      
      $sqlUpdate = "UPDATE `invoices` SET
        `totalPrice` = $newTotalPrice,
        `totalVat` = $newTotalVat,
        `totalFinalPrice` = $newTotalFinalPrice,
        `priceDelivery`= $PriceDelivery,
        `finalTotal` =$newFinalTotal
        WHERE `id` = $invoiceId";
      $conn->query($sqlUpdate);

      // عرض ملخص الفاتورة

  
      ?>

    </tbody>
  </table>
</div>

<div class="invoice-summary">

  <div class="summary-row">
    <span>المجموع بدون ضريبه:</span>
    <span id="subtotal"><?= number_format($newTotalPrice, 2) ?> ر.س</span>
  </div>
  <div class="summary-row">
    <span>الضريبة :</span>
    <span id="tax"><?= number_format($newTotalVat, 2) ?> ر.س</span>
  </div>

  <div class="summary-row">
    <span> الاجمالى بعد الضريبه:</span>
    <span id="tax"><?= number_format($newTotalFinalPrice, 2) ?> ر.س</span>
  </div>
  <div class="summary-row w3-bar-item w3-button" onclick="openDiscountModal(<?= number_format($newFinalTotal, 2) ?>)">
    <span class="">الخصم:</span>
    <span id="discount"><?= number_format($discount, 2) ?> ر.س</span>
  </div>




  <?php

  // $finalPriceInvoice = $newFinalPrice-$discount;
  
  if ($invoiceType === "توصيل") {
    $finalTotal = $PriceDelivery + $newFinalPrice;
    echo '

  <div class="summary-row">
    <span>رسوم التوصيل:</span>
    <span id="deliveryFee">' . number_format($PriceDelivery, 2) . ' ر.س</span>
  </div>
    ';
  }

  $conn->close();
  ?>
  <div class="summary-row">
    <span>مطلوب دفع:</span>
    <span id="finalTotal"><?= number_format($newFinalTotal, 2) ?> ر.س</span>
  </div>




