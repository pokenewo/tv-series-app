<header>
    <div class="head-tit">
        <div class="div-title-head">
            <a href="./home.php" class="titre-head">Victus <span>&</span> Bo</a>
        </div>
        <form action="" class="head-recherche" method="post">
            <input type="text" placeholder="rechercher ...">
            <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>
        <div class="head-btn">
            <?php if(!empty($_SESSION)): ?>
                <div class="name-head">Mode Admin</div>
                <a href="logout.php" class="btn-connexion-head">Déconnexion</a>
                <?php else: ?>
                    <a href="login.php" class="btn-connexion-head">Connexion</a>
                <?php endif; ?>
        </div>
    </div>
    <div class="head-list">
        <ul>
            <li><div><a href="home-tag.php?idtag=Action">Action</a></div></li>
            <li><div><a href="home-tag.php?idtag=Drame">Drame</a></div></li>
            <li><div><a href="home-tag.php?idtag=Comédie">Comédie</a></div></li>
            <li><div><a href="home-tag.php?idtag=Horreur">Horreur</a></div></li>
            <li><div><a href="home-tag.php?idtag=Science-F">Science-F</a></div></li>
            <li><div><a href="home-tag.php?idtag=Thriller">Thriller</a></div></li>
            <li><div><a href="home-tag.php?idtag=Documentaire">Documentaire</a></div></li>
            <li><div><a href="home-tag.php?idtag=Animé">Animé</a></div></li>
        </ul>
    </div>
</header>