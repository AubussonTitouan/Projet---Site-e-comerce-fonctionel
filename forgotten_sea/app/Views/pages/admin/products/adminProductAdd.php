<?= $this->extend('layout.php') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <h2>Ajouter un produit</h2>
    <a href="<?=base_url('admin/products/page/1')?>" class="btn btn-secondary">Retour</a>
    <br>
    <br>
    <?php if (isset($error)): ?>
        <?php if ($error==''):?>
            <div class="alert alert-success">Catégorie crée</div>
        <?php else:?>
            <div class="alert alert-danger">Erreur <?=strval($errorCode)?>: <?=$error?></div>
        <?php endif?>
    <?php endif; ?>
    <form action="<?=base_url('admin/products/add')?>" method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="name" class="form-label">Nom :</label>
            <input type="text" class="form-control" name="name" required>
        </div>
        <div class="mb-3">
            <label for="stock" class="form-label">Quantité disponible :</label>
            <input type="number" class="form-control" name="stock" required>
        </div>
        <div class="mb-3">
            <label for="price" class="form-label">Prix : </label>
            <input type="text" class="form-control" name="price"  required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description :</label>
            <textarea class="form-control" name="description" id="description" rows="4"></textarea>
        </div>
        <div class="mb-3">
            <label for="category" class="form-label">Catégorie :</label>
            <select class="form-control" name="category">
                <?php foreach($categories as $ACategory):?>
                    <option value=<?=$ACategory->id?>><?=$ACategory->name?></option>
                <?php endforeach?>
            </select>
        </div>
        <div class="mb-3">
            <label for="image" class="form-label">Image :</label>
            <input type="file" class="form-control" name="image" id="inputProductImageFile" accept="image/png, image/jpeg">
        </div>
        <img src="" id="imgProductFile" width="100%">
        
        <br>
        <br>
        <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
    </form>
</div>

<?= $this->endSection() ?>