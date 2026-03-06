<?= $this->extend('layout.php') ?>
<?= $this->section('content') ?>

<script>
    $('#btn-modifyBasket, #btn-okRemoveBasket').on('click', (e)=>{
        window.location.reload()
    })
</script>

<div class="container mt-4">
    <h2 class="text-start mb-4 text-dark">Validation de la Commande</h2>

    <div class="row">
        <div class="col-8">


            <!-- Recapitulatif de la commande -->
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-dark text-white p-3" id="headingSummary">
                    <h5 class="m-0">Récapitulatif de la Commande (<?= count($products ?? []) ?> articles)</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($products)): ?>
                        <ul class="list-group list-group-flush">
                            <?php foreach ($products as $product):
                                $subtotal = $product->quantity * $product->price; ?>
                                <li class="list-group-product d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong><?= esc($product->name) ?></strong>
                                        <span class="text-muted small"> (x<?= esc($product->quantity) ?>)</span>
                                    </div>
                                    <span><?= number_format($subtotal, 2, ',', ' ') ?> €</span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="text-center text-muted">Votre panier est vide.</p>
                    <?php endif; ?>
                </div>
            </div>




            <!-- Choix adresse -->
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-light p-3">
                    <h5 class="mb-0">1. Adresse de Livraison</h5>
                </div>
                <div class="card-body">
                    <form id="address-form">
                        <?php if (!empty($user->default_address)): ?>
                            <div class="alert alert-info d-flex justify-content-between align-products-center" role="alert">
                                <div>
                                    <strong class="me-2">Adresse actuelle :</strong>
                                    <?= esc($user->default_address->street ?? '123 Rue de l\'Exemple') ?>,
                                    <?= esc($user->default_address->zip ?? '75000') ?>
                                    <?= esc($user->default_address->city ?? 'Paris') ?>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-dark" data-bs-toggle="modal" data-bs-target="#addressModal">
                                    Modifier
                                </button>
                            </div>
                        <?php else: ?>
                            <p class="text-muted">Aucune adresse par défaut trouvée. Veuillez en ajouter une.</p>
                            <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#addressModal">Ajouter une Adresse</button>
                        <?php endif; ?>
                        <div class="card mb-4 shadow-sm border-primary">
                            <div class="card-header bg-dark text-white p-3">
                                <h5 class="mb-0">Option de Livraison </h5>
                            </div>
                            <div class="card-body">
                                <form action="<?= base_url('payment') ?>" method="get">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="radio" name="method" value="standard" id="ship_std" onchange="this.form.submit()" <?= (request()->getGet('method') !== 'express') ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="ship_std">Standard (5,00 €)</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="method" value="express" id="ship_exp" onchange="this.form.submit()" <?= (request()->getGet('method') === 'express') ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="ship_exp">Express (15,00 € ou Gratuit > 100€)</label>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </form>
                </div>
            </div>


            <!-- Paiement -->
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-light p-3">
                    <h5 class="mb-0">2. Méthode de Paiement</h5>
                </div>
                <div class="card-body">
                    <form id="payment-form">
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="payment_method" id="payment_card" value="card" checked>
                            <label class="form-check-label" for="payment_card">
                                Carte Bancaire (Visa, Mastercard)
                            </label>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="payment_method" id="payment_paypal" value="paypal">
                            <label class="form-check-label" for="payment_paypal">
                                PayPal
                            </label>
                        </div>
                        <hr>
                        <div id="card-details">
                            <div class="mb-3">
                                <label for="card_number" class="form-label">Numéro de Carte</label>
                                <input type="text" class="form-control" id="card_number" placeholder="XXXX XXXX XXXX XXXX">
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>


        <!-- Total + validation -->
        <div class="col-4">
            <div class="card shadow-sm sticky-top z-0" style="top: 120px;">
                
                <div class="card-body">
                    <h5 class="card-title fw-bold">Total de la Commande</h5>
                    <ul class="list-group list-group-flush mb-3">
                        <li class="list-group-product d-flex justify-content-between">
                            <span>Sous-total articles :</span>
                            <strong><?= number_format($subtotal, 2, ',', ' ') ?> €</strong>
                        </li>
                        
                        <li class="list-group-product d-flex justify-content-between">
                            <span>Frais de port :</span>
                            <strong><?= number_format($shippingCost, 2, ',', ' ') ?> €</strong>
                        </li>
                        
                        <li class="list-group-product d-flex justify-content-between fw-bold bg-light p-2">
                            <span>Total à Payer :</span>
                            <span class="text-danger"><?= number_format($total, 2, ',', ' ') ?> €</span>
                        </li>
                    </ul>
                        </li>
                    </ul>

                    <form action="<?= base_url('payment/validate') ?>" method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="basket_id" value="<?= esc($basket->id ?? $basket['id'] ?? $basketId ?? '') ?>">
                        <button type="submit" class="btn btn-danger btn-lg w-100" id="btn-validate">
                            Valider et Payer
                        </button>
                    </form>

                    <p class="mt-3 text-center small text-muted">
                        En cliquant sur "Valider et Payer", vous acceptez nos conditions générales de vente.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if (session()->getFlashdata('error')): ?>
    <div id="php-error-message" data-message="<?= esc(session()->getFlashdata('error')) ?>" style="display:none;"></div>
<?php endif; ?>

<?= $this->endSection() ?>