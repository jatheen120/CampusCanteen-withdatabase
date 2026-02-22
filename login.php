
<?php

// session_start();

$message = "";
$connection = pg_connect("host=localhost dbname=webapp1 user=postgres password=moulicm200607");
if(isset($_POST['submit'])){
    $Fname = ($_POST['Fname']);
    $Email = ($_POST['Email']);
    $Pass = ($_POST['Password']);

    if($Fname && $Email && $Pass){
        $prep = pg_prepare($connection, "insert_user", "
            INSERT INTO \"Users\" (\"FullName\", \"Email\", \"Password\") 
            VALUES ($1, $2, $3)
        ");
        $insert = pg_execute($connection,"insert_user",array($Fname,$Email,$Pass));
       
    }



}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Canteen Signup</title>
    <style>
               * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: 'Poppins', sans-serif; background:#f2f2f2; }

        /* Top nav */
        .top-bar {
            display:flex; justify-content:flex-end; background:#3498db; padding:12px 20px;
        }

        .top-bar a {
            color:white; text-decoration:none; margin-left:20px; font-weight:bold; font-size:16px;
        }

        .top-bar a.active {
            text-decoration:underline;
        }

        /* Center container */
        .container {
            display:flex; justify-content:center; align-items:center; height:90vh;
        }

        /* Form box */
        .form-box {
            background:white; padding:40px; border-radius:12px; width:400px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }

        h2 {
            text-align:center; margin-bottom:20px; color:#333;
        }

        /* Inputs */
        .input-field {
            width:100%; padding:12px; margin:12px 0;
            border:1px solid #ccc; border-radius:8px; font-size:16px;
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

        /* Responsive */
        @media (max-width:450px){
            .form-box{ width:90%; padding:20px; }
        }

    </style>
</head>
<body>

<div class="top-bar">
        <a href="login1.php">Login</a>
        <a href="login.php" class="active">Sign Up</a>
    </div>


    <div class="signup-container">
        <h2>Sign Up</h2>
        <?php if($message) echo "<div class='message'>{$message}</div>"; ?>
        <form id="signup-form" method="post" action="">
            <input type="text" id="signup-name" name="Fname" class="input-field" placeholder="Full Name" required>
            <div class="error" id="signup-name-error"></div>

            <input type="email" id="signup-email" name="Email" class="input-field" placeholder="Email" required>
            <div class="error" id="signup-email-error"></div>

            <input type="password" id="signup-password" name="Password" class="input-field" placeholder="Password" required>
            <div class="password-strength" id="strength-bar"></div>
            <span class="strength-text" id="strength-text">Password strength</span>
            <div class="error" id="signup-password-error"></div>

            <input type="password" id="signup-confirm" class="input-field" placeholder="Confirm Password" required>
            <div class="error" id="signup-confirm-error"></div>

            <label><input type="checkbox" id="terms"> I agree to the Terms & Conditions</label>

            <button type="submit" name="submit" class="submit-btn">Sign Up</button>
        </form>
    </div>

    <script>
        const passwordInput = document.getElementById("signup-password");
        const strengthBar = document.getElementById("strength-bar");
        const strengthText = document.getElementById("strength-text");

        passwordInput.addEventListener("input", function() {
            const val = passwordInput.value;
            let strength = 0;
            if(val.length > 5) strength++;
            if(val.match(/[a-z]/) && val.match(/[A-Z]/)) strength++;
            if(val.match(/\d/)) strength++;
            if(val.match(/[^a-zA-Z0-9]/)) strength++;

            switch(strength){
                case 0: case 1:
                    strengthBar.style.width = "25%"; strengthBar.style.background = "#e74c3c"; strengthText.textContent = "Weak"; break;
                case 2: case 3:
                    strengthBar.style.width = "50%"; strengthBar.style.background = "#f39c12"; strengthText.textContent = "Medium"; break;
                case 4:
                    strengthBar.style.width = "100%"; strengthBar.style.background = "#2ecc71"; strengthText.textContent = "Strong"; break;
            }
        });

        document.getElementById("signup-form").addEventListener("submit", function(e){
            let isValid = true;
            const name = document.getElementById("signup-name");
            const email = document.getElementById("signup-email");
            const password = document.getElementById("signup-password");
            const confirm = document.getElementById("signup-confirm");
            const terms = document.getElementById("terms");

            document.getElementById("signup-name-error").textContent = "";
            document.getElementById("signup-email-error").textContent = "";
            document.getElementById("signup-password-error").textContent = "";
            document.getElementById("signup-confirm-error").textContent = "";

            if(!name.value.trim()){ document.getElementById("signup-name-error").textContent = "Name required"; isValid=false; }
            if(!email.value.trim()){ document.getElementById("signup-email-error").textContent = "Email required"; isValid=false; }
            else if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)){ document.getElementById("signup-email-error").textContent = "Invalid email"; isValid=false; }
            if(!password.value.trim()){ document.getElementById("signup-password-error").textContent = "Password required"; isValid=false; }
            if(password.value !== confirm.value){ document.getElementById("signup-confirm-error").textContent = "Passwords do not match"; isValid=false; }
            if(!terms.checked){ alert("Agree to Terms"); isValid=false; }

            if(!isValid) e.preventDefault();
        });
    </script>
</body>
</html>
