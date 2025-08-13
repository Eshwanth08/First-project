<?php
    $host="localhost";
    $dbname="abdul";
    $username="root";
    $password="";


    $conn=new mysqli($host,$username,$password,$dbname);

    if($conn->connect_error){
        die("connection" . $conn->connect_error);
    }
    
    if($_SERVER["REQUEST_METHOD"]=="POST"){

        $name=trim($_POST['name']);
        $phone_number=trim($_POST['phone_number']);
        $email=trim($_POST['email']);
        $password=trim($_POST['password']);
        $stmt=$conn->prepare("INSERT INTO login(name,phone_number,email,password) VALUES (?,?,?,?)");
        $stmt->bind_param("siss",$name,$phone_number,$email,$password);

        if($stmt->execute()){
            echo "Success";
        }
        else{
            echo "Failed".$conn->error;
        }
        $stmt->close();
    }
    $conn->close();
?>