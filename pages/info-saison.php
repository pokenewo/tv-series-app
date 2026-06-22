<?php require_once __DIR__."/../config.php" ;

session_start() ;

require $GLOBALS['PHP_DIR']."cls/Autoloader.php" ;
Autoloader::register();

use victusBo\Template;
use victusBo\saison\SaisonDB;
use victusBo\saison\ActeurDB;
use victusBo\episode\EpisodeDB;

//$result_saison = new SaisonDB();
$result_acteur = new ActeurDB();
$result_episode = new EpisodeDB();
$result_saison = new SaisonDB();

if(isset($_GET['idsaison'])){
    $id_saison = $_GET['idsaison'];
}

try{
    $acteur = $result_acteur->getAllActeurs($id_saison);
    $episode = $result_episode->getAllEpisodes($id_saison); 
    $saison = $result_saison->getOneSaison($id_saison);
}catch(\Exception $exception){
    die("ERREUR : " . $exception->getMessage());
}

ob_start();

?>

<div class="info-saison-container">

    <div class="div-info-saison-act">
        <?php $saison[0]->getHTML()  ?>
        <div class="div-info-act-btn">
            <button class="direc-btn" onclick="goLeft()"><i class="fa-solid fa-arrow-left"></i></button>                
            <div class="div-info-act" id="div-info-act">
                    <?php foreach($acteur as $act): ?>
                        <?php echo $act->getHTML(); ?>
                    <?php endforeach; ?>
                    <?php if(!empty($_SESSION)): ?>
                        <a href="acteur-form.php?idacteur=<?php echo $id_saison ?>" class="add-act">+</a>
                    <?php endif; ?>
            </div>
            <button class="direc-btn" onclick="goRight()"><i class="fa-solid fa-arrow-right"></i></button>                
        </div>
    </div>
    <div class="div-cart-episode">
            <?php foreach($episode as $ep): ?>
                <?php echo $ep->getHTML(); ?>
            <?php endforeach; ?>
            <?php if(!empty($_SESSION)): ?>
                <a href="episode-form.php?idsaison=<?php echo $id_saison ?>" class="add-epi">+</a>
            <?php endif; ?>
    </div>
</div>

<?php

$content = ob_get_clean();

Template::generateHTML($content);

?>
<script>
        function goRight(){
        let container = document.getElementById('div-info-act');
        container.scrollBy({
            left:250,
            behavior:"smooth"
        });
    }

    function goLeft(){
        let container = document.getElementById('div-info-act');
        container.scrollBy({
            left:-250,
            behavior:"smooth"
        });
    }

</script>
