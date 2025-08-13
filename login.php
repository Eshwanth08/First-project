<?php

session_start();
include 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name'] ?? '');
    $email = (trim($_POST['mail'] ?? ''));
    $password = (trim($_POST['password'] ?? ''));
    $phone_number = (trim($_POST['phone_number'] ?? '')); 

$sql="SELECT * FROM login WHERE email='$email' AND password='$password'";
$result = $conn->query($sql);

if($result->num_rows>0){
    $_SESSION['user']=$email;
    $_SESSION['LAST_ACTIVITY']=time();

    if(isset($_POST['remember'])){
        setcookie("user_email",$email,time()+(86400*30),"/");
    }
    header("location: dashboard.php");
   }

   else{
    echo "OUTPUT VANTHUDUCHU!!!";
   }
}
?>