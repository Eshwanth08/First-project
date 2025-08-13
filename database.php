<?php
    $host="localhost";
    $dbname="abdul";
    $username="root";
    $password="";



    $conn=new mysqli($host,$username,$password,$dbname);

    if($conn->connect_error){
        die("connection" . $conn->connect_error);
    }

?>