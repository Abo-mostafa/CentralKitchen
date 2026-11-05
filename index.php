<?php include('headAndFooter/head.php');?>
<?php


include 'hmb/conn.php';
// ابحث عن آخر فاتورة مفتوحة
$sql = "SELECT * FROM `invoices` ";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
  // هناك فاتورة مفتوحة: احصل على معرف الفاتورة
  $lastRow = $result->fetch_assoc();
  $invoiceId = $lastRow['id']+1;

}



?>


<body >

  <div id="allInvoice">

  </div>

  <section class="w3-container left">
    <a href="invoiceAll.php">

      <button class="w3-button w3-green btnMain" style="font-size: 2em; min-width:140px;" >all invoice</button>
    </a>

  </section>
  <section>
    <div class="w3-container center" style="margin-top: 60px;">
      <h1 class="titel">طـــلــب جــديــد</h1>   
      <div style="display:flex; justify-content:center; gap:20px; margin-bottom:30px;">
          <button class="w3-button w3-blue btnMain" style="font-size: 2em; min-width:140px;" id="btnDlivery">تحويل</button>        
      </div> 
    </div>
  </section>

<section class="invoice-wait-section">
    <h3 class="invoice-wait-title">الفواتير المعلقه</h3>
    <table class="invoice-wait-table">
      <thead>
        <tr>
          <th>رقم الفاتورة</th>
          <th>اسم العميل</th>
          <th>نوع الفاتورة</th>
          <th>المجموع</th>
        </tr>
      </thead>
      <tbody id="invoiceWait">
          <!-- الفواتير المفتوحه سيتم عرضها هنا -->
      </tbody>
    </table>
</section>


  <section id="customerSection" style="max-width:700px; margin:auto; border-radius:10px; box-shadow:0 2px 8px #ccc; padding:30px 20px; margin-bottom:30px;">
    <div class="search" style="margin-bottom:30px;">
      <h3 style="margin-bottom:10px; color:#1976d2;">البحث عن عميل</h3>
      <div style="display:flex; gap:10px; align-items:center;">
        <input id="search" type="text" class="" placeholder="ابحث عن عميل بالاسم أو الهاتف">
        <i class="material-icons prefix" style="color:black;">search</i>
      </div>
      <div id=""></div>
      <div class="customer-table-container">
        <table class="">
          <thead>
            <tr>
              <th>الرقم</th>
              <th>الفرع</th>
            </tr>
          </thead>
          <tbody id="customerTableBody" >
            <!-- النتائج ستظهر هنا -->
          </tbody>
        </table>
      </div>
    </div>

    <hr style="margin:30px 0;">
    <!-- اضافة فرع➕ -->
    <div>
      <button id="showAddCustomerForm" class="w3-button w3-green" style="margin-bottom:15px;">اضافة فرع➕</button>
      <div id="addCustomerForm" style="display:none; background:#f9f9f9; border-radius:8px; padding:15px;">
        <div style="display:flex; flex-wrap:wrap; gap:10px;">
          <input type="text" id="newCustomerName" placeholder="اسم العميل" class="w3-input" style="flex:1; min-width:180px;">
          <input type="text" id="newCustomerPhone" placeholder="رقم الهاتف" class="w3-input" style="flex:1; min-width:180px;">
        </div>
        <div style="display:flex; flex-wrap:wrap; gap:10px; margin-top:10px;">
          <input type="text" id="newCustomerAddress" placeholder="العنوان" class="w3-input" style="flex:2; min-width:180px;">
          <input type="number" id="newCustomerPriceDelivery" placeholder="سعر التوصيل" class="w3-input" style="flex:1; min-width:120px;">
        </div>
        <input type="text" id="newCustomerQrAddress" placeholder="عنوان الخريطة" class="w3-input" style="margin-top:10px;">
        <button id="addCustomerBtn" class="w3-button w3-blue" style="margin-top:10px; width:100%;">حفظ العميل</button>
      </div>
    </div>
  </section>

<div id="error">

</div>
</body>

<script>

  invoiceWait();

