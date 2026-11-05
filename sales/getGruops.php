<?php



include '../hmb/conn.php';
//get groups from items table unique group
$sql = "SELECT DISTINCT `groupItem` FROM `items`";
$result = $conn->query($sql);

// إضافة زر "جميع المنتجات" أولاً
echo '<div class="category-btn active" onClick="getItemes(\'all\'); setActiveCategory(this);" id="all-products">
        </i> جميع المنتجات
      </div>';

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $groupName = htmlspecialchars($row['groupItem'], ENT_QUOTES);
        echo '<div class="category-btn" 
                onClick="getItemes(\'' . $groupName . '\'); setActiveCategory(this);" 
                data-group="' . $groupName . '">
                 ' . $groupName . '
              </div>';
    }
} else {
    echo '<div class="no-categories">لا توجد مجموعات متاحة</div>';
}

$conn->close(); 