<?php
namespace victusBo\saison ;

use victusBo\pdo_wrapper\PdoWrapper ;

include __DIR__ . "../../../../DB_CREDENTIALS.php" ;


class ActeurDB extends PdoWrapper
{
    public const UPLOAD_DIR_ACT = "img/affiche_acteur/" ;

    public function __construct(){
        // appel au constructeur de la classe mère
        parent::__construct(
            $GLOBALS['db_name'],
            $GLOBALS['db_host'],
            $GLOBALS['db_port'],
            $GLOBALS['db_user'],
            $GLOBALS['db_pwd']) ;
    }

    public function getAllActeurs($id_saison){
        return $this->exec("SELECT a.id_act, a.nom_act, a.photo_act FROM saison_act sa JOIN acteur a ON sa.id_act = a.id_act WHERE sa.id_saison = :id_saison",
        ['id_saison' => $id_saison],
        'victusBo\saison\ActeurRenderer');
    }

    // Fonction pour supprimer un acteur
    public function deleteActeur($id_act){
        $query = "DELETE from acteur where id_act = :id_act";
        $this->exec($query, ["id_act" => $id_act]);         
    }

    // Fonction pour supprimer un acteur dans saison act 
    public function deleteAct_Saison($id_act){
        $query = "DELETE from saison_act where id_act = :id_act";
        $this->exec($query, ["id_act" => $id_act]);
    } 

    public function createAct($nom_act, $imgFile = null){

        $nom_act = htmlspecialchars($nom_act);
        $res = $this->pdo->prepare("SELECT COUNT(*) FROM acteur WHERE nom_act = :nom_act");
        $res->execute(['nom_act' => $nom_act]);
        $existe = $res->fetchColumn();
        if($existe > 0){
            echo "L'Acteur existe deja";
        }
        else{
            //$act = $this->exec("SELECT COUNT(id_act) AS nb_act FROM acteur",null,null);
            $test = $this->exec("SELECT (id_act) FROM acteur ORDER BY id_act DESC LIMIT 1",null,null);
            echo $test[0]->id_act;
            $testarray = str_split($test[0]->id_act,1); 
            $testarray[count($testarray)] = $testarray[count($testarray)] + 1;
            echo $testarray[count($testarray)];
            //echo $act[0]->nb_act;
            $nbact = $test[0]->id_act + 1 ;
            echo $nbact;
            if($nbact < 10){
                $id_act = "Act0".$nbact;
            }else{
                $id_act = "Act".$nbact;
            }
            echo $id_act;

            $imgName = null;
            //enregistrement du fichier uploadé
            if($imgFile != null ){
                $tmpName = $imgFile['tmp_name'];
                $imgName = $imgFile['name'];
                $imgName = urlencode(htmlspecialchars($imgName));

                $dirname = $GLOBALS['PHP_DIR'].self::UPLOAD_DIR_ACT ;
                if(!is_dir($dirname)) mkdir($dirname);
                $uploaded = move_uploaded_file($tmpName, $dirname.$imgName) ;
                if(!$uploaded) die("FILE NOT UPLOADED");
            }
            else echo "NO IMAGE !!!!" ;

            $query = "INSERT INTO acteur(id_act, nom_act, photo_act) VALUES (:id_act, :nom_act, :photo_act)";
            $params = [
                'id_act' => $id_act,
                'nom_act' => $nom_act,
                'photo_act' => "../img/affiche_acteur/" . $imgName
            ];

            $this->exec($query, $params);
            echo $nom_act;
        }
        
    }


        
    public function createSaisonAct($id_saison,$nom_act){
        $id_saison = htmlspecialchars($id_saison);
        $resultAct = $this->exec("SELECT id_act FROM acteur WHERE nom_acteur = :nom_act",['nom_act' => $nom_act], null);

            $id_act = $resultAct[0]->id_act;



            $query = "INSERT INTO saison_act(id_saison, id_act) VALUES (:id_saison, :id_act)";
            $params = [
            'id_saison' => $id_saison,
            'id_act' => $id_act
            ];

            $this->exec($query, $params,null);
    }

}