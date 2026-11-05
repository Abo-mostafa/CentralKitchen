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
   <th>ID</th>
   <th>invoiceType</th>
   <th>customerName</th>
   <th>date</th>
   <th>totalFinalPrice</th>
   <th>priceDelivery</th>
   <th>discount</th>
   <th>finalTotal</th>
   <th>state</th>
 </thead>


<?php
include('../hmb/conn.php');

$sql="SELECT * FROM `invoices` WHERE `shiftId`='$shiftId' ORDER BY `id` DESC";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
  while($row = $result->fetch_assoc()) {
    if ($row["state"] == '1'){$state="مفتوح";}
    elseif ($row["state"] == '2'){$state="تم";}  
    elseif ($row["state"] == '6'){$state="مسح";}
    elseif ($row["state"] == '7'){$state="معلق";}
    elseif ($row["state"] == '3'){$state="مرتجع";}
    else{$state="غير محدد";}
    echo "<tr>";
      echo "<td>".$row["id"]."</td>";
      echo "<td>".$row["invoiceType"]."</td>";
      echo "<td>".$row["customerName"]."</td>";
      echo "<td>".$row["date"]."</td>";
      echo "<td>".$row["totalFinalPrice"]."</td>";
      echo "<td>".$row["priceDelivery"]."</td>";
      echo "<td>".$row["discount"]."</td>";
      echo "<td>".$row["finalTotal"]."</td>";
      echo "<td>".$state."</td>";
      echo"<td><button onClick='sendToPrinter(".$row["id"].")' >".$row["id"]."</button></td>";
    echo "</tr>";
    
  }

}