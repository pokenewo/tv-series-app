<?php require_once __DIR__."/../config.php" ;

session_start() ;

require $GLOBALS['PHP_DIR']."cls/Autoloader.php" ;
Autoloader::register();

use victusBo\Template;
use victusBo\episode\RealForm;

$form = new RealForm();

if(isset($_GET)){
    $id_real = $_GET['idreal'];
}

ob_start(); ?>

<?php

    if(empty($_POST)){
        $form->generateForm();
    }else{
        $imgFile = isset($_FILES['img_file_saison']) ? $_FILES['img_file_saison'] : null ;
        $nom = $_POST['nom_real'];
        if(strlen($nom) > 24){
            header("Location: ../pages/home.php");        
            exit();
        }
        $form->createReal($nom , $imgFile , $id_real);
        header("Location: /projet/projet/PHP/Projet_SAE/Front/pages/home.php") ;
    }

?>

<?php $content = ob_get_clean();
Template::generateHTML($content);