<?php 

    namespace victusBo\serie;

    class TagRenderer{
        private $nom_tag;
        private $id_tag;


        public function getHTML(){
            ?>

            <span>
                <?php echo $this->nom_tag ?>
            </span>

            <?php 
        }
    }

?>