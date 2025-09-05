<?php

if($_SERVER['REQUEST_METHOD']=='POST'){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    $confirm_password=$_POST['confirm_password'];
    $error=validateRegister($name,$email,$password,$confirm_password);
    if(!empty($error)){
        setMessege("danger",$error);
        header("location: index.php?page=register");
        exit;
    }
    if(registerUser($name,$email,$password)){
        setMessege("success","User register successfully");
        header("location: index.php?page=home");
        exit;        
    }else{
        setMessege("danger","User register failed");
        header("location: index.php?page=register");
        exit;        
    }
}