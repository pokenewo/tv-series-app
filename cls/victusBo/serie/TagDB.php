<?php
namespace victusBo\serie ;

use victusBo\pdo_wrapper\PdoWrapper ;

include __DIR__ . "../../../../DB_CREDENTIALS.php" ;

class TagDB extends PdoWrapper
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

    public function getAllTags($id_serie){
        return $this->exec("SELECT t.* FROM tag t JOIN serie_tag st ON t.id_tag = st.id_tag WHERE st.id_serie = :id_serie",
        ['id_serie' => $id_serie],
        'victusBo\serie\TagRenderer');
    }

    public function createTags($nom_tag){
        $Tag = $this->exec("SELECT COUNT(id_tag) AS nb_tag FROM tag",null,null);
        $nbtag = $Tag[0]->nb_tag + 1 ;
        if($nbtag < 10){
            $id_tag = "Tag0".$nbtag;
        }else{
            $id_tag = "Tag".$nbtag;
        }
        $nom_tag = htmlspecialchars($nom_tag);

        $query = "INSERT INTO tag(id_tag, nom_tag) VALUES (:id_tag, :nom_tag)";
        $params = [
            'id_tag' => $id_tag,
            'nom_tag' => $nom_tag
        ];

        return $this->exec($query, $params);
    }

    public function createSerieTag($id_serie, $nom_tag1, $nom_tag2, $nom_tag3){
        $id_serie = htmlspecialchars($id_serie);

        // tag 1
        if($nom_tag1 != null){
            $resultTag1 = $this->exec("SELECT id_tag FROM tag WHERE nom_tag = :nom_tag",['nom_tag' => $nom_tag1], null);

            $id_tag1 = $resultTag1[0]->id_tag;



            $query = "INSERT INTO serie_tag(id_serie, id_tag) VALUES (:id_serie, :id_tag)";
            $params = [
            'id_serie' => $id_serie,
            'id_tag' => $id_tag1
            ];

            $this->exec($query, $params,null);
        }
        

        // tag 2
        if($nom_tag2 != null){
            $resultTag2 = $this->exec("SELECT id_tag FROM tag WHERE nom_tag = :nom_tag",['nom_tag' => $nom_tag2], null);

            $id_tag2 = $resultTag2[0]->id_tag;



            $query = "INSERT INTO serie_tag(id_serie, id_tag) VALUES (:id_serie, :id_tag)";
            $params = [
            'id_serie' => $id_serie,
            'id_tag' => $id_tag2
            ];

            $this->exec($query, $params,null);
        }

        //tag 3
        if($nom_tag3 != null){
            $resultTag3 = $this->exec("SELECT id_tag FROM tag WHERE nom_tag = :nom_tag",['nom_tag' => $nom_tag3], null);

            $id_tag3 = $resultTag3[0]->id_tag;



            $query = "INSERT INTO serie_tag(id_serie, id_tag) VALUES (:id_serie, :id_tag)";
            $params = [
            'id_serie' => $id_serie,
            'id_tag' => $id_tag3
            ];

            $this->exec($query, $params,null);
        }
    }
}