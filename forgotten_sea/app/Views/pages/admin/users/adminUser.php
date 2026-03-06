<?= $this->extend('layout.php') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <h2>Information concernant cet utilisateur</h2>
    <a href="<?=base_url('admin/users/page/1')?>" class="btn btn-secondary">Retour</a>
    <br>
    <br>

    <form>
        <div class="mb-3">
            <label for="name" class="form-label">Nom :</label>
            <input type="text" class="form-control" id="name" value="<?= $user->firstname ?>" disabled>
        </div>
        <div class="mb-3">
            <label for="lastname" class="form-label">Prénom :</label>
            <input type="text" class="form-control" id="lastname" value="<?= $user->lastname ?>" disabled>
        </div>
        <label for="isAdmin" class="form-label">Est Administrateur :</label>
        <input type="checkbox" id="isAdmin" <?php echo $user->is_admin ? 'checked' : 'false'; ?> disabled>
        <br>
        <a href="<?= base_url('admin/users/userModify/'.$user->id) ?>" class="btn bg-primary" type="button">Modifier</a>
    </div>

<?= $this->endSection() ?>