<?php require_once __DIR__."/../config.php" ;

session_start() ;

require $GLOBALS['PHP_DIR']."cls/Autoloader.php" ;
Autoloader::register();

use victusBo\saison\ActeurDB;

$acteur = new ActeurDB();

if(isset($_GET['idact'])){
    $id_act = $_GET['idact'];
}

try{
    $acteur->deleteAct_Saison($id_act);
    $acteur->deleteActeur($id_act);
    header("Location: ../pages/home.php") ;
}catch(\Exception $exception){
    die('ERROR : ' . $exception->getMessage());
}