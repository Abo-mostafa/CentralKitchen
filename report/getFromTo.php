<?php
$toShift   = isset($_REQUEST['toShift']) ? intval($_REQUEST['toShift']) : 0;
$fromShift = isset($_REQUEST['fromShift']) ? intval($_REQUEST['fromShift']) : 0;

include('../hmb/conn.php');

// جلب تاريخ أول وآخر المدة
$dateQuery = $conn->query("
    SELECT 
        MIN(date) AS startDate, 
        MAX(date) AS endDate
    FROM invoices
    WHERE shiftId BETWEEN $fromShift AND $toShift
      AND state = 2
");
$dateRow = $dateQuery->fetch_assoc();
$startDate = $dateRow['startDate'];
$endDate   = $dateRow['endDate'];

// استعلام جلب بيانات المبيعات لكل منتج
$sql = "
    SELECT 
        ii.itemId,
        it.itemName,
        SUM(ii.count) AS totalCount,
        it.finalPrice,
        (it.finalPrice * SUM(ii.count)) AS totalValue
    FROM invoice_items AS ii
    INNER JOIN invoices AS inv ON ii.invoiceId = inv.id
    INNER JOIN items AS it ON ii.itemId = it.idi
    WHERE inv.shiftId BETWEEN $fromShift AND $toShift
      AND inv.state = 2
    GROUP BY ii.itemId, it.itemName, it.finalPrice
    ORDER BY ii.itemId ASC
";

$result = $conn->query($sql);

$totalSales = 0;

// عرض الفترة أعلى التقرير
echo "<h3 style='text-align:center; font-family:Tahoma;'>
        تقرير المبيعات من <span style='color:green;'>" . date('Y-m-d', strtotime($startDate)) . "</span>
        إلى <span style='color:red;'>" . date('Y-m-d', strtotime($endDate)) . "</span>
      </h3>";

echo "<table border='1' width='100%' style='border-collapse: collapse; font-family:Tahoma;'>";
echo "<thead style='background-color:#f0f0f0; font-weight:bold;'>
        <tr>
            <th 5%>#</th>
            <th 40%>اسم الصنف</th>
            <th 20%>الكمية</th>
            <th 10%>سعر الوحدة</th>
            <th 20%>القيمة</th>
        </tr>
      </thead>";
echo "<tbody>";

while ($row = $result->fetch_assoc()) {
    $totalSales += $row['totalValue'];

    echo "<tr>";
    echo "<td>" . htmlspecialchars($row['itemId']) . "</td>";
    echo "<td>" . htmlspecialchars($row['itemName']) . "</td>";
    echo "<td>" . htmlspecialchars($row['totalCount']) . "</td>";
    echo "<td>" . number_format($row['finalPrice'], 2) . "</td>";
    echo "<td>" . number_format($row['totalValue'], 2) . "</td>";
    echo "</tr>";
}

// صف الإجمالي
echo "<tr style='font-weight:bold; background-color:#dff0d8;'>
        <td colspan='4' style='text-align:right;'>إجمالي المبيعات</td>
        <td>" . number_format($totalSales, 2) . "</td>
      </tr>";

echo "</tbody></table>";
