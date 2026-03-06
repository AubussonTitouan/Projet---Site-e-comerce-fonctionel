<?= $this->extend('layout.php') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <h2>Modifier le produit '<?=$productObj->name?>'</h2>
    <a href="<?=base_url('admin/products/product/'.esc($productObj->id))?>" class="btn btn-secondary">Retour</a>
    <br>
    <br>

    <form action="<?=base_url('admin/products/modifyProduct/'.esc($productObj->id))?>" method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="name" class="form-label">Nom :</label>
            <input type="text" class="form-control" name="name" value="<?= esc($productObj->name) ?>" required>
        </div>
        <div class="mb-3">
            <label for="stock" class="form-label">Quantité disponible :</label>
            <input type="number" class="form-control" name="stock" value="<?= esc($productObj->stock) ?>" required>
        </div>
        <div class="mb-3">
            <label for="price" class="form-label">Prix : </label>
            <input type="text" class="form-control" name="price" value="<?= esc($productObj->price) ?>" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description :</label>
            <textarea class="form-control" name="description" id="description" rows="4"><?= esc($productObj->description) ?></textarea>
        </div>
        <div class="mb-3">
            <label for="category" class="form-label">Catégorie :</label>
            <select class="form-control" name="category">
                <?php foreach($categories as $ACategory):?>
                    <option value=<?=$ACategory->id?> <?= ($ACategory->id == $productObj->category) ? 'selected' : '' ?>><?=$ACategory->name?></option>
                <?php endforeach?>
            </select>
        </div>
        <div class="mb-3">
            <label for="image" class="form-label">Image : (ne sera pas modifier si aucune image n'est mise)</label>
            <input type="file" class="form-control" name="image" id="inputProductImageFile" accept="image/png, image/jpeg">
        </div>
        <img src="<?= base_url('img/' . htmlspecialchars($productObj->image)) . '?' . (file_exists(FCPATH . 'img/' . $productObj->image) ? filemtime(FCPATH . 'img/' . $productObj->image) : time()) ?>" id="imgProductFile" width="100%">
        
        <br>
        <br>
        <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
    </form>
</div>

<?= $this->endSection() ?>