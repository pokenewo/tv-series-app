<?php 

    namespace victusBo\episode;
    use victusBo\episode\EpisodeDB;

    class EpisodeForm{

        public function generateForm(){
            ?>

            <form action="" class="form-add-episode" method="post" enctype="multipart/form-data">
                <h2>Ajouter un épisode :</h2>
                <div>
                    <input type="text" name="titre_epi" placeholder="titre épisode ...">
                    <input type="text" name="synopsis" placeholder="synopsis ...">
                    <input type="text" name="duree" placeholder="durée ...">
                </div>
                <button type="submit">Ajouter</button>
            </form>



            <?php
        }

        public function createEpisode($titre_epi,$synopsis=null, $duree, $id_saison){
            $epi = new EpisodeDB();

            $epi->createEpisode($titre_epi,$synopsis,$duree,$id_saison);
        }




    }