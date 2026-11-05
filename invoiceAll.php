<?php include('headAndFooter/head.php'); ?>
<?php 
include('hmb/conn.php');

$idShift = isset($_SESSION['idShift']) ? $_SESSION['idShift'] : 0;

$invoices = [];

$sql = "SELECT * FROM `invoices` WHERE `shiftId` = $idShift";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $rows = $result->fetch_all(MYSQLI_ASSOC);

    foreach ($rows as $row) {
        // تحويل الحالة لنص
        switch ($row['state']) {
            case 1:
                $row['stateText'] = 'غير مدفوعة';
                break;
            case 2:
                $row['stateText'] = 'مدفوعة';
                break;
            case 6:
                $row['stateText'] = 'غير مكتملة';
                break;
            case 7:
                $row['stateText'] = 'معلقة';
                break;
            case 13:
                $row['stateText'] = 'كانسل';
                break;
            default:
                $row['stateText'] = 'غير معروف';
                break;
        }
        $invoices[] = $row;
    }
}
?>

<link rel="stylesheet" href="invoiceAll/invoiceStyle.css">
<div class="page-container" dir="rtl">
  <div class="row" style="width: 100%;">
    <div class="col-8">
    <div class="invoice-list">
      <div class="list-header">
        <h3>كل الفواتير</h3>
      </div>

      <div class="list-body">
        <table class="invoice-table">
          <thead>
            <tr>
              <th>رقم الفاتورة</th>
              <th>التاريخ</th>
              <th>الحالة</th>
              <th>المجموع النهائي</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($invoices)): ?>
              <?php foreach ($invoices as $invoice): ?>
                <tr class="invoice-row" onclick="getItemsInvoice(<?= (int)$invoice['id'] ?>)">
                  <td><?= $invoice['id'] ?></td>
                  <td><?= $invoice['date'] ?></td>
                  <td><?= $invoice['stateText'] ?></td>
                  <td><?= $invoice['totalFinalPrice'] ?></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="4" class="no-invoices">لا توجد فواتير</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    </div>

    <div class="col-4">
        <!-- عرض تفاصيل الفاتورة -->
        <div class="invoice-preview">
          <div class="invoice-card">
            <div class="invoice-header">
              <div class="invoice-info">
                <div id="invoiceId"></div>
                <div class="invoice-date">
                  <i class="fas fa-calendar"></i>
                  التاريخ: 
                  <span id="current-date"><?= date('Y-m-d H:i'); ?></span>
                </div>
              </div>
              <div class="customer-info">
                <div>
                  <i class="fas fa-user-tag"></i> نوع الفاتورة: 
                  <strong id="invoiceType"></strong>
                </div>
                <div>
                  <i class="fas fa-user-tag"></i> العميل: 
                  <strong id="customerName"></strong>
                </div>
              </div>
            </div>
    
            <div id="allInvoice"><!-- تفاصيل الفاتورة --></div>
    
            <div class="invoice-actions" id="invoice-actions">
              <!-- أزرار العمليات (هندخلها بعدين) -->
               
                <button onclick="printInvoice()">طباعة</button>
                <button onclick="voidInvoice()"> كانسل</button>
               
            </div>
          </div>
        </div>

    </div>

    <!-- جدول الفواتير -->
    

  </div>
</div>

<!-- مودال الخصم -->
<div id="discountModal" class="discount-modal" style="display:none;">
  <div class="discount-modal-content">
    <span onclick="closeDiscountModule()" class="close-btn">&times;</span>
    <h4>إضافة خصم</h4>

    <div class="final-total">
      <strong id="finalTotal"></strong>
    </div>

    <div class="input-group">
      <label for="discountRS">خصم بالريال</label>
      <input type="number" id="discountRS">
    </div>

    <div class="input-group">
      <label for="discountPer">خصم بالمئة (%)</label>
      <input type="number" id="discountPer">
    </div>

    <button class="btn btn-save" onclick="saveDiscount()">حفظ</button>
    <button class="btn btn-cancel" onclick="closeDiscountModule()">اغلاق</button>
  </div>
</div>

<script src="invoiceAll/script.js"></script>

<?php include('headAndFooter/footer.php'); ?>
