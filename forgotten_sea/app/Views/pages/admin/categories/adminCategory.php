<?= $this->extend('layout.php') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <h2>Catégorie '<?=$categoryName ?>'</h2>
    <div class="d-flex align-items-center gap-2">
        <a href="<?=base_url('admin/categories')?>" class="btn btn-secondary">Retour</a>
        
        <?php if (count($products)>0): ?>
            <button type="button" onclick="return false;" class="btn btn-primary" title="Impossible car des produits appartiennent encore à cette catégorie" style="cursor: not-allowed; aria-disabled='true';">Supprimer</button>
        <?php else: ?>
            <a href="<?=base_url('admin/categories/delete/'.$categoryId)?>" class="btn btn-primary" title="Supprimer définitivement cette catégorie">Supprimer</a>
        <?php endif?>
        
        <div class="input-group flex-grow-1">
            <form method="post" action="<?= base_url('admin/categories/category/'.$categoryId) ?>" class="w-100">
                <div class="input-group">  
                    <input type="text" name="newName" class="form-control" placeholder="Rechercher un utilisateur" value="<?= $categoryName ?>">
                    <button class="btn btn-primary" type="submit" title="Supprimer définitivement cette catégorie">Modifier nom</button>
                </div>
            </form>
        </div>

    </div>
    <br>
    
    
    <?php if(count($products)>0):?>
        <p>Quelques produits faisant parti de cette catégorie :</p>
        <div class="card" style="width: 100%;">
            <table class="table table-sm align-items-center">
                <thead>
                    <tr>
                        <th class="col-2 text-dark">Nom</th>
                        <th class="col-2 text-dark"></th>
                    </tr>
                </thead>
                <tbody id="content-admin-users">
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><strong><?= $product->name ?></strong></td>
                            <td><a href="<?=base_url('admin/products/product/'.$product->id)?>" class="btn btn-secondary" type="button">Voir plus</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else:?>
        <h3>Aucun produit ne se trouve dans cette catégorie</h3>
    <?php endif?>
</div>

<?= $this->endSection() ?>