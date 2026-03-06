<?= $this->extend('layout.php')?>
<?= $this->section('content') ?>

<div id="user-panel" class="container mt-4">
    
    <h2 class="mb-4 text-dark">Modifier votre profil</h2>

    <div class="container w-75 p-3 bg-white border rounded">

        <div class="mb-3">
            <label for="name" class="form-label">Nom</label>
            <input type="text" class="form-control" id="firstname" name="firstname"
                value="<?= htmlspecialchars($user->firstname) ?? 'Pas encore renseigné' ?>">
        </div>

        <div class="mb-3">
            <label for="lastName" class="form-label">Prénom</label>
            <input type="text" class="form-control" id="lastName" name="lastname"
                value="<?= htmlspecialchars($user->lastname) ?? 'Pas encore renseigné' ?>" >
        </div>

        <div class="mb-3">
            <label for="address" class="form-label">Adresse</label>
            <input type="text" class="form-control" id="address" name="address"
                value="<?= htmlspecialchars($user->address) ?? 'Pas encore renseigné' ?>">
        </div>

        <div class="mb-3">
            <label for="city" class="form-label">Ville</label>
            <input type="text" class="form-control" id="city" name="city"
                value="<?= htmlspecialchars($user->city) ?? 'Pas encore renseigné' ?>">
        </div>


        <div class="d-flex justify-content-center">
            <button id="btn-modifyUser" type="button" class="btn btn-dark">Enregistrer les modifications</button>
        </div>
    </div>
</div>
<br>
<?= $this->endSection() ?>