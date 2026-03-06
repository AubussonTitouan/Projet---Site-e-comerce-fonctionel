<?= $this->extend('layout.php') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <?php if (isset($error)):?>
        <?php if ($error==''):?>
            <div class="alert alert-success">Catégorie supprimé</div>
        <?php else:?>
            <div class="alert alert-danger">Erreur : <?=$error?></div>
        <?php endif?>
        <a href="<?=base_url('admin/categories')?>" class="btn btn-secondary">Retour</a>
    <?php else:?>
        <a href="<?=base_url('admin/categories')?>" class="btn btn-secondary">Retour</a>
        <br>
        <br>
        <h2>Voulez vous supprimer définitivement la catégorie '<?=$categoryObj->name ?> ?"</h2>
        <form action="<?=base_url('admin/categories/delete/'.$categoryObj->id)?>" method="POST">
            <input name="delete" type="text" value="yes" hidden="true">
            <br>
            <button type="submit" class="btn btn-danger">Supprimer</button>
        </form>
        <br>
    <?php endif?>
</div>

<?= $this->endSection() ?>