<?= $this->extend('layout.php') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <h2>Modifier cet utilisateur</h2>
    <a href="<?=base_url('admin/users/user/'.$user->id)?>" class="btn btn-secondary">Retour</a>
    <br>
    <br>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success">Utilisateur mis à jour</div>
    <?php endif; ?>

    <form action="<?=base_url('admin/users/userModify/'.$user->id)?>" method="POST">
        <input type="hidden" name="id" value="<?= $user->id ?>">
        <div class="mb-3">
            <label for="firstname" class="form-label">Prénom :</label>
            <input type="text" class="form-control" id="firstname" name="firstname" value="<?= esc($user->firstname) ?>">
        </div>
        <div class="mb-3">
            <label for="lastname" class="form-label">Nom :</label>
            <input type="text" class="form-control" id="lastname" name="lastname" value="<?= esc($user->lastname) ?>">
        </div>
        <label for="is_admin" class="form-label">Est Administrateur :</label>
        <input type="hidden" name="is_admin" value="0">
        <input type="checkbox" id="is_admin" name="is_admin" value="1" <?php echo $user->is_admin ? 'checked' : ''; ?>>
        <br>
        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
</div>

<?= $this->endSection() ?>