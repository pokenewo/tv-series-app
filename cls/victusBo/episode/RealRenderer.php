<?php 

namespace victusBo\episode;

class RealRenderer{
    private $id_real;
    private $nom_real;
    private $photo_real;

    public function getHTML(){
        ?>

            <div class="div-cart-act">
                <img src="<?php echo $this->photo_real ?>" alt="">
                <p><?php echo $this->nom_real ?>
                <?php if(!empty($_SESSION)): ?>
                    <a href="delete_realisateur.php?idreal=<?php echo $this->id_real ?>" class="act-real-supp"><i class="fa-solid fa-trash"></i></a>
                <?php endif; ?></span>            
            </p>
            </div>

        <?php
    }





}