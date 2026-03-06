<?= $this->extend('layout.php') ?>

<?= $this->section('content') ?>
<div class="container mt-4">
    <div class="mb-5">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 gap-3">
            <h2 class="fw-bold text-dark mb-0">Nos créatures</h2>
            
            <div class="w-100" style="max-width: 300px;">
                <div class="input-group bg-light rounded-pill p-1 border shadow-sm">
                    <input form="filterForm" id="searchInput" name="keyword" value="<?= esc($keyword ?? '') ?>"
                           class="form-control form-control-sm border-0 bg-transparent shadow-none ps-3" 
                           type="search" placeholder="Rechercher...">
                    <button form="filterForm" class="btn btn-dark btn-sm rounded-pill px-3 position-relative z-0" type="submit">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-search " viewBox="0 0 16 16">
                            <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <form id="filterForm" action="<?= base_url('products') ?>" method="get" class="row g-2 align-items-center">
            
            <div class="col-6 col-md-3 col-lg-auto">
                <select name="sort" class="form-select form-select-sm rounded-pill border-light-subtle shadow-sm" onchange="this.form.submit()">
                    <option value="relevance" <?= (isset($_GET['sort']) && $_GET['sort'] == 'relevance') ? 'selected' : '' ?>>Pertinence</option>
                    <option value="price_asc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'price_asc') ? 'selected' : '' ?>>Prix ↑</option>
                    <option value="price_desc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'price_desc') ? 'selected' : '' ?>>Prix ↓</option>
                    <option value="newest" <?= (isset($_GET['sort']) && $_GET['sort'] == 'newest') ? 'selected' : '' ?>>Nouveautés</option>
                </select>
            </div>

            <div class="col-6 col-md-3 col-lg-auto">
                <select name="category" class="form-select form-select-sm rounded-pill border-light-subtle shadow-sm" onchange="this.form.submit()">
                    <option value="">Catégories</option>
                    <?php foreach($categories as $cat): ?>
                        <option value="<?= $cat->id ?>" <?= (isset($_GET['category']) && $_GET['category'] == $cat->id) ? 'selected' : '' ?>>
                            <?= ucfirst($cat->name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-6 col-md-3 col-lg-auto">
                <select name="price_range" class="form-select form-select-sm rounded-pill border-light-subtle shadow-sm" onchange="this.form.submit()">
                    <option value="">Tous les prix</option>
                    <option value="0-50" <?= (isset($_GET['price_range']) && $_GET['price_range'] == '0-50') ? 'selected' : '' ?>>0 - 50 €</option>
                    <option value="50-150" <?= (isset($_GET['price_range']) && $_GET['price_range'] == '50-150') ? 'selected' : '' ?>>50 - 150 €</option>
                    <option value="150+" <?= (isset($_GET['price_range']) && $_GET['price_range'] == '150+') ? 'selected' : '' ?>>150 € +</option>
                </select>
            </div>

            <div class="col-6 col-md-3 col-lg-auto">
                <select name="per_page" class="form-select form-select-sm rounded-pill border-light-subtle shadow-sm" onchange="this.form.submit()">
                    <?php $p = $perPage ?? 18; ?>
                    <option value="6" <?= ($p == 6) ? 'selected' : '' ?>>6 par page</option>
                    <option value="12" <?= ($p == 12) ? 'selected' : '' ?>>12 par page</option>
                    <option value="18" <?= ($p == 18) ? 'selected' : '' ?>>18 par page</option>
                    <option value="24" <?= ($p == 24) ? 'selected' : '' ?>>24 par page</option>
                    <option value="51" <?= ($p == 51) ? 'selected' : '' ?>>51 par page</option>
                </select>
            </div>

            <div class="col-6 col-md-3 col-lg-auto d-flex justify-content-center">
                <div class="form-check form-switch m-0">
                    <input class="form-check-input" type="checkbox" name="in_stock" id="stockFilter" value="1" <?= isset($_GET['in_stock']) ? 'checked' : '' ?> onchange="this.form.submit()">
                    <label class="form-check-label small text-muted d-none d-md-block" for="stockFilter">Stock</label>
                </div>
            </div>
            
        </form>
    </div>

    
    <div class="row g-4">
    <?php if (!empty($products)): ?>
        
        <?php foreach ($products as $product): ?>
            <div id="productName_<?= $product->id ?>" class="col-md-6 col-lg-4 ShowProduct ">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden product-card">
                    <div class="overflow-hidden" style="height: 250px;">
                        <img src="<?= base_url('img/'.htmlspecialchars($product->image))?>"
                             class="card-img-top ShowProduct h-100 w-100 img-zoom" 
                             id="productImg_<?= $product->id ?>"
                             alt="<?= htmlspecialchars($product->name) ?>" 
                             style="object-fit: cover;">
                    </div>

                    <div class="card-body d-flex flex-column p-4">
                        <h5 class="fw-bold mb-2 text-dark" style="cursor:pointer;">
                            <?= htmlspecialchars($product->name) ?>
                        </h5>
                        <p class="fs-5 fw-bold text-dark mb-4">
                            <?= number_format($product->price, 2) ?> €
                        </p>

                        <div class="mt-auto d-flex gap-2">
                            <input type="number" id="qty_<?= $product->id ?>" 
                                   min="1" max="99" value="1" 
                                   class="form-control rounded-3 w-25 border-light-subtle shadow-none">
                            <button type="button" 
                                    class="btn btn-dark w-100 rounded-3 fw-medium AddProduct" 
                                    data-product-id="<?= $product->id ?>">
                                Ajouter au panier
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

    <?php else: ?>
        <div class="col-12 text-center py-5">
            <div class="alert alert-warning border-0 shadow-sm rounded-4 p-5" role="alert">
                <i class="bi bi-search-heart fs-1 text-warning mb-3 d-block"></i>
                <h3 class="fw-bold text-dark">Désolé, aucune créature trouvée</h3>
                <p class="text-muted fs-5 mx-auto" style="max-width: 500px;">
                    Nous n'avons trouvé aucun résultat correspondant à votre recherche 
                    <strong class="text-dark">"<?= esc($keyword ?? '') ?>"</strong>.
                </p>
                <a href="<?= base_url('products') ?>" class="btn btn-dark rounded-pill px-4 mt-3">
                    <i class="bi bi-arrow-counterclockwise me-2"></i>Réinitialiser les filtres
                </a>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Navigation -->
    <div class="d-flex justify-content-center mt-5 w-100 pb-5">
        <?= $pager->links('default', 'arrows') ?>
    </div>
</div>



<?= $this->endSection() ?>