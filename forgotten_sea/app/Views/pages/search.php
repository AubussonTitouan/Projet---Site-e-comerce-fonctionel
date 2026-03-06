<?= $this->extend('layout.php') ?>
<?= $this->section('content') ?>

<div class="container my-5">
    <div class="row mb-5 align-items-center">
        <div class="col-lg-4">
            <h2 class="fw-bold text-dark mb-0">Résultats pour "<?= esc($keyword) ?>"</h2>
            <p class="text-muted small"><?= count($products) ?> créature(s) trouvée(s)</p>
        </div>

        <div class="col-lg-8">
            <form id="filterForm" action="<?= base_url('search') ?>" method="get" class="row g-2 justify-content-end align-items-center">
                <input type="hidden" name="keyword" value="<?= esc($keyword) ?>">

                <div class="col-md-3">
                    <select name="sort" class="form-select form-select-sm rounded-pill border-light-subtle shadow-sm" onchange="this.form.submit()">
                        <option value="relevance" <?= (isset($_GET['sort']) && $_GET['sort'] == 'relevance') ? 'selected' : '' ?>>Pertinence</option>
                        <option value="price_asc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'price_asc') ? 'selected' : '' ?>>Prix : Croissant</option>
                        <option value="price_desc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'price_desc') ? 'selected' : '' ?>>Prix : Décroissant</option>
                        <option value="newest" <?= (isset($_GET['sort']) && $_GET['sort'] == 'newest') ? 'selected' : '' ?>>Nouveautés</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <select name="category" class="form-select form-select-sm rounded-pill border-light-subtle shadow-sm" onchange="this.form.submit()">
                        <option value="">Toutes catégories</option>
                        <?php 
                        $categories = ['abysses', 'récif', 'mythologique'];
                        foreach($categories as $cat): ?>
                            <option value="<?= $cat ?>" <?= (isset($_GET['category']) && $_GET['category'] == $cat) ? 'selected' : '' ?>>
                                <?= ucfirst($cat) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <select name="price_range" class="form-select form-select-sm rounded-pill border-light-subtle shadow-sm" onchange="this.form.submit()">
                        <option value="">Tous les prix</option>
                        <option value="0-50" <?= (isset($_GET['price_range']) && $_GET['price_range'] == '0-50') ? 'selected' : '' ?>>0 - 50 €</option>
                        <option value="50-150" <?= (isset($_GET['price_range']) && $_GET['price_range'] == '50-150') ? 'selected' : '' ?>>50 - 150 €</option>
                        <option value="150+" <?= (isset($_GET['price_range']) && $_GET['price_range'] == '150+') ? 'selected' : '' ?>>150 € +</option>
                    </select>
                </div>

                <div class="col-md-1 d-flex justify-content-center">
                    <div class="form-check form-switch" title="En stock">
                        <input class="form-check-input" type="checkbox" name="in_stock" id="stockFilter" value="1" <?= isset($_GET['in_stock']) ? 'checked' : '' ?> onchange="this.form.submit()">
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="input-group bg-light rounded-pill p-1 border shadow-sm">
                        <input id="searchInput" name="keyword" value="<?= esc($keyword) ?>"
                               class="form-control form-control-sm border-0 bg-transparent shadow-none ps-3" 
                               type="search" placeholder="Affiner...">
                        <button class="btn btn-dark btn-sm rounded-pill px-3" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-4">
        <?php if (!empty($products)): ?>
            <?php foreach ($products as $product): ?>
                <div class="col-md-6 col-lg-4 col-xl-3">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden product-card">
                        
                        <div class="position-relative overflow-hidden">
                            <img src="<?= base_url('img/'.htmlspecialchars($product->image))?>"
                                 class="card-img-top img-zoom" 
                                 alt="<?= htmlspecialchars($product->name) ?>" 
                                 style="height: 200px; object-fit: cover;">
                            
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge rounded-pill bg-white text-dark shadow-sm py-2 px-3 fw-bold border">
                                    <?= number_format($product->price, 2) ?> €
                                </span>
                            </div>
                        </div>

                        <div class="card-body d-flex flex-column p-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="fw-bold text-dark mb-0 text-truncate"><?= htmlspecialchars($product->name) ?></h6>
                                <span class="badge bg-light text-muted border rounded-pill fw-normal small">
                                    <?= htmlspecialchars($product->category) ?>
                                </span>
                            </div>
                            
                            <p class="card-text text-muted small mb-4 flex-grow-1 line-clamp-2">
                                <?= htmlspecialchars($product->description) ?>
                            </p>
                            
                            <div class="mb-3 small">
                                <span class="<?= $product->stock > 0 ? 'text-success' : 'text-danger' ?> fw-bold">
                                    <i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i>
                                    <?= $product->stock > 0 ? 'Disponible' : 'Rupture' ?>
                                </span>
                            </div>

                            <button type="button" class="btn btn-dark w-100 rounded-pill fw-bold py-2 shadow-sm AddProduct" data-product-id="<?= $product->id ?>">
                                <i class="bi bi-bag-plus me-2"></i>Ajouter
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <div class="p-5 bg-light rounded-4 border border-dashed">
                    <i class="bi bi-search text-muted mb-3 fs-1"></i>
                    <h4 class="text-dark fw-bold">Aucune créature trouvée</h4>
                    <p class="text-muted">Essayez de modifier vos filtres ou votre mot-clé.</p>
                    <a href="<?= base_url('products') ?>" class="btn btn-outline-dark rounded-pill px-4 mt-2">Voir tout le catalogue</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
/* Effets Hover pour les cartes */
.product-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 1rem 3rem rgba(0,0,0,0.1) !important;
}
.img-zoom {
    transition: transform 0.5s ease;
}
.product-card:hover .img-zoom {
    transform: scale(1.1);
}
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

<?= $this->endSection() ?>