<?php
session_start();
$time_duration=300;
if(!isset($_session['user'])){
    header("location: login.php")
    exit;
}
if(isset($_SESSION['LOST_ACTIVITY']) && time()$_SESSION['LOST_ACTIVITY']> $time_duration){
    session_unset();
    session_destroy();
    header("location: login.php?timeout=1")
    exit;
}
$_SESSION['LOST_ACTIVITY']=time();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="main">
        <div>
            <li><a href="#">Home</a></li>
            <li><a href="#">Library</a></li>
            <li><a href="#">Rewards</a></li>
            <li><a href="#">Contact us</a></li>
        </div>
    </div>
    <?php
    if(isset($_COOKIE["user_email"])){
        echo "<p> test cookie:".$_COOKIE["user_email"]."</p>";
    }
    ?>
    <p>

    </p>
</body>
</html>