<?php

    namespace victusBo\serie;
    use victusBo\serie\TagDB;

    class SerieRenderer{

        private $nb_saison;
        private $titre_serie;
        private $affiche_serie;
        private $synopsis_serie;
        private $id_serie;


        public function getHTMLSerie($id_serie){

            $result_tag = new TagDB();

            try{
                $tag = $result_tag->getAllTags($id_serie);
            }catch(\Exception $exception){
                die("ERROR :" . $exception->getMessage());
            }

            ?>

            <div class="div-info-serie">
                <div class="div-img-serie"><img src="<?php echo $this->affiche_serie ?>" alt=""></div>
                <div class="div-text-serie">
                    <h3 class="titre"><?php echo $this->titre_serie ?></h3>
                    <div class="div-type">
                        <span>nombre de saison : <?php echo $this->nb_saison ?></span>
                        <span>Genres : 
                            <?php foreach($tag as $t): ?>
                                <?php echo $t->getHTML() ?>
                            <?php endforeach; ?>
                        </span>
                    </div>
                    <p><?php echo $this->synopsis_serie ?></p>
                </div>
            </div>
            <?php
        }

    }