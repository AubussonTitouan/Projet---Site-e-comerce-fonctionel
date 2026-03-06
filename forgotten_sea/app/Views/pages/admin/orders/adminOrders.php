<?= $this->extend('layout.php') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <h2>Liste des commandes à préparer (Les 10 plus urgentes)</h2>
    <div class="d-flex align-items-center gap-2">
        <a href="<?=base_url('admin')?>" class="btn btn-secondary">Retour</a>
        <a href="" class="btn btn-dark">Recharger la page</a>
    </div>
    <br>
    <br>
    <br>
    <?php if(count($ordersToMakeAndSend)>0):?>
        <table class="table table-sm align-items-center">
            <thead>
                <tr>
                    <th class="col-2 text-dark">Nom</th>
                    <th class="col-2 text-dark">Numéro de commande</th>
                    <th class="col-2 text-dark">Date</th>
                    <th class="col-2 text-dark"></th>
                </tr>
            </thead>
            <tbody id="content-admin-users">
                <?php foreach ($ordersToMakeAndSend as $order): ?>
                    <tr>
                        <td><strong><?= $order->firstname ?></strong></td>
                        <td><strong><?= $order->id ?></strong></td>
                        <td><strong><?= $order->date ?></strong></td>
                        <td><a href="<?=base_url('admin/orders/order/'.$order->id)?>" class="btn btn-secondary" type="button">Voir</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php else:?>
        <p>Aucune commande n'est a préparer</p>
    <?php endif?>
    <br>
</div>

<?= $this->endSection() ?>