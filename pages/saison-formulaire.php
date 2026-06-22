<?php  require_once __DIR__."/../config.php" ;

session_start() ;

require $GLOBALS['PHP_DIR']."cls/Autoloader.php" ;
Autoloader::register();

use victusBo\Template;
use victusBo\saison\SaisonForm;

$form_sais = new SaisonForm();

$id_serie = $_GET['idserie'];


ob_start(); ?>


<?php

    if(empty($_POST)){
        $form_sais->getForm();
    }else{
        $imgFile = isset($_FILES['img_file_saison']) ? $_FILES['img_file_saison'] : null ;
        $form_sais->createSaison($_POST['titre_saison'], $_POST['numero_saison'], $imgFile , $id_serie);
        header("Location: ../pages/info-series.php?id_serie=" . $id_serie) ;
    }

?>


<?php $content = ob_get_clean();



// if(!isset($img_fils_saison)){
//     try{
//         //$form_sais->createSaison($titre_saison,$numero_saison,$img_fils_saison,$id_serie);
//         header("Location: /projet/projet/PHP/Projet_SAE/Front/pages/home.php") ;
//     }catch(\Exception $exception){
//         die("ERROR : " . $exception->getMessage());
//     }
// }




Template::generateHTML($content);