<div class="page-heading" id="top">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="inner-content">
                    <h2><?= e($categorie['nom']) ?></h2>
                    <span>Tous les produits de cette catégorie</span>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="section" id="products">
    <div class="container">
        <div class="row">
            <?php if (count($produits) == 0) { ?>
                <div class="col-lg-12">
                    <p>Aucun produit dans cette catégorie pour le moment.</p>
                </div>
            <?php } ?>
            <?php foreach ($produits as $produit) { ?>
                <?php Flight::render('partials/carte_produit', ['produit' => $produit]); ?>
            <?php } ?>
        </div>
    </div>
</section>
