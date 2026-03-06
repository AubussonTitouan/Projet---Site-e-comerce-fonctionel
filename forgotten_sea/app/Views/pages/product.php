<?= $this->extend('layout.php')?>
<?= $this->section('content') ?>

<?php if (!empty($product)): ?>
    <div class="container py-5">
        <!-- Breadcrumb (Navigation simple) -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('produits') ?>" class="text-decoration-none text-muted">Boutique</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($product->name) ?></li>
            </ol>
        </nav>

        <div class="row g-5 align-items-start">
            <!-- Image du produit -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden position-relative">
                    <img src="<?= base_url('img/').$product->image ?>" 
                         class="img-fluid w-100 object-fit-cover" 
                         alt="<?= htmlspecialchars($product->name) ?>" 
                         style="min-height: 400px; max-height: 500px;">
                     
                     <!-- Badge sur l'image si nécessaire (ex: Nouveau) -->
                     <!-- <span class="position-absolute top-0 start-0 badge bg-primary m-3 fs-6">Nouveau</span> -->
                </div>
            </div>

            <!-- Informations produit -->
            <div class="col-lg-6">
                <div class="ps-lg-4">
                    <!-- Titre et Prix -->
                    <h1 class="display-5 fw-bold mb-2" style="font-family: 'Marcellus', serif;"><?= htmlspecialchars($product->name) ?></h1>
                    
                    <div class="d-flex align-items-center mb-4">
                        <span class="h2 text-primary fw-bold mb-0 me-3"><?= number_format($product->price, 2) ?> €</span>
                        
                        <!-- Badges de stock -->
                        <?php if ($product->stock == 0): ?>
                            <span class="badge bg-danger-subtle text-danger border border-danger">Rupture de stock</span>
                        <?php elseif ($product->stock < 5): ?>
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning">Stock limité !</span>
                        <?php else: ?>
                            <span class="badge bg-success-subtle text-success border border-success">En stock (<?= $product->stock ?>)</span>
                        <?php endif; ?>
                    </div>

                    <!-- Description principale -->
                    <div class="lead text-muted mb-4 fst-italic">
                        <?= nl2br(htmlspecialchars($product->description)) ?>
                    </div>

                    <hr class="my-4 opacity-10">

                    <!-- Actions : Quantité et Ajout Panier -->
                    <div class="d-flex gap-3 align-items-stretch mb-4" style="max-width: 400px;">
                        <input type="number" id="qt_<?= $product->id ?>" 
                               min="1" max="<?= $product->stock ?>" 
                               value="1" 
                               class="form-control form-control-lg text-center border-secondary" 
                               style="width: 80px;"
                               <?= $product->stock == 0 ? 'disabled' : '' ?>>
                        
                        <button type="button" 
                                class="btn btn-dark btn-lg flex-grow-1 AddProduct shadow-sm d-flex justify-content-center align-items-center gap-2" 
                                data-product-id="<?= $product->id ?>"
                                <?= $product->stock == 0 ? 'disabled' : '' ?>>
                            <span>Ajouter au panier</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-bag-plus" viewBox="0 0 16 16">
                              <path fill-rule="evenodd" d="M8 7.5a.5.5 0 0 1 .5.5v1.5H10a.5.5 0 0 1 0 1H8.5V12a.5.5 0 0 1-1 0v-1.5H6a.5.5 0 0 1 0-1h1.5V8a.5.5 0 0 1 .5-.5z"/>
                              <path d="M8 1a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1zm3.5 3v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4h-3.5zM2 5h12v9a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V5z"/>
                            </svg>
                        </button>
                    </div>

                    <!-- Garanties / Infos rassurance (Optionnel) -->
                    <div class="row g-2 text-muted small mt-4">
                        <div class="col-auto d-flex align-items-center gap-2">
                            <i class="bi bi-truck"></i> Expedition sous 24h
                        </div>
                        <div class="col-auto border-start ps-3 d-flex align-items-center gap-2">
                            <i class="bi bi-shield-check"></i> Paiement sécurisé
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section Complémentaire : Détails / Encyclopédie -->
        <div class="row mt-5 pt-5">
            <div class="col-12">
                <div class="card bg-light border-0 rounded-4 p-4 p-md-5">
                    <h3 class="mb-4" style="font-family: 'Marcellus', serif;">Détails de l'espèce</h3>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <h6 class="text-uppercase text-muted fw-bold fs-7 ls-1">Habitat</h6>
                            <p>Récifs coralliens, eaux tropicales chaudes.</p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <h6 class="text-uppercase text-muted fw-bold fs-7 ls-1">Alimentation</h6>
                            <p>Omnivore ou carnivore selon l'espèce (voir description).</p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <h6 class="text-uppercase text-muted fw-bold fs-7 ls-1">Maintenance</h6>
                            <p>Nécessite une eau de qualité irréprochable et un volume adapté.</p>
                        </div>
                    </div>
                    <hr>
                    <p class="mb-0 text-muted">
                        Ces informations sont données à titre indicatif pour vous aider à mieux connaître les pensionnaires de Forgotten Sea. N'hésitez pas à contacter nos experts pour des conseils personnalisés.
                    </p>
                </div>
            </div>
        </div>

    </div>
<?php else: ?>
    <div class="container text-center my-5 py-5">
        <div class="alert alert-warning d-inline-block p-4 rounded-4 shadow-sm">
            <h4 class="alert-heading">Oups !</h4>
            <p class="mb-0">Ce produit semble avoir disparu dans les abysses...</p>
        </div>
        <div class="mt-4">
            <a href="<?= base_url('produits') ?>" class="btn btn-outline-secondary">
                ← Retour à la surface
            </a>
        </div>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>