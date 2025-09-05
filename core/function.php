<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function setMessege($type,$text){
    $_SESSION['messege']=[
        "type"=>$type,
        "messege"=>$text
    ];
}
function showMessege(){
    if(isset($_SESSION['messege'])){
        $type=$_SESSION['messege']['type'];
        $messege=$_SESSION['messege']['messege'];
        echo"<div class='alert alert-$type'> $messege</div>";
        unset($_SESSION['messege']);
    }
}
function registerUser($name,$email,$password){
    $conn=$GLOBALS['conn'];
    $hash_pass=password_hash($password,PASSWORD_DEFAULT);
    $sql="INSERT INTO users(`name`,`email`,`password`) VALUES ('$name','$email','$hash_pass')";
    try{
        $res=mysqli_query($conn,$sql);
        if($res){
            $_SESSION['user']=[
                "name"=>$name,
                "email"=>$email
            ];
            return true;
        }else{
            return false;
        }
    }catch(\Throwable $th){
            return false;
    }
}
function loginUser($email,$password){
    $conn=$GLOBALS['conn'];
    $sql="SELECT * FROM users where email='$email'";
    try{
        $res=mysqli_query($conn,$sql);
        if(mysqli_num_rows($res)==0){
            return false;
        }
        $user=mysqli_fetch_assoc($res);
        if(password_verify($password,trim($user['password']))){
               $_SESSION['user']=[
                "name"=>$user['name'],
                "email"=>$user['email']
            ];
            return true;
        }return false;
    }catch(\Throwable $th){
            return false;
    }
}