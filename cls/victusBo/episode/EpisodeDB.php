<?php
namespace victusBo\episode ;

use victusBo\pdo_wrapper\PdoWrapper ;

include __DIR__ . "../../../../DB_CREDENTIALS.php" ;

class EpisodeDB extends PdoWrapper
{


    public function __construct(){
        // appel au constructeur de la classe mère
        parent::__construct(
            $GLOBALS['db_name'],
            $GLOBALS['db_host'],
            $GLOBALS['db_port'],
            $GLOBALS['db_user'],
            $GLOBALS['db_pwd']) ;
    }

    public function getAllEpisodes($id_saison){
        return $this->exec("SELECT * FROM episode WHERE id_saison = :id_saison",
        ['id_saison' => $id_saison],
        'victusBo\episode\EpisodeCartRenderer');
    }

    public function getOneEpisode($id_epi){
        return $this->exec("SELECT * FROM episode WHERE id_epi = :id_epi",
        ['id_epi' => $id_epi],
        'victusBo\episode\EpisodeRenderer');
    }

    public function createEpisode($titre_epi, $synopsis, $duree, $id_saison){
        // tu dois refaire toute la fonction
        $saison = $this->exec("SELECT COUNT(id_epi) AS nb_epi FROM episode WHERE id_saison = :id_saison",['id_saison' => $id_saison], null);
        $nbepi = $saison[0]->nb_epi + 1;

        if($nbepi < 10){
            $id_epi = $id_saison . "_EP0" . $nbepi;
        }else{
            $id_epi = $id_saison . "_EP" . $nbepi;
        }
        $titre_epi = htmlspecialchars($titre_epi);
        $synopsis = htmlspecialchars($synopsis);


        $query = 'INSERT INTO episode(id_epi, titre_epi, duree, synopsis, id_saison) VALUES
        (:id_epi, :titre_epi, :duree, :synopsis, :id_saison)';


        $params=[
            'id_epi' => htmlspecialchars($id_epi),
            'titre_epi' => htmlspecialchars($titre_epi),
            'duree' => $duree,
            'synopsis' => $synopsis,
            'id_saison' => $id_saison
        ];
        echo $duree;

        return $this->exec($query, $params);
    }

    public function deleteEpisode($id_epi){
        $query = "DELETE from episode where id_epi = :id_epi";
        $this->exec($query, ["id_epi" => $id_epi]);         
}

 // Fonction pour supprimer un episode dans epi_real 
public function deleteEpi_real($id_epi){
    $query = "DELETE from epi_real where id_epi = :id_epi";
    $this->exec($query, ["id_epi" => $id_epi]);
} 
}