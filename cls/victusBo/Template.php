<?php

    namespace victusBo;

    class Template{

        public static function generateHTML($content){
            ?>

            <html lang="fr">
            <head>
                <meta charset="UTF-8">
                <title>Victus & Bo || Projet Web</title>
                <link rel="icon" href="../img/victus-logo.png">

                <?php include "../css.php" ?>
                <script src="https://kit.fontawesome.com/450370ee84.js" crossorigin="anonymous"></script>
            </head>
            <body>
                <?php include "../pages/header.php" ?>

                <div id="container">
                    <?php echo $content ?>
                </div>

                <?php include "../pages/footer.php" ?>
            </body>
            </html>

            <?php
        }

    }

?>