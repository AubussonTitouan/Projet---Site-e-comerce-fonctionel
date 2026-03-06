<?= $this->extend('layout.php')?>
<?= $this->section('content') ?>

<?php if (isset($order)): ?>

<div class="container mt-4">

    <!-- Titre -->
    <h2 class="mb-4 text-dark">Détails de la commande #<?= $order->id ?></h2>

    <!-- Carte récap commande -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-dark text-white rounded">
            <strong>Informations générales</strong>
        </div>

        <div class="card-body">

            <div class="row mb-2">
                <div class="col-md-4"><strong>Date :</strong></div>
                <div class="col-md-8"><?= $order->date ?></div>
            </div>

            <div class="row mb-2">
                <div class="col-md-4"><strong>Montant total :</strong></div>
                <div class="col-md-8"><?= number_format($order->amount, 2) ?> €</div>
            </div>

            <div class="row mb-2">
                <div class="col-md-4"><strong>Status :</strong></div>
                <div class="col-md-8">
                    <?php
                        $statusLabel = match ($order->status) {
                            1 => "En attente",
                            2 => "Payée",
                            3 => "Livrée",
                            default => "Inconnu"
                        };

                        $statusColor = match ($order->status) {
                            1 => "warning",
                            2 => "success",
                            3 => "primary",
                            default => "secondary"
                        };
                    ?>
                    <span class="badge bg-<?= $statusColor ?>"><?= $statusLabel ?></span>
                </div>
            </div>

        </div>
    </div>


    <!-- Produits de la commande -->
    <div class="card shadow-sm">

        <div class="card-header bg-dark text-white rounded">
            <strong>Produits de la commande</strong>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Produit</th>
                            <th>Prix</th>
                            <th>Quantité</th>
                            <th>Total</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($products as $product): ?>
                        <?php //$product = $item['product']; ?>
                        <tr>
                            <td><?= $product->id ?></td>
                            <td><strong><?= $product->name ?></strong></td>
                            <td><?= number_format($product->price, 2) ?> €</td>
                            <td><?= $product->quantity ?></td>
                            <td><?= number_format($product->price * $product->quantity , 2) ?> €</td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>

                </table>
            </div>
        </div>

    </div>

    <!-- Bouton retour -->
    <div class="mt-4">
        <a href="<?= base_url('commandes') ?>" class="btn btn-secondary">
            ← Retour à la liste des commandes
        </a>
    </div>

</div>

<?php else: ?>

<div class="container text-center mt-5">
    <h4>Commande introuvable</h4>
</div>

<?php endif; ?>
<?= $this->endSection() ?>