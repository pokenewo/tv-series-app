<?php

require_once __DIR__."/../config.php" ;

session_start() ;

require $GLOBALS['PHP_DIR']."cls/Autoloader.php" ;
Autoloader::register();

use victusBo\Template;
use victusBo\serie\SerieDB;

$result = new SerieDB();
try{
    $series = $result->getAllSeries();
}catch(\Exception $exception){
    die("ERREUR " . $exception->getMessage());
}


    ob_start();

    ?>

    <div class="container-div-cart">

    <?php foreach($series as $s): ?>

        <?php echo $s->getHTML();
        ?>
    
    <?php endforeach; ?>

    <?php if(!empty($_SESSION)): ?>
        <a href="serie-form.php" class="add-cart">+</a>
    <?php endif; ?>
    </div>

    <?php

    $content = ob_get_clean();

    Template::generateHTML($content);
?>