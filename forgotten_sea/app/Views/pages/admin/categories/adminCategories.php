<?= $this->extend('layout.php') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <h2>Liste des catégories de Produits</h2>
    <div class="d-flex align-items-center gap-2">
        <a href="<?=base_url('admin')?>" class="btn btn-secondary">Retour</a>
        <a href="<?=base_url('admin/categories/add')?>" class="btn btn-primary">Ajouter</a>
        
        <div class="input-group flex-grow-1">
            <form method="post" action="<?= base_url('admin/categories') ?>" class="w-100">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Rechercher une catégorie" value="<?= esc($search ?? '') ?>">
                    <button class="btn btn-primary" type="submit">Rechercher</button>
                </div>
            </form>
        </div>
    </div>

    <br>
    <?php if(count($categories)>0):?>
        <table class="table table-sm align-items-center">
            <thead>
                <tr>
                    <th class="col-2 text-dark">Nom</th>
                    <th class="col-2 text-dark"></th>
                </tr>
            </thead>
            <tbody id="content-admin-users">
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td><strong><?= $category->name ?></strong></td>
                        <td><a href="<?=base_url('admin/categories/category/'.$category->id)?>" class="btn btn-secondary" type="button">Voir plus</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php else:?>
        <?php if($search!=null && $search!=''):?>
            <h3>Aucun résultat pour : <?=$search?></h3>
        <?php else:?>
            <h3>Aucun Utilisateur existant.</h3>
        <?php endif?>
    <?php endif?>
</div>

<?= $this->endSection() ?>