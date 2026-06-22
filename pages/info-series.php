<?php require_once __DIR__."/../config.php" ;

use victusBo\serie\SerieDB;
use victusBo\Template;
use victusBo\saison\SaisonDB;

session_start() ;

require $GLOBALS['PHP_DIR']."cls/Autoloader.php" ;
Autoloader::register();


$result_saison = new SaisonDB();
$result_serie = new SerieDB();

if(isset($_GET['id_serie'])){
    $id = $_GET['id_serie']; 
}

try{
    $saison = $result_saison->getAllSaisons(htmlspecialchars($id));
    $serie = $result_serie->getOneSerie(htmlspecialchars($id));
}catch(\Exception $exception){
    die("ERREUR " . $exception->getMessage());
}


ob_start();



$serie[0]->getHTMLSerie($id);


?>
    <div class="container-div-saison">
        <button class="direc-btn" onclick="goLeft()"><i class="fa-solid fa-arrow-left"></i></button>
        <div class="div-saison" id="div-saison">
    
            <?php foreach($saison as $s): ?>

                <?php  echo $s->getHTML()?>

            <?php endforeach; ?>
            <?php if(!empty($_SESSION)): ?>
                <a href="saison-formulaire.php?idserie=<?php echo urlencode($id) ?>" class="add-saison">+</a>
            <?php endif; ?>
    
        </div>
        <button class="direc-btn" onclick="goRight()" id="btn-right-info-seri"><i class="fa-solid fa-arrow-right"></i></button>
    </div>


<?php 

$content = ob_get_clean();
Template::generateHTML($content);

?>

<script>
    
    function goRight(){
        let container = document.getElementById('div-saison');
        container.scrollBy({
            left:250,
            behavior:"smooth"
        });
    }

    function goLeft(){
        let container = document.getElementById('div-saison');
        container.scrollBy({
            left:-250,
            behavior:"smooth"
        });
    }






</script>

