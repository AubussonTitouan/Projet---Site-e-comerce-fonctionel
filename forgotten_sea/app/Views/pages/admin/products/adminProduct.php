<?= $this->extend('layout.php') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    
    <h2>Informations concernant ce produit '<?=$productObj->name?>'</h2>
    <a href="<?=base_url('admin/products/page/1')?>" class="btn btn-secondary">Retour</a>
    <br>
    <br>


    <div class="mb-3">
        <label for="name" class="form-label">Nom :</label>
        <input type="text" class="form-control" name="name" value="<?= esc($productObj->name) ?>" disabled>
    </div>
    <div class="mb-3">
        <label for="stock" class="form-label">Quantité disponible :</label>
        <input type="number" class="form-control" name="stock" value="<?= esc($productObj->stock) ?>" disabled>
    </div>
    <div class="mb-3">
        <label for="price" class="form-label">Prix : </label>
        <input type="text" class="form-control" name="price" value="<?= esc($productObj->price) ?>" disabled>
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Description :</label>
        <textarea class="form-control" name="description" id="description" rows="4" disabled><?= esc($productObj->description) ?></textarea>
    </div>
    <div class="mb-3">
        <label for="category" class="form-label">Catégorie :</label>
        <input type="text" class="form-control" name="category" value="<?=$categoryName?>" disabled>
    </div>
    <div class="mb-3">
        <label for="image" class="form-label">Image :</label>
        <input type="text" class="form-control" name="image" value="<?= esc($productObj->image) ?>" disabled>
    </div>
    <img src="<?=base_url('img/'.htmlspecialchars($productObj->image))?>" width="100%">
    <br>
    <br>
    <a href="<?=base_url('admin/products/modifyProduct/'.$productObj->id)?>" type="submit" class="btn btn-primary">Modifier produit</a>

</div>

<?= $this->endSection() ?>