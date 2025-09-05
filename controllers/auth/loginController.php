<?php

if($_SERVER['REQUEST_METHOD']=='POST'){
    $email=$_POST['email'];
    $password=$_POST['password'];
    $error=validateLogin($email,$password);
    if(!empty($error)){
        setMessege("danger",$error);
        header("location: index.php?page=login");
        exit;
    }
    if(loginUser($email,$password)){
        setMessege("success","User login successfully");
        header("location: index.php?page=home");
        exit;        
    }else{
        setMessege("danger","Invalid email or password");
        header("location: index.php?page=login");
        exit;        
    }
}