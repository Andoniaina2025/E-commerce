<header class="header-area header-sticky">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="main-nav">
                    <a href="/" class="logo">
                        <img src="/assets/images/logo.png" alt="MY SHOP">
                    </a>
                    <ul class="nav">
                        <li><a href="/">Accueil</a></li>
                        <?php foreach ($categories as $categorie) { ?>
                            <li><a href="/categorie/<?= $categorie['id'] ?>"><?= e($categorie['nom']) ?></a></li>
                        <?php } ?>
                    </ul>
                    <a class="menu-trigger">
                        <span>Menu</span>
                    </a>
                </nav>
            </div>
        </div>
    </div>
</header>
