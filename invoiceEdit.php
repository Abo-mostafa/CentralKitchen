<?php
include("headAndFooter/head.php");
?>
<div class="container">
    <div class="row">
        <div class="col-6">
            <header class="w3-container   W-100">
                <h1>delete invoice</h1>
            </header>
            <div class="form-group">
                <input type="number" id="invoiceId">
                <button onclick="deleteInvoice(invoiceId.value)">حذف الفاتورة </button>
            </div>
            <div id="invoices">
                <!-- invoices will be here -->
            </div>
        </div>
    </div>

</div>


<script>
function deleteInvoice(invoiceId){
    if (confirm("Are you sure you want to delete this invoice?")) {
    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function () {
        if (xhr.readyState == 4 && xhr.status == 200) {
            document.getElementById("invoices").innerHTML = xhr.responseText;
        }
    }
    xhr.open("GET", "invoiceEdit/deletInvoice.php?id=" + invoiceId, true);
    xhr.send();
}
}
</script>


<?php include("headAndFooter/footer.php");?>