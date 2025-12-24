<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>UPI Payment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f0f2f5;
        }
        .payment-card {
            border-radius: 20px;
            background: white;
            padding: 2rem;
            width: 400px;
            margin: auto;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        .merchant-logo {
            width: 120px;
            height: 80px;
            object-fit: contain;
            border-radius: 12px;
            margin-bottom: 1rem;
        }
        .qr-img {
            max-width: 250px;
            border: 8px solid #e9ecef;
            border-radius: 16px;
            padding: 10px;
            margin-bottom: 1rem;
        }
        .upi-apps img {
            height: 40px;
            margin: 0 8px;
            opacity: 0.8;
        }
        .upi-apps img:hover {
            opacity: 1;
        }
    </style>
</head>
<body>

    <div class="container d-flex align-items-center justify-content-center vh-100">
        <div class="payment-card text-center">
            <img src="/images/logo/logo.png" alt="NutriMitha Logo" class="merchant-logo">

            <!-- Merchant Info -->
            <h4 class="mb-1">Merchant: <strong>NutriMitha</strong></h4>
            <p class="text-muted">Pay using any UPI app</p>

            <!-- QR Code -->
            <img src="upi_qr.php?pa=ritu1678@okhdfcbank&tn=order_1212&am=101" alt="UPI QR Code" class="qr-img">

            <!-- Payment Info -->
            <h5 class="text-success">Amount: ₹109</h5>
            <p class="text-muted small mb-3">UPI ID: ritu1678@okhdfcbank</p>

            <!-- Payment Button with countdown -->
            <button id="confirmBtn" class="btn btn-secondary w-100" disabled>
                Please wait <span id="countdown">30</span> seconds...
            </button>

            <!-- UPI App Logos -->
            <div class="upi-apps d-flex justify-content-center align-items-center mt-4 flex-wrap">
                <img src="./image/gp.png" alt="Google Pay">
                <img src="./image/pp.png" alt="PhonePe">
                <img src="./image/pt.png" alt="Paytm">
                <img src="./image/bh.png" alt="BHIM UPI">
            </div>
        </div>
    </div>


    <script>
    let secondsLeft = 30;
    const countdownSpan = document.getElementById("countdown");
    const confirmBtn = document.getElementById("confirmBtn");

    const timer = setInterval(() => {
        secondsLeft--;
        countdownSpan.textContent = secondsLeft;

        if (secondsLeft <= 0) {
            clearInterval(timer);
            confirmBtn.disabled = false;
            confirmBtn.classList.remove("btn-secondary");
            confirmBtn.classList.add("btn-primary");
            confirmBtn.innerHTML = "Confirm & Continue";
        }
    }, 1000);

    confirmBtn.addEventListener("click", () => {
        if (!confirmBtn.disabled) {
            window.location.href = "/thankyou.php"
        }
    });
</script>


</body>
</html>
