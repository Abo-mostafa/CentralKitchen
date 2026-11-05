<?php
session_start();


$currentShiftId = isset($_GET['idShift']) ? $_GET['idShift'] : 0;


include('hmb/conn.php');


// استقبال رقم الشيفت من وإلى
$fromShift = isset($_GET['fromShift']) ? intval($_GET['fromShift']) : 0;
$toShift = isset($_GET['toShift']) ? intval($_GET['toShift']) : 0;

// إذا لم يتم تحديد الفترة، استخدم الشيفت الحالي
if ($fromShift == 0 || $toShift == 0) {
    $fromShift = $currentShiftId;
    $toShift = $currentShiftId;
}


?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقرير المبيعات </title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Tajawal', sans-serif;
        }

        :root {
            --primary: #2c7744;
            --primary-light: #5aaf70;
            --secondary: #f8f9fa;
            --text: #333;
            --border: #ddd;
            --success: #28a745;
            --warning: #ffc107;
            --danger: #dc3545;
            --info: #17a2b8;
        }

        body {
            background: linear-gradient(135deg, #1a2a6c, #b21f1f, #1a2a6c);
            color: #333;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        header {
            background: linear-gradient(to right, var(--primary), var(--primary-light));
            color: white;
            padding: 25px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        header::before {
            content: "";
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, transparent 20%, rgba(255, 255, 255, 0.1) 20%);
            background-size: 30px 30px;
            transform: rotate(30deg);
            z-index: 0;
        }

        .header-content {
            position: relative;
            z-index: 1;
        }

        h1 {
            font-size: 2.2rem;
            margin-bottom: 10px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .shift-info {
            background: rgba(255, 255, 255, 0.2);
            display: inline-block;
            padding: 10px 25px;
            border-radius: 30px;
            margin-top: 15px;
            font-size: 1.1rem;
        }

        .print-controls {
            display: flex;
            justify-content: center;
            gap: 15px;
            padding: 20px;
            background: #f8f9fa;
            border-bottom: 1px solid var(--border);
            flex-wrap: wrap;
        }

        .print-btn {
            padding: 12px 25px;
            background: var(--info);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }

        .print-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .print-btn.total {
            background: var(--success);
        }

        .print-btn.sections {
            background: var(--warning);
            color: #333;
        }

        .print-btn.products {
            background: var(--danger);
        }

        .content {
            padding: 30px;
        }

        .report-section {
            margin-bottom: 20px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.1);
        }

        .section-header {
            background: linear-gradient(to right, #2c3e50, #4a6582);
            color: white;
            padding: 5px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .section-title {
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .total-amount {
            font-size: 1.8rem;
            font-weight: bold;
            color: #FFD700;
        }

        .report-content {
            padding: 10px;
            background: white;
        }

        .summary-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .summary-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
            border-left: 4px solid var(--primary);
        }

        .summary-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .summary-card h3 {
            font-size: 0.8rem;
            color: #666;
            margin-bottom: 10px;
        }

        .summary-card .value {
            font-size: 1rem;
            font-weight: bold;
            color: var(--primary);
        }

        .summary-card .sub-value {
            font-size: 1rem;
            color: #777;
            margin-top: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 1rem;
        }

        th {
            background: #2c3e50;
            color: white;
            padding: 12px 15px;
            text-align: right;
        }

        td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f8ff;
        }

        .progress-container {
            height: 20px;
            background: #e0e0e0;
            border-radius: 10px;
            overflow: hidden;
            margin-top: 8px;
        }

        .progress-bar {
            height: 100%;
            background: linear-gradient(to right, var(--primary), var(--primary-light));
            border-radius: 10px;
            text-align: center;
            color: white;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .chart-container {
            margin-top: 30px;
            height: 300px;
            position: relative;
        }

        .product-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            background: #e0e0e0;
            font-size: 0.9rem;
            margin-left: 5px;
        }

        .footer {
            text-align: center;
            padding: 20px;
            background: #f8f9fa;
            color: #666;
            border-top: 1px solid #eee;
        }

        @media print {
            .print-controls {
                display: none;
            }

            body {
                background: white;
                padding: 0;
            }

            .container {
                box-shadow: none;
                border-radius: 0;
            }
        }

        @media (max-width: 768px) {
            /* .summary-cards {
                grid-template-columns: 1fr;
            } */

            .print-btn {
                width: 100%;
                justify-content: center;
            }

            table {
                font-size: 0.9rem;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <header>
            <div class="header-content">
                <h1><i class="fas fa-chart-bar"></i> تقرير المبيعات - لمدة </h1>

            </div>
        </header>



        <div class="print-controls">
            <form action="report.php" method="get">
                <input type="number" name="fromShift" id="fromShift" placeholder="من رقم شيفت">
                <input type="number" name="toShift" id="toShift" placeholder="إلى رقم شيفت">
                <button  type="submit">عرض الفترة</button>
            </form>
        </div>



        <div class="print-controls">
            <a href="index.php">
                <button class="print-btn total">
                    <i class="fas fa-home"></i> الرئيسية
                </button>
            </a>

            <button class="print-btn products" onclick="printSection('products-report')">
                <i class="fas fa-print"></i> طباعة تقرير المنتجات
            </button>
        </div>



        <div class="content">
            <!-- ملخص المبيعات -->




            <!-- تقرير المبيعات حسب المنتجات -->
            <div class="report-section" id="products-report">

                <div class="report-content" id="items">

                </div>
            </div>




        </div>

        <div class="footer">
            <p>تم إنشاء التقرير في <?php echo date('Y-m-d H:i:s'); ?></p>
            <p>طابعة بواسطة: حازم مصطفى</p>
            <p>جميع الحقوق محفوظة &copy;ادارة مطاعم مدى الشام &copy; <?php echo date('Y'); ?></p>
        </div>
    </div>

    <script>
        getInvoiceItems(<?php echo $fromShift; ?>, <?php echo $toShift; ?>);
        // اظهار المنتجات
        function getInvoiceItems(fromShift, toShift) {
            var xhr = new XMLHttpRequest();
            xhr.onreadystatechange = function () {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    document.getElementById("items").innerHTML = xhr.responseText;
                }
            }
            xhr.open("GET", "report/getFromTo.php?fromShift=" + fromShift + "&toShift=" + toShift, true); // "magic/getInvoiceItems.php?shiftId=" + shiftId2Item, true);
            xhr.send();
        }


        // طباعة قسم معين
        function printSection(sectionId) {
            const printContent = document.getElementById(sectionId).innerHTML;
            const originalContent = document.body.innerHTML;

            document.body.innerHTML = printContent;
            window.print(); // إجمالي المبيعات
            document.body.innerHTML = originalContent;
            location.reload();
        }




    </script>
</body>

</html>
<?php
$conn->close();
?>