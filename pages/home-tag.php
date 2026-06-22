<?php

require_once __DIR__."/../config.php" ;

session_start() ;

require $GLOBALS['PHP_DIR']."cls/Autoloader.php" ;
Autoloader::register();

use victusBo\Template;
use victusBo\serie\SerieDB;

$result = new SerieDB();
if(isset($_GET['idtag'])){
    $id_tag = $_GET['idtag'];
}
try{
    $series = $result->getAllSeriesOfTag($id_tag);
}catch(\Exception $exception){
    die("ERREUR " . $exception->getMessage());
}

ob_start(); ?>

    <div class="container-div-cart">
        <?php foreach($series as $ser):?>

            <?php echo $ser->getHTML() ?>

        <?php endforeach; ?>

    <?php   
        $content = ob_get_clean();
Template::generateHTML($content);

