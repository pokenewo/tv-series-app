<?php require_once __DIR__."/../config.php" ;

session_start() ;

require $GLOBALS['PHP_DIR']."cls/Autoloader.php" ;
Autoloader::register();

use victusBo\saison\SaisonDB;

$saison = new SaisonDB();

if(isset($_GET)){
    $id_saison = $_GET['idsaison'];
    $id_serie = $_GET['idserie'];
}

try{
    $saison->deleteSaison($id_saison);
    header("Location: ../pages/info-series.php?id_serie=" . $id_serie) ;    
}catch(\Exception $exception){
    die("ERROR :" . $exception->getMessage());
}