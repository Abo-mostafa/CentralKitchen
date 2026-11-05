<?php

include("conn.php");

$sql= "SELECT * FROM `invoices` WHERE `state`=7";
$result = mysqli_query($conn,$sql);
if(mysqli_num_rows($result)>0){
    while ($row=mysqli_fetch_assoc($result)){
          echo "
              <tr >
                <td class='id-column'>{$row['id']}</td>
                <td class='name-column' id='{$row['id']}'>{$row['customerName']}</td>
                <td class='phone-column'>{$row['invoiceType']}</td>
                <td>{$row['totalFinalPrice']}</td>
              </tr>";
    }
}else{
    echo "No data found!";
}
