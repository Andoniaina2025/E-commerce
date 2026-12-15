<header>
    <h1>MY SHOP</h1>

    <nav>
        <a href="/">Accueil</a>

        <?php for ($i = 0; $i < count($categories); $i++) { ?>
            <a href="/categories/<?= $categories[$i]['id'] ?>">
                <?= $categories[$i]['nom'] ?>
            </a>
        <?php } ?>
    </nav>
</header>