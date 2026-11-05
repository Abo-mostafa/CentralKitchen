<?php

// Create connection
// $conn = new mysqli($servername, $username, $password, $dbname);
include 'hmb/conn.php';
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create table if not exists
$sql = "CREATE TABLE IF NOT EXISTS payInvoice (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    image_path VARCHAR(255) NOT NULL,
    company_name VARCHAR(255) NOT NULL,
    invoice_number VARCHAR(50) NOT NULL,
    invoice_date DATE NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    payment_type ENUM('cash', 'visa', 'mastercard', 'bank_transfer', 'check') NOT NULL,
    payment_status ENUM('paid', 'pending', 'cancelled', 'partial') NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) !== TRUE) {
    echo "Error creating table: " . $conn->error;
}

// Handle file upload
$uploaded_files = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['invoice_images'])) {
    $target_dir = "uploads/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    for ($i = 0; $i < count($_FILES['invoice_images']['name']); $i++) {
        $target_file = $target_dir . basename($_FILES['invoice_images']['name'][$i]);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        
        // Check if image file is a actual image
        $check = getimagesize($_FILES['invoice_images']['tmp_name'][$i]);
        if ($check !== false) {
            // Generate unique filename
            $new_filename = uniqid() . '.' . $imageFileType;
            $target_file = $target_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['invoice_images']['tmp_name'][$i], $target_file)) {
                $uploaded_files[] = $target_file;
            }
        }
    }
    
    // Store uploaded files in session
    session_start();
    $_SESSION['uploaded_files'] = $uploaded_files;
    $_SESSION['current_index'] = 0;
    
    // Redirect to processing page
    header("Location: " . $_SERVER['PHP_SELF'] . "?processing=1");
    exit;
}

// Handle form submission for invoice data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_invoice'])) {
    session_start();
    
    // Save to database
    $stmt = $conn->prepare("INSERT INTO payInvoice (image_path, company_name, invoice_number, invoice_date, total_amount, payment_type, payment_status, notes) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    
    $stmt->bind_param("ssssdsss", 
        $_SESSION['uploaded_files'][$_SESSION['current_index']],
        $_POST['company_name'],
        $_POST['invoice_number'],
        $_POST['invoice_date'],
        $_POST['total_amount'],
        $_POST['payment_type'],
        $_POST['payment_status'],
        $_POST['notes']
    );
    
    $stmt->execute();
    $stmt->close();
    
    // Move to next image
    $_SESSION['current_index']++;
    
    // If all images processed, redirect to completion
    if ($_SESSION['current_index'] >= count($_SESSION['uploaded_files'])) {
        unset($_SESSION['uploaded_files']);
        unset($_SESSION['current_index']);
        header("Location: " . $_SERVER['PHP_SELF'] . "?completed=1");
        exit;
    }
}

