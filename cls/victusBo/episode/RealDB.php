<?php
namespace victusBo\episode ;

use victusBo\pdo_wrapper\PdoWrapper ;

include __DIR__ . "../../../../DB_CREDENTIALS.php" ;

class RealDB extends PdoWrapper
{
    public const UPLOAD_DIR_REAL = "img/affiche_realisateur/" ;

    public function __construct(){
        // appel au constructeur de la classe mère
        parent::__construct(
            $GLOBALS['db_name'],
            $GLOBALS['db_host'],
            $GLOBALS['db_port'],
            $GLOBALS['db_user'],
            $GLOBALS['db_pwd']) ;
    }

    public function getAllReals($id_epi){
        return $this->exec("SELECT r.id_real, r.nom_real, r.photo_real FROM epi_real er JOIN realisateur r ON er.id_real = r.id_real WHERE er.id_epi = :id_epi",
        ['id_epi' => $id_epi],
        'victusBo\episode\RealRenderer');
    }

    public function createReals($nom_real, $imgFile = null){

        $nom_real = htmlspecialchars($nom_real);
        $res = $this->pdo->prepare("SELECT COUNT(*) FROM realisateur WHERE nom_real = :nom_real");
        $res->execute(['nom_real' => $nom_real]);
        $existe = $res->fetchColumn();
        if($existe > 0){
            echo "Le realisateur existe deja";
        }
        else{
            $Real = $this->exec("SELECT COUNT(id_real) AS nb_real FROM realisateur",null,null);
            $nbreal = $Real[0]->nb_real + 1 ;
            if($nbreal < 10){
                $id_real = "Real0".$nbreal;
            }else{
                $id_real = "Real".$nbreal;
            }

            $imgName = null;
            //enregistrement du fichier uploadé
            if($imgFile != null ){
                $tmpName = $imgFile['tmp_name'];
                $imgName = $imgFile['name'];
                $imgName = urlencode(htmlspecialchars($imgName));

                $dirname = $GLOBALS['PHP_DIR'].self::UPLOAD_DIR_REAL ;
                if(!is_dir($dirname)) mkdir($dirname);
                $uploaded = move_uploaded_file($tmpName, $dirname.$imgName) ;
                if(!$uploaded) die("FILE NOT UPLOADED");
            }
            else echo "NO IMAGE !!!!" ;

            $query = "INSERT INTO realisateur(id_real, nom_real, photo_real) VALUES (:id_real, :nom_real, :photo_real)";
            $params = [
                'id_real' => $id_real,
                'nom_real' => $nom_real,
                'photo_real' => "../img/affiche_realisateur/" . $imgName
            ];

            $this->exec($query, $params);
            echo $nom_real;
        }
        

    }

    public function createEpiReal($id_epi,$nom_real){
        $id_epi = htmlspecialchars($id_epi);
        $resultReal = $this->exec("SELECT id_real FROM realisateur WHERE nom_real = :nom_real",['nom_real' => $nom_real], null);

            $id_real = $resultReal[0]->id_real;



            $query = "INSERT INTO epi_real(id_epi, id_real) VALUES (:id_epi, :id_real)";
            $params = [
            'id_epi' => $id_epi,
            'id_real' => $id_real
            ];

            $this->exec($query, $params,null);
    }

        // Fonction pour supprimer un realisateur dans epi_real 
    public function deleteRealisateur($id_real){
        $query = "DELETE from realisateur  where id_real = :id_real";
        $this->exec($query, ["id_real" => $id_real]);
    }
        
         // Fonction pour supprimer un realisateur dans epi_real 
    public function deleteEpiReal($id_real){
        $query = "DELETE from epi_real where id_real = :id_real";
        $this->exec($query, ["id_real" => $id_real]);
    }
}
