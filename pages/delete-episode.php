<?php require_once __DIR__."/../config.php" ;

session_start() ;

require $GLOBALS['PHP_DIR']."cls/Autoloader.php" ;
Autoloader::register();

use victusBo\episode\EpisodeDB;

$epi = new EpisodeDB();

if(isset($_GET)){
    $id_epi = $_GET['idepi'];
    $id_saison = $_GET['idsaison'];
}

try{
    $epi->deleteEpi_real($id_epi);
    $epi->deleteEpisode($id_epi);
    header("Location: ../pages/info-saison.php?idsaison=" . $id_saison) ;
}catch(\Exception $exception){
    die("ERROR :" . $exception->getMessage());
}