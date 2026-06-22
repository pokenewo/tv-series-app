<?php
require __DIR__."/../config.php" ;

session_start();
require $GLOBALS['PHP_DIR']."cls/Autoloader.php" ;
Autoloader::register();

use victusBo\Logger ;
use victusBo\Template;

$logger = new Logger();

$user =null;
$pwd = null;

if(isset($_POST['username']) and isset($_POST['password'])){
    $user = $_POST['username'] ;
    $pwd = $_POST['password'] ;
    $response = $logger->log(trim($user), trim($pwd)) ;
    if ($response['granted']){
        $_SESSION['nickname'] = $response['nick'] ;
        header("Location: "."../pages/home.php") ;
        exit() ;
    }
}

ob_start() ;

if(!isset($response)){
    $logger->generateLoginForm("",$user) ;
}elseif (!$response['granted']){
    $logger->generateLoginForm("",$user, $response['error']);
}

$code = ob_get_clean() ;
Template::generateHTML($code) ;

?>

<script>
    let error = document.getElementById("error-conn");
    if(error.innerText != ""){
        error.style.opacity = 1;
    }
</script>