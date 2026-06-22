<?php 

    namespace victusBo\saison;
    use victusBo\saison\ActeurDB;

    class ActeurForm{

        public function generateForm(){
            ?>

            <form action="" method="post" class="form-add-acteur" enctype="multipart/form-data">
                <h2>Ajouter un acteur :</h2>
                <div>
                    <input type="text" placeholder="Nom acteur ..." name="nom_act">
                    <input type="file" name="img_file_act" placeholder="photo acteur ...">
                </div>
                <button type="submit">Ajouter</button>
            </form>

            <?php
        }


        public function createAct($nom_act, $imgFile = null, $id_saison){

            $act = new ActeurDB();

            $act ->createAct($nom_act,$imgFile);

            $act->createSaisonAct($id_saison,$nom_act);

        }

        


    }