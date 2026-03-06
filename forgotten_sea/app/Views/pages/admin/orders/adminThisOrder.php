<?= $this->extend('layout.php') ?>
<?= $this->section('content') ?>

<div class="container my-5">
    <div class="d-flex align-items-center gap-4 mb-4">
        <a href="<?= base_url('admin/orders') ?>" class="btn btn-secondary">Retour</a>
        <h2 class="mb-0">Commande n°<?= $orderId ?></h2>
    </div>
    <?php if (isset($error)): ?>
        <?php if ($error==''):?>
            <div class="alert alert-success">Status modifié comme : Envoyé</div>
        <?php else:?>
            <div class="alert alert-danger">Erreur <?=strval($errorCode)?>: <?=$error?></div>
        <?php endif?>
    <?php endif; ?>
    
    <div class="card shadow-sm">
        <div class="card-header bg-light">
            <strong>Produits de la commande</strong>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Id</th>
                            <th>Nom</th>
                            <th>Image</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($productsInOrder as $product): ?>
                            <tr>
                                <td>
                                    <strong><?=$product->product_id ?></strong>
                                </td>
                                <td>
                                    <?= esc($product->name) ?>
                                </td>
                                <td style="width: 120px;">
                                    <img src="<?= base_url('img/' . esc($product->image)) . '?' . (file_exists(FCPATH . 'img/' . $product->image) ? filemtime(FCPATH . 'img/' . $product->image) : time()) ?>"
                                        class="img-fluid rounded"
                                        alt="<?= esc($product->name) ?>">
                                </td>

                                <td class="text-end">
                                    <a href="<?= base_url('admin/products/product/' . $product->product_id) ?>" class="btn btn-sm btn-primary">Voir</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                        <?php if (empty($productsInOrder)): ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Aucun produit dans cette commande</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer d-flex justify-content-end">
            <?php if($order->status==2):?>
                <form action="<?= base_url('admin/orders/order/'.$orderId) ?>" method="post">
                    <input type="text" name="sent" hidden>
                    <button type="submit" class="btn btn-success">Marquer comme envoyée</button>
                </form>
            <?php endif?>
        </div>
    </div>

</div>

<?= $this->endSection() ?>