// Get total processed invoices count for summary
$total_processed = 0;
$result = $conn->query("SELECT COUNT(*) as total FROM payInvoice");
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $total_processed = $row['total'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Processing System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3f37c9;
            --success: #4cc9f0;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --light-gray: #e9ecef;
            --border: #dee2e6;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f0f2f5;
            color: var(--dark);
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 20px 0;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .logo i {
            font-size: 2.5rem;
        }
        
        .logo h1 {
            font-size: 1.8rem;
            font-weight: 600;
        }
        
        .card {
            background: white;
            border-radius: 10px;
            box-shadow: var(--shadow);
            padding: 25px;
            margin-bottom: 25px;
            transition: transform 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border);
        }
        
        .card-title {
            font-size: 1.4rem;
            font-weight: 600;
            color: var(--primary);
        }
        
        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin: 30px 0;
            position: relative;
        }
        
        .step-indicator::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 0;
            right: 0;
            height: 4px;
            background-color: var(--light-gray);
            z-index: 1;
        }
        
        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            z-index: 2;
            position: relative;
            flex: 1;
        }
        
        .step-number {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--light-gray);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-bottom: 10px;
            border: 3px solid white;
        }
        
        .step.active .step-number {
            background-color: var(--primary);
            color: white;
        }
        
        .step.completed .step-number {
            background-color: var(--success);
            color: white;
        }
        
        .step-label {
            font-size: 0.9rem;
            text-align: center;
            color: var(--gray);
        }
        
        .step.active .step-label {
            color: var(--primary);
            font-weight: 600;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark);
        }
        
        input, select, textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--border);
            border-radius: 6px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }
        
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
        }
        
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .btn-primary {
            background-color: var(--primary);
            color: white;
        }
        
        .btn-primary:hover {
            background-color: var(--secondary);
        }
        
        .btn-outline {
            background-color: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
        }
        
        .btn-outline:hover {
            background-color: var(--primary);
            color: white;
        }
        
        .btn-success {
            background-color: var(--success);
            color: white;
        }
        
        .btn-success:hover {
            opacity: 0.9;
        }
        
        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        
        .image-preview {
            text-align: center;
            margin: 20px 0;
        }
        
        .image-preview img {
            max-width: 100%;
            max-height: 400px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            border: 1px solid var(--border);
        }
        
        .upload-area {
            border: 2px dashed var(--border);
            border-radius: 8px;
            padding: 40px 20px;
            text-align: center;
            background-color: var(--light);
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 20px;
        }
        
        .upload-area:hover {
            border-color: var(--primary);
            background-color: rgba(67, 97, 238, 0.05);
        }
        
        .upload-area i {
            font-size: 3rem;
            color: var(--gray);
            margin-bottom: 15px;
        }
        
        .upload-area h3 {
            color: var(--dark);
            margin-bottom: 10px;
        }
        
        .upload-area p {
            color: var(--gray);
            margin-bottom: 15px;
        }
        
        .progress-container {
            margin: 20px 0;
        }
        
        .progress-bar {
            height: 10px;
            background-color: var(--light-gray);
            border-radius: 5px;
            overflow: hidden;
        }
        
        .progress {
            height: 100%;
            background-color: var(--success);
            width: 0%;
            transition: width 0.5s ease;
        }
        
        .file-list {
            list-style: none;
            margin-top: 20px;
        }
        
        .file-list li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 15px;
            background-color: var(--light);
            border-radius: 6px;
            margin-bottom: 10px;
        }
        
        .file-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .file-icon {
            color: var(--primary);
        }
        
        .file-name {
            font-weight: 500;
        }
        
        .file-size {
            color: var(--gray);
            font-size: 0.9rem;
        }
        
        .invoice-meta {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        
        .status-paid {
            background-color: #d4edda;
            color: #155724;
        }
        
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .status-cancelled {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .summary-card {
            background: linear-gradient(135deg, #f0f5ff, #e6eeff);
            border-left: 4px solid var(--primary);
        }
        
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
        }
        
        .summary-item {
            text-align: center;
        }
        
        .summary-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
            margin: 10px 0;
        }
        
        .summary-label {
            font-size: 0.9rem;
            color: var(--gray);
        }
        
        footer {
            text-align: center;
            padding: 20px 0;
            color: var(--gray);
            font-size: 0.9rem;
            margin-top: 30px;
        }
        
        .completed-message {
            text-align: center;
            padding: 40px;
        }
        
        .completed-message i {
            font-size: 5rem;
            color: var(--success);
            margin-bottom: 20px;
        }
        
        .completed-message h2 {
            font-size: 2rem;
            margin-bottom: 15px;
            color: var(--primary);
        }
        
        .completed-message p {
            font-size: 1.2rem;
            margin-bottom: 25px;
            color: var(--gray);
        }
        
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 15px;
            }
            
            .btn-group {
                flex-direction: column;
            }
            
            .step-indicator {
                flex-wrap: wrap;
            }
            
            .step {
                flex: 0 0 33.333%;
                margin-bottom: 20px;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <div class="logo">
                <i class="fas fa-file-invoice-dollar"></i>
                <h1>Invoice Processing System</h1>
            </div>
            <div class="user-info">
                <span>Welcome, Admin</span>
            </div>
        </div>
    </header>

    <div class="container">
        <?php if (isset($_GET['completed'])): ?>
            <div class="card completed-message">
                <i class="fas fa-check-circle"></i>
                <h2>Processing Completed!</h2>
                <p>All invoices have been processed and saved successfully.</p>
                <a href="?" class="btn btn-primary">
                    <i class="fas fa-upload"></i> Upload More Invoices
                </a>
            </div>
        <?php elseif (isset($_GET['processing']) && isset($_SESSION['uploaded_files'])): 
            $current_index = $_SESSION['current_index'];
            $uploaded_files = $_SESSION['uploaded_files'];
            $current_file = $uploaded_files[$current_index];
        ?>
            <div class="step-indicator">
                <div class="step completed">
                    <div class="step-number">1</div>
                    <div class="step-label">Upload Invoices</div>
                </div>
                <div class="step active">
                    <div class="step-number">2</div>
                    <div class="step-label">Process Invoices</div>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <div class="step-label">Review & Complete</div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Invoice Processing</h2>
                    <div class="progress-text">Invoice <?php echo ($current_index + 1); ?> of <?php echo is_array($uploaded_files) ? count($uploaded_files) : 0; ?></div>
                </div>
                
                <div class="content-wrapper">
                    <div class="image-preview">
                        <img src="<?php echo htmlspecialchars($current_file); ?>" alt="Invoice Preview">
                    </div>
                    
                    <form id="invoiceForm" method="POST">
                        <input type="hidden" name="save_invoice" value="1">
                        <div class="invoice-meta">
                            <div class="form-group">
                                <label for="companyName">Company Name</label>
                                <input type="text" id="companyName" name="company_name" value="شركة التنمية الزراعية المحدودة" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="invoiceNumber">Invoice Number</label>
                                <input type="text" id="invoiceNumber" name="invoice_number" value="630320404" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="invoiceDate">Invoice Date</label>
                                <input type="date" id="invoiceDate" name="invoice_date" value="2025-05-31" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="invoiceTotal">Total Amount (SAR)</label>
                                <input type="number" id="invoiceTotal" name="total_amount" step="0.01" value="3967.50" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="paymentType">Payment Type</label>
                                <select id="paymentType" name="payment_type" required>
                                    <option value="cash">Cash</option>
                                    <option value="visa" selected>Visa</option>
                                    <option value="mastercard">MasterCard</option>
                                    <option value="bank_transfer">Bank Transfer</option>
                                    <option value="check">Check</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="paymentStatus">Payment Status</label>
                                <select id="paymentStatus" name="payment_status" required>
                                    <option value="paid">Paid</option>
                                    <option value="pending" selected>Pending</option>
                                    <option value="cancelled">Cancelled</option>
                                    <option value="partial">Partial Payment</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="notes">Additional Notes</label>
                            <textarea id="notes" name="notes" rows="3">Payment due by September 15th</textarea>
                        </div>
                        
                        <div class="btn-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Save & Next
                            </button>
                            <button type="button" class="btn btn-success" id="finishBtn">
                                <i class="fas fa-check-circle"></i> Finish Processing
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="card summary-card">
                <div class="card-header">
                    <h2 class="card-title">Processing Summary</h2>
                </div>
                <div class="summary-grid">
                    <div class="summary-item">
                        <div class="summary-value"><?php echo count($uploaded_files); ?></div>
                        <div class="summary-label">Total Invoices</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-value"><?php echo $current_index; ?></div>
                        <div class="summary-label">Processed</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-value"><?php echo count($uploaded_files) - $current_index; ?></div>
                        <div class="summary-label">Remaining</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-value"><?php echo $total_processed; ?></div>
                        <div class="summary-label">Total Processed</div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Upload Invoice Images</h2>
                </div>
                
                <form action="?" method="POST" enctype="multipart/form-data">
                    <div class="upload-area" id="dropZone">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <h3>Drag & Drop to Upload</h3>
                        <p>or click to browse files</p>
                        <p class="small">Supported formats: JPG, PNG, GIF (Max: 5MB each)</p>
                        <input type="file" id="fileInput" style="display:none;">
                        <button type="button" class="btn btn-outline" id="browseBtn">Browse Files</button>
                    </div>
                    
                    <div id="filePreview"></div>
                    
                    <div class="btn-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-upload"></i> Upload & Process
                        </button>
                    </div>
                </form>
            </div>
            
            <div class="card summary-card">
                <div class="card-header">
                    <h2 class="card-title">System Summary</h2>
                </div>
                <div class="summary-grid">
                    <div class="summary-item">
                        <div class="summary-value"><?php echo $total_processed; ?></div>
                        <div class="summary-label">Total Processed</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-value">0</div>
                        <div class="summary-label">Pending Today</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-value">0</div>
                        <div class="summary-label">Pending Review</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-value">$0.00</div>
                        <div class="summary-label">Total Value</div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <footer>
        <p>&copy; 2023 Invoice Processing System | Developed with PHP, MySQL, and JavaScript</p>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // File upload handling
            const dropZone = document.getElementById('dropZone');
            const fileInput = document.getElementById('fileInput');
            const browseBtn = document.getElementById('browseBtn');
            const filePreview = document.getElementById('filePreview');
            
            // Open file dialog when clicking browse button or drop zone
            if (browseBtn) {
                browseBtn.addEventListener('click', () => fileInput.click());
                dropZone.addEventListener('click', () => fileInput.click());
            }
            
            // Prevent default drag behaviors
            if (dropZone) {
                ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                    dropZone.addEventListener(eventName, preventDefaults, false);
                    document.body.addEventListener(eventName, preventDefaults, false);
                });
                
                // Highlight drop zone when item is dragged over it
                ['dragenter', 'dragover'].forEach(eventName => {
                    dropZone.addEventListener(eventName, highlight, false);
                });
                
                ['dragleave', 'drop'].forEach(eventName => {
                    dropZone.addEventListener(eventName, unhighlight, false);
                });
                
                // Handle dropped files
                dropZone.addEventListener('drop', handleDrop, false);
                
                // Handle file input change
                fileInput.addEventListener('change', handleFiles);
                
                function preventDefaults(e) {
                    e.preventDefault();
                    e.stopPropagation();
                }
                
                function highlight() {
                    dropZone.style.borderColor = '#4361ee';
                    dropZone.style.backgroundColor = 'rgba(67, 97, 238, 0.1)';
                }
                
                function unhighlight() {
                    dropZone.style.borderColor = '#dee2e6';
                    dropZone.style.backgroundColor = '#f8f9fa';
                }
                
                function handleDrop(e) {
                    const dt = e.dataTransfer;
                    const files = dt.files;
                    handleFiles({ target: { files } });
                }
                
                function handleFiles(e) {
                    const files = e.target.files;
                    filePreview.innerHTML = '';
                    
                    if (files.length > 0) {
                        const fileList = document.createElement('ul');
                        fileList.className = 'file-list';
                        
                        for (let i = 0; i < files.length; i++) {
                            const file = files[i];
                            const listItem = document.createElement('li');
                            
                            const fileInfo = document.createElement('div');
                            fileInfo.className = 'file-info';
                            
                            const fileIcon = document.createElement('i');
                            fileIcon.className = 'file-icon fas fa-file-image';
                            
                            const fileName = document.createElement('span');
                            fileName.className = 'file-name';
                            fileName.textContent = file.name;
                            
                            const fileSize = document.createElement('span');
                            fileSize.className = 'file-size';
                            fileSize.textContent = formatFileSize(file.size);
                            
                            fileInfo.appendChild(fileIcon);
                            fileInfo.appendChild(fileName);
                            listItem.appendChild(fileInfo);
                            listItem.appendChild(fileSize);
                            fileList.appendChild(listItem);
                        }
                        
                        filePreview.appendChild(fileList);
                    }
                }
                
                function formatFileSize(bytes) {
                    if (bytes === 0) return '0 Bytes';
                    const k = 1024;
                    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                    const i = Math.floor(Math.log(bytes) / Math.log(k));
                    return parseFloat((bytes / Math.pow(k, i)).toFixed(2) + ' ' + sizes[i];
                }
            }
            
            // Form submission handler
            const invoiceForm = document.getElementById('invoiceForm');
            if (invoiceForm) {
                invoiceForm.addEventListener('submit', function(e) {
                    // Show processing animation
                    const saveBtn = invoiceForm.querySelector('.btn-primary');
                    const originalText = saveBtn.innerHTML;
                    saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
                    saveBtn.disabled = true;
                    
                    // Form will submit normally
                });
            }
            
            // Handle finish processing button
            const finishBtn = document.getElementById('finishBtn');
            if (finishBtn) {
                finishBtn.addEventListener('click', function() {
                    if (confirm('Are you sure you want to finish processing? The remaining invoices will not be processed.')) {
                        // Redirect to completion
                        window.location.href = '?completed=1';
                    }
                });
            }
        });
    </script>
</body>
</html>

<?php
if (isset($_FILES['uploaded_file'])) {
    $file = $_FILES['uploaded_file'];
    if ($file['error'] === UPLOAD_ERR_OK) {
        $target = 'uploads/' . basename($file['name']);
        if (move_uploaded_file($file['tmp_name'], $target)) {
            echo "تم رفع الملف بنجاح!";
        } else {
            echo "فشل في نقل الملف!";
        }
    } else {
        echo "خطأ في رفع الملف: " . $file['error'];
    }
} else {
    echo "لم يتم اختيار ملف!";
}
?>