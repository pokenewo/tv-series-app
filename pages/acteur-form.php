<?php require_once __DIR__."/../config.php" ;

session_start() ;

require $GLOBALS['PHP_DIR']."cls/Autoloader.php" ;
Autoloader::register();

use victusBo\Template;
use victusBo\saison\ActeurForm;

$form = new ActeurForm();

if(isset($_GET)){
$id_act = $_GET["idacteur"];
}

ob_start();

if(empty($_POST)){
    $form->generateForm();

}else{
    try{
        $imgFile = isset($_FILES['img_file_act']) ? $_FILES['img_file_act'] : null ;
        $form->createAct($_POST['nom_act'],$imgFile,$id_act);
        header("Location: /projet/projet/PHP/Projet_SAE/Front/pages/home.php") ;
    }catch(\Exception $exception){
        die('ERROR :' . $exception->getMessage());
    }
}

$content = ob_get_clean();
Template::generateHTML($content);
