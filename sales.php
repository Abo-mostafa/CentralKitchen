<?php include('headAndFooter/head.php'); ?>


<?php

$invoiceType = isset($_GET['type']) ? $_GET['type'] : '';
if ($invoiceType == 'tekawy') {
  $invoiceType = 'استلام';
  $customerId = 0;
  $invoiceId = $_GET['invoiceId'];
  $_SESSION['invoiceId'] = $invoiceId;

} elseif ($invoiceType == 'delivery') {
  $invoiceType = 'توصيل';
  $invoiceId = $_GET['invoiceId'];
  $_SESSION['invoiceId'] = $invoiceId;
} elseif ($invoiceType == 'dinein') {
  $invoiceType = 'محلي';
  $invoiceId = $_GET['invoiceId'];
  echo $invoiceId;
  $_SESSION['invoiceId'] = $invoiceId;
} else {
  $invoiceId = $_GET['invoiceId'];
  $_SESSION['invoiceId'] = $invoiceId;
  echo $_SESSION['invoiceId'];
}

$customerName = isset($_GET['customerName']) ? $_GET['customerName'] : 'مشتري عام';
$Phone = isset($_GET['phone']) ? $_GET['phone'] : '';
$Address = isset($_GET['address']) ? $_GET['address'] : '';
$PriceDelivery = isset($_GET['priceDelivery']) ? $_GET['priceDelivery'] : '0.00';
$qrAddress = isset($_GET['qrAddress']) ? $_GET['qrAddress'] : '';
$customerId = isset($_GET['customerId']) ? $_GET['customerId'] : -2;

// echo $customerId;
// $invoiceId = isset($_SESSION['invoiceId']) ? $_SESSION['invoiceId'] : 0;
$serialShift = isset($_SESSION['serialShift']) ? $_SESSION['serialShift'] : 0;
$idShift = isset($_SESSION['idShift']) ? $_SESSION['idShift'] : 0;
$invoiceNumber = 'INV-' . date('YmdHis') . '--' . $idShift . '-' . $serialShift . $invoiceId;

// $invoiceNumber = 'INV-'. date('YmdHis') . '--'. $idShift . '-' . $serialShift;
// هههههههههههههاااااااااااام يجب التغيير و التحكم فى تسجيل الدخول
//$branch = "مدى الشام"; // تم

$idShift = $_SESSION['idShift'];
$serialDate = 1; // غير مطلوب
// معرف الفاتورة


?>

<div class="container">
  <!-- Invoice Section -->
  <section class="invoice-section">
    <div class="printInvoice">
      <div class="invoice-header">
        <div class="invoice-info">
          <div> <?php echo $invoiceNumber; ?></div>

          <div><i class="fas fa-calendar"></i> التاريخ: <p
              id="current-date"><?php echo date('Y-m-d H:i'); ?></p></div>
          <!-- <div><i class="fas fa-user"></i> الموظف: <strong><?php echo ($userName) ?> </strong></div> -->
        </div>
        <div class="customer-info" >
          <div><i class="fas fa-user-tag"></i> نوع الفاتورة:
            <strong><?php echo htmlspecialchars($invoiceType); ?></strong>
          </div>
          <div><i class="fas fa-user-tag"></i> العميل: <strong><?php echo htmlspecialchars($customerName); ?></strong>
          </div>
        </div>
      </div>
      <div id="allInvoice">
        <!-- invoice -->
      </div>







      <div class="invoice-actions">
        <button onclick="endCash()" class="action-btn checkout-btn" id="checkout">

          <i class="fas fa-check-circle"></i> إنهاء الشراء
        </button>

        <button class="action-btn clear-btn" onclick="stateInvoice(<?php echo $invoiceId; ?>, 6);" id="clear">
          <i class="fas fa-trash-alt"></i> مسح الفاتورة
        </button>

        <button class="action-btn wait-btn" onclick="stateInvoice(<?php echo $invoiceId; ?>, 7);" id="clear">
          <i class="fas fa-trash-alt"></i> تعليق الفاتورة
        </button>

      </div>

    </div>
  </section>

  <section class="categories-section">
    <div class="categories" id="gruops">

      <!-- gruops -->
    </div>
    
  </section>

  <!-- Products Section -->
  <section class="products-section">
    <!-- <h2 class="section-title"><i class="fas fa-boxes"></i> المنتجات</h2> -->



    <div class="search-container">
      <i>🔎</i>
      <input type="text" class="search-input" id="product-search" placeholder="ابحث عن منتج..." autocomplete="off">
    </div>
    <div class="products-grid" id="items">


    </div>
