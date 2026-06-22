<?php

namespace victusBo\serie;

use victusBo\serie\SerieDB ;

use victusBo\serie\TagDB ;

class SerieForm
{
    private $serie;
    private $tag;

    public function generateForm(){?>
        <form id="serie-form" method="POST" enctype="multipart/form-data" class="form-add-serie">
            <h2>Ajouter une serie :</h2>
            <div class="div-form-add-serie">
                <input type="text" class="" id="titre_serie" name="titre_serie" aria-describedby="titre_serie" placeholder="titre série ...">
                <input type="text" class="" id="synopsis_serie" name="synopsis_serie" aria-describedby="synopsis_serie" placeholder="sysnopsis ...">
                <input type="text" class="" id="nb_saison" name="nb_saison" aria-describedby="nb_saison" placeholder="nombre saison ...">
                <div>
                    <select name="tag1">
                        <option value="">-selectionner- </option>
                        <option value="Action">Action</option>
                        <option value="Drame">Drame</option>
                        <option value="Comédie">Comédie</option>
                        <option value="Horreur">Horreur</option>
                        <option value="Science-F">Science-F</option>
                        <option value="Thriller">Thriller</option>
                        <option value="Documentaire">Documentaire</option>
                        <option value="Animé">Animé</option>
                    </select>
                    <select name="tag2">.
                        <option value="">-selectionner- </option>
                        <option value="Action">Action</option>
                        <option value="Drame">Drame</option>
                        <option value="Comédie">Comédie</option>
                        <option value="Horreur">Horreur</option>
                        <option value="Science-F">Science-F</option>
                        <option value="Thriller">Thriller</option>
                        <option value="Documentaire">Documentaire</option>
                        <option value="Animé">Animé</option>
                    </select>
                    <select name="tag3">
                        <option value="">-selectionner- </option>
                        <option value="Action">Action</option>
                        <option value="Drame">Drame</option>
                        <option value="Comédie">Comédie</option>
                        <option value="Horreur">Horreur</option>
                        <option value="Science-F">Science-F</option>
                        <option value="Thriller">Thriller</option>
                        <option value="Documentaire">Documentaire</option>
                        <option value="Animé">Animé</option>
                    </select>
                </div>
                <input type="file" class="" id="image" name="image_file_serie" accept="image/png, image/gif, image/jpg , image/jpeg">
            </div>
            <button>Ajouter</button>
            <!-- <div class="">
                <label for="image" class="" style="width: 100%">Affiche de la serie
                    <div id="preview-container">
                        <img id="preview-image" src="">
                    </div>
                </label> -->
            <!-- </div> -->
            <!-- <div style="display: flex">
                <button type="submit" class="">Submit</button>
                <div style="width: 30px"></div>
                <button type="reset" class="">Reset</button>
            </div> -->
        </form>

        <script>
            // document.addEventListener('DOMContentLoaded', function (){

            //     // prévisualisation de l'image
            //     const preview = document.getElementById("preview-image") ;

            //     const reader = new FileReader() ;
            //     reader.onload = (e)=>{
            //         preview.src = reader.result ;
            //     }

            //     const fileInput = document.getElementById("image") ;
            //     fileInput.addEventListener('change', ()=>{
            //         let file = fileInput.files[0] ;

            //         if(file && file.type.split('/')[0] === "image"){
            //             reader.readAsDataURL(fileInput.files[0])
            //         }else{
            //             preview.src = "" ;
            //         }

            //     })


            //     // vérification du formulaire
            //     let form = document.getElementById("serie-form") ;
            //     let name = document.getElementById("titre_serie") ;
            //     form.addEventListener('submit', (ev => {
            //         if (name.value == ""){
            //             ev.preventDefault()
            //             name.classList.add("error") ;
            //         }
            //     }))
            //     name.addEventListener('keydown', (ev => {
            //         name.classList.remove("error") ;
            //     }))
            // })
        </script>
    <?php
    }

    public function createSerie($titre_serie, $synopsis_serie=null, $imgFile=null, $nb_saison,$nom_tag1, $nom_tag2, $nom_tag3){
        //if($this->serie == null) 
        try{
            $this->serie = new SerieDB();
            //if($this->tag == null) 
            $this->tag = new TagDB();
            //Creation de la serie
            $id_serie = $this->serie->createSerie($titre_serie, $synopsis_serie, $imgFile, $nb_saison);
    
            // Recherche de l'id de la derniere serie
            // $id_serie = $this->serie->getLastSerieId();
    
            //liaison entre serie et tags
            $this->tag->createSerieTag($id_serie,$nom_tag1, $nom_tag2, $nom_tag3);
    
            //retour à la page d'affichage
            header('location: home.php');
        }catch(\Exception $exception){
            die("ERROR : " . $exception->getMessage());
        }
    }
}