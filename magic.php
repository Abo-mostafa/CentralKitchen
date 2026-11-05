 <?php include('headAndFooter/head.php');?>



    <div class="container headers" style="height: 10vh; ">
        <h1>WELCOME TO MAGIC</h1>
    </div>

    <div>
      <input type="number" id="shiftId" name="" value="" placeholder="رقم الورديه">
      <button  onclick="showInvoices()">عرض الفواتير</button>
      <div id="invoices">
          <!-- invoices will be here -->
      </div>
    </div>

      <div>
        <input type="number" id="invoiceId">
        <button onclick="sendToPrinter(invoiceId.value)">ارسال للطباعة</button>
      </div>


      <div id="printReport">
        <input type="number" id="shiftId2Item" name="" value="" placeholder="رقم الورديه">
        <button onclick="getInvoiceItems(shiftId2Item.value)">عرض العناصر</button>
        <div id="items">
          <!-- items will be here -->
        </div>
        <button onclick="printReport()">
          طباعه
        </button>
      </div>
    <script>
        
function getInvoiceItems(shiftId2Item){
  var xhr = new XMLHttpRequest();
  xhr.onreadystatechange = function () {
    if (xhr.readyState == 4 && xhr.status == 200) {
      document.getElementById("items").innerHTML = xhr.responseText;
    }
  }
  xhr.open("GET", "magic/getInvoiceItems.php?shiftId="+shiftId2Item ,true);
  xhr.send();
}

function printReport() {
    const printArea = document.getElementById("printReport");
    
    if (!printArea) {
        alert("لم يتم العثور على العنصر المطلوب للطباعة");
        return;
    }
    
    const mywindow = window.open('', 'PRINT', 'height=600,width=800');
    
    if (!mywindow) {
        alert("فشل في فتح نافذة الطباعة");
        return;
    }
    
    mywindow.document.write(`
        <html>
            <head>
                <title>طباعة التقرير</title>
                <meta charset="UTF-8">
                <style>
                    body { 
                        font-family: Arial, sans-serif;
                        margin: 0;
                        padding: 0;
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        min-height: 100vh;
                        background: white;
                    }
                    
                    .print-container {
                        max-width: 800px;
                        width: 100%;
                        text-align: center;
                        padding: 20px;
                        box-sizing: border-box;
                    }
                    
                    @media print {
                        body { 
                            margin: 0;
                            padding: 0;
                            display: flex;
                            justify-content: center;
                            align-items: center;
                            min-height: 100vh;
                        }
                        
                        .print-container {
                            max-width: none;
                            width: 100%;
                            margin: 0 auto;
                            padding: 20px;
                        }
                        
                        @page {
                            margin: 1cm;
                            size: A4;
                        }
                    }
                </style>
            </head>
            <body>
                <div class="print-container">
                    ${printArea.innerHTML}
                </div>
            </body>
        </html>
    `);
    
    mywindow.document.close();
    
    mywindow.onload = function() {
        mywindow.focus();
        mywindow.print();
        mywindow.close();
    };
}




  function showInvoices() {
    var shiftId= document.getElementById("shiftId").value;
    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function () {
      if (xhr.readyState == 4 && xhr.status == 200) {
    
         document.getElementById("invoices").innerHTML = xhr.responseText;
        // alert(id_invoice_items);

      }
    }
    xhr.open("GET", "magic/showInvoices.php?shiftId=" + shiftId, true);
    xhr.send();
  }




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
    </script>
<?php include('headAndFooter/footer.php'); ?>