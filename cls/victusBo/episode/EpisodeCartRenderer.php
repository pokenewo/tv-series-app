<?php 

    namespace victusBo\episode;

    class EpisodeCartRenderer{

        private $id_epi;
        private $duree;
        private $titre_epi;
        private $id_saison;
        private $synopsis;

        public function getHTML(){
            ?>

            <div class="cart-episode">
                <a href="info-episode.php?idepi=<?php echo $this->id_epi ?>" class="btn-to-episode"><i class="fa-solid fa-arrow-right"></i></a>
                <div>
                    <span><?php echo $this->titre_epi ?> | durée : <?php echo $this->duree ?> min 
                        <?php if(!empty($_SESSION)): ?>
                            <a href="delete-episode.php?idepi=<?php echo $this->id_epi ?>&idsaison=<?php echo $this->id_saison ?>" class="supp-episode"><i class="fa-solid fa-trash"></i></a>
                        <?php endif; ?></span>
                    <p><?php echo $this->synopsis ?></p>
                </div>
            </div>



            <?php
        }





    }