<?php
namespace victusBo\serie ;

use victusBo\pdo_wrapper\PdoWrapper ;

include __DIR__ . "../../../../DB_CREDENTIALS.php" ;

class SerieDB extends PdoWrapper
{
    
    public const UPLOAD_DIR_SERIE = "img/affiche_serie/" ;
    public $Serie;

    public function __construct(){
        // appel au constructeur de la classe mère
        parent::__construct(
            $GLOBALS['db_name'],
            $GLOBALS['db_host'],
            $GLOBALS['db_port'],
            $GLOBALS['db_user'],
            $GLOBALS['db_pwd']) ;
            $res = $this->exec("SELECT COUNT(id_serie) AS nb_serie FROM serie",null,null);
            $this->Serie = $res[0];
    }

    public function getAllSeries(){
        return $this->exec("SELECT * FROM serie ORDER BY id_serie",
        null,
        'victusBo\serie\SerieCartRenderer');
    }

    public function getOneSerie($id_serie){
        return $this->exec("SELECT * FROM serie WHERE id_serie = :id_serie",
        ['id_serie' => $id_serie],
        'victusBo\serie\SerieRenderer');
    }

    public function getAllSeriesOfTag($nom_tag){
        $query = "SELECT s.* FROM serie s JOIN serie_tag st ON s.id_serie = st.id_serie JOIN tag t ON st.id_tag = t.id_tag WHERE t.nom_tag = :nom_tag";
        return $this->exec($query,
        ['nom_tag' => $nom_tag],
        'victusBo\serie\SerieCartRenderer');
    }

    public function createSerie($titre_serie, $synopsis_serie, $imgFile, $nb_saison){
        $nbSerie = $this->Serie->nb_serie + 1;
        if($nbSerie < 10){
            $id_serie = "Serie0".$nbSerie;
        }else{
            $id_serie = "Serie".$nbSerie;
        }
        $titre_serie = htmlspecialchars($titre_serie);
        $synopsis_serie = htmlspecialchars($synopsis_serie);

        $imgName = null;
        //enregistrement du fichier uploadé
        if($imgFile != null ){
            $tmpName = $imgFile['tmp_name'];
            $imgName = $imgFile['name'];
            $imgName = urlencode(htmlspecialchars($imgName));

            $dirname = $GLOBALS['PHP_DIR'].self::UPLOAD_DIR_SERIE ;
            if(!is_dir($dirname)) mkdir($dirname);
            $uploaded = move_uploaded_file($tmpName, $dirname.$imgName) ;
            if(!$uploaded) die("FILE NOT UPLOADED");
        }
        else echo "NO IMAGE !!!!" ;
        
        $query = 'INSERT INTO serie(id_serie, titre_serie, affiche_serie, nb_saison, synopsis_serie) VALUES
        (:id_serie, :titre_serie, :affiche_serie, :nb_saison, :synopsis_serie)';


        $params=[
            'id_serie' => $id_serie,
            'titre_serie' => $titre_serie,
            'affiche_serie' =>"../img/affiche_serie/" . $imgName,
            'nb_saison' => $nb_saison,
            'synopsis_serie' => $synopsis_serie
        ];

        $this->exec($query, $params, null);
        
        return $id_serie;
    }

    public function deleteSerieComplet($id_serie) {
        // Récupérer les saisons associées à la série
        $saisons = $this->exec("SELECT id_saison FROM saison WHERE id_serie = :id_serie", ["id_serie" => $id_serie]);
    
        foreach ($saisons as $saison) {
            $id_saison = $saison->id_saison;
    
            //Supprimer les liens saison-acteur
            $this->exec("DELETE FROM saison_act WHERE id_saison = :id_saison", ["id_saison" => $id_saison]);
    
            // Récupérer les épisodes de la saison
            $episodes = $this->exec("SELECT id_epi FROM episode WHERE id_saison = :id_saison", ["id_saison" => $id_saison]);
    
            foreach ($episodes as $ep) {
                $id_epi = $ep->id_epi;
    
                // Supprimer les liens episode-realisateur
                $this->exec("DELETE FROM episode_realisateur WHERE id_epi = :id_epi", ["id_epi" => $id_epi]);
            }
    
            // Supprimer les épisodes
            $this->exec("DELETE FROM episode WHERE id_saison = :id_saison", ["id_saison" => $id_saison]);
    
            // Supprimer la saison
            $this->exec("DELETE FROM saison WHERE id_saison = :id_saison", ["id_saison" => $id_saison]);
        }
    
        // Supprimer les tags associés à la série (si table serie_tag existe)
        $this->exec("DELETE FROM serie_tag WHERE id_serie = :id_serie", ["id_serie" => $id_serie]);
    
        // Supprimer la série
        $this->exec("DELETE FROM serie WHERE id_serie = :id_serie", ["id_serie" => $id_serie]);
    }
}
