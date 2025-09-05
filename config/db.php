<?php

try{
    $conn=mysqli_connect("localhost","root","","blog_app");
    if(!$conn){
        header("location: ./views/maintanence.php");
        exit;
    }
}catch(\Throwable $th){
        header("location: ./views/maintanence.php");
        exit;
}

