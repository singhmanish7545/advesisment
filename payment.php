   <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Gateway</title>
    <style>
        * {
            box-sizing: border-box;
            font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
        }
        
        body {
            margin: 0;
            padding: 0;
            background-color: #f5f7fa;
            color: #333;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .payment-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .payment-header h1 {
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .payment-header p {
            color: #7f8c8d;
            font-size: 16px;
            font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
        }
        
        .payment-container {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            justify-content: center;
        }
        
        .payment-method {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            padding: 25px;
            flex: 1;
            min-width: 300px;
            max-width: 500px;
        }
        
        .payment-method h2 {
            color: #2c3e50;
            border-bottom: 2px solid #ecf0f1;
            padding-bottom: 15px;
            margin-top: 0;
        }
        
        .qr-code-container {
            text-align: center;
            margin: 20px 0;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        
        .qr-code-container img {
            max-width: 200px;
            height: auto;
            margin: 0 auto;
            display: block;
        }
        
        .qr-code-container p {
            margin-top: 15px;
            font-weight: bold;
            color: #2c3e50;
        }
        
        .bank-details {
            margin-top: 25px;
        }
        
        .bank-details h3 {
            color: #2c3e50;
            margin-bottom: 15px;
        }
        
        .detail-row {
            display: flex;
            margin-bottom: 12px;
            flex-wrap: wrap;
        }
        
        .detail-label {
            font-weight: bold;
            width: 150px;
            color: #7f8c8d;
        }
        
        .detail-value {
            flex: 1;
            word-break: break-all;
        }
        
        .copy-btn {
            background: #3498db;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
            margin-left: 10px;
            font-size: 12px;
            transition: background 0.3s;
        }
        
        .copy-btn:hover {
            background: #2980b9;
        }
        
        .payment-instructions {
            margin-top: 30px;
            background: #fff8e1;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #ffc107;
        }
        
        .payment-instructions h3 {
            margin-top: 0;
            color: #2c3e50;
        }
        
        .payment-instructions ol {
            padding-left: 20px;
        }
        
        .payment-instructions li {
            margin-bottom: 8px;
        }
        
        .confirmation-section {
            margin-top: 40px;
            text-align: center;
        }
        
        .confirmation-section input {
            padding: 12px 20px;
            width: 100%;
            max-width: 400px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            margin-bottom: 15px;
        }
        
        .submit-btn {
            background: #27ae60;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .submit-btn:hover {
            background: #219653;
        }
        
        @media (max-width: 768px) {
            .payment-method {
                min-width: 100%;
            }
            
            .detail-row {
                flex-direction: column;
            }
            
            .detail-label {
                width: 100%;
                margin-bottom: 5px;
            }
            
            .copy-btn {
                margin-left: 0;
                margin-top: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="payment-header">
            <h1>Complete Your Payment</h1>
            <p>Choose your preferred payment method</p>
        </div>
        
        <div class="payment-container">
            <div class="payment-method">
                <h2>UPI Payment</h2>
                
                <div class="qr-code-container">
                    <img src="./images/qr.jpeg" alt="UPI QR Code">
                    <p>Scan this QR code with any UPI app</p>
                </div>
                
                <div class="bank-details">
                    <h3>UPI Details</h3>
                    <div class="detail-row">
                        <span class="detail-label">UPI ID:</span>
                        <span class="detail-value">your.upi.id@upi</span>
                        <button class="copy-btn" onclick="copyToClipboard('your.upi.id@upi')">Copy</button>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">App Supported:</span>
                        <span class="detail-value">Google Pay, PhonePe, Paytm, BHIM, etc.</span>
                    </div>
                </div>
            </div>
            
            <div class="payment-method">
                <h2>Bank Transfer</h2>
                
                <div class="bank-details">
                    <h3>Account Details</h3>
                    <div class="detail-row">
                        <span class="detail-label">Account Name:</span>
                        <span class="detail-value">Your Business Name</span>
                        <button class="copy-btn" onclick="copyToClipboard('Your Business Name')">Copy</button>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Account Number:</span>
                        <span class="detail-value">1234567890</span>
                        <button class="copy-btn" onclick="copyToClipboard('1234567890')">Copy</button>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Bank Name:</span>
                        <span class="detail-value">State Bank of India</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">IFSC Code:</span>
                        <span class="detail-value">SBIN0001234</span>
                        <button class="copy-btn" onclick="copyToClipboard('SBIN0001234')">Copy</button>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Branch:</span>
                        <span class="detail-value">Main Branch, Mumbai</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Account Type:</span>
                        <span class="detail-value">Current Account</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="payment-instructions">
            <h3>Payment Instructions</h3>
            <ol>
                <li>For UPI payments, you can scan the QR code or manually enter the UPI ID in your payment app.</li>
                <li>For bank transfers, please use the exact account details provided above.</li>
                <li>After making payment, please fill in the transaction details below for verification.</li>
                <li>Payment verification may take up to 24 hours during business days.</li>
                <li>Keep your payment receipt for future reference.</li>
            </ol>
        </div>
        
        <div class="confirmation-section">
            <h3>Payment Confirmation</h3>
            <input type="text" placeholder="Enter UPI Reference Number or Transaction ID" required>
            <input type="text" placeholder="Enter Amount Paid" required>
            <input type="text" placeholder="Enter Your Registered Email/Mobile">
            <button class="submit-btn">Submit Payment Details</button>
        </div>
    </div>

    <script>
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                alert('Copied to clipboard: ' + text);
            }, function(err) {
                console.error('Could not copy text: ', err);
            });
        }
    </script>
</body>
</html>