</div>
</section>




<div id="error" style="height: 300px; width: 100%;">
  <div style="height:200px"></div>
  <!-- <button onclick=" sendToPrinter(85)" > go </button> -->
</div>



<!-- مودال الاصناف الفرعيه -->
<div id="modal_itemSlash" class="w3-modal" style="display:none;" dir="rtl">
  <div class="w3-modal-content w3-animate-fadein w3-padding" style="max-width:800px; hight:auto;">
    <span onclick="close_modal_itemSlash()" class="w3-button w3-display-topright">&times;</span>
    <h4>اختر </h4>
    <div class="products-grid" id="modal_itemSlash_body">
        modal_itemSlash_body
    </div>
    <button class="w3-button w3-red w-100" onclick="close_modal_itemSlash()" >اغلاق</button>
  </div>
</div>




<!-- meduol discount -->
<!-- مودال الخصم -->
<div id="discountModal" class="w3-modal" style="display:none;">
  <div class="w3-modal-content w3-animate-top w3-padding" style="max-width:200px; hight:auto;">
    <span onclick="closeDiscountModule()" class="w3-button w3-display-topright">&times;</span>
    <h4>إضافة خصم</h4>
    <div class="w3-input">
      <strong id="finalTotal"></strong>
    </div>

    <div class="input-group">
      <label for="discountRS">خصم بالريال</label>
      <input type="number" id="discountRS">
    </div>
    <div class="input-group">
      <label for="discountPer">خصم بالمئة (%)</label>
      <input type="number" id="discountPer" class="w3-input w3-margin-bottom">
    </div>


    <button class="w3-button w3-blue" onclick="saveDiscount()">حفظ</button>
    <button class="w3-button w3-red" onclick="closeDiscountModule()">اغلاق</button>
  </div>
</div>



<!-- تجربة التعليق الجديد -->
<div class="w3-modal" id="commintModal" tabindex="-1" style="display:none;" dir="rtl"> 
    <div class="modal-dialog modal-ls">
        <div class="modal-content">
            <input type="hidden" id="commintItemId">
                <div class="modal-header">
                       <span onclick="closeCommintModal()" class="w3-button w3-display-topright">&times;</span>
                        <h4>إضافة/تعديل تعليق المنتج</h4>
                    <!-- <button type="button" class="btn-close" data-bs-dismiss="modal"></button> -->
                </div>
                <div class="modal-body row g-2">
                    <div class="col-md-12">
                        
                        <input id="commintInput"  type="text" name="itemName" class="form-control w-100" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" onclick="saveCommint()" class="btn btn-success">حفظ</button>
                    <button type="button" onclick="closeCommintModal()" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                </div>
            
        </div>
    </div>
</div>




<script>

  // test to connect slavePy  //4-7
  async function sendToPrinter(num) {
    try {
      const response = await fetch('http://localhost:5000/print-number', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json'
        },
        body: JSON.stringify({
          number: parseInt(num) // تم التعديل هنا لاستخدام 'number' بدل 'num'
        })
      });

      if (!response.ok) {
        const errorText = await response.text();
        throw new Error(errorText);
      }

      const result = await response.json();
      console.log(result.message); // عرض رسالة التأكيد
      return result;

    } catch (error) {
      console.error('Error:', error);
      throw error;
    }
  }

  // 1
  getGruops();

  // 2
  getItemes("all");
  // 4

  getItemsInvoice(
    <?php echo json_encode($customerId); ?>,
    <?php echo json_encode($invoiceType); ?>,
    <?php echo json_encode($PriceDelivery); ?>
  );



  // getGruops 1111111111111111111111111111111111111111111111111

  function getGruops() {
    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function () {
      if (xhr.readyState == 4 && xhr.status == 200) {
        document.getElementById("gruops").innerHTML = xhr.responseText;


      }
    }

    xhr.open("GET", "sales/getGruops.php", true);

    xhr.send();


  }


  // getItemes 22222222222222222222222222222222222222222222222222
  function getItemes(nameGruop) {
    // alert(nameGruop); // إذا أردت التأكد من القيمة
    var xhr = new XMLHttpRequest();
    nameGruop = nameGruop ? nameGruop : "all";
    xhr.onreadystatechange = function () {
      if (xhr.readyState == 4 && xhr.status == 200) {
        document.getElementById("items").innerHTML = xhr.responseText;
      }
    }
    xhr.open("GET", "sales/getItemes.php?gruop=" + nameGruop, true);
    xhr.send();
  }



