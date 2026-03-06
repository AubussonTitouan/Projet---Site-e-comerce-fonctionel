<?= $this->extend('layout.php') ?>
<?= $this->section('content') ?>
 
<div class="container mt-4">
    <h1 class="text-start mb-4 text-dark">Une erreur est survenue.</h1>
    <div class="alert alert-danger"><?=$errorMsg?></div>
    <br>
    <a href="<?=$urlBack?>" class="btn btn-secondary">Retour</a>
</div>

<?= $this->endSection() ?>