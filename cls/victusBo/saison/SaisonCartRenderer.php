<?php

    namespace victusBo\saison;

    class SaisonCartRenderer{

        private $id_serie;
        private $num_saison;
        private $affiche_saison;
        private $id_saison;
        private $titre_saison;

        public function getHTML(){

            ?>

            <div class="div-saison-cart">

                <div class="div-saison-img">
                    <img src="<?php echo $this->affiche_saison ?>" alt="">
                </div>
                <div class="div-saison-text">
                    <span>Saison n°<?php echo $this->num_saison ?>
                        <?php if(!empty($_SESSION)): ?>
                            <span>
                                <a href="delete-saison.php?idsaison=<?php echo $this->id_saison ?>&idserie=<?php echo $this->id_serie ?>" class="supp-saison"><i class="fa-solid fa-trash"></i></a>
                            </span>
                        <?php endif; ?>
                    </span>
                </div>
                <a href="info-saison.php?idsaison=<?php echo urlencode($this->id_saison) ?>" class="btn-div-saison-cart"><i class="fa-solid fa-arrow-right"></i></a>
            </div>

            <?php

        }

    }





