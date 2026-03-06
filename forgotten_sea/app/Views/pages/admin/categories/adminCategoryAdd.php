<?= $this->extend('layout.php') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <h2>Ajouter une catégorie</h2>
    <a href="<?=base_url('admin/categories')?>" class="btn btn-secondary">Retour</a>
    <br>
    <br>

    <?php if (isset($error)): ?>
        <?php if ($error==''):?>
            <div class="alert alert-success">Catégorie crée</div>
        <?php else:?>
            <div class="alert alert-danger">Erreur <?=strval($errorCode)?>: <?=$error?></div>
        <?php endif?>
    <?php endif; ?>
    <form action="<?=base_url('admin/categories/add')?>" method="POST">
        <input type="hidden" name="id">
        <div class="mb-3">
            <label for="name" class="form-label">Nom de la nouvelle catégorie :</label>
            <input type="text" class="form-control" id="name" name="name">
        </div>
        <br>
        <button type="submit" class="btn btn-primary">Créer</button>
    </form>
</div>

<?= $this->endSection() ?>