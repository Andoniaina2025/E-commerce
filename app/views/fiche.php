<div class="page-heading" id="top">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="inner-content">
                    <h2><?= e($produit['nom']) ?></h2>
                    <span><a href="/categorie/<?= $produit['categorie_id'] ?>"><?= e($produit['categorie_nom']) ?></a></span>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="section" id="product">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="left-images">
                    <img src="/assets/images/<?= e($produit['photo']) ?>" alt="<?= e($produit['nom']) ?>">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="right-content">
                    <h4><?= e($produit['nom']) ?></h4>
                    <span class="price">$<?= number_format($produit['prix'], 2) ?></span>
                    <?php Flight::render('partials/etoiles', ['note' => $produit['note']]); ?>
                    <span><?= e($produit['description']) ?></span>
                    <div class="quantity-content">
                        <div class="left-content">
                            <h6>Quantité</h6>
                        </div>
                        <div class="right-content">
                            <div class="quantity buttons_added">
                                <input type="button" value="-" class="minus"><input type="number" step="1" min="1" name="quantity" value="1" title="Qty" class="input-text qty text" size="4"><input type="button" value="+" class="plus">
                            </div>
                        </div>
                    </div>
                    <div class="total" data-prix="<?= $produit['prix'] ?>">
                        <h4>Total : $<span id="total"><?= number_format($produit['prix'], 2) ?></span></h4>
                        <div class="main-border-button"><a href="#">Ajouter au panier</a></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>