<?php

session_start();

// user must be logged in as admin
if(isset($_SESSION["user"])){
    if(($_SESSION["user"])=="" or $_SESSION['usertype']!='a'){
        header("location: ../login.php");
        exit;
    }
} else {
    header("location: ../login.php");
    exit;
}

include("../connection.php");

if($_POST){

    $id = $_POST['id00'];
    $oldemail = $_POST['oldemail'];

    $name = $_POST['name'];
    $nic = $_POST['nic'];
    $spec = $_POST['spec'];
    $email = $_POST['email'];
    $tele = $_POST['Tele'];
    $qualification = $_POST['qualification'];    // ⭐ NEW FIELD
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];

    // default error
    $error = '3';

    // password mismatch
    if($password != $cpassword){
        $error = '2';
        header("location: doctors.php?action=edit&error=".$error."&id=".$id);
        exit;
    }

    // if email was changed, check for conflict in webuser table
    if($email != $oldemail){
        $check = $database->query("SELECT * FROM webuser WHERE email='$email';");
        if($check->num_rows == 1){
            // email already used
            $error = '1';
            header("location: doctors.php?action=edit&error=".$error."&id=".$id);
            exit;
        }
    }

    // update doctor table including qualification
    $sql1 = "
        UPDATE doctor SET 
            docemail='$email',
            docname='$name',
            docpassword='$password',
            docnic='$nic',
            doctel='$tele',
            specialties=$spec,
            qualification='$qualification'
        WHERE docid=$id;
    ";
    $database->query($sql1);

    // update webuser email if changed
    if($email != $oldemail){
        $sql2 = "UPDATE webuser SET email='$email' WHERE email='$oldemail';";
        $database->query($sql2);
    }

    $error = '4'; // success

} else {
    $error = '3';
}

// redirect back to popup
header("location: doctors.php?action=edit&error=".$error."&id=".$id);
exit;

?>
