<?php
namespace victusBo\saison;

use victusBo\pdo_wrapper\PdoWrapper;

include __DIR__ . "../../../../DB_CREDENTIALS.php" ;

class SaisonDB extends PdoWrapper
{
    public const UPLOAD_DIR_SAISON = "img/affiche_saison/" ;

    public function __construct(){
        // appel au constructeur de la classe mère
        parent::__construct(
            $GLOBALS['db_name'],
            $GLOBALS['db_host'],
            $GLOBALS['db_port'],
            $GLOBALS['db_user'],
            $GLOBALS['db_pwd']) ;
    }

    public function getAllSaisons($id_serie){
        return $this->exec("SELECT * FROM saison WHERE id_serie = :id_serie ",
        ['id_serie' => $id_serie],
        'victusBo\saison\SaisonCartRenderer');
    }

    public function getOneSaison($id_saison){
        return $this->exec("SELECT * FROM saison WHERE id_saison = :id_saison",
        ['id_saison' => $id_saison],
        'victusBo\saison\SaisonRenderer');
    }

    public function createSaison($titre_saison,$num_saison,$imgFile,$id_serie){
        $id_serie = htmlspecialchars($id_serie);
        $titre_saison = htmlspecialchars($titre_saison);
        $num_saison = htmlspecialchars($num_saison);
        $id_saison = $id_serie."_S".$num_saison;
        $imgName = null;
        //enregistrement du fichier uploadé
        if($imgFile != null ){
            $tmpName = $imgFile['tmp_name'];
            $imgName = $imgFile['name'];
            $imgName = urlencode(htmlspecialchars($imgName));

            $dirname = $GLOBALS['PHP_DIR'].self::UPLOAD_DIR_SAISON ;
            if(!is_dir($dirname)) mkdir($dirname);
            $uploaded = move_uploaded_file($tmpName, $dirname.$imgName) ;
            if(!$uploaded) die("FILE NOT UPLOADED");
        }
        else echo "NO IMAGE !!!!" ;

        $query = 'INSERT INTO saison(id_saison, titre_saison, num_saison, affiche_saison, id_serie) VALUES
        (:id_saison, :titre_saison, :num_saison, :affiche_saison, :id_serie)';

        $params=[
            'id_saison' => htmlspecialchars($id_saison),
            'titre_saison' => htmlspecialchars($titre_saison),
            'num_saison' => htmlspecialchars($num_saison),
            'affiche_saison' => "../img/affiche_saison/" . $imgName,
            'id_serie' => $id_serie
        ];
        return $this->exec($query, $params);
    }

    public function deleteSaison($id_saison) {
        // Supprimer les liens entre acteurs et la saison
        $query = "DELETE FROM saison_act WHERE id_saison = :id_saison";
        $this->exec($query, ["id_saison" => $id_saison]);
    
        // Récupérer tous les épisodes liés à la saison
        $episodes = $this->exec("SELECT id_epi FROM episode WHERE id_saison = :id_saison", ["id_saison" => $id_saison]);
    
        // Pour chaque épisode, supprimer les liens avec les réalisateurs
        foreach ($episodes as $ep) {
            $query = "DELETE FROM episode_realisateur WHERE id_epi = :id_epi";
            $this->exec($query, ["id_epi" => $ep->id_epi]);
        }
    
        // Supprimer les épisodes de la saison
        $query = "DELETE FROM episode WHERE id_saison = :id_saison";
        $this->exec($query, ["id_saison" => $id_saison]);
    
        // Supprimer la saison elle-même
        $query = "DELETE FROM saison WHERE id_saison = :id_saison";
        $this->exec($query, ["id_saison" => $id_saison]);
    }
}
