<?php

namespace victusBo\episode;

class EpisodeRenderer{
    private $id_epi;
    private $duree;
    private $titre_epi;
    private $id_saison;
    private $synopsis;

    public function getHTML(){
        ?>

        <div class="div-epi">
            <h2><?php echo $this->titre_epi ?> | durée : <?php echo $this->duree ?> min</h2>
            <p><?php echo $this->synopsis ?></p>
        </div>

        <?php
    }

}