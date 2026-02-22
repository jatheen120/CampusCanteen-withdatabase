<?php
$connection = pg_connect("host=localhost dbname=webapp1 user=postgres password=moulicm200607");
session_start();

$paymentDone = false;
$orderid = 0;
$totalAmount = 0;

if (isset($_POST['PAY'])) {
    $email = $_SESSION['Email'];
    $user = pg_query_params($connection, "SELECT * FROM \"Users\" WHERE \"Email\" = $1", [$email]);
    $userid = pg_fetch_assoc($user);

    // Insert payment details
    $Pay = pg_query_params(
        $connection,
        "INSERT INTO \"Payment\" (\"UserID\", \"CardNumber\", \"cvv\", \"CName\") VALUES ($1, $2, $3, $4)",
        array($userid['UserID'], $_POST['cardno'], $_POST['cvv'], $_POST['cardhold'])
    );

    // Fetch latest cart and order
    $cart = pg_query_params($connection, "SELECT * FROM \"Cart\" WHERE \"UserID\"=$1 ORDER BY \"CartID\" DESC LIMIT 1", array($userid['UserID']));
    $cartid = pg_fetch_assoc($cart);

    $order = pg_query_params($connection, "SELECT * FROM \"Order\" WHERE \"UserID\"=$1 ORDER BY \"OrderID\" DESC LIMIT 1", array($userid['UserID']));
    $orders = pg_fetch_assoc($order);

    // Total amount
    $orderCart = pg_query_params(
        $connection,
        "SELECT COALESCE(SUM(\"Amount\"), 0) AS total_amount FROM \"OrderCart\" WHERE \"OrderID\"=$1",
        array($orders['OrderID'])
    );
    $ordersCart = pg_fetch_assoc($orderCart);

    // Last payment
    $payment = pg_query_params($connection, "SELECT * FROM \"Payment\" WHERE \"UserID\"=$1 ORDER BY \"PaymentID\" DESC LIMIT 1", array($userid['UserID']));
    $payments = pg_fetch_assoc($payment);

    // Link payment with order
    $PayOrder = pg_query_params(
        $connection,
        "INSERT INTO \"Payment_order\" (\"PaymentID\", \"CartID\", \"OrderID\", \"Amount\") VALUES ($1, $2, $3, $4)",
        array($payments['PaymentID'], $cartid['CartID'], $orders['OrderID'], $ordersCart['total_amount'])
    );

    if ($PayOrder) {
        $paymentDone = true;
        $orderid = $orders['OrderID'];
        $totalAmount = $ordersCart['total_amount'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Payment</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #0cbaba, #380036);
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      color: #fff;
    }
    .container {
      width: 100%;
      max-width: 480px;
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(12px);
      padding: 40px 30px;
      border-radius: 20px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.25);
      text-align: center;
      animation: fadeIn 0.6s ease;
    }
    h2 { font-size: 24px; margin-bottom: 20px; }
    label { display: block; text-align: left; margin-bottom: 8px; font-size: 14px; }
    input {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 10px;
      margin-bottom: 15px;
      background: rgba(255,255,255,0.15);
      color: #fff;
    }
    input::placeholder { color: #ccc; }
    .payment-btn {
      width: 100%;
      padding: 14px;
      background: linear-gradient(135deg, #43e97b, #38f9d7);
      color: #000;
      font-size: 16px;
      border: none;
      border-radius: 12px;
      cursor: pointer;
      transition: transform 0.2s ease;
    }
    .payment-btn:hover { transform: scale(1.03); }

    /* Success screen */
    .success-box {
      background: rgba(0,255,0,0.15);
      border: 1px solid #43e97b;
      border-radius: 15px;
      padding: 25px;
      font-size: 18px;
      animation: fadeIn 0.6s ease;
    }
    .success-box h3 {
      color: #8aff8a;
      font-size: 22px;
      margin-bottom: 10px;
    }
    .btn {
      margin-top: 25px;
      padding: 12px 25px;
      background: linear-gradient(135deg, #43e97b, #38f9d7);
      border: none;
      border-radius: 10px;
      color: #000;
      font-weight: 600;
      cursor: pointer;
      transition: transform 0.2s ease;
    }
    .btn:hover { transform: scale(1.05); }

    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(20px);}
      to {opacity: 1; transform: translateY(0);}
    }
  </style>
</head>
<body>

<div class="container">
<?php if ($paymentDone): ?>
  <h2>Payment Details</h2>
  <div class="success-box">
    <h3>✅ Payment Successful!</h3>
    <p>Payment successful! Order #<?php echo $orderid; ?> has been placed.</p>
    <p><strong>Total Paid:</strong> ₹<?php echo number_format($totalAmount, 2); ?></p>
  </div>
  <form action="mainpage1.php" method="get">
    <button class="btn" >Continue Shopping</button>
  </form>

<?php else: ?>
  <h2>Payment Details</h2>
  <form method="POST" action="">
    <label>Cardholder Name</label>
    <input type="text" name="cardhold" placeholder="John Doe" required>

    <label>Card Number</label>
    <input type="text" name="cardno" maxlength="19" placeholder="1234 5678 9012 3456" required>

    <label>Expiry Date</label>
    <input type="text" id="expiry" placeholder="MM/YY" maxlength="5" required>

    <label>CVV</label>
    <input type="password" name="cvv" maxlength="4" placeholder="123" required>

    <button type="submit" name="PAY" class="payment-btn">Pay Now</button>
  </form>
<?php endif; ?>
</div>

<script>
  const expiry = document.getElementById('expiry');
  if (expiry) {
    expiry.addEventListener('input', () => {
      let value = expiry.value.replace(/\D/g, '');
      if (value.length > 2) value = value.substring(0,2) + '/' + value.substring(2,4);
      expiry.value = value;
    });
  }
</script>
</body>
</html>
