<?php 
    require_once __DIR__."/../config.php" ;

    session_start() ;

    require $GLOBALS['PHP_DIR']."cls/Autoloader.php" ;
    Autoloader::register();

    use victusBo\Template;

    ob_clean();

    ?>
        <h2 class="title-container">Ressources :</h2>
            <ul>
                <li>Netflix <a href=""><i class="fa-solid fa-link"></i></a></li>
                <li>Wikipédia <a href=""><i class="fa-solid fa-link"></i></a></li>
                <li>Allo ciné <a href=""><i class="fa-solid fa-link"></i></a></li>
                <li>Font Awesome <a href=""><i class="fa-solid fa-link"></i></a></li>
            </ul>

    <?php

    $content = ob_get_clean();

    Template::generateHTML($content);
?>