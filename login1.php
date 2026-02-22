
<?php

session_start();

$_SESSION['Cart']= [];

$connection = pg_connect("host=localhost dbname=webapp1 user=postgres password=moulicm200607");

if(isset($_POST['submit'])){

    $email = $_POST['Email'];
    $pass = $_POST['Password'];

    $query = pg_query_params($connection,"Select * from \"Users\" where 
        \"Email\" = $1",array($email));




if($row = pg_fetch_assoc($query)) {
    
  
       if($email==$row['Email'] ){
            if($pass==$row['Password']){
                
                $_SESSION['Email'] = $email;
                $_SESSION['Password'] = $pass;

                 $query1 = pg_query_params($connection,"Select * from \"Users\" where 
        \"Email\" = $1",array($email));

                    $row1 = pg_fetch_assoc($query1);
                    $_SESSION['FullName'] = $row1['FullName'];

                header("Location:mainpage1.php");
                exit;
            }
        else{
            header("Location: login1.php?error=wrongpassword&email=" . urlencode($email) . "&pass=" . urlencode($pass));
        }
       }
       else{
             header("Location: login1.php?error=wrongpassword");
            exit;
       }
    
}



}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Canteen - Login</title>
    <style>
        /* Reset & font */
      /* Reset & font */
* { margin:0; padding:0; box-sizing:border-box; }
body { 
    font-family:'Poppins', sans-serif; 
    background: url("Photos/Hotel.jpg") no-repeat center center fixed; 
    background-size: cover; 
}

/* Container */
.container {
    display:flex; justify-content:center; align-items:center; height:90vh;
}

/* Form box */
.form-box {
    background: rgba(255, 255, 255, 0.75);   /* softer transparency */
  backdrop-filter: blur(12px) saturate(150%); /* smooth blur + color pop */
  -webkit-backdrop-filter: blur(12px) saturate(150%); /* Safari support */

  padding: 2.5rem;                         /* generous spacing */
  border-radius: 16px;                     /* smoother corners */
  border: 1px solid rgba(255, 255, 255, 0.4); /* subtle glass border */
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15); /* softer depth */
  width: 400px;
  max-width: 90%;                          /* responsive fallback */
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.form-box:hover {
  transform: translateY(-4px);             /* elegant hover lift */
  box-shadow: 0 12px 40px rgba(0, 0, 0, 0.25);
}

        /* Top bar */
        .top-bar {
            display:flex; justify-content:flex-end; background:none; padding:12px 20px;
        }

        .top-bar a {
            color:white; text-decoration:none; margin-left:20px; font-weight:bold; font-size:16px;
        }

        .top-bar a.active { text-decoration:underline; }

        /* Container */
       
        h2 { text-align:center; margin-bottom:20px; color:#333; }

        /* Input fields */
        .input-field {
            width:100%; padding:12px; margin:12px 0; border:1px solid #ccc; border-radius:8px; font-size:16px;
        }

        /* Submit button */
        .submit-btn {
            width:100%; padding:12px; background:#3498db; border:none;
            color:white; font-weight:bold; border-radius:8px; cursor:pointer;
            font-size:16px; margin-top:10px;
        }

        .submit-btn:hover { background:#2980b9; }

        /* Error message */
        .error { color:red; font-size:0.85em; margin-top:-8px; }

        @media (max-width:450px){
            .form-box { width:90%; padding:20px; }
        }
    </style>
</head>
<body>

    <!-- Top bar -->
    <div class="top-bar">
        <a href="login1.php" class="active">Login</a>
        <a href="login.php">Sign Up</a>
    </div>

    <!-- Login form -->
    <div class="container">
        <div class="form-box">
            <h2>Login to Your Account</h2>
            <form id="login-form" method="post" action="login1.php">
                <input type="email" name="Email" class="input-field" placeholder="Email" required>
                <div class="error" id="login-email-error"></div>

                <input type="password" name="Password" class="input-field" placeholder="Password" required>
                <div class="error" id="login-password-error"></div>

                <button type="submit" name="submit" class="submit-btn">Login</button>
            </form>
        </div>
    </div>

    <script>
        // Simple JS validation
        const form = document.getElementById("login-form");
        form.addEventListener("submit", function(e){
            let isValid = true;
            const email = this.Email;
            const password = this.Password;

            document.getElementById("login-email-error").textContent = "";
            document.getElementById("login-password-error").textContent = "";

            if(!email.value.trim()){ 
                document.getElementById("login-email-error").textContent="Email required"; isValid=false;
            } else if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)){
                document.getElementById("login-email-error").textContent="Invalid email"; isValid=false;
            }

            if(!password.value.trim()){ 
                document.getElementById("login-password-error").textContent="Password required"; isValid=false;
            }

            if(!isValid) e.preventDefault();
        });
    </script>

</body>
</html>
