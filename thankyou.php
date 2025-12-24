<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You - Payment Successful</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .thank-you-card {
            background: white;
            border-radius: 15px;
            padding: 3rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .thank-you-icon {
            font-size: 4rem;
            color: #28a745;
            margin-bottom: 1rem;
        }
        .thank-you-msg {
            font-size: 1.2rem;
            color: #6c757d;
        }
        .btn-primary {
            width: 200px;
        }
    </style>
</head>
<body>

    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="thank-you-card">
            <!-- Thank You Icon -->
            <div class="thank-you-icon">
                <i class="bi bi-check-circle"></i> <!-- Check-circle icon -->
            </div>

            <!-- Thank You Message -->
            <h3 class="mb-3">Thank You for Your Payment!</h3>
            <p class="thank-you-msg mb-4">Your payment of ₹109 was successfully completed. We appreciate your business!</p>

            <!-- Option to Return to Homepage -->
            <a href="index.php" class="btn btn-primary">Go to Homepage</a>
        </div>
    </div>

    <!-- Bootstrap Icons (Optional, for check-circle icon) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.min.js"></script>

</body>
</html>
