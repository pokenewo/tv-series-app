<?php
require_once __DIR__."/../config.php" ;

session_start();

require $GLOBALS['PHP_DIR']."cls/Autoloader.php" ;
Autoloader::register();

use victusBo\Template;
use victusBo\serie\SerieForm;

$sf = new SerieForm() ;


ob_start(); ?>


<?php

    if(empty($_POST)){
        $sf->generateForm() ;
    }else{
        $imgFile = isset($_FILES['image_file_serie']) ? $_FILES['image_file_serie'] : null ;
        $titre_serie = $_POST['titre_serie'];
        $long_titre = strlen($titre_serie);
        if($long_titre > 24){
            header("Location: ../pages/home.php");    
            exit();
        }

        $sf->createSerie($titre_serie, $_POST['synopsis_serie'], $imgFile,$_POST['nb_saison'],$_POST['tag1'],$_POST['tag2'],$_POST['tag3']);
    }
?>

    
<?php $content=ob_get_clean();
Template::generateHTML($content);


?>

