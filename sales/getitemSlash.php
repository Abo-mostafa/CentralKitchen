<?php
if(isset($_REQUEST['itemID'])){
$itemID = $_REQUEST['itemID'];
}else{
    echo "error";
    exit;
}

include('../hmb/conn.php');
$sqlSlash="SELECT * FROM itemSlash WHERE `itemID`=".$itemID;
            $resultSlash = $conn->query($sqlSlash);
            if ($resultSlash && $resultSlash->num_rows > 0){
                while ($rowSlash = $resultSlash->fetch_assoc()) {
                     $sql = "SELECT * FROM `items` WHERE `idi`='" . $itemID . "'";
                      $result = $conn->query($sql);
                      $row = $result->fetch_assoc();
                      $finalPrice = $row['finalPrice'] + $rowSlash['price'];
                      $itemName=  htmlspecialchars($row['itemName'], ENT_QUOTES) ." * " .htmlspecialchars($rowSlash['itemName'], ENT_QUOTES) ;
                       echo '<div class="product-card"  style="margin-top: 10px ; width:150px;" 
                        onClick="addToInvoice(\'' . $itemName . '\', ' . htmlspecialchars($row['idi']) . ', ' . htmlspecialchars($row['finalPrice']) . ');" 
                        data-id="' . htmlspecialchars($row['idi']) . '">

                            <div class="product-info">
                                <div class="product-name">' . htmlspecialchars($rowSlash['itemName']) . '</div>
                                <div class="product-price">' .  $rowSlash['price']. ' ر.س</div>

                            </div>
                        </div>';
                }
            }
?>
