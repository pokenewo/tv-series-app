<?php require_once __DIR__."/../config.php" ;

session_start() ;

require $GLOBALS['PHP_DIR']."cls/Autoloader.php" ;
Autoloader::register();

use victusBo\serie\SerieDB;

$serie = new SerieDB();

if(isset($_GET)){
    $id_serie = $_GET['idserie'];
    
}

try{
    $serie->deleteSerieComplet($id_serie);
    header("Location: ../pages/home.php") ;    
}catch(\Exception $exception){
    die("ERROR :" . $exception->getMessage());
}