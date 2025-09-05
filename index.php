<?php
require_once("config/db.php");
require_once("./core/function.php");
require_once("./core/validation.php");
require_once("views/layout/header.php");

$page=isset($_GET['page'])?$_GET['page']:"home";

showMessege();
switch($page){
    case"/":
    case "home":
        include "./views/home.php";
        break;
    case "about-us":
        include "./views/about.php";
        break;
    case "contact":
        include "./views/contact.php";
        break;
    case "register":
        include "./views/auth/register.php";
        break;
    case "login":
        include "./views/auth/login.php";
        break;
        
    case "loginController":
        include "./controllers/auth/loginController.php";
        break;
    case "logout":
        include "./controllers/auth/logout_controller.php";
        break;
    case "sign-up":
        include "./controllers/auth/register_conrtoller.php";
        break;
    default :
        include "./views/404_Error.php";
}
















require_once("views/layout/footer.php");