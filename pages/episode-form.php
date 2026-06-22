<?php require_once __DIR__."/../config.php" ;

session_start() ;

require $GLOBALS['PHP_DIR']."cls/Autoloader.php" ;
Autoloader::register();

use victusBo\Template;
use victusBo\episode\EpisodeForm;

$form = new EpisodeForm();

if(isset($_GET)){
    $id_saison = $_GET['idsaison'];
}

ob_start(); ?>

<?php

if(empty($_POST)){
    $form->generateForm();
}
else{
    try{
        $titre_epi = $_POST['titre_epi'];
        if(strlen($titre_epi) > 24){
            header("Location: ../pages/home.php");        
            exit();
        }


        $form->createEpisode($_POST['titre_epi'], $_POST['synopsis'], $_POST['duree'] , $id_saison);
        header("Location: /projet/projet/PHP/Projet_SAE/Front/pages/info-saison.php?idsaison=" . $id_saison) ;
    }catch(\Exception $exception){
        die("ERROR :" .$exception->getMessage());
    }
}



?>

<?php $content = ob_get_clean();
Template::generateHTML($content);