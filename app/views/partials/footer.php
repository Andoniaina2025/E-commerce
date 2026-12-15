<footer>
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <div class="first-item">
                    <div class="logo">
                        <img src="/assets/images/white-logo.png" alt="MY SHOP">
                    </div>
                    <ul>
                        <li><a href="#">Antananarivo, Madagascar</a></li>
                        <li><a href="#">contact@myshop.com</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4">
                <h4>Catégories</h4>
                <ul>
                    <?php foreach ($categories as $categorie) { ?>
                        <li><a href="/categorie/<?= $categorie['id'] ?>"><?= e($categorie['nom']) ?></a></li>
                    <?php } ?>
                </ul>
            </div>
            <div class="col-lg-4">
                <h4>Liens utiles</h4>
                <ul>
                    <li><a href="/">Accueil</a></li>
                </ul>
            </div>
            <div class="col-lg-12">
                <div class="under-footer">
                    <p>&copy; 2026 MY SHOP - Tous droits réservés.</p>
                </div>
            </div>
        </div>
    </div>
</footer>
