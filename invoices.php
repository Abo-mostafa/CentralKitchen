<?php 
include('headAndFooter/head.php');
include('hmb/conn.php');
$idShift=$_GET['num'];
// جلب رقم الوردية الحالي (افتراضي)

// session_start();
// $idShift=isset($_SESSION['idShift']) ? intval( $_SESSION['idShift']):1;
$ceNumber=isset($_SESSION['ceNumber']) ? intval( $_SESSION['ceNumber']):1;
$taxNumber=isset($_SESSION['taxNumber']) ? intval( $_SESSION['taxNumber']):1;

// استعلام الفواتير
$sql = "SELECT * FROM `invoices` 
        WHERE (`state` = 1 OR `state` = 2 OR `state` = 3) 
        AND `shiftId` = $idShift ";

$result = $conn->query($sql);
?>

<div class="w3-container">
    <h2 class="w3-center w3-text-indigo">إدارة الفواتير - الوردية #<?php echo $idShift; ?></h2>
    
    <!-- فلترة الفواتير حسب الحالة -->
    <div class="w3-bar w3-light-grey w3-margin-bottom" >
        <button class="w3-bar-item w3-button tablink w3-red" onclick="openTab(event, 'all')">جميع الفواتير</button>
        <button class="w3-bar-item w3-button tablink" onclick="openTab(event, 'open')">المفتوحة</button>
        <button class="w3-bar-item w3-button tablink" onclick="openTab(event, 'completed')">المكتملة</button>
        <button class="w3-bar-item w3-button tablink" onclick="openTab(event, 'returned')">المرتجعة</button>
    </div>
    
    <!-- جدول الفواتير -->
    <div id="all" class="w3-container w3-border tab" style="display:block">
        <table class=" w3-card-4" style="color:white;">
            <thead>
                <tr class="w3-indigo">
                    <th>رقم الفاتورة</th>
                    <th>العميل</th>
                    <th>التاريخ</th>
                    <th>المبلغ</th>
                    <th>الحالة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody >
                <?php if ($result->num_rows > 0): ?>
                    <?php while($invoice = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $invoice['id']; ?></td>
                            <td><?php echo $invoice['customerName']; ?></td>
                            <td><?php echo $invoice['date']; ?></td>
                            <td><?php echo number_format($invoice['totalPrice'], 2); ?> ر.س</td>
                            <td>
                                <?php if($invoice['state'] == 1): ?>
                                    <span class="w3-tag w3-orange w3-round">مفتوحة</span>
                                <?php elseif($invoice['state'] == 2): ?>
                                    <span class="w3-tag w3-green w3-round">مكتملة</span>
                                <?php else: ?>
                                    <span class="w3-tag w3-red w3-round">مرتجع</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button class="w3-button w3-blue w3-small" onclick="printInvoice(<?php echo $invoice['id']; ?>)">
                                    <i class="fa fa-print"></i> طباعة
                                </button>
                                
                                <?php if($invoice['state'] != 3): ?>
                                    <button class="w3-button w3-red w3-small" onclick="convertToReturn(<?php echo $invoice['id']; ?>)">
                                        <i class="fa fa-undo"></i> مرتجع
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="w3-center w3-padding-24">
                            <i class="fa fa-info-circle w3-text-gray" style="font-size:48px"></i>
                            <p class="w3-large">لا توجد فواتير لهذه الوردية</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <!-- تبويب الفواتير المفتوحة -->
    <div id="open" class="w3-container w3-border tab" style="display:none">
        <!-- سيتم ملؤه بواسطة JavaScript -->
    </div>
    
    <!-- تبويب الفواتير المكتملة -->
    <div id="completed" class="w3-container w3-border tab" style="display:none">
        <!-- سيتم ملؤه بواسطة JavaScript -->
    </div>
    
    <!-- تبويب الفواتير المرتجعة -->
    <div id="returned" class="w3-container w3-border tab" style="display:none">
        <!-- سيتم ملؤه بواسطة JavaScript -->
    </div>
</div>

<!-- الإحصائيات -->
<div class="w3-row-padding w3-margin-top">
    <div class="w3-quarter">
        <div class="w3-container w3-blue w3-padding-16 w3-center">
            <div class="w3-left"><i class="fa fa-list fa-2x"></i></div>
            <div class="w3-right">
                <h3 id="totalInvoices">0</h3>
            </div>
            <div class="w3-clear"></div>
            <h4>جميع الفواتير</h4>
        </div>
    </div>
    <div class="w3-quarter">
        <div class="w3-container w3-orange w3-padding-16 w3-center">
            <div class="w3-left"><i class="fa fa-folder-open fa-2x"></i></div>
            <div class="w3-right">
                <h3 id="openInvoices">0</h3>
            </div>
            <div class="w3-clear"></div>
            <h4>فواتير مفتوحة</h4>
        </div>
    </div>
    <div class="w3-quarter">
        <div class="w3-container w3-green w3-padding-16 w3-center">
            <div class="w3-left"><i class="fa fa-check-circle fa-2x"></i></div>
            <div class="w3-right">
                <h3 id="completedInvoices">0</h3>
            </div>
            <div class="w3-clear"></div>
            <h4>فواتير مكتملة</h4>
        </div>
    </div>
    <div class="w3-quarter">
        <div class="w3-container w3-red w3-padding-16 w3-center">
            <div class="w3-left"><i class="fa fa-undo fa-2x"></i></div>
            <div class="w3-right">
                <h3 id="returnedInvoices">0</h3>
            </div>
            <div class="w3-clear"></div>
            <h4>فواتير مرتجعة</h4>
        </div>
    </div>
</div>

<script>
// وظائف إدارة التبويبات
function openTab(evt, tabName) {
    // إخفاء جميع التبويبات
    const tabs = document.getElementsByClassName("tab");
    for (let i = 0; i < tabs.length; i++) {
        tabs[i].style.display = "none";
    }
    
    // إزالة اللون النشط من جميع الأزرار
    const tablinks = document.getElementsByClassName("tablink");
    for (let i = 0; i < tablinks.length; i++) {
        tablinks[i].className = tablinks[i].className.replace(" w3-red", "");
    }
    
    // إظهار التبويب الحالي وإضافة اللون النشط
    document.getElementById(tabName).style.display = "block";
    evt.currentTarget.className += " w3-red";
    
    // إذا كان التبويب غير "الكل"، قم بتحميل بياناته
    if(tabName !== 'all') {
        loadTabData(tabName);
    }
}

// تحميل بيانات التبويب حسب الحالة
function loadTabData(state) {
    const stateValue = {
        'open': 1,
        'completed': 2,
        'returned': 3
    }[state];
    
    const container = document.getElementById(state);
    
    // عرض رسالة تحميل
    container.innerHTML = `
        <div class="w3-center w3-padding-48">
            <div class="w3-spinner" style="font-size:48px"></div>
            <p>جاري تحميل البيانات...</p>
        </div>
    `;
    
    // جلب البيانات من الخادم
    fetch(`invoices/get_invoices.php?state=${stateValue}&shiftId=<?php echo $idShift; ?>`)
        .then(response => response.text())
        .then(data => {
            container.innerHTML = data;
        });
}

// طباعة الفاتورة
function printInvoice(invoiceId) {
    window.open(`invoices/print_invoice.php?invoiceId=${invoiceId}`, '_blank');
}

// تحويل الفاتورة إلى مرتجع
function convertToReturn(invoiceId) {
    if(confirm('هل تريد تحويل هذه الفاتورة إلى مرتجع؟')) {
        fetch(`invoices/convert_to_return.php?id=${invoiceId}`)
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    alert('تم تحويل الفاتورة إلى مرتجع بنجاح');
                    location.reload();
                } else {
                    alert('حدث خطأ أثناء التحويل: ' + data.message);
                }
            });
    }
}

// تحديث الإحصائيات عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', function() {
    // هذه القيم يجب أن تأتي من قاعدة البيانات في التطبيق الحقيقي
    // هنا نستخدم أرقام عشوائية للتوضيح
    document.getElementById('totalInvoices').textContent = <?php echo $result->num_rows; ?>;
    document.getElementById('openInvoices').textContent = <?php 
        $openCount = $conn->query("SELECT COUNT(*) FROM invoices WHERE state=1 AND shiftId=$idShift")->fetch_row()[0];
        echo $openCount;
    ?>;
    document.getElementById('completedInvoices').textContent = <?php 
        $completedCount = $conn->query("SELECT COUNT(*) FROM invoices WHERE state=2 AND shiftId=$idShift")->fetch_row()[0];
        echo $completedCount;
    ?>;
    document.getElementById('returnedInvoices').textContent = <?php 
        $returnedCount = $conn->query("SELECT COUNT(*) FROM invoices WHERE state=3 AND shiftId=$idShift")->fetch_row()[0];
        echo $returnedCount;
    ?>;
});
</script>

<?php 
$conn->close();
include('headAndFooter/footer.php'); 
?>