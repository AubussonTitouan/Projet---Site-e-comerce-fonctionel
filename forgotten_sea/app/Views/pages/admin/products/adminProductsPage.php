<?= $this->extend('layout.php') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <h2>Liste des produits</h2>
    <div class="d-flex align-items-center gap-2">
        <a href="<?=base_url('admin')?>" class="btn btn-secondary">Retour</a>
        <a href="<?=base_url('admin/products/add')?>" class="btn btn-primary">Ajouter</a>
        
        <div class="input-group flex-grow-1">
            <form method="get" action="<?= base_url('admin/products/page/1') ?>" class="w-100">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Rechercher un produit" value="<?= esc($search ?? '') ?>">
                    <button class="btn btn-primary" type="submit">Rechercher</button>
                </div>
            </form>
        </div>
        
    </div>

    <br>
    <?php if(count($products)>0):?>
        <table class="table table-sm align-items-center">
            <thead>
                <tr>
                    <th class="col-2 text-dark">Nom</th>
                    <th class="col-4 text-dark">Quantité</th>
                    <th class="col-2 text-dark">Prix</th>
                    <th class="col-2 text-dark"></th>
                </tr>
            </thead>
            <tbody id="content-admin-users">
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><strong><?= $product->name ?></strong></td>
                        <td><?= $product->stock ?></td>
                        <td><?= $product->price ?></td>
                        <td><a href="<?=base_url('admin/products/product/'.$product->id)?>" class="btn btn-secondary" type="button">Voir plus</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="d-flex align-items-center gap-2">
            <?php if ($numPage > 1): ?>
                <a href="<?=base_url('admin/products/page/').($numPage-1)?>" class="btn btn-primary leftPage"><</a>
            <?php endif; ?>
                <span>Page <?= $numPage ?> sur <?= $numberOfPages ?></span>
            <?php if ($numPage < $numberOfPages): ?>
                <a href="<?=base_url('admin/products/page/').($numPage+1)?>" class="btn btn-primary leftPage">></a>
            <?php endif; ?>
        </div>
    <?php else:?>
        <?php if($search!=null && $search!=''):?>
            <h3>Aucun résultat pour : <?=$search?></h3>
        <?php else:?>
            <h3>Aucun Produits existant.</h3>
        <?php endif?>
    <?php endif?>
</div>

<?= $this->endSection() ?>