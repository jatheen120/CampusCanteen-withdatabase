<?php

$connection = pg_connect("host=localhost dbname=webapp1 user=postgres password=moulicm200607");
session_start();
$total = 0;

if ( isset($_SESSION['Cart']) && count($_SESSION['Cart']) > 0) {
    $email = $_SESSION['Email'];
    $user = pg_query_params($connection, "SELECT * FROM \"Users\" WHERE \"Email\" = $1", [$email]);
    $userid = pg_fetch_assoc($user);

    // Get latest cart or create one
    $cart = pg_query_params($connection, "SELECT * FROM \"Cart\" WHERE \"UserID\" = $1 ORDER BY \"CartID\" DESC LIMIT 1", [$userid['UserID']]);
    $cartid = pg_fetch_assoc($cart);

    if (!$cartid) {
        $result = pg_query_params($connection, "INSERT INTO \"Cart\"(\"UserID\") VALUES($1) RETURNING \"CartID\"", [$userid['UserID']]);
        $cartid = pg_fetch_assoc($result);
    }

    // Prepare insert for CartItems
    pg_prepare($connection, "cart_insert",
        "INSERT INTO \"CartItems\" (\"CartID\", \"ItemID\", \"Quantity\")
         VALUES ($1, $2, $3)
         ON CONFLICT (\"CartID\", \"ItemID\")
         DO UPDATE SET \"Quantity\" = \"CartItems\".\"Quantity\" + EXCLUDED.\"Quantity\""
    );

    foreach ($_SESSION['Cart'] as $item) {
        pg_execute($connection, "cart_insert", [
            $cartid['CartID'],
            $item['ItemID'],
            $item['quant']
        ]);
    }

    // Clear session cart after DB save
    unset($_SESSION['Cart']);
    $_SESSION['Cart'] = [];
}


// if(isset($_SESSION['Cart'])  && count($_SESSION['Cart']) > 0){
//    $total = 0;

//   $email=$_SESSION['Email'];
//      $user=pg_query_params($connection,"Select * from \"Users\" where \"Email\" =$1",[$email]);
//   $userid=pg_fetch_assoc($user);

// $cart = pg_query_params($connection,"Select * from \"Cart\" where \"UserID\"=$1 order by \"UserID\" desc LIMIT 1",array($userid['UserID']));
//     $cartid = pg_fetch_assoc($cart);  
// $cartItems = pg_query_params($connection,
//     "SELECT ci.\"Quantity\", i.\"Price\"
//      FROM \"CartItems\" ci
//      JOIN \"Item\" i ON ci.\"ItemID\" = i.\"ItemID\"
//      WHERE ci.\"CartID\" = $1",
//     [$cartid['CartID']]
// );

// while ($row = pg_fetch_assoc($cartItems)) {
//     $total += floatval($row['Price']) * intval($row['Quantity']);
// }


   
//     $rows = pg_query_params($connection,"Select * from \"Users\" where \"Email\" = $1 ",array($_SESSION['Email']));
//     $row  = pg_fetch_assoc($rows);

//     $rows1 = pg_query_params($connection,"Select * from \"Cart\"  WHERE \"UserID\" = $1 ORDER BY \"CartID\" DESC LIMIT 1",[$row['UserID']]);
//     $row1  = pg_fetch_assoc($rows1);

   
//     if (!$row1) {
//         $result = pg_query_params(
//             $connection,
//             "INSERT INTO \"Cart\"(\"UserID\") VALUES($1) RETURNING \"CartID\"",
//             [$row['UserID']]
//         );
//         $row1 = pg_fetch_assoc($result);
//     }

   
//     pg_prepare($connection, "cart_insert", 
//         "INSERT INTO \"CartItems\" ( \"CartID\",\"ItemID\", \"Quantity\") 
//          VALUES ($1, $2,$3)
//          ON CONFLICT (\"CartID\", \"ItemID\")
//          DO UPDATE SET \"Quantity\" = \"CartItems\".\"Quantity\" + EXCLUDED.\"Quantity\""
//     );

//     foreach ($_SESSION['Cart'] as $item) {
//         pg_execute($connection, "cart_insert", [
//             $row1['CartID'],
//             $item['ItemID'],
//             $item['quant']
//         ]);
//     }    
//     // unset($_SESSION['Cart']);
// }


$total = 0;

// ✅ Only calculate total — don’t insert into DB again
if(isset($_SESSION['Email'])) {
    $email = $_SESSION['Email'];
    $user = pg_query_params($connection, "SELECT * FROM \"Users\" WHERE \"Email\" = $1", [$email]);
    $userid = pg_fetch_assoc($user);

    // Get latest cart
    $cart = pg_query_params($connection, "SELECT * FROM \"Cart\" WHERE \"UserID\" = $1 ORDER BY \"CartID\" DESC LIMIT 1", [$userid['UserID']]);
    $cartid = pg_fetch_assoc($cart);

    if ($cartid) {
        $cartItems = pg_query_params($connection,
            "SELECT ci.\"Quantity\", i.\"Price\"
             FROM \"CartItems\" ci
             JOIN \"Item\" i ON ci.\"ItemID\" = i.\"ItemID\"
             WHERE ci.\"CartID\" = $1",
            [$cartid['CartID']]
        );

        while ($row = pg_fetch_assoc($cartItems)) {
            $total += floatval($row['Price']) * intval($row['Quantity']);
        }
    }
}




if (isset($_POST['checkout'])) {
    $email = $_SESSION['Email'];
    $user = pg_query_params($connection, "SELECT * FROM \"Users\" WHERE \"Email\" = $1", [$email]);
    $userid = pg_fetch_assoc($user);

    $cart = pg_query_params($connection, "SELECT * FROM \"Cart\" WHERE \"UserID\" = $1 ORDER BY \"CartID\" DESC LIMIT 1", [$userid['UserID']]);
    $cartRow = pg_fetch_assoc($cart);

    if ($cartRow) {
        $order = pg_query_params($connection, "INSERT INTO \"Order\" (\"UserID\") VALUES ($1) RETURNING \"OrderID\"", [$userid['UserID']]);
        $orderRow = pg_fetch_assoc($order);

        $cartItems = pg_query_params($connection,
            "SELECT ci.\"Quantity\", i.\"Price\"
             FROM \"CartItems\" ci
             JOIN \"Item\" i ON ci.\"ItemID\" = i.\"ItemID\"
             WHERE ci.\"CartID\" = $1",
            [$cartRow['CartID']]
        );

        $total1 = 0;
        while ($row = pg_fetch_assoc($cartItems)) {
            $total1 += floatval($row['Price']) * intval($row['Quantity']);
        }
        $_SESSION['tot'] = $total1;

        pg_prepare($connection, "InsertionOrder",
            "INSERT INTO \"OrderCart\" (\"OrderID\", \"CartID\", \"Amount\") VALUES ($1,$2,$3)"
        );
        pg_execute($connection, "InsertionOrder", [$orderRow['OrderID'], $cartRow['CartID'], $total1]);

        unset($_SESSION['Cart']);
        $_SESSION['Cart'] = [];

        echo "<script>alert('Checkout successful!'); window.location.href='payment.php';</script>";
        exit;
    }
}







?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
   <link rel="stylesheet" href="cart.css">

  <style>
    body {
        font-family: Arial, sans-serif;
        padding: 20px;
    }

    h2 {
        margin-bottom: 20px;
    }
    .btn {
        display: inline-block;
        padding: 14px 30px;
        margin: 10px 10px 0 0; /* spacing between buttons */
        font-size: 16px;
        font-weight: bold;
        color: #fff;
        text-align: center;
        text-decoration: none;
        border: none;

        border-radius: 8px;
        cursor: pointer;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }

    .btn:hover {
        transform: translateY(-2px);
    }

    .checkout-btn {
        background-color: #00b3a4; /* teal */
    }

    .checkout-btn:hover {
        background-color: #008c7a;
    }

    .pay-btn {
        background-color: #0070ba; /* PayPal blue */
    }

    .pay-btn:hover {
        background-color: #005c99;
    }
</style>



</head>




<body>
    

<!-- Cart box root -->
<div class="cart-box" id="miniCart" aria-live="polite" aria-label="Mini shopping cart">
  <div class="cart-header">
    <div class="cart-title">Your Cart</div>
    <div class="cart-badge" id="cartCount"></div>
  </div>

  <!-- items container -->
  <div class="cart-items" id="cartItems" role="list">
    
    <?php
   $email=$_SESSION['Email'];
     $user=pg_query_params($connection,"Select * from \"Users\" where \"Email\" =$1",[$email]);
  $userid=pg_fetch_assoc($user);

$cart = pg_query_params($connection,"Select * from \"Cart\" where \"UserID\"=$1 ",array($userid['UserID']));
    $cartid = pg_fetch_assoc($cart);

    $cartItems = pg_query_params($connection, "Select * from \"CartItems\" where \"CartID\"=$1 ",array($cartid['CartID'])); 
    
    

while($row = pg_fetch_assoc($cartItems))
  { 

    $ItemNames = pg_query_params($connection,"Select * from \"Item\" where \"ItemID\" = $1"
    ,array($row['ItemID'])); 
    $rows1 = pg_fetch_assoc($ItemNames);
      echo '<div class="cart-item">';
          echo '<span class="item-name">' . htmlspecialchars($rows1["Name"]) . '</span>';
          echo '<span class="item-quantity">x' . (int)$row["Quantity"] . '</span>';
          echo '</div>';

  }   
    ?>

  </div>


  <div class="cart-footer" id="cartFooter">
    <div class="summary"><span>Subtotal: </span><span id="subtotal"><?php echo $total ?></span></div>
    <div class="total"><span>Total: </span><span id="totalAmount">$<?php echo $total ?></span></div>
     <form method = "POST" action="cart.php">
        
          <button class="checkout" name="checkout" id="checkoutBtn" type="submit" >Checkout</button>
         <button class="btn pay-btn"  type="button" onclick="redirectToPayment()">Pay Now</button> 
        </form> 

    
  </div>
</div>






</div>

    <script>
        function redirectToPayment() {
            // Replace this URL with your actual payment gateway URL
            window.location.href = 'payment.php';
        }
    </script>


</body>
</html>