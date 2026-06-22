<?php
namespace victusBo\recherche;

use victusBo\pdo_wrapper\PdoWrapper;

include __DIR__ . "../../../../DB_CREDENTIALS.php" ;

class SaisonDB extends PdoWrapper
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

    public function rechercher($content){

        
    }

}
?>