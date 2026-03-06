<?= $this->extend('layout.php') ?>
<?= $this->section('content') ?>

<div class="container mt-5">
    <div class="card shadow border-0 p-5 text-center">
        <h1 class="text-success fw-bold">Confirmation de Paiement</h1>
        <p class="lead">Merci <strong><?= esc($user->username) ?></strong>, votre commande est validée.</p>
        
        <div class="alert alert-light border my-4 text-start">
            <h5>Récapitulatif de la commande #<?= esc($order->id) ?></h5>
            <table class="table mt-3">
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Quantité</th>
                        <th class="text-end">Prix Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $grandTotal = 0;
                    foreach ($products as $p): 
                        $subtotal = $p->price * $p->quantity;
                        $grandTotal += $subtotal;
                    ?>
                    <tr>
                        <td><?= esc($p->name) ?></td>
                        <td>x<?= $p->quantity ?></td>
                        <td class="text-end"><?= number_format($subtotal, 2, ',', ' ') ?> €</td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot class="fw-bold">
                    <tr>
                        <td colspan="2" class="text-end text-uppercase">Total payé :</td>
                        <td class="text-end text-danger fs-5"><?= number_format($grandTotal, 2, ',', ' ') ?> €</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="mt-4">
            <a href="<?= base_url('/') ?>" class="btn btn-dark btn-lg">Retourner à l'accueil</a>
        </div>
    </div>
</div>

<?= $this->endSection() ?>