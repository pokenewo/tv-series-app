<?php

    namespace victusBo\saison;

    class ActeurRenderer{
        private $id_act;
        private $nom_act;
        private $photo_act;


        public function getHTML(){
            ?>

            <div class="div-cart-act">
                <img src="<?php echo $this->photo_act; ?>" alt="">
                <p><?php echo $this->nom_act ?>
                    <?php if(!empty($_SESSION)): ?>
                        <a class="act-real-supp" href="delete_acteur.php?idact=<?php echo $this->id_act ?>"><i class="fa-solid fa-trash"></i></a>
                    <?php endif; ?></span>
                </p>
            </div>

            <?php
        }



    }