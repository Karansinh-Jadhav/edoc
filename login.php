<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<?php
// ✅ Start PHP code before any HTML
session_start();

// Unset session variables
$_SESSION["user"] = "";
$_SESSION["usertype"] = "";

// Set timezone
date_default_timezone_set('Asia/Kolkata');
$date = date('Y-m-d');
$_SESSION["date"] = $date;

// Import database
include("connection.php");

if ($_POST) {
    $email = $_POST['useremail'];
    $password = $_POST['userpassword'];

    $error = '<label for="promter" class="form-label"></label>';

    $result = $database->query("SELECT * FROM webuser WHERE email='$email'");

    if ($result->num_rows == 1) {
        $utype = $result->fetch_assoc()['usertype'];

        if ($utype == 'p') {
            $checker = $database->query("SELECT * FROM patient WHERE pemail='$email' AND ppassword='$password'");
            if ($checker->num_rows == 1) {
                $_SESSION['user'] = $email;
                $_SESSION['usertype'] = 'p';
                header('Location: patient/index.php');
                exit();
            } else {
                $error = '<label for="promter" class="form-label" style="color:red;text-align:center;">Invalid email or password</label>';
            }
        } elseif ($utype == 'a') {
            $checker = $database->query("SELECT * FROM admin WHERE aemail='$email' AND apassword='$password'");
            if ($checker->num_rows == 1) {
                $_SESSION['user'] = $email;
                $_SESSION['usertype'] = 'a';
                header('Location: admin/index.php');
                exit();
            } else {
                $error = '<label for="promter" class="form-label" style="color:red;text-align:center;">Invalid email or password</label>';
            }
        } elseif ($utype == 'd') {
            $checker = $database->query("SELECT * FROM doctor WHERE docemail='$email' AND docpassword='$password'");
            if ($checker->num_rows == 1) {
                $_SESSION['user'] = $email;
                $_SESSION['usertype'] = 'd';
                header('Location: doctor/index.php');
                exit();
            } else {
                $error = '<label for="promter" class="form-label" style="color:red;text-align:center;">Invalid email or password</label>';
            }
        }
    } else {
        $error = '<label for="promter" class="form-label" style="color:red;text-align:center;">No account found for this email</label>';
    }
} else {
    $error = '<label for="promter" class="form-label">&nbsp;</label>';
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
    <title>Login</title>

    <style>
        /* ✅ Background image style */
        body {
            background-image: url('img/bg-login.jpg'); /* change to your image path */
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            font-family: 'Poppins', sans-serif;
            margin: 0;
        }

        .container {
            background-color: rgba(255, 255, 255, 0.9);
            width: 50%;
            margin: 8% auto;
            padding: 2%;
            border-radius: 10px;
            box-shadow: 0px 5px 10px rgba(0,0,0,0.2);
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

        .form-label {
            font-weight: 500;
            margin-top: 10px;
            display: block;
        }

        .error-message {
            color: red;
            text-align: center;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="form-container sign-in">
        <form action="" method="POST">
            <h1 class="header-text">Welcome Back !</h1>
            <p class="sub-text">Login with your details to continue</p>

            <label for="useremail" class="form-label">Email:</label>
            <input type="email" name="useremail" placeholder="Email Address" required>

            <label for="userpassword" class="form-label">Password:</label>
            <input type="password" name="userpassword" placeholder="Password" required>

            <?php echo $error; ?>

            <a href="#" class="non-style-link">Forgot Your Password?</a> 
            <input type="submit" value="Login" class="login-btn">
        </form>
    </div>

    <div class="toggle-container">
        <div class="toggle">
            <div class="toggle-panel toggle-right">
                <h1 class="header-text" style="color: #fff;">Hello, Sir/Ma'am !</h1>
                <p>Register with your personal details to use all site features</p>
                <a href="signup.php" style="width: auto;"> 
                    <button class="hidden">Sign Up</button>
                </a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
