<?php
if (!isset($_REQUEST['invoiceId'])) exit;

$invoiceId = (int)$_REQUEST['invoiceId'];

include '../hmb/conn.php';

// جلب بيانات الفاتورة
$invRes = $conn->query("SELECT * FROM invoices WHERE id = $invoiceId");
$invoice = $invRes->fetch_assoc();

$discount = $invoice['discount'];
$invoiceType = $invoice['invoiceType'];
$PriceDelivery = $invoice['priceDelivery'] ?? 0;

$newTotalPrice = 0;
$newTotalVat = 0;
$newTotalFinalPrice = 0;
$newFinalTotal = 0;

// جلب كل المنتجات
$resItems = $conn->query("SELECT * FROM invoice_items WHERE invoiceId = $invoiceId");
$items = $resItems ? $resItems->fetch_all(MYSQLI_ASSOC) : [];

foreach ($items as $row) {
    $newTotalPrice += $row['price'] * $row['count'];
}

$newTotalVat = $newTotalPrice * 0.15;
$newTotalFinalPrice = $newTotalPrice + $newTotalVat;
$newFinalTotal = $newTotalFinalPrice + $PriceDelivery - $discount;

// تحديث الفاتورة
$conn->query("UPDATE invoices SET 
    totalPrice = $newTotalPrice,
    totalVat = $newTotalVat,
    totalFinalPrice = $newTotalFinalPrice,
    priceDelivery = $PriceDelivery,
    finalTotal = $newFinalTotal
    WHERE id = $invoiceId");

$conn->close();
?>

<div class="invoice-preview">
  <h3 class="invoice-title">فاتورة  <span id="txtInvoiceID" ><?php echo $invoice['id']; ?></span></h3>
  <p><strong>العميل:</strong> <?= htmlspecialchars($invoice['customerName']) ?></p>
  <p><strong>نوع الفاتورة:</strong> <?= htmlspecialchars($invoiceType) ?></p>

  <table class="invoice-table">
    <thead>
      <tr>
        <th>المنتج</th>
        <th>الكمية</th>
        <th>السعر</th>
        <th>الإجمالي</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($items): ?>
        <?php foreach ($items as $row): ?>
          <tr id="row<?= $row['id'] ?>" class="row-clickable" onclick="showBTNs(<?= $row['id'] ?>)">
            <td><?= htmlspecialchars($row['itemName']) ?></td>
            <td><?= $row['count'] ?></td>
            <td><?= number_format($row['price'], 2) ?></td>
            <td><?= number_format($row['finalPrice'], 2) ?></td>
          </tr>
          <tr id="actions<?= $row['id'] ?>" class="row-actions" style="display: none;">
            <td>
              <button class="btn btn-remove" onclick="removeItemFromInvoice(<?= $row['id'] ?>)">🗑 حذف</button>
            </td>
            <td>
              <button class="btn btn-comment" onclick="openCommintModal(<?= $row['id'] ?>)">📃 تعليق</button>
            </td>
            <td>
              <button class="btn btn-qty" onclick="updateItemCount(<?= $row['id'] ?>, 1)">➕</button>
              <button class="btn btn-qty" onclick="updateItemCount(<?= $row['id'] ?>, -1)">➖</button>
            </td>
            <td></td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="4" style="text-align:center;padding:18px;">✨ الفاتورة فارغة</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <!-- الملخص -->
  <div class="invoice-summary">
    <div class="summary-row">
      <span>المجموع بدون ضريبة:</span>
      <span class="summary-highlight"><?= number_format($newTotalPrice, 2) ?> ر.س</span>
    </div>
    <div class="summary-row">
      <span>الضريبة:</span>
      <span><?= number_format($newTotalVat, 2) ?> ر.س</span>
    </div>
    <div class="summary-row">
      <span>الإجمالي بعد الضريبة:</span>
      <span><?= number_format($newTotalFinalPrice, 2) ?> ر.س</span>
    </div>

    <div class="summary-discount" onclick="openDiscountModal(<?= $newFinalTotal ?>)">
      <span>الخصم</span>
      <span><?= number_format($discount, 2) ?> ر.س</span>
    </div>

    <?php if ($invoiceType === "توصيل"): ?>
      <div class="summary-row">
        <span>رسوم التوصيل:</span>
        <span><?= number_format($PriceDelivery, 2) ?> ر.س</span>
      </div>
    <?php endif; ?>

    <div class="summary-row">
      <span>مطلوب دفع:</span>
      <span class="summary-highlight"><?= number_format($newFinalTotal, 2) ?> ر.س</span>
    </div>
  </div>
</div>

<script>
function showBTNs(id) {
  document.querySelectorAll('.row-actions').forEach(r => r.style.display = 'none');
  let el = document.getElementById('actions' + id);
  if (el) el.style.display = 'table-row';
}

function removeItemFromInvoice(id) {
  alert("هنا هنعمل حذف أيتم بالـ AJAX للـ id = " + id);
}
function openCommintModal(id) {
  alert("فتح نافذة تعليق للـ id = " + id);
}
function updateItemCount(id, diff) {
  alert("هنا هنعمل تحديث كمية " + diff + " للـ id = " + id);
}
function openDiscountModal(total) {
  alert("فتح نافذة تعديل خصم — الإجمالي: " + total);
}
</script>
