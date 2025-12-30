<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Product</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 800px;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
        }

        .header h1 {
            font-size: 2.5rem;
            color: #2c3e50;
            margin-bottom: 10px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .header h1 i {
            color: #3498db;
        }

        .header p {
            color: #7f8c8d;
            font-size: 1.1rem;
        }

        .form-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.8);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
            margin-bottom: 30px;
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        label i {
            color: #3498db;
            font-size: 0.9rem;
        }

        .required::after {
            content: " *";
            color: #e74c3c;
        }

        input, select, textarea {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e1e8ed;
            border-radius: 12px;
            font-size: 1rem;
            font-family: inherit;
            transition: all 0.3s ease;
            background: #f8fafc;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #3498db;
            background: white;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        }

        input::placeholder, textarea::placeholder {
            color: #95a5a6;
        }

        .select-wrapper {
            position: relative;
        }

        .select-wrapper i {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #7f8c8d;
            pointer-events: none;
        }

        select {
            appearance: none;
            cursor: pointer;
            padding-right: 40px;
        }

        .date-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        @media (max-width: 480px) {
            .date-group {
                grid-template-columns: 1fr;
            }
        }

        .file-upload {
            position: relative;
            overflow: hidden;
        }

        .file-upload input[type="file"] {
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            cursor: pointer;
            height: 100%;
            width: 100%;
        }

        .file-upload-label {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 16px;
            background: #f8fafc;
            border: 2px dashed #bdc3c7;
            border-radius: 12px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .file-upload-label:hover {
            background: #edf2f7;
            border-color: #3498db;
        }

        .file-upload-label i {
            font-size: 1.5rem;
            color: #3498db;
        }

        .file-name {
            margin-top: 8px;
            font-size: 0.9rem;
            color: #7f8c8d;
            font-style: italic;
        }

        .character-count {
            text-align: right;
            font-size: 0.85rem;
            color: #95a5a6;
            margin-top: 5px;
        }

        .character-count.warning {
            color: #f39c12;
        }

        .character-count.error {
            color: #e74c3c;
        }

        .submit-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            letter-spacing: 0.5px;
        }

        .submit-btn:hover {
            background: linear-gradient(135deg, #2980b9 0%, #1c5d87 100%);
            transform: translateY(-2px);
            box-shadow: 0 7px 20px rgba(52, 152, 219, 0.3);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .submit-btn i {
            font-size: 1.2rem;
        }

        .success-message {
            background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
            color: white;
            padding: 20px;
            border-radius: 12px;
            margin-top: 25px;
            display: flex;
            align-items: center;
            gap: 15px;
            animation: slideIn 0.5s ease;
        }

        .success-message i {
            font-size: 1.5rem;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-footer {
            text-align: center;
            margin-top: 30px;
            color: #7f8c8d;
            font-size: 0.9rem;
        }

        .form-footer a {
            color: #3498db;
            text-decoration: none;
            font-weight: 500;
        }

        .form-footer a:hover {
            text-decoration: underline;
        }

        .tooltip {
            position: relative;
            display: inline-block;
            margin-left: 5px;
        }

        .tooltip i {
            color: #95a5a6;
            font-size: 0.9rem;
        }

        .tooltip-text {
            visibility: hidden;
            width: 200px;
            background-color: #2c3e50;
            color: white;
            text-align: center;
            border-radius: 6px;
            padding: 8px;
            position: absolute;
            z-index: 1;
            bottom: 125%;
            left: 50%;
            transform: translateX(-50%);
            opacity: 0;
            transition: opacity 0.3s;
            font-size: 0.85rem;
            font-weight: normal;
        }

        .tooltip-text::after {
            content: "";
            position: absolute;
            top: 100%;
            left: 50%;
            margin-left: -5px;
            border-width: 5px;
            border-style: solid;
            border-color: #2c3e50 transparent transparent transparent;
        }

        .tooltip:hover .tooltip-text {
            visibility: visible;
            opacity: 1;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-plus-circle"></i> Add New Product</h1>
            <p>Fill in the details below to add a new product to your store</p>
        </div>

        <div class="form-card">
            <form method="POST" enctype="multipart/form-data" id="productForm">
                @csrf

                <div class="form-grid">
                    <div class="form-group">
                        <label for="category_id" class="required">
                            <i class="fas fa-tag"></i> Category
                            <div class="tooltip">
                                <i class="fas fa-info-circle"></i>
                                <span class="tooltip-text">Select the main category for this product</span>
                            </div>
                        </label>
                        <div class="select-wrapper">
                            <select name="category_id" id="category_id" required>
                                <option value="">Select a category</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="name" class="required">
                            <i class="fas fa-cube"></i> Product Name
                        </label>
                        <input type="text" name="name" id="name" placeholder="Enter product name" required>
                    </div>

                    <div class="form-group">
                        <label for="price" class="required">
                            <i class="fas fa-tag"></i> Price
                        </label>
                        <div style="position: relative;">
                            <span style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: #7f8c8d;">₹</span>
                            <input type="number" step="0.01" name="price" id="price" placeholder="0.00" style="padding-left: 35px;" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="quantity" class="required">
                            <i class="fas fa-boxes"></i> Quantity
                        </label>
                        <input type="number" name="quantity" id="quantity" placeholder="Enter stock quantity" required min="0">
                    </div>

                    <div class="form-group">
                        <label for="discount_rate">
                            <i class="fas fa-percentage"></i> Discount Rate (%)
                            <div class="tooltip">
                                <i class="fas fa-info-circle"></i>
                                <span class="tooltip-text">Enter discount percentage (0-100)</span>
                            </div>
                        </label>
                        <input type="number" step="0.01" name="discount_rate" id="discount_rate" placeholder="0.00" min="0" max="100">
                    </div>

                    <div class="form-group full-width">
                        <label>
                            <i class="fas fa-calendar-alt"></i> Sale Period
                        </label>
                        <div class="date-group">
                            <div>
                                <label for="sale_start_date">Start Date</label>
                                <input type="date" name="sale_start_date" id="sale_start_date">
                            </div>
                            <div>
                                <label for="sale_end_date">End Date</label>
                                <input type="date" name="sale_end_date" id="sale_end_date">
                            </div>
                        </div>
                    </div>

                    <div class="form-group full-width">
                        <label for="image" class="required">
                            <i class="fas fa-image"></i> Product Image
                        </label>
                        <div class="file-upload">
                            <input type="file" name="image" id="image" accept="image/*" required onchange="updateFileName(this)">
                            <label for="image" class="file-upload-label">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <span>Choose an image file</span>
                            </label>
                        </div>
                        <div class="file-name" id="fileName">No file chosen</div>
                    </div>

                    <div class="form-group full-width">
                        <label for="description">
                            <i class="fas fa-align-left"></i> Description
                        </label>
                        <textarea name="description" id="description" placeholder="Enter product description (optional)" rows="4" maxlength="500" oninput="updateCharCount(this)"></textarea>
                        <div class="character-count" id="charCount">0/500 characters</div>
                    </div>
                </div>

                <button type="submit" class="submit-btn">
                    <i class="fas fa-plus"></i> Add Product
                </button>
            </form>

            @if(session('success'))
                <div class="success-message">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Success!</strong> {{ session('success') }}
                    </div>
                </div>
            @endif

            <div class="form-footer">
                <p>Need help? <a href="#">View product guidelines</a> • <a href="{{ url('/products') }}">Back to Products</a></p>
            </div>
        </div>
    </div>

    <script>
        // Update file name display
        function updateFileName(input) {
            const fileNameDisplay = document.getElementById('fileName');
            if (input.files.length > 0) {
                fileNameDisplay.textContent = input.files[0].name;
                fileNameDisplay.style.color = '#27ae60';
            } else {
                fileNameDisplay.textContent = 'No file chosen';
                fileNameDisplay.style.color = '#7f8c8d';
            }
        }

        // Update character count for description
        function updateCharCount(textarea) {
            const charCount = document.getElementById('charCount');
            const length = textarea.value.length;
            const maxLength = textarea.maxLength;
            
            charCount.textContent = `${length}/${maxLength} characters`;
            
            // Color coding
            charCount.classList.remove('warning', 'error');
            if (length > maxLength * 0.8) {
                charCount.classList.add('warning');
            }
            if (length >= maxLength) {
                charCount.classList.add('error');
            }
        }

        // Set minimum date for end date to be start date
        document.getElementById('sale_start_date').addEventListener('change', function() {
            const startDate = this.value;
            const endDateInput = document.getElementById('sale_end_date');
            if (startDate) {
                endDateInput.min = startDate;
                if (endDateInput.value && endDateInput.value < startDate) {
                    endDateInput.value = startDate;
                }
            }
        });

        // Set maximum date for start date to be end date
        document.getElementById('sale_end_date').addEventListener('change', function() {
            const endDate = this.value;
            const startDateInput = document.getElementById('sale_start_date');
            if (endDate) {
                startDateInput.max = endDate;
                if (startDateInput.value && startDateInput.value > endDate) {
                    startDateInput.value = endDate;
                }
            }
        });

        // Form validation
        document.getElementById('productForm').addEventListener('submit', function(e) {
            const price = document.getElementById('price').value;
            const quantity = document.getElementById('quantity').value;
            const discount = document.getElementById('discount_rate').value;
            
            if (price && parseFloat(price) < 0) {
                alert('Price cannot be negative');
                e.preventDefault();
                return;
            }
            
            if (quantity && parseInt(quantity) < 0) {
                alert('Quantity cannot be negative');
                e.preventDefault();
                return;
            }
            
            if (discount && (parseFloat(discount) < 0 || parseFloat(discount) > 100)) {
                alert('Discount must be between 0 and 100');
                e.preventDefault();
                return;
            }
        });

        // Initialize character count on page load
        document.addEventListener('DOMContentLoaded', function() {
            const textarea = document.getElementById('description');
            if (textarea) {
                updateCharCount(textarea);
            }
            
            // Set today's date as default for date inputs
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('sale_start_date').min = today;
            document.getElementById('sale_end_date').min = today;
        });
    </script>
</body>
</html>