function getInvoiceId(type){

  var xhr = new XMLHttpRequest();
  xhr.onreadystatechange = function () {
    if (xhr.readyState == 4 && xhr.status == 200) {
      var response = JSON.parse(xhr.responseText);
      if(response.success){
        window.location.href = "sales.php?invoiceId="+response.invoiceId+"&type="+type;
      }else{
        document.getElementById('error').innerHTML=response.message;
      }
      
    }
  };
  xhr.open('GET', 'hmb/getInvoiceId.php?type='+type, true);
  xhr.send();
}


  const btn = document.getElementById("btnDlivery");
  const section = document.getElementById("customerSection");
  section.hidden = true;
  btn.addEventListener("click", function () {
    section.hidden = !section.hidden;
  });

  // البحث التلقائي عن العملاء مع تحسينات
  let searchTimeout;
  document.getElementById('search').addEventListener('input', function () {
    const searchValue = this.value;
    
    // إلغاء البحث السابق
    clearTimeout(searchTimeout);
    
    // تأخير البحث لتقليل الطلبات
    searchTimeout = setTimeout(() => {
      if (searchValue.length === 0) {
        document.getElementById('customerTableBody').innerHTML = '';
        return;
      }
      
      // إظهار مؤشر التحميل
      document.getElementById('customerTableBody').innerHTML = '<tr><td colspan="6" style="text-align:center; padding:20px; color:#666;">جاري البحث...</td></tr>';
      
      const xhr = new XMLHttpRequest();
      xhr.open('POST', 'search_customer.php', true);
      xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
      xhr.onload = function () {
        if (xhr.status === 200) {
          
          document.getElementById('customerTableBody').innerHTML = xhr.responseText;
        } else {
          
          document.getElementById('customerTableBody').innerHTML = '<tr><td colspan="6" style="text-align:center; padding:20px; color:#f44336;">حدث خطأ في البحث</td></tr>';
        }
      };
      xhr.onerror = function () {
        document.getElementById('customerTableBody').innerHTML = '<tr><td colspan="6" style="text-align:center; padding:20px; color:#f44336;">خطأ في الاتصال</td></tr>';
      };
      // alert(searchValue);
      xhr.send('search=' + encodeURIComponent(searchValue));
    }, 300); // تأخير 300ms
  });

  // إظهار/إخفاء نموذج إضافة عميل
  document.getElementById('showAddCustomerForm').addEventListener('click', function () {
    const form = document.getElementById('addCustomerForm');
    form.style.display = (form.style.display === 'none') ? 'block' : 'none';
  });

  // إرسال بيانات العميل الجديد
  document.getElementById('addCustomerBtn').addEventListener('click', function () {
    const name = document.getElementById('newCustomerName').value.trim();
    const phone = document.getElementById('newCustomerPhone').value.trim();
    const address = document.getElementById('newCustomerAddress').value.trim();
    const priceDelivery = document.getElementById('newCustomerPriceDelivery').value.trim();
    const qrAddress = document.getElementById('newCustomerQrAddress') ? document.getElementById('newCustomerQrAddress').value.trim() : '';

    if (!name) {
      alert('يرجى إدخال اسم العميل');
      return;
    }
    if (!phone) {
      alert('يرجى إدخال رقم الهاتف');
      return;
    }
    if (!address) {
      alert('يرجى إدخال العنوان');
      return;
    }
    if (isNaN(priceDelivery) || priceDelivery < 0) {
      alert('يرجى إدخال سعر توصيل صالح');
      return;
    }
    if (!qrAddress) {
      alert('يرجى إدخال عنوان الخريطة');
      return;
    }

    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'hmb/add_customer.php', true);
    xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
    xhr.onload = function () {
      if (xhr.status === 200) {
        if (xhr.responseText === 'success') {
          alert('تم إضافة العميل بنجاح');
          document.getElementById('search').value = '';
          document.getElementById('customerTableBody').innerHTML = '';
          document.getElementById('addCustomerForm').style.display = 'none';
          document.getElementById('newCustomerName').value = '';
          document.getElementById('newCustomerPhone').value = '';
          document.getElementById('newCustomerAddress').value = '';
          document.getElementById('newCustomerPriceDelivery').value = '';
          document.getElementById('newCustomerQrAddress').value = '';
        } else {
          alert(xhr.responseText);
        }
      }
    };
    xhr.send(
      'customerName=' + encodeURIComponent(name) +
      '&phone=' + encodeURIComponent(phone) +
      '&address=' + encodeURIComponent(address) +
      '&priceDelivery=' + encodeURIComponent(priceDelivery) +
      '&qrAddress=' + encodeURIComponent(qrAddress)
    );
  });

  // تحديد العميل عند النقر على صف الجدول
  document.getElementById('customerTableBody').addEventListener('click', function (event) {
    if (event.target.tagName === 'TD') {
      const selectedRow = event.target.parentElement;
      const customerId = selectedRow.cells[0].textContent;
      const customerName = selectedRow.cells[1].textContent;
      const customerPhone = selectedRow.cells[2].textContent;
      const customerAddress = selectedRow.cells[3].textContent;
      const priceDelivery = selectedRow.cells[4]?.textContent || '';
      const qrAddress = selectedRow.cells[5]?.textContent || '';
      const invoiceId = selectedRow.cells[6].textContent;
      // يمكنك هنا استخدام بيانات العميل المختار كما تريد
    window.location.href = "sales.php?type=delivery&customerName=" + encodeURIComponent(customerName) + "&invoiceId=" +invoiceId;
    }
  });  


// الفواتير المعلقه

function invoiceWait(){
  var xhr = new XMLHttpRequest();
  
    xhr.onreadystatechange = function () {
    if (xhr.readyState == 4 && xhr.status == 200) {
      
      document.getElementById('invoiceWait').innerHTML = xhr.responseText;
      
    }
  };
  xhr.open('GET', 'hmb/invoiceWait.php', true);
  xhr.send();
}


// ايجاد الفواتير المعلقه
  // تحديد العميل عند النقر على صف الجدول
  document.getElementById('invoiceWait').addEventListener('click', function (event) {
    if (event.target.tagName === 'TD') {
      const selectedRow = event.target.parentElement;
      const invoiceId = selectedRow.cells[0].textContent;
      const customerName = selectedRow.cells[1].textContent;
      const invoiceType = selectedRow.cells[2].textContent;
      const totalFinalPrice = selectedRow.cells[3].textContent;
      // يمكنك هنا استخدام بيانات العميل المختار كما تريد
    window.location.href = "sales.php?invoiceId=" + encodeURIComponent(invoiceId);

    }
  });



</script>

<?php include('headAndFooter/footer.php'); ?>