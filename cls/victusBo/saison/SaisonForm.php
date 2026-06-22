<?php 

    namespace victusBo\saison;
    use victusBo\saison\SaisonDB;

    class SaisonForm{

        public function getForm(){
            ?>
            <form action="" method="post" enctype="multipart/form-data" class="form-add-saison">
                <h2>Ajouter une saison :</h2>
                <div>
                    <input type="text" name="titre_saison" placeholder="titre saison ...">
                    <input type="text" name="numero_saison" placeholder="numéro saison ...">
                    <input type="file" name="img_file_saison" placeholder="image saison ...">
                </div>
                <button type="submit">Ajouter</button>
            </form>
            <?php 
        }

        public function createSaison($titre_saison , $numero_saison , $img_file_saison , $id_serie){
            
            $saison = new SaisonDB();

            $saison->createSaison($titre_saison,$numero_saison,$img_file_saison, $id_serie);

        }







    }





?>