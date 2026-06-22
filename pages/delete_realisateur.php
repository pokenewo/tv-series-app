<?php require_once __DIR__."/../config.php" ;

session_start() ;

require $GLOBALS['PHP_DIR']."cls/Autoloader.php" ;
Autoloader::register();

use victusBo\episode\RealDB;

if(isset($_GET['idreal'])){
    $id_real = $_GET['idreal'];
}

$real = new RealDB();

try{    
    $real->deleteEpiReal($id_real);
    $real->deleteRealisateur($id_real);
    header("Location: ../pages/home.php") ;
}catch(\Exception $exception){
    die("ERROR : " . $exception->getMessage());
}

