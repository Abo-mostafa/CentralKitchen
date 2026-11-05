<?php
 
 if (isset($_REQUEST['shiftId'])){
  $shiftId= $_REQUEST['shiftId'];
 }else{
  echo "No shift id";
  exit;
}
 
?>

<table class="table table-striped">
 <thead>
   <th>itemName</th>
   <th>count</th>
 </thead>


<?php
include('../hmb/conn.php');

// استعلام مُحسَّن لجلب البيانات مرة واحدة مع التجميع
$sql="SELECT ii.itemName, SUM(ii.count) as total_count 
      FROM invoices i 
      JOIN invoice_items ii ON i.id = ii.invoiceId 
      WHERE i.shiftId = '$shiftId' AND i.state = '2' 
      GROUP BY ii.itemName 
      ORDER BY total_count DESC";

$result = $conn->query($sql);
if ($result->num_rows > 0) {
  // عرض البيانات مباشرة
  while($row = $result->fetch_assoc()) {
    echo "<tr><td>".$row["itemName"]."</td>";
    echo "<td>".$row["total_count"]."</td></tr>";
  }
} else {
  echo "<tr><td colspan='2'>لا توجد بيانات لعرضها</td></tr>";
}
?>
</table>