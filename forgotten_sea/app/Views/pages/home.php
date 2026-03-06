<?= $this->extend('layout.php') ?>
<?= $this->section('content') ?>

<div class="container-fluid px-0 mb-5">
    <div class="position-relative vh-75 d-flex align-items-center rounded-5 mx-2 mt-2 overflow-hidden shadow-sm" 
         style="background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('https://images.unsplash.com/photo-1522069169874-c58ec4b76be5?q=80&w=2000') center/cover;">
        <div class="container text-center text-white">
        <span class="badge rounded-pill bg-primary-emphasis py-2 px-3 mb-3 fw-bold tracking-wider">
                Exploration Abyssale
        </span>
            <h1 class="display-1 fw-bolder mb-3">Sublimez votre intérieur</h1>
            <p class="fs-4 mb-5 opacity-75 mx-auto" style="max-width: 800px;">
                Découvrez une sélection unique de poissons tropicaux et de récifs. 
                De la couleur, de la vie et une expertise inégalée pour votre aquarium.
            </p>
            <div class="d-flex justify-content-center gap-3">
                <a href="<?= base_url('products') ?>" class="btn btn-dark btn-lg rounded-pill px-5 fw-bold shadow-lg">Explorer la boutique</a>
                <a href="#about" class="btn btn-outline-light btn-lg rounded-pill px-4 backdrop-blur">Qui sommes-nous ?</a>
            </div>
        </div>
    </div>
</div>

<div class="container">

    <div class="row g-0 py-5 my-5 border-top border-bottom text-center">
        <div class="col-md-3 border-end">
            <h4 class="fw-bold mb-0">98%</h4>
            <p class="text-muted small text-uppercase mb-0">Taux de Survie</p>
        </div>
        <div class="col-md-3 border-end">
            <h4 class="fw-bold mb-0">15 Jours</h4>
            <p class="text-muted small text-uppercase mb-0">Quarantaine Stricte</p>
        </div>
        <div class="col-md-3 border-end">
            <h4 class="fw-bold mb-0">Expédition</h4>
            <p class="text-muted small text-uppercase mb-0">Sous Haute Pression</p>
        </div>
        <div class="col-md-3">
            <h4 class="fw-bold mb-0">Rare</h4>
            <p class="text-muted small text-uppercase mb-0">Specimens Uniques</p>
        </div>
    </div>

    <section class="mb-5 pb-5">
        <div class="row align-items-center mb-5">
            <div class="col-md-6">
                <h2 class="display-5 fw-bold text-dark">Les Maîtres des <span class="text-primary-emphasis">Abysses</span></h2>
            </div>
            <div class="col-md-6 text-md-end">
                <p class="text-muted mb-0">Sélection exclusive de créatures capturées lors de notre dernière expédition.</p>
            </div>
        </div>

        <div class="row g-4">
            <?php if (!empty($greatests)): ?>
                <?php foreach ($greatests as $product): ?>
                    <div id="productName_<?= $product->id ?>"  class="col-md-6 col-lg-4 ShowProduct">
                        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden product-card">
                            <div class="position-relative overflow-hidden">
                                <img src="<?= base_url('img/'.htmlspecialchars($product->image))?>"
                                     class="card-img-top img-zoom ShowProduct" 
                                     style="height: 280px; object-fit: cover; cursor: pointer;">
                                <div class="position-absolute top-0 start-0 m-3">
                                    <span class="badge rounded-pill bg-dark text-white py-2 px-3 fw-bold">
                                        <?= number_format($product->price, 2) ?> €
                                    </span>
                                </div>
                            </div>
                            <div class="card-body p-4">
                                <h5 class="fw-bold text-dark mb-3"><?= htmlspecialchars($product->name) ?></h5>
                                <div class="d-flex gap-2">
                                    <button class="AddProduct btn btn-dark flex-grow-1 rounded-3 fw-bold py-2" 
                                            data-product-id="<?= $product->id ?>">
                                        <i class="bi bi-cart-plus me-2"></i>Acquérir
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
</div>

<section id="about" class="bg-dark text-white py-5 rounded-5">
    <div class="container py-5 ">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="rounded-5 overflow-hidden shadow-lg border border-secondary">
                    <img src="<?= base_url('img/mystere.png') ?>" class="img-fluid" alt="Exploration">
                </div>
            </div>
            <div class="col-lg-6">
                <h6 class="text-white fw-bold text-uppercase">Notre Mission</h6>
                <h2 class="display-6 fw-bold mb-4">Préserver le mystère des océans</h2>
                <p class="text-white-50 mb-4 fs-5">
                    Forgotten Sea n'est pas une simple boutique. C'est le fruit de 15 ans d'exploration sous-marine menée par des équipes de biologistes passionnés.
                </p>
                <ul class="list-unstyled mb-4">
                    <li class="mb-3"><i class="bi bi-check-circle-fill text-primary me-2"></i> Prélèvements sans impact sur l'écosystème.</li>
                    <li class="mb-3"><i class="bi bi-check-circle-fill text-primary me-2"></i> Recréation exacte de la pression abyssale.</li>
                    <li class="mb-3"><i class="bi bi-check-circle-fill text-primary me-2"></i> Accompagnement à l'installation du bassin.</li>
                </ul>
                <a href="<?= base_url('qui-sommes-nous') ?>" class="btn btn-light bg-light rounded-pill px-4 py-2 fw-bold">En savoir plus sur l'expédition</a>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-12">
                <div class="p-5 rounded-5 text-white position-relative overflow-hidden shadow-lg" 
                     style="background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.7)), url('<?= base_url('img/engagement.png') ?>') center/cover;">
                    <div class="position-relative z-2 text-center py-5">
                        <span class="badge bg-light text-dark rounded-pill px-3 py-2 mb-3 fw-bold">Engagement Écologique</span>
                        <h2 class="display-4 fw-bold mb-4">Nettoyons les Profondeurs</h2>
                        <p class="lead mb-5 mx-auto" style="max-width: 700px; opacity: 0.9;">
                            Pour chaque créature adoptée, nous reversons une partie des bénéfices à des programmes de dépollution des océans. 
                            Découvrez notre collection de produits dont 100% des fonds servent à retirer le plastique des abysses.
                        </p>
                        <a href="<?= base_url('products?category=11') ?>" class="btn btn-light btn-lg bg-light rounded-pill px-5 fw-bold text-dark shadow-sm">
                            Soutenir la cause <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container">
    <div class="bg-light p-5 rounded-5 shadow-sm text-center border">
        <div class="py-4">
            <h2 class="fw-bold mb-3">Ne manquez aucune découverte</h2>
            <p class="text-muted mb-4">Rejoignez le cercle restreint des collectionneurs d'abysses pour être alerté des nouveaux arrivages.</p>
            <?php if (session()->has('success')) : ?>
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    <?= session('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->has('errors')) : ?>
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <ul class="mb-0 list-unstyled">
                    <?php foreach (session('errors') as $error) : ?>
                        <li><?= $error ?></li>
                    <?php endforeach ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('newsletter/subscribe') ?>" method="post" class="d-flex flex-column flex-md-row justify-content-center gap-2" style="max-width: 500px; margin: 0 auto;">
                <?= csrf_field() ?>
                <input type="email" name="email" class="form-control rounded-pill px-4" placeholder="votre@email.com" required value="<?= old('email') ?>">
                <button type="submit" class="btn btn-dark rounded-pill px-4 fw-bold">S'inscrire</button>
            </form>
        </div>
    </div>
</div>



<?= $this->endSection() ?>
