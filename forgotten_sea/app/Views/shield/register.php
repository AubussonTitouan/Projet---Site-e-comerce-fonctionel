<?php
$this->setData([
    'hideLayoutBg' => true,
    'hideLoginBtn'  => true
]);
?>
<?= $this->extend('layout.php') ?>
<?= $this->section('content') ?>

<div class="container m-auto col-8 text-center my-4">
    <form action="<?= url_to('register') ?>" method="post">

        <?= csrf_field() ?>

        <h4 class="fw-bold mb-3 text-dark mb-5">Nouveau client ?</h4>

        <?php if (session('errors')) : ?>
        
        
        <div class="alert alert-danger text-start">
                <?php foreach (session('errors') as $error) : ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach ?>
            </div>
        <?php endif ?>
    

        <!-- Email -->
        <div class="mb-3">
            <input type="email" class="form-control" id="floatingEmailInput" name="email" inputmode="email" autocomplete="email" placeholder="Adresse email" value="<?= old('email') ?>" required>
        </div>

        <!-- Password -->
        <div class="text-start mb-3">
            <input type="password" class="form-control" id="floatingPasswordInput" name="password" inputmode="text" autocomplete="new-password" placeholder="Mot de passe" required>
        </div>

        <!-- Password  -->
        <div class="text-start mb-3">
            <input type="password" class="form-control" id="floatingPasswordConfirmInput" name="password_confirm" inputmode="text" autocomplete="new-password" placeholder="Comfirmer le mot de passe" required>
        </div>

        <div class="">
            <button type="submit" class="btn btn-outline-dark col-8 mx-auto mb-3">Inscription</button>
        </div>
        <br>


    </form>

    <hr class="my-5">

    <h4 class="fw-bold my-5 text-dark">Déjà client ?</h4>

    <a href="<?= base_url('login') ?>" class="text-center btn btn-dark col-8 m-auto">Connexion</a>

</div>
<?= $this->endSection() ?>