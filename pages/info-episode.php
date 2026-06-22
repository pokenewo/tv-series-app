<?php require_once __DIR__."/../config.php" ;

session_start() ;

require $GLOBALS['PHP_DIR']."cls/Autoloader.php" ;
Autoloader::register();

use victusBo\Template;
use victusBo\episode\EpisodeDB;
use victusBo\episode\RealDB;

$result_epi = new EpisodeDB();
$result_real = new RealDB();

if(isset($_GET['idepi'])){
    $id_epi = $_GET['idepi'];
}

try{
    $epi = $result_epi->getOneEpisode($id_epi);
    $real = $result_real->getAllReals($id_epi);
}catch(\Exception $exception){
    die("Erreur :" . $exception->getMessage());
}

ob_start();



?>


<div class="info-episode">
    <?php $epi[0]->getHTML() ?>
    <div class="div-real-btn">
        <button class="direc-btn" onclick="goLeft()"><i class="fa-solid fa-arrow-left"></i></button>            
        <div class="div-real">
            <?php foreach($real as $re): ?>
        
                <?php echo $re->getHTML() ?>
        
            <?php endforeach; ?>
            <?php if(!empty($_SESSION)): ?>
                <a href="real-form.php?idreal=<?php echo $id_epi?>" class="add-real">+</a>
            <?php endif; ?>
        
        </div>
        <button class="direc-btn" onclick="goRight()"><i class="fa-solid fa-arrow-right"></i></button>
    </div>
</div>

<?php

$content = ob_get_clean();

Template::generateHTML($content);