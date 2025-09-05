<?php
function validateRequired($value,$filedName){
    return(empty($value))?"The $filedName is required":null;
}
function validateEmail($email){
    return filter_var($email,FILTER_VALIDATE_EMAIL)?null:"Invalid Email";
}
function uniqueEmail($email){
    $conn=$GLOBALS['conn'];
    $sql="SELECT email FROM users WHERE email='$email'";
    $res=mysqli_query($conn,$sql);
    if(!mysqli_num_rows($res)==0){
            return "This email is already token";
        }
}
function validatePassword($password){
    if(strlen($password)<6){
        return"Password must be greater than 6 numbers";
    };
    if(!preg_match("/[A-Z]/",$password)){
        return"Password must have Uppercase";
    };    
    if(!preg_match("/[a-z]/",$password)){
        return"Password must have Lowercase";
    };
    if(!preg_match("/[0-9]/",$password)){
        return"Password must have numbers";
    };
    return null;
}
function validateConfirmPassword($password,$confirm_password){
    if($password!==$confirm_password){
        return"Password & Confirm_password are not matched";
    }
    return null;
}

function validateRegister($name,$email,$password,$confirm_password){
    $userData=[
        "name"=>$name,
        "email"=>$email,
        "password"=>$password,
        "confirm_password"=>$confirm_password
    ];
    foreach($userData as $fieldName=>$value){
        if($error=validateRequired($value,$fieldName)){
            return $error;
        }
    }
    if($error=validateEmail($email)){
        return $error;
    }
    if($error=uniqueEmail($email)){
        return $error;
    }
    if($error=validatePassword($password)){
        return $error;
    }        
    if($error=validateConfirmPassword($password,$confirm_password)){
        return $error;
    }
}
function validateLogin($email,$password){
    $userData=[
        "email"=>$email,
        "password"=>$password
    ];
    foreach($userData as $fieldName=>$value){
        if($error=validateRequired($value,$fieldName)){
            return $error;
        }
    }
    if($error=validateEmail($email)){
        return $error;
    }
}