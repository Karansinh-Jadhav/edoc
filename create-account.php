<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css"> 
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/login.css"> <link rel="stylesheet" href="css/signup.css"> <title>Create Account</title>
    <style>
        .container{
            animation: transitionIn-X 0.5s;
        }
    </style>
</head>
<body>
<?php

//learn from w3schools.com
//Unset all the server side variables

session_start();

// Ensure personal data is available from the first signup step
if (!isset($_SESSION['personal'])) {
    // If personal data is missing, redirect back to step 1
    header('Location: signup.php');
    exit();
}

$_SESSION["user"]="";
$_SESSION["usertype"]="";

// Set the new timezone
date_default_timezone_set('Asia/Kolkata');
$date = date('Y-m-d');

$_SESSION["date"]=$date;


//import database
include("connection.php");


$error='<label for="promter" class="form-label">&nbsp;</label>';

if($_POST){

    // Get personal data from session
    $fname=$_SESSION['personal']['fname'];
    $lname=$_SESSION['personal']['lname'];
    $name=$fname." ".$lname;
    $address=$_SESSION['personal']['address'];
    $nic=$_SESSION['personal']['nic'];
    $dob=$_SESSION['personal']['dob'];
    
    // Get account data from POST
    $email=$_POST['newemail'];
    $tele=$_POST['tele'];
    $newpassword=$_POST['newpassword'];
    $cpassword=$_POST['cpassword'];
    
    if ($newpassword==$cpassword){
        $sqlmain= "select * from webuser where email=?;";
        $stmt = $database->prepare($sqlmain);
        $stmt->bind_param("s",$email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if($result->num_rows==1){
            $error='<label for="promter" class="form-label error-message" style="text-align:center;">Already have an account for this Email address.</label>';
        }else{
            
            // Insert into patient table
            $database->query("insert into patient(pemail,pname,ppassword, paddress, pnic,pdob,ptel) values('$email','$name','$newpassword','$address','$nic','$dob','$tele');");
            
            // Insert into webuser table as patient (p)
            $database->query("insert into webuser values('$email','p')");

            
            $_SESSION["user"]=$email;
            $_SESSION["usertype"]="p";
            $_SESSION["username"]=$fname;

            // Redirect to patient dashboard
            header('Location: patient/index.php');
            exit();
        }
        
    }else{
        $error='<label for="promter" class="form-label error-message" style="text-align:center;">Password Confirmation Error! Reconfirm Password.</label>';
    }

    
} else {
    // Initial state (or GET request without POST data)
    $error='<label for="promter" class="form-label">&nbsp;</label>';
}

?>


    <div class="container">
        
        <div class="form-container sign-up-form"> 
            
            <form action="" method="POST" class="signup-form-grid">
                
                <p class="header-text">Create Your Account</p>
                <p class="sub-text">Finish your registration by setting up your login details.</p>
                
                <label for="newemail" class="form-label">Email: </label>
                <input type="email" name="newemail" class="input-text" placeholder="Email Address" required>

                <label for="tele" class="form-label">Mobile Number: </label>
                <input type="tel" name="tele" class="input-text" placeholder="ex: 0712345678" pattern="[0]{1}[0-9]{9}" required>
                
                <label for="newpassword" class="form-label">Create New Password: </label>
                <input type="password" name="newpassword" class="input-text" placeholder="New Password" required>

                <label for="cpassword" class="form-label">Confirm Password: </label>
                <input type="password" name="cpassword" class="input-text" placeholder="Confirm Password" required>

                <?php 
                if (!empty(strip_tags($error)) && strip_tags($error) !== '&nbsp;') { 
                    echo $error;
                } else { 
                    echo '<p style="height: 14px; margin: 0;"></p>'; 
                } 
                ?>
                
                <div class="button-group">
                    <input type="reset" value="Reset" class="login-btn btn-primary-soft btn reset-btn">
                    <input type="submit" value="Sign Up" class="login-btn btn-primary btn next-btn">
                </div>

                <div class="login-link-container">
                    <label for="" class="sub-text" style="font-weight: 280;">Already have an account&#63;</label>
                    <a href="login.php" class="hover-link1 non-style-link">Login</a>
                </div>
            </form>
        </div>


        <div class="toggle-container">
            <div class="toggle">
                <div class="toggle-panel toggle-left"> 
                    <h1 class="header-text" style="color: #fff;">Almost There!</h1>
                    <p>Just a few more details to secure your patient account.</p>
                    <a href="signup.php" style="width: auto;"> 
                        <button class="hidden">Go Back</button>
                    </a>
                </div>
            </div>
        </div>
        
    </div>
</body>
</html>