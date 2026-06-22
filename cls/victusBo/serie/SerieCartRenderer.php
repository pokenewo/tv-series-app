<?php

namespace victusBo\serie;

    class SerieCartRenderer{

        private $id_serie;
        private $titre_serie;
        private $affiche_serie;
        private $synopsis_serie;
        private $nb_saison;

        public function getHTML(){
            ?>
            <div class="div-cart">
                    <div class="div-img-cart">
                        <a href="info-series.php?id_serie=<?php echo urlencode($this->id_serie); ?>">
                            <img src="<?php echo $this->affiche_serie ?>" alt="">
                        </a>
                    </div>
                    <div class="div-text-cart">
                        <p><?php echo $this->titre_serie ?>
                                <?php if(!empty($_SESSION)): ?>
                                    <span>
                                        <a href="delete-serie.php?idserie=<?php echo $this->id_serie ?>" class="supp-home"><i class="fa-solid fa-trash"></i></a>
                                    </span>
                                    <?php endif; ?>
                        </p>
                        <div class="text-cart"> <?php echo $this->synopsis_serie ?></div>
                            <a href="info-series.php?id_serie=<?php echo urlencode($this->id_serie); ?>" class="btn-cart"><i class="fa-solid fa-arrow-right"></i></a> 
                    </div>
            </div>
            <?php
        }

    }

?>