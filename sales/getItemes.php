<?php

$gruop = isset($_REQUEST['gruop']) ? $_REQUEST['gruop'] : 'all';

include '../hmb/conn.php';

if ($gruop === "all") {
    $sql = "SELECT * FROM `items`";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $sqlSlash="SELECT * FROM itemSlash WHERE `itemID`=".$row['idi'];
            $resultSlash = $conn->query($sqlSlash);
            if ($resultSlash && $resultSlash->num_rows > 0){
                $fun='getItemSlash('.$row['idi'].')';
                $color="style= 'background_color:red'";
            }else{
                $fun= 'addToInvoice(\'' . htmlspecialchars($row['itemName'], ENT_QUOTES) . '\', ' . htmlspecialchars($row['idi']) . ', ' . htmlspecialchars($row['finalPrice']) . ');' ;
                $color="style= 'background_color:green'";
            }
            




            // تحقق من وجود صورة، إذا لم توجد استخدم صورة افتراضية
            $itemImage = !empty($row['itemImage']) ? 'assets/images/' . htmlspecialchars($row['itemImage'], ENT_QUOTES) : 'assets/images/default.jpg';
            
            echo '<div class="product-card" 
                onClick ="'.$fun.'" '.$color .'
                data-id="' . htmlspecialchars($row['idi']) . '">

                    <div class="product-info">
                        <div class="product-name">' . htmlspecialchars($row['itemName']) . '</div>
                        <div class="product-price">' . htmlspecialchars($row['finalPrice']) . ' ر.س</div>
                        <div class="product-quantity"><input type="text"></div>
                    </div>
                </div>';
        }
    }
} else {
    $sql = "SELECT * FROM `items` WHERE `groupItem`='" . $gruop . "'";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $sqlSlash="SELECT * FROM itemSlash WHERE `itemID`=".$row['idi'];
            $resultSlash = $conn->query($sqlSlash);
            if ($resultSlash && $resultSlash->num_rows > 0){
                $fun='getItemSlash('.$row['idi'].')';
                $color="style= 'background_color:red'";
            }else{
                $fun= 'addToInvoice(\'' . htmlspecialchars($row['itemName'], ENT_QUOTES) . '\', ' . htmlspecialchars($row['idi']) . ', ' . htmlspecialchars($row['finalPrice']) . ');' ;
                $color="style= 'background_color:green'";
            }
            




            // تحقق من وجود صورة، إذا لم توجد استخدم صورة افتراضية
            $itemImage = !empty($row['itemImage']) ? 'assets/images/' . htmlspecialchars($row['itemImage'], ENT_QUOTES) : 'assets/images/default.jpg';
            
            echo '<div class="product-card" 
                onClick ="'.$fun.'" '.$color .'
                data-id="' . htmlspecialchars($row['idi']) . '">

                    <div class="product-info">
                        <div class="product-name">' . htmlspecialchars($row['itemName']) . '</div>
                        <div class="product-price">' . htmlspecialchars($row['finalPrice']) . ' ر.س</div>
                      
                    </div>
                </div>';
        }
    }
}

$conn->close();