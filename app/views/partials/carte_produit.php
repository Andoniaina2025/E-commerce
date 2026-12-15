<div class="col-lg-4">
    <div class="item">
        <div class="thumb">
            <div class="hover-content">
                <ul>
                    <li><a href="/produit/<?= $produit['id'] ?>"><i class="fa fa-eye"></i></a></li>
                </ul>
            </div>
            <a href="/produit/<?= $produit['id'] ?>">
                <img src="/assets/images/<?= e($produit['photo']) ?>" alt="<?= e($produit['nom']) ?>">
            </a>
        </div>
        <div class="down-content">
            <h4><?= e($produit['nom']) ?></h4>
            <span>$<?= number_format($produit['prix'], 2) ?></span>
            <?php Flight::render('partials/etoiles', ['note' => $produit['note']]); ?>
        </div>
    </div>
</div>
