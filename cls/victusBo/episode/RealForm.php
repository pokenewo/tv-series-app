<?php 

    namespace victusBo\episode;
    use victusBo\episode\RealDB;

    class RealForm{

        public function generateForm(){
            ?>

            <form action="" method="post" class="form-add-real" enctype="multipart/form-data">
                <h2>Ajouter un realisateur :</h2>
                <div>
                    <input type="text" placeholder="nom realisateur ..." name="nom_real">
                    <input type="file" name="img_file_saison" placeholder="photo realisateur ...">
                </div>
                <button type="submit">Ajouter</button>
            </form>

            <?php
        }

        public function createReal($nom_real, $imgFile = null, $id_epi){

            $real = new RealDB();

            $real->createReals($nom_real,$imgFile);

            $real->createEpiReal($id_epi,$nom_real);

        }




    }