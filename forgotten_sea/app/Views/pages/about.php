<?= $this->extend('layout.php') ?>
<?= $this->section('content') ?>


<div class="container-fluid px-0 mb-5">
    <div class="position-relative vh-50 d-flex align-items-center rounded-5 mx-2 mt-2 overflow-hidden shadow-sm" 
         style="background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.6)), url('<?= base_url('img/coraux.png') ?>') center/cover;">
        <div class="container text-center text-white">
            <span class="badge rounded-pill bg-light text-dark py-2 px-3 mb-3 fw-bold">Notre Histoire</span>
            <h1 class="display-3 fw-bolder mb-3">Qui sommes-nous ?</h1>
            <p class="fs-5 mb-0 opacity-75 mx-auto" style="max-width: 700px;">
                Découvrez l'équipe passionnée derrière Forgotten Sea et notre engagement pour les océans.
            </p>
        </div>
    </div>
</div>

<div class="container py-5">

    <!-- Notre Mission -->
    <section class="mb-5 pb-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h6 class="text-primary-emphasis fw-bold text-uppercase">Notre Mission</h6>
                <h2 class="display-5 fw-bold mb-4">Préserver le mystère des océans</h2>
                <p class="text-muted fs-5 mb-4">
                    Forgotten Sea n'est pas une simple boutique. C'est le fruit de <strong>15 ans d'exploration sous-marine</strong> 
                    menée par des équipes de biologistes passionnés. Nous croyons fermement que la beauté des profondeurs 
                    doit être accessible à tous, tout en étant protégée pour les générations futures.
                </p>
                <p class="text-muted fs-5">
                    Chaque spécimen que nous proposons est le résultat d'une sélection rigoureuse, 
                    garantissant un impact minimal sur les écosystèmes marins.
                </p>
            </div>
            <div class="col-lg-6">
                <div class="rounded-5 overflow-hidden shadow-lg">
                    <img src="<?= base_url('img/image27.png') ?>" class="img-fluid" alt="Notre équipe en exploration">
                </div>
            </div>
        </div>
    </section>

    <!-- Nos Engagements -->
    <section class="bg-dark text-white p-5 rounded-5 mb-5">
        <div class="text-center mb-5">
            <span class="badge bg-light text-dark rounded-pill px-3 py-2 mb-3 fw-bold">Nos Engagements</span>
            <h2 class="display-5 fw-bold">Une approche responsable</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="text-center p-4">
                    <div class="bg-primary bg-opacity-25 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                        <i class="bi bi-shield-check fs-1 text-primary"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Prélèvements Éthiques</h5>
                    <p class="text-white-50">
                        Nos prélèvements sont effectués sans impact sur l'écosystème, en respectant les quotas 
                        et les périodes de reproduction des espèces.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center p-4">
                    <div class="bg-info bg-opacity-25 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                        <i class="bi bi-droplet fs-1 text-info"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Quarantaine Stricte</h5>
                    <p class="text-white-50">
                        Chaque spécimen passe 15 jours en quarantaine pour garantir sa santé 
                        et prévenir toute propagation de maladies.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center p-4">
                    <div class="bg-success bg-opacity-25 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                        <i class="bi bi-globe-americas fs-1 text-success"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Traçabilité Complète</h5>
                    <p class="text-white-50">
                        Nous documentons l'origine exacte de chaque créature, 
                        assurant une transparence totale sur nos méthodes.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Dépollution des Océans -->
    <section class="mb-5 pb-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 order-lg-2">
                <h6 class="text-primary-emphasis fw-bold text-uppercase">Action Écologique</h6>
                <h2 class="display-5 fw-bold mb-4">Nettoyons les profondeurs ensemble</h2>
                <p class="text-muted fs-5 mb-4">
                    Pour chaque créature adoptée, une partie des bénéfices est reversée à des <strong>programmes de dépollution des océans</strong>. 
                    Nous collaborons avec des associations reconnues pour retirer le plastique et les déchets des fonds marins.
                </p>
                <ul class="list-unstyled mb-4">
                    <li class="mb-3 fs-5">
                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                        <strong>+50 tonnes</strong> de plastique retirées des océans
                    </li>
                    <li class="mb-3 fs-5">
                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                        <strong>12 associations</strong> partenaires à travers le monde
                    </li>
                    <li class="mb-3 fs-5">
                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                        <strong>100% des fonds</strong> de notre collection "Dépollution" reversés
                    </li>
                </ul>
                <a href="<?= base_url('products?category=11') ?>" class="btn btn-dark fw-bold btn-lg rounded-pill px-4">
                    Découvrir la collection Dépollution <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
            <div class="col-lg-6 order-lg-1">
                <div class="rounded-5 overflow-hidden shadow-lg">
                    <img src="<?= base_url('img/engagement.png') ?>" class="img-fluid" alt="Dépollution des océans">
                </div>
            </div>
        </div>
    </section>

    <!-- Nos Partenaires -->
    <section class="bg-light p-5 rounded-5 mb-5">
        <div class="text-center mb-5">
            <h6 class="text-primary-emphasis fw-bold text-uppercase">Nos Partenaires</h6>
            <h2 class="display-6 fw-bold">Ensemble pour les océans</h2>
            <p class="text-muted mx-auto" style="max-width: 600px;">
                Nous travaillons main dans la main avec des organisations dédiées à la préservation des écosystèmes marins.
            </p>
        </div>
        <div class="row g-4 text-center">
            <div class="col-6 col-md-3">
                <div class="bg-white p-4 rounded-4 shadow-sm h-100 d-flex align-items-center justify-content-center">
                    <div>
                        <i class="bi bi-water fs-1 text-primary mb-2 d-block"></i>
                        <h6 class="fw-bold mb-0">Ocean Cleanup</h6>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="bg-white p-4 rounded-4 shadow-sm h-100 d-flex align-items-center justify-content-center">
                    <div>
                        <i class="bi bi-life-preserver fs-1 text-info mb-2 d-block"></i>
                        <h6 class="fw-bold mb-0">Sea Shepherd</h6>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="bg-white p-4 rounded-4 shadow-sm h-100 d-flex align-items-center justify-content-center">
                    <div>
                        <i class="bi bi-tsunami fs-1 text-success mb-2 d-block"></i>
                        <h6 class="fw-bold mb-0">Surfrider Foundation</h6>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="bg-white p-4 rounded-4 shadow-sm h-100 d-flex align-items-center justify-content-center">
                    <div>
                        <i class="bi bi-globe fs-1 text-warning mb-2 d-block"></i>
                        <h6 class="fw-bold mb-0">WWF Océans</h6>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="text-center py-5">
        <h2 class="display-6 fw-bold mb-4">Rejoignez le mouvement</h2>
        <p class="text-muted fs-5 mb-4 mx-auto" style="max-width: 600px;">
            Chaque achat contribue à la préservation des océans. Ensemble, faisons la différence.
        </p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="<?= base_url('products') ?>" class="btn btn-dark btn-lg rounded-pill px-5 fw-bold">
                Explorer la boutique
            </a>
            <a href="<?= base_url('products?category=11') ?>" class="btn btn-outline-dark btn-lg rounded-pill px-4">
                Collection Dépollution
            </a>
        </div>
    </section>

</div>

<?= $this->endSection() ?>
