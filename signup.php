<?php
// ✅ Start PHP before any HTML
session_start();

$_SESSION["user"] = "";
$_SESSION["usertype"] = "";

// Set timezone
date_default_timezone_set('Asia/Kolkata');
$date = date('Y-m-d');
$_SESSION["date"] = $date;

if ($_POST) {
    // Store personal details in session
    $_SESSION["personal"] = array(
        'fname' => $_POST['fname'],
        'lname' => $_POST['lname'],
        'address' => $_POST['address'],
        'nic' => $_POST['nic'],
        'dob' => $_POST['dob']
    );

    header("Location: create-account.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css">    
    <link rel="stylesheet" href="css/main.css">    
    <link rel="stylesheet" href="css/login.css"> 
    <link rel="stylesheet" href="css/signup.css"> 
    <title>Sign Up</title>

    <style>
        /* ✅ Background image (same as login page) */
        body {
            background-image: url('img/bg-login.jpg'); /* Change path if needed */
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            color: #333;
        }

        /* Optional dark overlay for cinematic look */
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4); /* darker overlay */
            z-index: -1;
        }

        .container {
            background-color: rgba(255, 255, 255, 0.9);
            width: 55%;
            margin: 6% auto;
            padding: 2.5%;
            border-radius: 12px;
            box-shadow: 0px 5px 12px rgba(0, 0, 0, 0.25);
        }

        .signup-form-grid input[type="text"],
        .signup-form-grid input[type="date"] {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            margin-bottom: 10px;
        }

        .header-text {
            color: #333;
            font-weight: 700;
        }

        .sub-text {
            color: #555;
        }

        .login-btn {
            background-color: #007bff;
            color: black;
            font-weight: bold;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
        }

        .login-btn:hover {
            background-color: #655eecff;
        }

        .button-group {
            display: flex;
            justify-content: space-between;
        }

        .reset-btn {
            background-color: #e0e0e0;
            color: #333;
        }

        .reset-btn:hover {
            background-color: #ccc;
        }

        .login-link-container {
            margin-top: 15px;
            text-align: center;
        }

        .non-style-link {
            color: #007bff;
            text-decoration: none;
            font-weight: bold;
        }

        .non-style-link:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="form-container sign-up-form">
            <form action="" method="POST" class="signup-form-grid">
                <h1 class="header-text">Let's Get Started</h1>
                <p class="sub-text">Add your personal details to continue</p>
                
                <label for="name" class="form-label">Name:</label>
                <div class="input-group">
                    <input type="text" name="fname" placeholder="First Name" required>
                    <input type="text" name="lname" placeholder="Last Name" required>
                </div>

                <label for="address" class="form-label">Address:</label>
                <input type="text" name="address" placeholder="Address" required>

                <label for="nic" class="form-label">NIC:</label>
                <input type="text" name="nic" placeholder="NIC Number" required>

                <label for="dob" class="form-label">Date of Birth:</label>
                <input type="date" name="dob" required>
                
                <div class="button-group">
                    <input type="reset" value="Reset" class="login-btn btn-primary-soft btn reset-btn">
                    <input type="submit" value="Next" class="login-btn btn-primary btn next-btn">
                </div>

                <div class="login-link-container">
                    <label for="" class="sub-text">Already have an account?</label>
                    <a href="login.php" class="non-style-link">Login</a>
                </div>
            </form>
        </div>

        <div class="toggle-container">
            <div class="toggle">
                <div class="toggle-panel toggle-left"> 
                    <h1 class="header-text" style="color: #fff;">Welcome Back !</h1>
                    <p>Login with your existing account to continue using our services.</p>
                    <a href="login.php" style="width: auto;"> 
                        <button class="hidden">Sign In</button>
                    </a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