function getItemSlash(itemID){
  document.getElementById('modal_itemSlash').style.display = 'block';
  var xhr = new XMLHttpRequest();
  xhr.onreadystatechange = function(){
    if(xhr.readyState == 4 && xhr.status == 200){
      document.getElementById('modal_itemSlash_body').innerHTML = xhr.responseText;
    }
  }
    xhr.open("GET", "sales/getitemSlash.php?itemID=" + itemID , true);
    xhr.send();
}

function close_modal_itemSlash(){
  document.getElementById('modal_itemSlash').style.display = 'none';
}


  // add to invoice 3333333333333333333333333333
  function addToInvoice(itemName, idi, price) {
  let input = prompt("أدخل الكمية:");

  // إذا ضغط المستخدم إلغاء أو ترك الحقل فارغاً، نوقف الدالة فوراً
  if (input === null || input.trim() === "") {
    alert("يرجى إدخال كمية.");
    return;
  }

  let quantity = Number(input);

  // التحقق أنه رقم صحيح أو عشري وأكبر من صفر
  if (Number.isNaN(quantity) || quantity <= 0) {
    alert("الرجاء إدخال رقم صحيح أو عشري أكبر من صفر!");
    return;
  }

  var invoiceType = "<?php echo $invoiceType; ?>";
  var customerName = "<?php echo $customerName; ?>";
  var customerId = "<?php echo $customerId; ?>";
  var serialDate = "<?php echo $serialDate; ?>";
  var PriceDelivery = "<?php echo $PriceDelivery; ?>";
  var invoiceId = "<?php echo $invoiceId; ?>";

  var url = "sales/addToInvoice.php?itemName=" + encodeURIComponent(itemName)
    + "&idi=" + encodeURIComponent(idi)
    + "&price=" + encodeURIComponent(price)
    + "&invoiceType=" + encodeURIComponent(invoiceType)
    + "&customerName=" + encodeURIComponent(customerName)
    + "&customerId=" + encodeURIComponent(customerId)
    + "&serialDate=" + encodeURIComponent(serialDate)
    + "&PriceDelivery=" + encodeURIComponent(PriceDelivery)
    + "&invoiceId=" + encodeURIComponent(invoiceId)
    + "&quantity=" + encodeURIComponent(quantity);

  // إضافة مؤشر التحميل
  showLoadingSpinner();
  const modalSlash = document.getElementById('modal_itemSlash');
  if (modalSlash && modalSlash.style.display === 'block') {
    modalSlash.style.display = 'none';
  }

  // إضافة تأثير على البطاقة
  const productCard = document.querySelector(`[data-id="${idi}"]`);
  if (productCard) {
    productCard.classList.add('loading');
  }

  var xhr = new XMLHttpRequest();
  xhr.onreadystatechange = function () {
    if (xhr.readyState == 4 && xhr.status == 200) {
      getItemsInvoice("<?php echo $customerId; ?>", "<?php echo $invoiceType; ?>", "<?php echo $PriceDelivery; ?>");
      document.getElementById("error").innerHTML = xhr.responseText;

      // إخفاء مؤشر التحميل
      hideLoadingSpinner();

      // إزالة تأثير التحميل من البطاقة
      if (productCard) {
        productCard.classList.remove('loading');
      }

      // إظهار رسالة نجاح
      showToast('تم إضافة المنتج بنجاح!', 'success');
    }
  };

  xhr.open("GET", url, true);
  xhr.send();
}


  // getItemsInvoice 44444444444444444444444444444444
  function getItemsInvoice(customerId, invoiceType, PriceDelivery) {
    //  alert(PriceDelivery); // إذا أردت التأكد من القيمة
    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function () {
      if (xhr.readyState == 4 && xhr.status == 200) {
        document.getElementById("allInvoice").innerHTML = xhr.responseText;
      }
    }
    xhr.open("GET", "sales/getItemsInvoice.php?customerId=" + encodeURIComponent(customerId) +
      "&invoiceType=" + encodeURIComponent(invoiceType) +
      "&PriceDelivery=" + PriceDelivery
      , true);
    xhr.send();
  }



  // removeItemFromInvoice 555555555555555555555555555555

  function removeItemFromInvoice(id_invoice_items) {
    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function () {
      if (xhr.readyState == 4 && xhr.status == 200) {
        getItemsInvoice("<?php echo $customerId; ?>", "<?php echo $invoiceType; ?>", "<?php echo $PriceDelivery; ?>");
        // document.getElementById("allInvoice").innerHTML = xhr.responseText;
        // alert(id_invoice_items);

      }
    }
    xhr.open("GET", "sales/removeItemFromInvoice.php?id_invoice_items=" + id_invoice_items, true);
    xhr.send();
  }


  // addQuntity 6666666666666666666666666666666666666666666666
  function updateItemCount(id_invoice_items, action) {
    // alert(price);
    var xhr = new XMLHttpRequest();

    xhr.onreadystatechange = function () {
      if (xhr.readyState == 4 && xhr.status == 200) {
        //  document.getElementById("allInvoice").innerHTML = xhr.responseText;    
        getItemsInvoice("<?php echo $customerId; ?>", "<?php echo $invoiceType; ?>", "<?php echo $PriceDelivery; ?>");


      }
    }
    xhr.open("GET", "sales/updateItemCount.php?id_invoice_items=" + id_invoice_items + "&action=" + action, true);

    xhr.send();

  }



  async function printInvoice(invoiceId) {
    // الحصول على محتوى الفاتورة من الخادم
    const response = await fetch(`sales/generate_invoice.php?invoiceId=${invoiceId}`);

  }





  // sectionPrint 55552----------------------------------------------




  // 7777777777777777777777777777777777777777777777777777777

  function stateInvoice(invoiceId, state) {
    // alert(nameGruop); // إذا أردت التأكد من القيمة
    var xhr = new XMLHttpRequest();

    xhr.onreadystatechange = function () {
      if (xhr.readyState == 4 && xhr.status == 200) {
        location.href = 'index.php';
      }
    }
    xhr.open("GET", "sales/stateInvoice.php?invoiceId=" + invoiceId + "&state=" + state, true);

    xhr.send();
  }


  // 4 fun in 1 -******************************************
  // ******************************************************
  // ********************** Hazem ***********************
  // ******************************************************


  async function endCash() {
    try {
      // جلب رقم الفاتورة من العنصر المخفي

      let idInvoice = document.getElementById('invoiceId').value;



      // alert(idInvoice);

      await sendToPrinter(idInvoice);
      await stateInvoice(idInvoice, 2);

      window.location.replace('index.php');
      console.log("جميع المهام اكتملت بنجاح!");
    } catch (error) {
      alert("يرجى تشغيل برنامج الطباعة --- يوجد مشكلة فى برنامج الطباعه ", error);
      throw error;
    }
  }















  // **********************************************
  // ********************************************
  // **********************************************
  // ***********    ***************     **********  
  // **********    ****************      ************
  // ************************************************
  //

  // وظائف تحسين تجربة المستخدم
  function setActiveCategory(element) {
    // إزالة الكلاس النشط من جميع الأزرار
    document.querySelectorAll('.category-btn').forEach(btn => {
      btn.classList.remove('active');
    });

    // إضافة الكلاس النشط للزر المحدد
    element.classList.add('active');
  }

  // تحسين البحث
  document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('product-search');

    if (searchInput) {
      searchInput.addEventListener('input', function () {
        const searchTerm = this.value.toLowerCase();
        const products = document.querySelectorAll('.product-card');

        products.forEach(product => {
          const productName = product.querySelector('.product-name').textContent.toLowerCase();
          if (productName.includes(searchTerm)) {
            product.style.display = 'flex';
          } else {
            product.style.display = 'none';
          }
        });
      });
    }
  });

  // دوال مساعدة للواجهة
  function showLoadingSpinner() {
    let spinner = document.querySelector('.loading-spinner');
    if (!spinner) {
      spinner = document.createElement('div');
      spinner.className = 'loading-spinner';
      spinner.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري التحميل...';
      document.querySelector('.products-grid').appendChild(spinner);
    }
    spinner.style.display = 'block';
  }

  function hideLoadingSpinner() {
    const spinner = document.querySelector('.loading-spinner');
    if (spinner) {
      spinner.style.display = 'none';
    }
  }

  function showToast(message, type = 'success') {
    // إزالة أي رسالة سابقة
    const existingToast = document.querySelector('.toast');
    if (existingToast) {
      existingToast.remove();
    }

    // إنشاء رسالة جديدة
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.innerHTML = `<i class="fas fa-${type === 'success' ? 'check' : 'exclamation-triangle'}"></i> ${message}`;

    document.body.appendChild(toast);

    // إظهار الرسالة
    setTimeout(() => {
      toast.classList.add('show');
    }, 100);

    // إخفاء الرسالة بعد 3 ثوان
    setTimeout(() => {
      toast.classList.remove('show');
      setTimeout(() => {
        toast.remove();
      }, 300);
    }, 3000);
  }

  // تحسين دالة getItemes لإضافة انتقالات
  function getItemesWithAnimation(nameGruop) {
    const itemsContainer = document.getElementById('items');

    // إضافة تأثير الإخفاء
    itemsContainer.style.opacity = '0.5';

    // استدعاء الدالة الأصلية
    getItemes(nameGruop);

    // إضافة تأثير الإظهار بعد التحميل
    setTimeout(() => {
      itemsContainer.style.opacity = '1';
      const products = itemsContainer.querySelectorAll('.product-card');
      products.forEach((product, index) => {
        setTimeout(() => {
          product.classList.add('fade-in');
        }, index * 50);
      });
    }, 500);
  }

  // إجبار تحديث الجدول والـ CSS
  document.addEventListener('DOMContentLoaded', function () {
    // إضافة كلاسات للتأكد من تطبيق الـ CSS
    const invoiceTable = document.querySelector('.invoice-table');
    if (invoiceTable) {
      invoiceTable.classList.add('invoice-table-fixed');
    }

    const invoiceContainer = document.querySelector('.invoice-items-container');
    if (invoiceContainer) {
      invoiceContainer.classList.add('invoice-container-fixed');
    }

    // إعادة تحميل الجدول بعد تحميل الصفحة
    setTimeout(() => {
      const customerId = "<?php echo $customerId; ?>";
      const invoiceType = "<?php echo $invoiceType; ?>";
      const PriceDelivery = "<?php echo $PriceDelivery; ?>";
      if (customerId && invoiceType) {
        getItemsInvoice(customerId, invoiceType, PriceDelivery);
      }
    }, 1000);


    document.head.appendChild(style);
  });




  // open meduol 66666666666666666666666666666666666666
  // فتح المودال وجلب التعليقات السابقة
  function openCommintModal(itemId) {
    document.getElementById('commintItemId').value = itemId;
    document.getElementById('commintInput').value = '';
    document.getElementById('commintModal').style.display = 'block';
    // جلب التعليقات السابقة من XML
    fetch('sales/commints.xml')
      .then(res => res.text())
      .then(xmlText => {
        let parser = new DOMParser();
        let xml = parser.parseFromString(xmlText, "text/xml");
        let commints = Array.from(xml.getElementsByTagName('commint')).map(e => e.textContent);
        let html = '';
        commints.forEach(c => {
          html += `<button class="w3-button w3-light-grey w3-small w3-margin-bottom" onclick="addCommintToInput('${c.replace(/'/g, "\\'")}')">${c}</button> `;
          // html += `<button class="w3-button w3-light-grey w3-small w3-margin-bottom" onclick="document.getElementById('commintInput').value='${c.replace(/'/g,"\\'")}'">${c}</button> `;
        });
        document.getElementById('commintSuggestions').innerHTML = html;
      });
  }

  // إغلاق المودال 
  function closeCommintModal() {
    document.getElementById('commintModal').style.display = 'none';
    document.getElementById('commintInput').focus();
  }

  // اضافة التعليق على ما سبق ؟؟ التحديث
  function addCommintToInput(commint) {
    let input = document.getElementById('commintInput');
    if (input.value.trim() !== '') {
      input.value += ' - ' + commint;
    } else {
      input.value = commint;
    }
  }



  // حفظ التعليق
  function saveCommint() {
    let itemId = document.getElementById('commintItemId').value;
    let commint = document.getElementById('commintInput').value.trim();
    if (!commint) return alert('يرجى كتابة تعليق');
    // حفظ التعليق في قاعدة البيانات
    fetch('sales/saveCommint.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'itemId=' + encodeURIComponent(itemId) + '&commint=' + encodeURIComponent(commint)
    })
      // .then(res => res.text())
      // .then(msg => {
      //   // حفظ التعليق في XML إذا لم يكن مكرر
      //   fetch('sales/saveCommintToXml.php', {
      //     method: 'POST',
      //     headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      //     body: 'commint=' + encodeURIComponent(commint)
      //   });
      //   closeCommintModal();
      //   // يمكنك تحديث الجدول أو عرض رسالة نجاح هنا


      // });
      closeCommintModal();
  }




  // discount *************************8888888888888888

  function openDiscountModal(totalFinalPrice) {
    document.getElementById('discountRS').value = '';
    document.getElementById('discountPer').value = '';
    document.getElementById('discountModal').style.display = 'block';

    // إضافة مستمعي الأحداث لمسح الحقل الآخر عند الكتابة
    document.getElementById('discountRS').addEventListener('input', function () {
      if (this.value.trim() !== '') {
        document.getElementById('discountPer').value = '';
      }
    });

    document.getElementById('discountPer').addEventListener('input', function () {
      if (this.value.trim() !== '') {
        document.getElementById('discountRS').value = '';
      }
    });

  }

  // إغلاق المودال
  function closeDiscountModule() {
    document.getElementById('discountModal').style.display = 'none';
  }



  // الخصم حفظ 
  function saveDiscount() {
    let discountRS = document.getElementById('discountRS').value.trim();
    let discountPer = document.getElementById('discountPer').value.trim();
    let invoiceId = document.getElementById('invoiceId').value;
    let finalTotal = parseFloat(document.getElementById('finalTotal').innerText.replace(',', ''));

    // التحقق من أن المستخدم أدخل قيمة في أحد الحقلين
    if (!discountRS && !discountPer) {
      return alert('يرجى إدخال قيمة الخصم في أحد الحقلين');
    }

    // حفظ الخصم في قاعدة البيانات
    fetch('sales/creatDiscount.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'invoiceId=' + encodeURIComponent(invoiceId)
        + '&discountRS=' + encodeURIComponent(discountRS)
        + '&discountPer=' + encodeURIComponent(discountPer)
        + '&totalFinalPrice=' + encodeURIComponent(finalTotal)
    })
      .then(response => response.text())
      .then(result => {
        getItemsInvoice("<?php echo $customerId; ?>", "<?php echo $invoiceType; ?>", "<?php echo $PriceDelivery; ?>");
        closeDiscountModule();
        // يمكنك إضافة رسالة نجاح هنا
        console.log('تم حفظ الخصم بنجاح');
      })
      .catch(error => {
        console.error('خطأ في حفظ الخصم:', error);
        alert('حدث خطأ في حفظ الخصم');
      });
  }



  function showBTNs(btnId) {
    var divBTNId = "divBTN" + btnId;
    var rowId = "row" + btnId;
    const divBTN = document.getElementById(divBTNId);
    const rowPos = document.getElementById(rowId);
    if (divBTN.style.display == 'none') {
      divBTN.style.display = 'block';
    } else {
      divBTN.style.display = 'none';
    }
  }


  function showModalAddcommint(){
     document.getElementById('addModal').style.display = 'block';
  }
</script>

<?php include('headAndFooter/footer.php'); ?>