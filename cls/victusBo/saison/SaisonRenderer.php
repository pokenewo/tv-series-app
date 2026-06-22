<?php

    namespace victusBo\saison;

    class SaisonRenderer{

        private $id_serie;
        private $num_saison;
        private $affiche_saison;
        private $id_saison;
        private $titre_saison;

        public function getHTML(){
            ?>

                <div class="container-saison">
                    <div>
                        <img src="<?php echo $this->affiche_saison ?>" alt="">
                    </div>
                    <div>
                        <span>Saison n° <?php echo $this->num_saison ?></span>
                        <h3><?php echo $this->titre_saison ?></h3>
                    </div>  
                </div>

            <?php
        }




    }