async function printInvoice() {
    var invoiceID = document.getElementById('txtInvoiceID').textContent;
    if (!invoiceID) {
        alert('noInvoice');
    } else {
        sendToPrinter(invoiceID);
    }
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

// void
function voidInvoice() {
    var invoiceID = document.getElementById('txtInvoiceID').textContent;
    var state = 13;
    if (!invoiceID) {
        alert('noInvoice');
    } else {
        var xhr = new XMLHttpRequest();

        xhr.onreadystatechange = function () {
            if (xhr.readyState == 4 && xhr.status == 200) {
                location.href = 'invoiceAll.php';
            }
        }
        xhr.open("GET", "sales/stateInvoice.php?invoiceId=" + invoiceID + "&state=" + state, true);

        xhr.send();
    }
}


function getItemsInvoice(invoiceId) {
    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function () {
        if (xhr.readyState == 4 && xhr.status == 200) {
            document.getElementById("allInvoice").innerHTML = xhr.responseText;
        }
    }
    xhr.open("GET", "invoiceAll/getInvoiceItems.php?invoiceId=" + invoiceId, true);
    xhr.send();
}